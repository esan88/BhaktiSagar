<?php
declare(strict_types=1);

/*
 * Extra official live streams shown in the "Live darshan" section alongside
 * the twelve Jyotirlingas (data/jyotirlingas.php).
 *
 * Same entry shape as the Jyotirlinga file:
 *   slug        stable id (used for the session player slug)
 *   name_*      card title (hi / en)
 *   place_*     card subtitle (hi / en)
 *   channel_id  official YouTube channel id (UC…) — the API resolves the
 *               currently-live video through the two-phase cache in
 *               data/live-cache/, exactly like the Jyotirlingas
 *   channel     display name of the channel
 *   verified_on date the link was last verified
 *
 * A stream that is not live right now gets youtube_id = null and is hidden
 * until it goes live.
 */

return [
    [
        'slug'        => 'rishikesh-ganga-aarti',
        'name_hi'     => 'लाइव गंगा आरती – ऋषिकेश',
        'name_en'     => 'Live Ganga Aarti – Rishikesh',
        'place_hi'    => 'परमार्थ निकेतन, ऋषिकेश',
        'place_en'    => 'Parmarth Niketan, Rishikesh',
        'channel_id'  => 'UCrYlCLzCPGgUMI-JVJ7UZ6A', // Parmarth Niketan (official)
        'channel'     => 'Parmarth Niketan',
        'verified_on' => '2026-11-29',
    ],
];
