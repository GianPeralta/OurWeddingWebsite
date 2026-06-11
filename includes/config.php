<?php
// Configuration file for the wedding website

// Wedding Details
define('COUPLE_NAME_1', 'Gian Troi');
define('COUPLE_NAME_2', 'Arnemie');
define('COUPLE_INITIALS', 'G & A');
define('WEDDING_DATE', '2026-01-24');
define('WEDDING_TIME', '14:00:00');
define('WEDDING_DATE_DISPLAY', 'January 24, 2026');
define('WEDDING_TIME_DISPLAY', '2:00 PM');

// Venue Information
define('VENUE_NAME', 'Crown Legacy Hotel');
define('VENUE_ADDRESS', 'Kisad Road');
define('VENUE_CITY', 'Baguio City, Philippines');
define('VENUE_PHONE', '(074) 424-2433');
define('VENUE_MAP_URL', 'https://maps.google.com/?q=Crown+Legacy+Hotel+Baguio');

// RSVP Deadline
define('RSVP_DEADLINE', 'December 31, 2025');

// Contact Information
define('CONTACT_EMAIL', 'wedding@gianlovesnemie.com');

// Social Media (optional)
define('INSTAGRAM_HANDLE', '@gianarnemiewedding');
define('WEDDING_HASHTAG', '#GianAndArnemie2026');

// Website Settings
define('SITE_TITLE', COUPLE_NAME_1 . ' & ' . COUPLE_NAME_2 . ' - Wedding');
define('SITE_DESCRIPTION', 'Join us as we celebrate our wedding on ' . WEDDING_DATE_DISPLAY);

// Timeline/Story Dates
define('FIRST_MEETING_DATE', 'January 2020');
define('FIRST_DATE', 'June 2020');
define('BECAME_OFFICIAL', 'December 2020');
define('MOVED_IN', 'August 2021');
define('PROPOSAL_DATE', 'May 2024');

// Event Times
define('CEREMONY_TIME', '2:00 PM - 3:00 PM');
define('RECEPTION_TIME', '3:00 PM - 9:00 PM');
define('DINNER_TIME', '7:00 PM');

// Dress Code
define('DRESS_CODE', 'Formal or Semi-Formal');
define('DRESS_CODE_DESCRIPTION', 'Formal or semi-formal attire. Theme: Classy Elegant. Motif: Dark Olive Green and Ivory White.');

// Theme Colors (for dynamic styling if needed)
define('PRIMARY_COLOR', '#3F3B16');
define('SECONDARY_COLOR', '#786D40');
define('ACCENT_COLOR', '#FFF5F3');

// Feature Flags
define('ENABLE_GUEST_AUTH', true);
define('ENABLE_RSVP', true);
define('ENABLE_GALLERY', true);

// Path Configuration
define('BASE_PATH', dirname(__FILE__) . '/..');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include Database Configuration
require_once __DIR__ . '/db_config.php';
?>
