<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Confirm Your Attendance';
$page_description = 'Please let us know if you can join us on our special day';

// Include header
include 'includes/header.php';
?>

    <!-- RSVP Hero Section -->
    <section class="page-hero rsvp-hero">
        <div class="hero-content">
            <div class="hero-text fade-in">
                <h1 class="hero-title">Will you be joining us?</h1>
                <p class="hero-subtitle">We can't wait to celebrate with you!</p>
                <div class="hero-divider"></div>
            </div>
        </div>
        <div class="hero-bg-overlay"></div>
    </section>

    <!-- RSVP Section -->
    <section class="rsvp-section">
        <div class="container">
            <div class="rsvp-content">
                <div class="rsvp-form-container" data-requires-auth="<?php echo ENABLE_GUEST_AUTH ? 'true' : 'false'; ?>" data-contact-email="<?php echo e(CONTACT_EMAIL); ?>">
                    <div id="rsvpAuthGateRoot"></div>
                    
                    <!-- Personalized Greeting (hidden until authenticated) -->
                    <div class="guest-greeting" id="guestGreeting" style="display: none;">
                        <div class="greeting-content">
                
                            <h2 class="greeting-text">Hello, <span id="guestNameDisplay"></span>!</h2>
                            <p class="greeting-subtitle">We're so excited to celebrate with you! ✨</p>
                        </div>
                    </div>
                    
                    <div class="form-header">
                        <h2>Share Your Joy With Us!</h2>
                        <p>Your presence would make our special day complete. Please let us know if you can join the celebration! 🎉</p>
                    </div>
                    
                    <form class="rsvp-form" id="rsvpForm" data-rsvp-handler="advanced">
                        <!-- Attendance -->
                        <div class="form-section">
                            <h3 class="form-section-title">Can We Count on Your Presence?</h3>
                            <p class="section-description">As much as we’d love to invite all of our friends’ wonderful little ones, we can only accommodate children from our close family. We kindly ask that invitations be honored as addressed, as we are unable to accommodate additional guests or plus-ones. We truly appreciate your support and look forward to celebrating our special day with you.</p>
                            <div class="form-group">
                                <div class="attendance-options">
                                    <label class="attendance-card">
                                        <input type="radio" name="attending" value="yes" required>
                                        <div class="card-content">
                                           
                                            <div class="card-checkmark">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <circle cx="12" cy="12" r="11" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M7 12L10.5 15.5L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <h4>Absolutely! I'll Be There!</h4>
                                            <p>Can't wait to celebrate with you!</p>
                                        </div>
                                    </label>
                                    <label class="attendance-card">
                                        <input type="radio" name="attending" value="no" required>
                                        <div class="card-content">
                                
                                            <div class="card-checkmark">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <circle cx="12" cy="12" r="11" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M7 12L10.5 15.5L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <h4>Sadly, I Can't Attend</h4>
                                            <p>But sending all my love your way!</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group" id="guestCountGroup" style="display: none;">
                                <label for="guestCount">How Many Lovely People Are Coming? *</label>
                                <select id="guestCount" name="guestCount">
                                    <option value="">Select number of guests</option>
                                    <!-- Options will be dynamically populated by JavaScript based on reserved seats -->
                                </select>
                            </div>

                
                        </div>

                        <!-- Special Message -->
                        <div class="form-section">
                            <h3 class="form-section-title">Share Your Heart With Us</h3>
                            <p class="section-description">We'd love to hear from you!</p>
                            <div class="form-group">
                                <label for="message">Your Special Message</label>
                                <textarea id="message" name="message" rows="4" placeholder="Share your wishes, favorite memories, excitement, or anything you'd like to tell us... We can't wait to read it! 💕"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="rsvp-submit-btn btn-animated">
                            <span class="btn-text">Confirm My Attendance</span>
                            <span class="btn-loader" style="display: none;">Sending your love... 💕</span>
                        </button>
                    </form>
                </div>
                
                <div class="rsvp-info">
                    <div class="rsvp-deadline">
                        <h3 style="color: var(--secondary-color);"><strong>Deadline of Confirmation</strong></h3>
                        <p class="deadline-date">January 14, 2026</p>
                        <p>Please let us know by this date so we can finalize our headcount with the caterer and venue.</p>
                    </div>
                    
                    <div class="contact-info">
                        <h3 style="color: var(--secondary-color);"><strong>Questions?</strong></h3>
                        <p>If you have any questions or need to make changes to your response, please don't hesitate to reach out:</p>
                        <div class="contact-details">
                            <p><strong>Email:</strong> <?php echo CONTACT_EMAIL; ?></p>
                        </div>
                        <p class="response-time">We'll respond within 24 hours</p>
                    </div>
                    
                    <div class="wedding-info">
                        <h3 style="color: var(--secondary-color);"><strong>Quick Reminders</strong></h3>
                        <ul class="reminder-list">
                            <li><strong>Date:</strong> <?php echo WEDDING_DATE_DISPLAY; ?></li>
                            <li><strong>Time:</strong> <?php echo WEDDING_TIME_DISPLAY; ?> Ceremony</li>
                            <li><strong>Venue:</strong> <?php echo VENUE_NAME; ?></li>
                            <li><strong>Location:</strong> <?php echo VENUE_CITY; ?></li>

                        </ul>
                        <a href="details.php" class="details-link">View Full Details</a>
                    </div>
                    
                    <div class="gift-info-sidebar">
                        <h3 style="color: var(--secondary-color);"><strong>Wedding Gift</strong></h3>
                        <div class="sidebar-gift-icon">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M20 12v10H4V12"/>
                                <path d="M22 7H2v5h20V7z"/>
                                <path d="M12 22V7"/>
                                <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                                <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                            </svg>
                        </div>
                        <p>Your presence is our present, but if you'd like to honor us with a gift, we've prepared a special page with details.</p>
                        <a href="gifts.php" class="details-link">View Gift Information</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- RSVP Stats Section -->
    <section class="rsvp-stats-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Wedding Dashboard</h2>
                <div class="section-divider"></div>
                <p class="section-subtitle">Track our celebration's growing guest list</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-percentage">100%</div>
                    <div class="stat-icon">👥</div>
                    <div class="stat-number" id="totalGuests">--</div>
                    <div class="stat-label">Invited Seats</div>
                    <div class="stat-progress">
                        <div class="stat-progress-bar" style="width: 100%;"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-percentage" id="confirmedPercentage">--%</div>
                    <div class="stat-icon">✅</div>
                    <div class="stat-number" id="confirmedGuests">--</div>
                    <div class="stat-label">Confirmed Seats</div>
                    <div class="stat-progress">
                        <div class="stat-progress-bar" id="confirmedProgress" style="width: 0%; background: linear-gradient(135deg, #4a7c59 0%, #6b9d7a 100%);"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-percentage" id="pendingPercentage">--%</div>
                    <div class="stat-icon">⏳</div>
                    <div class="stat-number" id="pendingRsvps">--</div>
                    <div class="stat-label">Awaiting Response</div>
                    <div class="stat-progress">
                        <div class="stat-progress-bar" id="pendingProgress" style="width: 0%; background: linear-gradient(135deg, #c9a961 0%, #d4b876 100%);"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-percentage" id="declinedPercentage">--%</div>
                    <div class="stat-icon">💔</div>
                    <div class="stat-number" id="declinedGuests">--</div>
                    <div class="stat-label">Can't Attend</div>
                    <div class="stat-progress">
                        <div class="stat-progress-bar" id="declinedProgress" style="width: 0%; background: linear-gradient(135deg, #9c7d7d 0%, #b89494 100%);"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div class="modal-overlay" id="successModal">
        <div class="modal">
            <div class="modal-content">
                <div class="modal-icon">🎉</div>
                <h3>Thank You!</h3>
                <p id="modalMessage">Thank you for letting us know! We can't wait to celebrate with you!</p>
                <div class="modal-actions">
                    <button class="modal-close-btn" id="closeModal">Close</button>
                    <a href="details.php" class="modal-details-btn">View Wedding Details</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
<?php include 'includes/footer.php'; ?>