<?php
declare(strict_types=1);

/*
 * Bhakti Sagar - configuration
 * Works out of the box with XAMPP (Apache only - no database).
 * Override with environment variables when needed:
 *   BHAKTI_SITE_URL (public origin for canonical URLs / sitemap)
 */

return [
    'timezone' => 'Asia/Kolkata',
    // Public origin used for canonical URLs, Open Graph and the sitemap.
    // Leave empty to derive it from the request (works on localhost).
    // Example: 'https://bhaktisagar.example'
    'site_url' => getenv('BHAKTI_SITE_URL') ?: '',
    'app_name' => 'भक्ति सागर',
    'app_name_en' => 'Bhakti Sagar',
];
