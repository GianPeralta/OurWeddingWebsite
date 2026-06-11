<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Home Celebration';
$page_description = 'Join us for a celebration at our home in Baguio';

// Include header
include 'includes/header.php';
?>

    <!-- Celebration Hero Section -->
    <section class="page-hero celebration-hero">
        <div class="hero-content">
            <div class="hero-text fade-in">
                <h1 class="hero-title">Home Celebration</h1>
                <p class="hero-subtitle">Celebrate with us at our home</p>
                <div class="hero-divider"></div>
            </div>
        </div>
        <div class="hero-bg-overlay"></div>
    </section>

    <!-- Welcome Message Section -->
    <section class="celebration-welcome-section">
        <div class="container">
            <div class="celebration-welcome">
                <div class="welcome-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <h2 class="welcome-title">You're Invited to Our Home</h2>
                <p class="welcome-message">
                    After the wedding ceremony and reception, we warmly invite you to continue the celebration at our home. 
                    This is a wonderful opportunity for those who couldn't attend the main wedding to join us in celebrating 
                    this special milestone in our lives.
                </p>
                <p class="welcome-message">
                    We'll have refreshments, good company, and plenty of joy to share. Come as you are, and let's make more 
                    beautiful memories together!
                </p>
            </div>
        </div>
    </section>

    <!-- Event Details Section -->
    <section class="celebration-details-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Event Details</h2>
                <div class="section-divider"></div>
            </div>
            <div class="celebration-info-grid">
                <div class="celebration-info-card fade-in-up">
                    <div class="info-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <h3>When</h3>
                    <p class="info-primary">January 25, 2026</p>
                    <p class="info-secondary">Day after the wedding</p>
                    <p class="info-secondary">Starting from 2:00 PM onwards</p>
                </div>
                
                <div class="celebration-info-card fade-in-up">
                    <div class="info-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3>Where</h3>
                    <p class="info-primary">Our Home in Baguio</p>
                    <p class="info-secondary">Greenwater Village</p>
                    <p class="info-secondary">Baguio, Benguet</p>
                </div>
                
                <div class="celebration-info-card fade-in-up">
                    <div class="info-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3>Who</h3>
                    <p class="info-primary">Open to All Guests</p>
                    <p class="info-secondary">Especially for those who couldn't attend the main wedding</p>
                    <p class="info-secondary">Come celebrate with us!</p>
                </div>
                
                <div class="celebration-info-card fade-in-up">
                    <div class="info-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <h3>Dress Code</h3>
                    <p class="info-primary">Casual & Comfortable</p>
                    <p class="info-secondary">Come as you are</p>
                    <p class="info-secondary">No formal attire required</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="celebration-location-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Location & Directions</h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="location-content">
                <div class="location-map-container fade-in-up">
                    <div class="location-map">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3827.4605882838!2d120.60465731050477!3d16.399779030389834!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTbCsDIzJzU5LjIiTiAxMjDCsDM2JzI0LjgiRQ!5e0!3m2!1sen!2sph!4v1704326400000!5m2!1sen!2sph"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                
                <div class="location-details fade-in-up">
                    <div class="location-address-card">
                        <h3>Address</h3>
                        <p class="address-line">Greenwater Village</p>
                        <p class="address-line">Baguio, Benguet</p>
                        
                        <div class="location-actions">
                            <a href="https://maps.app.goo.gl/Uuz5XbkYiEKKyL9EA" target="_blank" rel="noopener noreferrer" class="location-btn primary">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                <span>Open in Google Maps</span>
                            </a>
                            <a href="https://www.waze.com/ul?ll=16.399779,120.606883&navigate=yes" target="_blank" rel="noopener noreferrer" class="location-btn secondary">
                                <span>Navigate with Waze</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="location-tips">
                        <h4>Getting There</h4>
                        <ul class="tips-list">
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span>Approximately 5-10 minutes from Crown Legacy Hotel</span>
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span>Parking available in the residential area</span>
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span>Taxis and ride-sharing services available</span>
                            </li>
                            <li>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span>Feel free to contact us for specific directions</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What to Expect Section -->
    <section class="celebration-expect-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What to Expect</h2>
                <div class="section-divider"></div>
            </div>
            <div class="expect-grid">
                <div class="expect-card fade-in-up">
                    <div class="expect-icon">🍽️</div>
                    <h3>Light Refreshments</h3>
                    <p>Enjoy light snacks, desserts, and beverages throughout the evening</p>
                </div>
                <div class="expect-card fade-in-up">
                    <div class="expect-icon">🎵</div>
                    <h3>Music & Atmosphere</h3>
                    <p>Relaxed ambiance with music to enjoy while we celebrate together</p>
                </div>
                <div class="expect-card fade-in-up">
                    <div class="expect-icon">📸</div>
                    <h3>Photo Opportunities</h3>
                    <p>Capture memories in a more intimate and casual setting</p>
                </div>
                <div class="expect-card fade-in-up">
                    <div class="expect-icon">💬</div>
                    <h3>Quality Time</h3>
                    <p>Share stories, laughter, and create lasting memories with us</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="celebration-contact-section">
        <div class="container">
            <div class="contact-card">
                <h2>Questions or Need Directions?</h2>
                <p>Don't hesitate to reach out to us for any clarifications or if you need help finding our home.</p>
                <div class="contact-actions">
                    <a href="mailto:<?php echo e(CONTACT_EMAIL); ?>" class="contact-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <span>Send Us an Email</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
    // Animate cards on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.fade-in-up, .celebration-info-card, .expect-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });
        
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
    </script>

<?php include 'includes/footer.php'; ?>
