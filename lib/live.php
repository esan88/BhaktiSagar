<?php
declare(strict_types=1);

/**
 * YouTube LIVE darshan resolution.
 *
 * Two speeds, so the page never waits on YouTube:
 *
 *   read_live_cache()       pure file read, never touches the network (~0 ms).
 *                           Serves whatever we have, even if stale (stale-while-
 *                           revalidate) — capped at LIVE_CACHE_MAX_AGE so ancient
 *                           ids are never shown.
 *
 *   refresh_live_channels() re-checks the stale/missing entries IN PARALLEL
 *                           (curl_multi, gzip) — one round trip for all channels
 *                           instead of one per channel. Called by api/?action=live,
 *                           which the browser fires AFTER the page has painted.
 *
 * Notes from the field: YouTube answers HEAD requests with a plain 200 and no
 * redirect, so we always GET (gzip keeps it ~300 KB per channel) and take the id
 * from the canonical link — which is only a watch URL while a stream is live.
 *
 * The cache lives in data/live-cache/<channelId>.json = {"ts":…,"id":…|null}.
 * A null id means "checked, not live right now" and is cached for the TTL too.
 */

/** Entries younger than this are served without re-checking YouTube. */
const LIVE_CACHE_TTL_MINUTES = 5;

/** Never serve a resolved video id older than this (guards against a stale cache after long downtime). */
const LIVE_CACHE_MAX_AGE = 86400; // 24 h

/**
 * Minimum seconds between two network refreshes of the whole batch. Without
 * this, a burst of visitors (or a scraper hammering api/?action=live) would
 * each trigger a parallel YouTube sweep — an easy way to get the server's
 * outbound traffic DoS'd into YouTube. Within the window everyone is simply
 * served the existing cache (stale-while-revalidate).
 */
const LIVE_REFRESH_LOCK_SECONDS = 60;

const LIVE_USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36';

function live_cache_dir(): string
{
    return __DIR__ . '/../data/live-cache';
}

function live_cache_file(string $channelId): string
{
    return live_cache_dir() . '/' . $channelId . '.json';
}

/** Read the cached state for a channel. No network. null = nothing usable cached. */
function read_live_cache(string $channelId): ?array
{
    if (!preg_match('/^UC[A-Za-z0-9_-]{22}$/', $channelId)) {
        return null;
    }
    $file = live_cache_file($channelId);
    if (!is_file($file)) {
        return null;
    }
    $raw = @file_get_contents($file);
    $data = $raw === false ? null : json_decode($raw, true);
    if (!is_array($data) || !isset($data['ts']) || !array_key_exists('id', $data)) {
        return null;
    }
    $ts = (int) $data['ts'];
    $id = $data['id'] === null ? null : (string) $data['id'];
    if ($id !== null && !preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) {
        $id = null;
    }
    // An id this old is not trustworthy any more — force a re-check.
    if ($id !== null && (time() - $ts) > LIVE_CACHE_MAX_AGE) {
        return null;
    }
    return ['ts' => $ts, 'id' => $id];
}

function write_live_cache(string $channelId, ?string $id): void
{
    if (!preg_match('/^UC[A-Za-z0-9_-]{22}$/', $channelId)) {
        return;
    }
    $dir = live_cache_dir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    @file_put_contents(
        live_cache_file($channelId),
        json_encode(['ts' => time(), 'id' => $id]),
        LOCK_EX
    );
}

function live_cache_fresh(?array $entry, int $ttlMinutes = LIVE_CACHE_TTL_MINUTES): bool
{
    return $entry !== null && (time() - (int) $entry['ts']) < ($ttlMinutes * 60);
}

/**
 * Pull the live video id out of a /live response (headers + body).
 * null = checked, nothing live right now.
 */
function parse_live_response(string $raw): ?string
{
    $parts = preg_split('/\r?\n\r?\n/', $raw, 2);
    $head = $parts[0] ?? '';
    $body = $parts[1] ?? '';

    // Redirect straight to the watch page?
    if (preg_match('/^Location:.*[?&]v=([A-Za-z0-9_-]{11})/mi', $head, $m)) {
        return $m[1];
    }
    // Served the page instead: the canonical link is only a watch URL while live.
    if (preg_match('/<link rel="canonical" href="[^"]*[?&]v=([A-Za-z0-9_-]{11})"/', $body, $m)) {
        return $m[1];
    }
    // Belt & braces: an explicit live marker together with the stream id.
    if (strpos($body, '"isLive":true') !== false
        && preg_match('/"videoId":"([A-Za-z0-9_-]{11})"/', $body, $m)) {
        return $m[1];
    }
    return null;
}

/** GET one channel's /live page and return its live video id (blocking). */
function fetch_live_id_by_body(string $channelId): ?string
{
    $ch = curl_init("https://www.youtube.com/channel/$channelId/live");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER => true,
        CURLOPT_ENCODING => '', // accept gzip/deflate — ~10x smaller on the wire
        CURLOPT_USERAGENT => LIVE_USER_AGENT,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);
    $raw = curl_exec($ch);
    curl_close($ch);
    return is_string($raw) ? parse_live_response($raw) : null;
}

/**
 * Resolve the currently-live video id for ONE channel (blocking).
 * Only used as a last resort when curl_multi is unavailable.
 */
function resolve_live_id(string $channelId): ?string
{
    return extension_loaded('curl') ? fetch_live_id_by_body($channelId) : fetch_live_id_by_streams($channelId);
}

/** Pure-PHP fallback for hosts without curl. */
function fetch_live_id_by_streams(string $channelId): ?string
{
    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: " . LIVE_USER_AGENT . "\r\nAccept-Encoding: gzip\r\n",
            'timeout' => 8,
            'ignore_errors' => true,
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ],
    ]);
    $raw = @file_get_contents("https://www.youtube.com/channel/$channelId/live", false, $ctx);
    return $raw === false ? null : parse_live_response($raw);
}

/**
 * Refresh every stale/missing entry among $channelIds — IN PARALLEL.
 *
 * Returns [channelId => videoId|null] for the channels that were fresh or were
 * successfully re-checked. Channels we could not check (network cut short) are
 * omitted entirely so the caller keeps serving their previous cached value.
 *
 * @param string[] $channelIds
 * @param int      $ttlMinutes   entries younger than this are not re-fetched
 * @param float    $budgetSeconds hard wall-clock cap for the whole batch
 * @return array<string, string|null>
 */
function refresh_live_channels(
    array $channelIds,
    int $ttlMinutes = LIVE_CACHE_TTL_MINUTES,
    float $budgetSeconds = 6.0
): array {
    $out = [];
    $pending = [];
    foreach ($channelIds as $id) {
        if (!is_string($id) || !preg_match('/^UC[A-Za-z0-9_-]{22}$/', $id)) {
            continue;
        }
        $entry = read_live_cache($id);
        if (live_cache_fresh($entry, $ttlMinutes)) {
            $out[$id] = $entry['id']; // fresh — nothing to do
            continue;
        }
        $pending[] = $id;
    }
    if (!$pending) {
        return $out;
    }

    // Rate-limit the whole batch: at most one network sweep per
    // LIVE_REFRESH_LOCK_SECONDS, whoever asks first. Everyone else inside the
    // window is served the existing cache (stale-while-revalidate), which keeps
    // a traffic burst or a scraper from turning api/?action=live into a
    // YouTube-hammering amplifier.
    $lock = live_cache_dir() . '/.refresh-lock';
    if (is_file($lock) && (time() - (int) @filemtime($lock)) < LIVE_REFRESH_LOCK_SECONDS) {
        foreach ($pending as $id) {
            $entry = read_live_cache($id);
            if ($entry !== null) {
                $out[$id] = $entry['id'];
            }
        }
        return $out;
    }
    if (!is_dir(live_cache_dir())) {
        @mkdir(live_cache_dir(), 0775, true);
    }
    @file_put_contents($lock, (string) time(), LOCK_EX);

    // No curl_multi: fall back to serial resolution (slow, but correct).
    if (!function_exists('curl_multi_init')) {
        foreach ($pending as $id) {
            $val = resolve_live_id($id);
            write_live_cache($id, $val);
            $out[$id] = $val;
        }
        return $out;
    }

    $mh = curl_multi_init();
    $handles = [];
    foreach ($pending as $id) {
        $ch = curl_init("https://www.youtube.com/channel/$id/live");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HEADER => true,
            CURLOPT_ENCODING => '',       // gzip — the pages are ~1.4 MB decoded
            CURLOPT_USERAGENT => LIVE_USER_AGENT,
            CURLOPT_TIMEOUT => 6,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$id] = $ch;
    }

    $start = microtime(true);
    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running && curl_multi_select($mh, 0.25) === -1) {
            usleep(50000); // no sockets ready yet — avoid a busy loop
        }
    } while ($running && $status === CURLM_OK && (microtime(true) - $start) < $budgetSeconds);

    $results = [];
    foreach ($handles as $id => $ch) {
        $raw = curl_multi_getcontent($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $results[$id] = [$code, is_string($raw) ? $raw : ''];
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }
    curl_multi_close($mh);

    foreach ($results as $id => [$code, $raw]) {
        if ($code === 0) {
            // Timed out / connection cut: we learned nothing. Keep the old cache
            // value instead of poisoning it with a false "not live".
            $entry = read_live_cache($id);
            if ($entry !== null) {
                $out[$id] = $entry['id'];
            }
            continue;
        }
        $val = parse_live_response($raw);
        write_live_cache($id, $val);
        $out[$id] = $val;
    }

    return $out;
}
