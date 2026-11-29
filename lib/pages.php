<?php
declare(strict_types=1);

/*
 * Static content pages: About / Contact / Privacy / Terms.
 *
 * Google AdSense requires a working contact method and real policy pages
 * (a privacy policy above all) before an application is approved, and readers
 * expect them too. Content lives in data/pages/<id>.php as a plain
 * lang => ['title','intro','sections'] map and is rendered server-side by
 * index.php, so it is present in the raw HTML for readers, crawlers and the
 * AdSense policy reviewer alike — no JS needed to read it.
 *
 * Section shape: ['h2' => string, 'p' => string[], 'li' => string[]] (all keys
 * optional). A bare string in 'sections' renders as a paragraph.
 *
 * Language fallback: requested → English → Hindi → first present, so a
 * partially translated page can never render blank. {email} and {year} are
 * substituted from config at read time.
 */

function bs_page_ids(): array
{
    return ['about', 'contact', 'privacy', 'terms', 'cookie-policy', 'copyright', 'shloka-guide', 'shiva-linga-guide'];
}

function bs_is_page_id(string $id): bool
{
    return in_array($id, bs_page_ids(), true);
}

/** Raw content file for a page id, or null when it does not exist. */
function bs_page_data(string $id): ?array
{
    if (!bs_is_page_id($id)) {
        return null;
    }
    $path = dirname(__DIR__) . '/data/pages/' . $id . '.php';
    if (!is_file($path)) {
        return null;
    }
    $data = require $path;
    return is_array($data) ? $data : null;
}

/**
 * Page content in a language, with fallback and placeholder substitution.
 * Returns null when the page id is unknown or its file is missing.
 */
function bs_page(string $id, string $lang): ?array
{
    $data = bs_page_data($id);
    if ($data === null) {
        return null;
    }

    $page = $data[$lang]
        ?? $data[BS_DEFAULT_LANG]
        ?? $data['en']
        ?? ($data === [] ? null : (array) reset($data));
    if (!is_array($page)) {
        return null;
    }

    $config = bs_config();
    $replace = [
        '{email}' => (string) ($config['contact_email'] ?? 'contact@example.com'),
        '{year}'  => date('Y'),
        '{site}'  => (string) ($config['app_name'] ?? 'Bhakti Sagar'),
    ];
    // {email_link} is deliberately NOT substituted here: it stays a literal
    // token so the renderer in index.php can escape the text first and only
    // then drop in a safe <a href="mailto:…"> for it.

    /** @var array{title:string,intro:string,sections:array} $page */
    $page = bs_page_substitute($page, $replace);
    $page['title']    = (string) ($page['title'] ?? $id);
    $page['intro']    = (string) ($page['intro'] ?? '');
    $page['sections'] = is_array($page['sections'] ?? null) ? $page['sections'] : [];
    return $page;
}

/**
 * Recursively substitute placeholders in strings within an array.
 */
function bs_page_substitute(mixed $value, array $replace): mixed
{
    if (is_string($value)) {
        return strtr($value, $replace);
    }
    if (is_array($value)) {
        return array_map(static fn ($v) => bs_page_substitute($v, $replace), $value);
    }
    return $value;
}
