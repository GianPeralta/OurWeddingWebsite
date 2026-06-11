<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Home';
$page_description = 'Join us as we celebrate the wedding of ' . COUPLE_NAME_1 . ' and ' . COUPLE_NAME_2 . ' on ' . WEDDING_DATE_DISPLAY;

// Get guest info if authenticated
$guest = getGuestInfo();
$countdown = getWeddingCountdown();

// Include header
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <!-- Animated Particles Background -->
        <div class="floating-hearts" id="floatingHearts"></div>
        
        <!-- Elegant Cursor Trail -->
        <canvas id="cursorCanvas" class="cursor-canvas"></canvas>
        
        <div class="hero-content">
            <div class="hero-text fade-in">
                <!-- monogram removed -->
                
                <h1 class="great-vibes-regular typewriter-text" id="coupleNames" style="color: white; text-align: center;" data-text="<?php echo COUPLE_NAME_1 . "\n&\n" . COUPLE_NAME_2; ?>"></h1>
                
                <div class="hero-quote-container">
                    
                    <blockquote class="hero-quote">
                        
                        <span class="quote-text">"We love because he first loved us."</span>
                        <cite class="quote-verse">— 1 John 4:19</cite>
                    </blockquote>
                  
                </div>
                
                
                <?php 
                if ($guest) {
                    echo '<span class="welcome-guest">Welcome ' . e(getGuestFirstName()) . '! Your presence would mean so much as we begin this new chapter together.</span>';
                }
                ?>
                <div class="hero-date great-vibes-regular" style="display: block; margin-left: auto; margin-right: auto; width: fit-content; margin-top: 1.5rem;"><?php echo WEDDING_DATE_DISPLAY; ?></div>
                
                <div class="hero-actions">
                    <a href="rsvp.php" class="btn-primary">Confirm Attendance</a>
                </div>
                
            </div>
        </div>
        <div class="hero-bg"></div>
        <div class="scroll-indicator">
            <div class="scroll-arrow"></div>
        </div>
    </section>

    <!-- Countdown Section -->
    <?php if (!$countdown['passed']): ?>
    <section class="countdown-section">
        <div class="container">
            <div class="countdown-header">
                <h2 class="countdown-title">Counting Down to Our Special Day</h2>
                <div class="section-divider"></div>
            </div>
            <div class="countdown-container">
                <div class="countdown" id="countdown">
                    <div class="countdown-item">
                        <span class="countdown-number" id="days">0</span>
                        <span class="countdown-label">Days</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="hours">0</span>
                        <span class="countdown-label">Hours</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="minutes">0</span>
                        <span class="countdown-label">Minutes</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-number" id="seconds">0</span>
                        <span class="countdown-label">Seconds</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Pass wedding date from PHP to JavaScript -->
    <script>
        window.WEDDING_DATE = '<?php echo WEDDING_DATE; ?>';
        window.WEDDING_TIME = '<?php echo WEDDING_TIME; ?>';
    </script>
    <?php else: ?>
    <section class="countdown-section">
        <div class="container">
            <div class="wedding-passed">
                <p class="celebration-message">Thank you for celebrating with us!</p>
            </div>
        </div>
    </section>
    <?php endif; ?>

     <!-- Special Message Section -->
    <section class="special-message-section reveal-on-scroll">
        <div class="container">
            <div class="message-content">
                <h2>Your Presence is Our Present</h2>
                <p>Your love and support mean the world to us. We're honored to have you share in this special moment as we begin our new journey together.</p>
                <div class="message-divider"></div>
                <p class="message-date">Gian Troi & Arnemie</p>
            </div>
        </div>
    </section>

    <!-- Explore Navigation Section -->
    <section class="explore-section">
        <div class="container">
            <div class="section-header reveal-scale">
                <h2 class="section-title">Explore Our Wedding</h2>
                <div class="section-divider"></div>
            </div>
            <div class="explore-grid">
                <a href="story.php" class="explore-card explore-card-story fade-in-up reveal-slide-left">
                    <h3>Our Story</h3>
                    <span class="explore-arrow">→</span>
                </a>
                
                <a href="details.php" class="explore-card explore-card-details fade-in-up reveal-slide-right">
                    <h3>Wedding Details</h3>
                    <span class="explore-arrow">→</span>
                </a>
                
                <a href="entourage.php" class="explore-card explore-card-entourage fade-in-up reveal-slide-left">
                    <h3>Our Entourage</h3>
                    <span class="explore-arrow">→</span>
                </a>
                
                <a href="gallery.php" class="explore-card explore-card-gallery fade-in-up reveal-slide-right">
                    <h3>Photo Gallery</h3>
                    <span class="explore-arrow">→</span>
                </a>
                
                <a href="gifts.php" class="explore-card explore-card-gifts fade-in-up reveal-slide-left">
                    <h3>Wedding Gifts</h3>
                    <span class="explore-arrow">→</span>
                </a>
                
                <a href="rsvp.php" class="explore-card explore-card-rsvp fade-in-up reveal-scale">
                    <h3>Confirm Attendance</h3>
                    <span class="explore-arrow">→</span>
                </a>
            </div>
        </div>
    </section>

    <script>
    // Countdown Timer with PHP initialization
    <?php if (!$countdown['passed']): ?>
    const weddingDate = new Date('<?php echo WEDDING_DATE . 'T' . WEDDING_TIME; ?>').getTime();
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = weddingDate - now;
        
        if (distance < 0) {
            document.getElementById('countdown').innerHTML = '<div class="celebration-message">The day is here!</div>';
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('days').innerText = days;
        document.getElementById('hours').innerText = hours;
        document.getElementById('minutes').innerText = minutes;
        document.getElementById('seconds').innerText = seconds;
    }
    
    // Update every second
    setInterval(updateCountdown, 1000);
    updateCountdown();
    <?php endif; ?>
    </script>

<?php include 'includes/footer.php'; ?>
