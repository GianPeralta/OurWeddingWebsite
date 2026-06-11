<?php
// Helper functions for the wedding website

/**
 * Calculate days until wedding
 */
function getDaysUntilWedding() {
    $wedding_datetime = new DateTime(WEDDING_DATE . ' ' . WEDDING_TIME);
    $now = new DateTime();
    $interval = $now->diff($wedding_datetime);
    
    if ($now > $wedding_datetime) {
        return 0; // Wedding has passed
    }
    
    return $interval->days;
}

/**
 * Get wedding countdown data
 */
function getWeddingCountdown() {
    $wedding_datetime = new DateTime(WEDDING_DATE . ' ' . WEDDING_TIME);
    $now = new DateTime();
    
    if ($now > $wedding_datetime) {
        return [
            'days' => 0,
            'hours' => 0,
            'minutes' => 0,
            'seconds' => 0,
            'passed' => true
        ];
    }
    
    $interval = $now->diff($wedding_datetime);
    
    return [
        'days' => $interval->days,
        'hours' => $interval->h,
        'minutes' => $interval->i,
        'seconds' => $interval->s,
        'passed' => false
    ];
}

/**
 * Check if user is authenticated
 */
function isAuthenticated() {
    if (!ENABLE_GUEST_AUTH) {
        return true;
    }
    return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
}

/**
 * Get authenticated guest info
 */
function getGuestInfo() {
    if (!isAuthenticated()) {
        return null;
    }
    
    return [
        'name' => $_SESSION['guest_name'] ?? 'Guest',
        'seats' => $_SESSION['guest_seats'] ?? 1,
        'type' => $_SESSION['guest_type'] ?? 'guest'
    ];
}

/**
 * Get guest first name
 */
function getGuestFirstName() {
    $guest = getGuestInfo();
    if ($guest) {
        $names = explode(' ', $guest['name']);
        return $names[0];
    }
    return 'Guest';
}

/**
 * Sanitize output for HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate active class for navigation
 */
function activeClass($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current == $page) ? 'active' : '';
}

/**
 * Format date nicely
 */
function formatDate($date) {
    $dt = new DateTime($date);
    return $dt->format('F j, Y');
}

/**
 * Check if wedding has passed
 */
function hasWeddingPassed() {
    $wedding_datetime = new DateTime(WEDDING_DATE . ' ' . WEDDING_TIME);
    $now = new DateTime();
    return $now > $wedding_datetime;
}

/**
 * Get wedding year
 */
function getWeddingYear() {
    $dt = new DateTime(WEDDING_DATE);
    return $dt->format('Y');
}

/**
 * Generate meta tags
 */
function generateMetaTags($title = '', $description = '') {
    $page_title = $title ? $title . ' - ' . SITE_TITLE : SITE_TITLE;
    $page_desc = $description ?: SITE_DESCRIPTION;
    
    echo '<title>' . e($page_title) . '</title>' . "\n";
    echo '<meta name="description" content="' . e($page_desc) . '">' . "\n";
}

/**
 * Redirect to a page
 */
function redirect($page) {
    header("Location: $page");
    exit;
}

/**
 * Require authentication
 */
function requireAuth() {
    if (ENABLE_GUEST_AUTH && !isAuthenticated()) {
        // JavaScript will handle showing the modal
        return false;
    }
    return true;
}

/**
 * Get personalized greeting
 */
function getPersonalizedGreeting() {
    if (isAuthenticated()) {
        $firstName = getGuestFirstName();
        return "Welcome, $firstName!";
    }
    return "Welcome!";
}

/**
 * Get wedding status message
 */
function getWeddingStatus() {
    if (hasWeddingPassed()) {
        return "Thank you for celebrating with us!";
    }
    
    $days = getDaysUntilWedding();
    
    if ($days == 0) {
        return "Today is the day!";
    } elseif ($days == 1) {
        return "Tomorrow is the big day!";
    } elseif ($days <= 7) {
        return "Only $days days to go!";
    } elseif ($days <= 30) {
        return "Less than a month away!";
    } else {
        return "$days days until our wedding!";
    }
}

/**
 * Include a partial template
 */
function includePartial($name) {
    $file = INCLUDES_PATH . '/partials/' . $name . '.php';
    if (file_exists($file)) {
        include $file;
    }
}

/**
 * Get timeline events for story page
 */
function getTimelineEvents() {
    return [
        [
            'date' => FIRST_MEETING_DATE,
            'title' => 'First Meeting',
            'description' => 'We met at a cozy coffee shop on a rainy Tuesday morning in downtown Portland. Arnemie was reading her favorite novel when Gian accidentally spilled his latte on her table. What started as an embarrassing moment turned into a three-hour conversation about books, dreams, and everything in between.',
            'image' => 'first-meeting'
        ],
        [
            'date' => FIRST_DATE,
            'title' => 'First Date',
            'description' => 'After months of texting and phone calls (thanks to the pandemic!), we finally had our first official date at the botanical gardens. We spent hours walking through the rose garden, sharing stories and laughing until our cheeks hurt.',
            'image' => 'first-date'
        ],
        [
            'date' => BECAME_OFFICIAL,
            'title' => 'Making It Official',
            'description' => 'On a snowy December evening, Gian asked Arnemie to be his girlfriend during a winter walk in the park where they had their first date. With twinkling lights all around and snow gently falling, it felt like a scene from a fairy tale.',
            'image' => 'official'
        ],
        [
            'date' => MOVED_IN,
            'title' => 'Moving In Together',
            'description' => 'After a year of dating, we decided to take the next big step and move in together. We found a charming little apartment with a garden view that reminded us of where we had our first date.',
            'image' => 'moving-in'
        ],
        [
            'date' => PROPOSAL_DATE,
            'title' => 'The Proposal',
            'description' => 'Gian had been planning the perfect proposal for months. He chose the beach where we had spent our first vacation together. As the sun was setting, painting the sky in shades of pink and gold, Gian got down on one knee and asked the question that would change our lives forever.',
            'image' => 'proposal'
        ],
        [
            'date' => WEDDING_DATE_DISPLAY,
            'title' => 'Our Wedding Day',
            'description' => 'And now, here we are, ready to say "I do" surrounded by the people we love most in the world. From that first coffee shop encounter to this moment, every step has led us here.',
            'image' => 'wedding-day'
        ]
    ];
}
?>
