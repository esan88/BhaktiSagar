<?php
declare(strict_types=1);

/*
 * Bhakti Sagar - configuration
 * Works out of the box with XAMPP (Apache only - no database).
 * Override with environment variables when needed:
 *   BHAKTI_SITE_URL (public origin for canonical URLs / sitemap)
 *   BHAKTI_CONTACT_EMAIL (contact email shown on Contact page and footer)
 *   BHAKTI_ADSENSE_ID (Google AdSense publisher ID, e.g. ca-pub-XXXXXXXXXXXXXXXX)
 */

return [
    'timezone' => 'Asia/Kolkata',
    // Public origin used for canonical URLs, Open Graph and the sitemap.
    // Leave empty to derive it from the request (works on localhost).
    // Example: 'https://bhaktisagar.example'
    'site_url' => getenv('BHAKTI_SITE_URL') ?: '',
    // Contact email shown on the Contact page and in the footer.
    // Override with BHAKTI_CONTACT_EMAIL env var in production.
    'contact_email' => getenv('BHAKTI_CONTACT_EMAIL') ?: 'contact@bhaktisagar.example',
    // Google AdSense publisher ID (ca-pub-XXXXXXXXXXXXXXXX).
    // Leave empty to disable ads. When set, the AdSense script is loaded
    // and ad slots in the page will fill automatically.
    'adsense_id' => getenv('BHAKTI_ADSENSE_ID') ?: '',
    'app_name' => 'भक्ति सागर',
    'app_name_en' => 'Bhakti Sagar',
];
