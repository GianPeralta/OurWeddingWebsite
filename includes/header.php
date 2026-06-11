<?php
// Header component - reusable across all pages

// Get current page for active nav
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_TITLE : SITE_TITLE; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : SITE_DESCRIPTION; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="circular-logo.png">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="styles/main.css" as="style">
    <link rel="preload" href="styles/animations.css" as="style">
    
    <!-- Preload local fonts for better performance -->
    <link rel="preload" href="fonts/GreatVibes-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="fonts/Montserrat-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="fonts/CormorantGaramond-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="fonts/Lora-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="fonts/PlayfairDisplay-Regular.ttf" as="font" type="font/ttf" crossorigin>

    <!-- Load stylesheets -->
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/animations.css">
    <?php if (ENABLE_GUEST_AUTH): ?>
    <link rel="stylesheet" href="styles/guest-auth.css">
    <?php endif; ?>
</head>
<body>
    <!-- Elegant Cursor Trail (site-wide) -->
    <canvas id="cursorCanvas" class="cursor-canvas"></canvas>

    <!-- Splash screen -->
    <div id="splash" class="splash" aria-hidden="false" role="dialog" aria-label="Loading">
        <div class="splash-inner">
            <img src="logo.png" alt="<?php echo SITE_TITLE; ?> logo" class="splash-logo">
        </div>
    </div>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php" class="couple-initials">
                    <img src="logo.png" alt="<?php echo SITE_TITLE; ?> logo" class="nav-logo-img" />
                </a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="story.php" class="nav-link <?php echo ($current_page == 'story.php') ? 'active' : ''; ?>">Our Story</a></li>
                <li><a href="details.php" class="nav-link <?php echo ($current_page == 'details.php') ? 'active' : ''; ?>">Wedding Details</a></li>
                <li><a href="entourage.php" class="nav-link <?php echo ($current_page == 'entourage.php') ? 'active' : ''; ?>">Entourage</a></li>
                <li><a href="gallery.php" class="nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a></li>
                <li><a href="gifts.php" class="nav-link <?php echo ($current_page == 'gifts.php') ? 'active' : ''; ?>">Gifts</a></li>
                <li><a href="rsvp.php" class="nav-link <?php echo ($current_page == 'rsvp.php') ? 'active' : ''; ?>">Confirm Attendance</a></li>
            </ul>
            
            <?php if (ENABLE_GUEST_AUTH && isAuthenticated()): ?>
                <?php $guest = getGuestInfo(); ?>
                <div class="guest-profile" id="guestProfile">
                    <button class="guest-profile-btn" id="guestProfileBtn">
                        <span class="guest-name"><?php echo e(getGuestFirstName()); ?></span>
                        <svg class="dropdown-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none">
                            <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="guest-dropdown" id="guestDropdown">
                        <div class="guest-dropdown-header">
                            <div class="guest-dropdown-name"><?php echo e($guest['name']); ?></div>
                            <div class="guest-dropdown-seats">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z" fill="currentColor"/>
                                    <path d="M8 9C5.33 9 3 10.34 3 12V14H13V12C13 10.34 10.67 9 8 9Z" fill="currentColor"/>
                                </svg>
                                <span><?php echo $guest['seats']; ?> <?php echo ($guest['seats'] == 1) ? 'Seat' : 'Seats'; ?> Reserved</span>
                            </div>
                        </div>
                        <div class="guest-dropdown-divider"></div>
                        <a href="rsvp.php" class="guest-dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M14 2H2C1.44772 2 1 2.44772 1 3V13C1 13.5523 1.44772 14 2 14H14C14.5523 14 15 13.5523 15 13V3C15 2.44772 14.5523 2 14 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1 6H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Confirm Attendance</span>
                        </a>
                        <button class="guest-dropdown-item logout-btn" id="logoutBtn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M6 14H3C2.44772 14 2 13.5523 2 13V3C2 2.44772 2.44772 2 3 2H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11 11L14 8L11 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 8H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
