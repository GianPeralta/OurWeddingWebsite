<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Wedding Details';
$page_description = 'All the information you need about our wedding ceremony and reception';

// Get guest info for conditional rendering
$guest = getGuestInfo();
$guestType = $guest['type'] ?? null;

// Include header
include 'includes/header.php';
?>

    <!-- Details Hero Section -->
    <section class="page-hero details-hero">
        <div class="hero-content">
            <div class="hero-text fade-in">
                <h1 class="hero-title">Wedding Details</h1>
                <p class="hero-subtitle">Everything you need to know about our special day</p>
                <div class="hero-divider"></div>
            </div>
        </div>
        <div class="hero-bg-overlay"></div>
    </section>

    <!-- Wedding Details Section -->
    <section class="details-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Ceremony & Reception</h2>
                <div class="section-divider"></div>
            </div>
            <div class="details-grid">
                <div class="ceremony-reception-wrapper">
                    <div class="detail-card fade-in-up">
                        <h3>Ceremony</h3>
                        <p><strong>Time:</strong> <?php echo e(CEREMONY_TIME); ?></p>
                        <p><strong>Date:</strong> <?php echo e(WEDDING_DATE_DISPLAY); ?></p>
                        <p><strong>Duration:</strong> 1 hour</p>
                    </div>
                    <div class="detail-card fade-in-up">
                        <h3>Reception</h3>
                        <p><strong>Time:</strong> <?php echo e(RECEPTION_TIME); ?></p>
                        <p><strong>Dinner:</strong> <?php echo e(DINNER_TIME); ?></p>
                    </div>
                </div>
                <div class="detail-card detail-card-venue fade-in-up">
                    <div class="detail-card-intro">
                        <div class="detail-card-meta">
                            <h3>Venue</h3>
                            <p class="venue-name"><strong><?php echo e(VENUE_NAME); ?></strong></p>
                            <p><?php echo e(VENUE_ADDRESS); ?><br><?php echo e(VENUE_CITY); ?></p>
                        </div>
                    </div>
                    <div class="venue-card-content">
                        <div class="venue-map">
                            <iframe 
                                class="venue-map-frame"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3827.404322115624!2d120.59256991050479!3d16.404279430316272!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a16af1a2e4f9%3A0xa68584d6ad3762ca!2sCrown%20Legacy%20Hotel!5e0!3m2!1sen!2sph!4v1759738170631!5m2!1sen!2sph"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="venue-info-grid">
                            <div class="venue-info-card">
                                <h4>Contact</h4>
                                <p><strong>Phone:</strong> (074) 424-2433</p>
                                <p>Available 24/7 for inquiries</p>
                            </div>
                            <div class="venue-info-card">
                                <h4>Parking</h4>
                                <p>Complimentary venue parking</p>
                                <p>Valet service provided for guests</p>
                            </div>
                            <div class="venue-info-card">
                                <h4>Travel Time</h4>
                                <p><strong>From Abra:</strong> 4-5 hours</p>
                                <p>Via La Union - Naguilian Road</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="detail-card detail-card-wide fade-in-up">
                    <h3>Dress Code</h3>
                    
                    <div class="color-palette-section">
                        <div class="palette-header">
                            <p class="palette-label"><strong>We'd love for our guests to join us in celebrating by wearing sophisticated tones that complement our wedding's elegant theme. Feel free to dress in shades of</strong></p>
                        </div>
                        
                        <div class="dresscode-combined-groups">
                            <?php if (!$guestType || $guestType === 'principal' || $guestType === 'sponsor'): ?>
                            <!-- Principal Sponsors Section -->
                            <div class="dresscode-group-section">
                                <div class="dresscode-group-header">
                                    <h4 class="group-title">Principal Sponsors</h4>
                                    <p class="group-description">Cream / Mocha</p>
                                </div>
                                <div class="dresscode-group-content">
                                    <div class="color-palette-column">
                                        <div class="color-swatches-inline">
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #FFFDD0;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #EEDEC5;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #693017;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #967969;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="attire-samples-column">
                                        <div class="dresscode-samples-mini dresscode-samples-expanded">
                                            <div class="dresscode-sample-card woman">
                                                <img src="imgs/formal_ladies.png" alt="Formal Attire for Ladies" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Ladies - Formal</strong>
                                                    <span class="dresscode-sample-note">Long gowns, elegant dresses</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card man">
                                                <img src="imgs/formal_men.png" alt="Formal Attire for Gentlemen" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Gentlemen - Formal</strong>
                                                    <span class="dresscode-sample-note">Dress Pants, Barong</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card woman">
                                                <img src="imgs/formal_ladies2.png" alt="Formal Attire for Ladies - Cream" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Ladies - Formal</strong>
                                                    <span class="dresscode-sample-note">Long gowns, elegant dresses</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card man">
                                                <img src="imgs/formal_men2.png" alt="Formal Attire for Gentlemen - Mocha" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Gentlemen - Formal</strong>
                                                    <span class="dresscode-sample-note">Dress Pants, Barong</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!$guestType || $guestType === 'guest'): ?>
                            <!-- Honored Guests Section -->
                            <div class="dresscode-group-section">
                                <div class="dresscode-group-header">
                                    <h4 class="group-title">Honored Guests</h4>
                                </div>
                                <div class="dresscode-group-content">
                                    <div class="color-palette-column">
                                        <div class="color-swatches-inline">
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #36454F;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                                <span class="color-name">Charcoal Gray</span>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #C49A9B;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                                <span class="color-name">Blush Rose</span>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #A6968B;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                                <span class="color-name">Taupe</span>
                                            </div>
                                            <div class="color-swatch-item">
                                                <div class="color-swatch" style="background-color: #899499;">
                                                    <span class="swatch-checkmark">✓</span>
                                                </div>
                                                <span class="color-name">Pewter</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="attire-samples-column">
                                        <div class="dresscode-samples-mini dresscode-samples-expanded">
                                            <div class="dresscode-sample-card woman">
                                                <img src="imgs/semi_formal_ladies.png" alt="Semi-Formal Attire for Ladies" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Ladies - Semi-Formal</strong>
                                                    <span class="dresscode-sample-note">Dresses</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card man">
                                                <img src="imgs/semi_formal_men.png" alt="Semi-Formal Attire for Gentlemen" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Gentlemen - Semi-Formal</strong>
                                                    <span class="dresscode-sample-note">Dress pants, Polo Shirt</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card woman">
                                                <img src="imgs/semi_formal_ladies2.png" alt="Semi-Formal Attire for Ladies - Blush" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Ladies - Semi-Formal</strong>
                                                    <span class="dresscode-sample-note">Dresses</span>
                                                </div>
                                            </div>
                                            <div class="dresscode-sample-card man">
                                                <img src="imgs/semi_formal_men2.png" alt="Semi-Formal Attire for Gentlemen - Charcoal" class="dresscode-sample-img no-bg" loading="lazy">
                                                <div class="dresscode-sample-label">
                                                    <strong>Gentlemen - Semi-Formal</strong>
                                                    <span class="dresscode-sample-note">Dress pants, Polo Shirt</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($guestType === 'honor_guest' || $guestType === 'secondary' || $guestType === 'honor_party'): ?>
                            <!-- Entourage/Honor Party - Attire Provided -->
                            <div class="dresscode-group-section dresscode-provided-section">
                                <div class="dresscode-group-header">
                                    <h4 class="group-title">Your Attire</h4>
                                </div>
                                <div class="dresscode-provided-content">
                                    <div class="dresscode-provided-icon">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20.38 3.46L16 2a4 4 0 01-8 0L3.62 3.46a2 2 0 00-1.34 2.23l.58 3.47a1 1 0 00.99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 002-2V10h2.15a1 1 0 00.99-.84l.58-3.47a2 2 0 00-1.34-2.23z"/>
                                        </svg>
                                    </div>
                                    <p class="dresscode-provided-text">
                                        <strong>We will be providing your attire for the wedding.</strong>
                                    </p>
                                    <p class="dresscode-provided-note">
                                        Please contact the bride and groom to make sure we have your measurements.
                                    </p>
                                    <a href="mailto:<?php echo e(CONTACT_EMAIL); ?>" class="dresscode-contact-btn">
                                        <span>Contact Us</span>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section class="schedule-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Wedding Day Schedule</h2>
                <div class="section-divider"></div>
            </div>
            <div class="schedule-timeline">
                <?php
                $schedule = [
                    ['time' => '2:00 PM', 'event' => 'Wedding Ceremony', 'description' => ''],
                    ['time' => '3:30 PM', 'event' => 'Wedding Recessional', 'description' => ''],
                    ['time' => '4:00 PM', 'event' => 'Cocktail Hour', 'description' => ''],
                    ['time' => '5:30 PM', 'event' => 'Start of the Program', 'description' => ''],
                    ['time' => '5:45 PM', 'event' => 'First Dance, Cake Cutting', 'description' => ''],
                    ['time' => '6:15 PM', 'event' => 'Buffet Dinner', 'description' => ''],
                    ['time' => '7:00 PM', 'event' => 'Special Moments', 'description' => ''],
                    ['time' => '7:20 PM', 'event' => 'Same Day Edit', 'description' => ''],
                    ['time' => '7:30 PM', 'event' => 'Thank You Message', 'description' => 'From the Couple']
                ];
                
                foreach ($schedule as $item):
                ?>
                <div class="schedule-item">
                    <div class="schedule-time"><?php echo e($item['time']); ?></div>
                    <div class="schedule-content">
                        <h4><?php echo e($item['event']); ?></h4>
                        <?php if (!empty($item['description'])): ?>
                            <?php 
                            $descriptions = array_map('trim', explode(',', $item['description']));
                            if (count($descriptions) > 1):
                            ?>
                            <ul class="schedule-details">
                                <?php foreach ($descriptions as $desc): ?>
                                    <li><?php echo e($desc); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php else: ?>
                                <p><?php echo e($item['description']); ?></p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Accommodations Section -->
    <section class="accommodations-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Accommodations</h2>
                <div class="section-divider"></div>
                <p class="section-subtitle">Carefully selected hotels near the venue in Baguio City</p>
            </div>
            <div class="hotels-grid">
                <?php
                $hotels = [
                    [
                        'name' => 'Crown Legacy Hotel',
                        'distance' => 'Wedding Venue',
                        'rate' => 'Contact for rates',
                        'phone' => '(074) 424-2433',
                        'address' => 'Corner Montinola Street, Kisad Rd, Baguio City',
                        'website' => '#',
                        'isVenue' => true,
                        'image' => 'imgs/hotels/crown-legacy.jpg',
                        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3827.404322115624!2d120.59256991050479!3d16.404279430316272!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a16af1a2e4f9%3A0xa68584d6ad3762ca!2sCrown%20Legacy%20Hotel!5e0!3m2!1sen!2sph!4v1759738170631!5m2!1sen!2sph'
                    ],
                    [
                        'name' => 'Starwood Hotel',
                        'distance' => '0.5 km from venue',
                        'rate' => 'Starts at ~₱1,800',
                        'phone' => '(074) 442-6401',
                        'address' => 'Kisad Road corner along BGH Rotunda, Ben Palispis Hwy, Baguio City',
                        'website' => '#',
                        'image' => 'imgs/hotels/starwood.jpg',
                        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3827.4341107861032!2d120.59291681050479!3d16.40276463035773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a169382a61bd%3A0xb6732b82fdaa5796!2sStarwood%20Hotel!5e0!3m2!1sen!2sph!4v1760161687052!5m2!1sen!2sph'
                    ],
                    [
                        'name' => 'Hotel Henrico Kisad',
                        'distance' => '0.6 km from venue',
                        'rate' => 'Starts at ~₱1,700',
                        'phone' => '(074) 424-3400',
                        'address' => '35B Montinola Subdivision, Kisad Road Baguio City',
                        'website' => '#',
                        'image' => 'imgs/hotels/henrico-kisad.jpg',
                        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1704.9187833106027!2d120.5945591719783!3d16.403830328880144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a16adc262365%3A0xc4dcfc6fd4e7d7e8!2sHotel%20Henrico%20Kisad!5e0!3m2!1sen!2sph!4v1760161723713!5m2!1sen!2sph'
                    ],
                    [
                        'name' => '456 Hotel',
                        'distance' => '0.8 km from venue',
                        'rate' => 'Starts at ~₱2,000',
                        'phone' => '(074) 619-1273',
                        'address' => '59 Legarda Rd, Baguio City',
                        'website' => '#',
                        'image' => 'imgs/hotels/456-hotel.jpg',
                        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1704.9120870288002!2d120.5931983522637!3d16.40459473077865!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391a10756ea8ff3%3A0xc19a05426d936165!2s456%20Hotel!5e0!3m2!1sen!2sph!4v1760161786362!5m2!1sen!2sph'
                    ]
                ];
                
                foreach ($hotels as $hotel):
                ?>
                <div class="hotel-card">
                    <div class="hotel-card-inner">
                        <?php if (isset($hotel['image'])): ?>
                        <div class="hotel-image-wrapper">
                            <div class="hotel-image">
                                <img src="<?php echo e($hotel['image']); ?>" alt="<?php echo e($hotel['name']); ?>" loading="lazy">
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="hotel-content">
                            <div class="hotel-header">
                                <h3 class="hotel-name"><?php echo e($hotel['name']); ?></h3>
                                <span class="hotel-distance"><?php echo e($hotel['distance']); ?></span>
                            </div>
                            
                            <div class="hotel-details">
                                <?php if (isset($hotel['address'])): ?>
                                <div class="hotel-detail-item">
                                    <span class="detail-label">Address</span>
                                    <span class="detail-value"><?php echo e($hotel['address']); ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="hotel-detail-item">
                                    <span class="detail-label">Phone</span>
                                    <span class="detail-value"><?php echo e($hotel['phone']); ?></span>
                                </div>
                                
                                <div class="hotel-detail-item hotel-rate-item">
                                    <span class="detail-label">Rate</span>
                                    <span class="detail-value hotel-rate"><?php echo e($hotel['rate']); ?></span>
                                </div>
                            </div>
                            
                            <?php if ($hotel['website'] !== '#'): ?>
                            <a href="<?php echo e($hotel['website']); ?>" class="hotel-cta" target="_blank" rel="noopener noreferrer">
                                <span>Visit Website</span>
                            </a>
                            <?php else: ?>
                            <a href="tel:<?php echo e(str_replace(['(', ')', ' ', '-'], '', $hotel['phone'])); ?>" class="hotel-cta">
                                <span>Call to Book</span>
                            </a>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (isset($hotel['map'])): ?>
                        <div class="hotel-map-wrapper">
                            <div class="hotel-map">
                                <iframe 
                                    src="<?php echo e($hotel['map']); ?>"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <script>
    // Animate detail cards on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.detail-card, .schedule-item, .hotel-card, .travel-card');
        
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
