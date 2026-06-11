    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <a href="index.php" class="footer-logo-link">
                        <img src="logo2.png" alt="<?php echo SITE_TITLE; ?> logo" class="footer-logo-img" />
                    </a>
                </div>
                <p class="footer-text">Thank you for being part of our special day</p>
                <div class="footer-nav">
                    <a href="index.php">Home</a>
                    <a href="story.php">Our Story</a>
                    <a href="details.php">Details</a>
                    <a href="entourage.php">Entourage</a>
                    <a href="gallery.php">Gallery</a>
                    <a href="gifts.php">Gifts</a>
                    <a href="rsvp.php">Confirm Attendance</a>
                </div>
                <div class="footer-divider"></div>
                <p class="footer-copyright">&copy; <?php echo date('Y'); ?> <?php echo COUPLE_NAME_1 . ' & ' . COUPLE_NAME_2; ?> Wedding. Made with ❤️</p>
            </div>
        </div>
    </footer>

    <!-- Background Music -->
    <audio id="backgroundMusic" loop preload="auto">
        <source src="Christina%20Perri%20-%20A%20Thousand%20Years%20(PianoCello%20Cover).mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- Music Control Button -->
    <div class="music-control" id="musicControl">
        <button class="music-btn" id="musicBtn" aria-label="Toggle music">
            <div class="music-icon">
                <svg class="icon-playing" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <!-- Beamed notes when playing -->
                    <text x="16" y="24" font-size="28" text-anchor="middle" fill="currentColor">♫</text>
                </svg>
                <svg class="icon-muted" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <!-- Beamed notes when muted -->
                    <text x="16" y="24" font-size="28" text-anchor="middle" fill="currentColor" opacity="0.5">♫</text>
                    <!-- Diagonal line for muted state -->
                    <line x1="6" y1="6" x2="26" y2="26" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="music-waves">
                <span class="wave wave-1"></span>
                <span class="wave wave-2"></span>
                <span class="wave wave-3"></span>
            </div>
        </button>
        <div class="music-tooltip">
            <span class="tooltip-text">Click to toggle music</span>
        </div>
    </div>

    <script src="scripts/main.js"></script>
    <?php if (ENABLE_GUEST_AUTH): ?>
    <script src="scripts/guest-auth.js"></script>
    <?php endif; ?>
    <?php if (basename($_SERVER['PHP_SELF']) === 'rsvp.php'): ?>
    <script src="scripts/rsvp-handler.js"></script>
    <?php endif; ?>
</body>
</html>
