/**
 * RSVP Form Handler
 * Handles form submission, validation, and pre-filling with guest data
 */

(function() {
    'use strict';

    let guestData = null;

    /**
     * Format guest greeting with titles based on guest type and gender
     * - Only principal sponsors and sponsors get Ninang/Ninong titles
     * - Regular guests get just their first name
     * - married principal: Ninong [HusbandFirstName] & Ninang [WifeFirstName]
     */
    function formatGreeting(fullName, gender, guestType) {
        if (!fullName) return fullName;

        // Check if guest is principal sponsor or sponsor
        const isPrincipal = guestType === 'principal' || guestType === 'sponsor';

        // Handle married couples (names separated by &)
        if (gender === 'married' && fullName.includes('&') && isPrincipal) {
            const names = fullName.split('&').map(n => n.trim());
            if (names.length === 2) {
                // First name is husband, second is wife
                const husbandFirstName = names[0].split(' ')[0];
                const wifeFirstName = names[1].split(' ')[0];
                return `Ninong ${husbandFirstName} & Ninang ${wifeFirstName}`;
            }
        }

        // Handle single guests
        const firstName = fullName.split(' ')[0];
        
        // Only add titles for principal sponsors
        if (isPrincipal && gender) {
            if (gender === 'male') {
                return `Ninong ${firstName}`;
            } else if (gender === 'female') {
                return `Ninang ${firstName}`;
            }
        }

        // Regular guests or no gender: return first name only
        return firstName;
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit for guest-auth.js to potentially unlock the form first
        setTimeout(initRSVPForm, 100);
    });
    
    // Listen for form unlock event from guest-auth.js
    window.addEventListener('rsvpFormUnlocked', function(event) {
        console.log('RSVP form unlocked event received:', event.detail);
        if (event.detail) {
            guestData = {
                authenticated: true,
                name: event.detail.name,
                seats: event.detail.seats,
                gender: event.detail.gender,
                type: event.detail.type
            };
            // Re-initialize with fresh data
            updateGuestCountOptions(event.detail.seats);
            // Small delay to ensure dropdown is fully populated before fetching RSVP
            setTimeout(() => {
                fetchExistingRSVP();
            }, 100);
        }
    });

    async function initRSVPForm() {
        // Get authenticated guest data
        try {
            const response = await fetch('check_guest.php', {
                method: 'GET',
                credentials: 'same-origin'
            });

            if (response.ok) {
                const data = await response.json();
                console.log('RSVP Handler - Guest data received:', data); // Debug log
                if (data.authenticated) {
                    guestData = data;
                    prefillGuestInfo(data);
                    updateGuestCountOptions(data.seats);
                    
                    // Wait for dropdown to populate before fetching existing RSVP
                    setTimeout(async () => {
                        await fetchExistingRSVP();
                    }, 150);
                }
            }
        } catch (error) {
            console.error('Error fetching guest data:', error);
        }

        // Setup form interactions
        setupFormInteractions();
        setupFormSubmission();
    }

    async function fetchExistingRSVP() {
        try {
            const response = await fetch('get_rsvp.php', {
                method: 'GET',
                credentials: 'same-origin'
            });

            if (response.ok) {
                const result = await response.json();
                console.log('Existing RSVP data:', result);
                
                if (result.success && result.exists) {
                    prefillRSVPData(result.data);
                }
            }
        } catch (error) {
            console.error('Error fetching existing RSVP:', error);
        }
    }

    function prefillRSVPData(rsvpData) {
        console.log('Prefilling form with:', rsvpData);
        
        // Set attending radio button
        const attendingValue = rsvpData.is_coming === 1 ? 'yes' : 'no';
        const attendingRadio = document.querySelector(`input[name="attending"][value="${attendingValue}"]`);
        if (attendingRadio) {
            attendingRadio.checked = true;
            
            // Trigger change event to show/hide sections
            const event = new Event('change', { bubbles: true });
            attendingRadio.dispatchEvent(event);
        }
        
        // Set guest count if attending - AFTER a short delay to ensure dropdown is populated
        if (rsvpData.is_coming === 1 && rsvpData.seats_confirmed > 0) {
            setTimeout(() => {
                const guestCountSelect = document.getElementById('guestCount');
                if (guestCountSelect) {
                    console.log('Setting guest count to:', rsvpData.seats_confirmed);
                    console.log('Available options:', Array.from(guestCountSelect.options).map(o => o.value));
                    
                    guestCountSelect.value = rsvpData.seats_confirmed;
                    
                    // Verify it was set
                    if (guestCountSelect.value != rsvpData.seats_confirmed) {
                        console.warn('Failed to set guest count value, option may not exist yet');
                    }
                    
                    // Trigger change event to show guest names field if needed
                    const event = new Event('change', { bubbles: true });
                    guestCountSelect.dispatchEvent(event);
                }
            }, 150); // Give time for dropdown to be populated
        }
        
        // Set message
        if (rsvpData.message) {
            const messageField = document.getElementById('message');
            if (messageField) {
                messageField.value = rsvpData.message;
            }
        }
        
        // Show a notice that they're editing
        showEditingNotice();
    }

    function showEditingNotice() {
        const form = document.getElementById('rsvpForm');
        if (!form) return;
        
        // Check if notice already exists
        if (document.getElementById('editingNotice')) return;
        
        const notice = document.createElement('div');
        notice.id = 'editingNotice';
        notice.className = 'editing-notice';
        notice.innerHTML = `
            <p style="background: #e8f4f8; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; color: #0066cc; font-size: 0.95rem;">
                📝 You have already submitted your confirmation. You can update it below if your plans have changed.
            </p>
        `;
        
        form.insertBefore(notice, form.firstChild);
    }

    function prefillGuestInfo(data) {
        // Display personalized greeting with guest name
        console.log('Guest authenticated:', data.name);
        
        // Show and populate the greeting
        const greetingContainer = document.getElementById('guestGreeting');
        const guestNameDisplay = document.getElementById('guestNameDisplay');
        
        if (greetingContainer && guestNameDisplay) {
            // Use formatted greeting with titles (only for principal sponsors)
            const formattedGreeting = formatGreeting(data.name, data.gender, data.type);
            guestNameDisplay.textContent = formattedGreeting;
            greetingContainer.style.display = 'block';
            
            // Add a nice fade-in animation
            greetingContainer.style.opacity = '0';
            setTimeout(() => {
                greetingContainer.style.transition = 'opacity 0.6s ease-in';
                greetingContainer.style.opacity = '1';
            }, 100);
        }
    }

    function updateGuestCountOptions(maxSeats) {
        console.log('updateGuestCountOptions called with maxSeats:', maxSeats); // Debug log
        
        const guestCountSelect = document.getElementById('guestCount');
        if (!guestCountSelect) {
            console.log('guestCount select element not found!');
            return;
        }

        console.log('Current options before clearing:', guestCountSelect.innerHTML);

        // Clear all options
        guestCountSelect.innerHTML = '';

        // Add a placeholder option
        const placeholderOption = document.createElement('option');
        placeholderOption.value = '';
        placeholderOption.textContent = 'Select number of guests';
        guestCountSelect.appendChild(placeholderOption);

        // Add options for each seat from 1 to maxSeats
        for (let i = 1; i <= maxSeats; i++) {
            const option = document.createElement('option');
            option.value = i;
            
            if (i === 1) {
                option.textContent = '1 seat';
            } else {
                option.textContent = `${i} seats`;
            }
            
            guestCountSelect.appendChild(option);
        }

        console.log('Options after update:', guestCountSelect.innerHTML);

        // Add a note showing reserved seats
        const guestCountGroup = document.getElementById('guestCountGroup');
        if (guestCountGroup) {
            // Remove any existing note
            const existingNote = guestCountGroup.querySelector('.form-note');
            if (existingNote) {
                existingNote.remove();
            }
            
            const note = document.createElement('p');
            note.className = 'form-note';
            note.textContent = `You have ${maxSeats} ${maxSeats === 1 ? 'seat' : 'seats'} reserved.`;
            note.style.fontSize = '0.9rem';
            note.style.color = '#786D40';
            note.style.marginTop = '0.5rem';
            guestCountGroup.appendChild(note);
            
            console.log('Note added:', note.textContent);
        }
    }

    function setupFormInteractions() {
        // Show/hide sections based on attendance
        const attendingRadios = document.querySelectorAll('input[name="attending"]');
        attendingRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const isAttending = this.value === 'yes';
                
                toggleSection('guestCountGroup', isAttending);
                
                // Reset guest count field when not attending
                if (!isAttending) {
                    const guestCountSelect = document.getElementById('guestCount');
                    if (guestCountSelect) {
                        guestCountSelect.value = '';
                    }
                }
            });
        });

        // Show guest names field when count > 1 (if it exists)
        const guestCountSelect = document.getElementById('guestCount');
        if (guestCountSelect) {
            guestCountSelect.addEventListener('change', function() {
                const count = parseInt(this.value);
                const guestNamesGroup = document.getElementById('guestNamesGroup');
                if (guestNamesGroup) {
                    toggleSection('guestNamesGroup', count > 1);
                }
            });
        }
    }

    function toggleSection(sectionId, show) {
        const section = document.getElementById(sectionId);
        if (section) {
            if (show) {
                section.style.display = 'block';
                // Force a reflow to ensure visibility
                section.offsetHeight;
            } else {
                section.style.display = 'none';
            }
        }
    }

    function setupFormSubmission() {
        const form = document.getElementById('rsvpForm');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validate form
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Get form data
            const formData = collectFormData(form);

            // Show loading state
            const submitBtn = form.querySelector('.rsvp-submit-btn');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoader = submitBtn.querySelector('.btn-loader');
            
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline-block';

            try {
                const response = await fetch('submit_rsvp.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                console.log('Submission result:', result);

                if (result.success) {
                    console.log('Form submitted successfully, PRESERVING form values');
                    
                    // Store current form values BEFORE showing modal
                    const attendingChecked = document.querySelector('input[name="attending"]:checked');
                    const currentFormValues = {
                        attending: attendingChecked ? attendingChecked.value : '',
                        guestCount: form.guestCount?.value || '',
                        message: form.message?.value || ''
                    };
                    
                    console.log('Stored form values:', currentFormValues);
                    
                    // Show elegant confirmation popup instead of modal
                    showElegantConfirmation();
                    
                    // CRITICAL: Do NOT reset the form
                    // form.reset(); // Intentionally commented - DO NOT UNCOMMENT
                    
                    // Re-apply form values immediately AND after a delay to ensure persistence
                    const reapplyValues = () => {
                        console.log('Re-applying form values...');
                        
                        // Re-check the attending radio button
                        if (currentFormValues.attending) {
                            const attendingRadio = form.querySelector(`input[name="attending"][value="${currentFormValues.attending}"]`);
                            if (attendingRadio) {
                                attendingRadio.checked = true;
                                console.log('Re-checked attending:', currentFormValues.attending);
                                
                                // Trigger change event to show/hide sections
                                const changeEvent = new Event('change', { bubbles: true });
                                attendingRadio.dispatchEvent(changeEvent);
                            }
                        }
                        
                        // Re-set guest count dropdown
                        if (currentFormValues.guestCount && form.guestCount) {
                            form.guestCount.value = currentFormValues.guestCount;
                            console.log('Re-set guestCount:', currentFormValues.guestCount);
                        }
                        
                        // Re-set message
                        if (currentFormValues.message && form.message) {
                            form.message.value = currentFormValues.message;
                            console.log('Re-set message:', currentFormValues.message);
                        }
                        
                        console.log('Form values re-applied successfully');
                    };
                    
                    // Apply immediately
                    reapplyValues();
                    
                    // Apply again after short delay to override any clearing
                    setTimeout(reapplyValues, 50);
                    setTimeout(reapplyValues, 200);
                    setTimeout(reapplyValues, 500);
                    
                    // Show editing notice if not already shown
                    if (!document.getElementById('editingNotice')) {
                        showEditingNotice();
                    }
                    
                    console.log('Current form state:', {
                        attending: document.querySelector('input[name="attending"]:checked')?.value,
                        guestCount: form.guestCount?.value,
                        message: form.message?.value
                    });
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error submitting RSVP:', error);
                alert('An error occurred. Please try again.');
            } finally {
                submitBtn.disabled = false;
                btnText.style.display = 'inline-block';
                btnLoader.style.display = 'none';
            }
        });
    }

    function collectFormData(form) {
        const formData = {
            attending: form.attending.value
        };

        // Only include these if attending
        if (formData.attending === 'yes') {
            const guestCount = form.guestCount.value;
            formData.guestCount = guestCount ? parseInt(guestCount) : 1;
        }
        
        // Always include message (optional)
        const message = form.message.value.trim();
        if (message) {
            formData.message = message;
        }

        console.log('Form data collected:', formData);
        return formData;
    }

    function showSuccessModal(message) {
        const modal = document.getElementById('successModal');
        const modalMessage = document.getElementById('modalMessage');
        
        if (modal && modalMessage) {
            const gratitudeNote = ' Your responses have been lovingly saved. Thank you for sharing your joy with us!';
            modalMessage.textContent = message ? `${message}${gratitudeNote}` : gratitudeNote.trim();
            modal.classList.add('show');
            
            // Close modal handlers
            const closeBtn = document.getElementById('closeModal');
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    modal.classList.remove('show');
                });
            }
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('show');
                }
            });
        }
    }

    function showSubmissionConfirmation() {
        const container = document.querySelector('.rsvp-form-container');
        if (!container) return;

        let confirmation = document.getElementById('submissionConfirmation');
        if (!confirmation) {
            confirmation = document.createElement('div');
            confirmation.id = 'submissionConfirmation';
            confirmation.className = 'submission-confirmation fade-in-up';
            confirmation.style.background = '#f7f1e8';
            confirmation.style.border = '1px solid rgba(181, 143, 111, 0.35)';
            confirmation.style.borderLeft = '4px solid #b58f6f';
            confirmation.style.borderRadius = '10px';
            confirmation.style.padding = '1.2rem';
            confirmation.style.marginBottom = '1.5rem';
            confirmation.style.color = '#5b4632';
            confirmation.style.boxShadow = '0 6px 16px rgba(181, 143, 111, 0.12)';
            confirmation.style.display = 'flex';
            confirmation.style.alignItems = 'flex-start';
            confirmation.style.gap = '0.75rem';

            const icon = document.createElement('span');
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = '💌';
            icon.style.fontSize = '1.6rem';
            icon.style.lineHeight = '1';

            const textWrapper = document.createElement('div');
            textWrapper.innerHTML = '<strong>Thank you so much!</strong><br>Your RSVP has been safely saved. We feel truly grateful to celebrate this moment with you.';

            confirmation.appendChild(icon);
            confirmation.appendChild(textWrapper);

            const formHeader = container.querySelector('.form-header');
            if (formHeader) {
                formHeader.insertAdjacentElement('beforebegin', confirmation);
            } else {
                container.insertBefore(confirmation, container.firstChild);
            }
        } else {
            confirmation.style.display = 'flex';
        }
    }

    function showElegantConfirmation() {
        // Create overlay if it doesn't exist
        let overlay = document.getElementById('confirmationPopupOverlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'confirmationPopupOverlay';
            overlay.className = 'confirmation-popup-overlay';
            
            const popup = document.createElement('div');
            popup.className = 'confirmation-popup';
            
            popup.innerHTML = `
                <div class="confirmation-popup-icon" aria-hidden="true">✨💕✨</div>
                <h2 class="confirmation-popup-title">Your Response is Saved!</h2>
                <div class="confirmation-popup-divider"></div>
                <p class="confirmation-popup-message">
                    Thank you from the bottom of our hearts for confirming your attendance. 
                    Your presence means the world to us.
                </p>
                <p class="confirmation-popup-submessage">
                    Feel free to update your response anytime if your plans change. 
                    We're here to make this celebration perfect for everyone!
                </p>
                <button class="confirmation-popup-close" id="confirmationPopupClose">
                    Close
                </button>
            `;
            
            overlay.appendChild(popup);
            document.body.appendChild(overlay);
            
            // Close button handler
            const closeBtn = document.getElementById('confirmationPopupClose');
            closeBtn.addEventListener('click', () => {
                overlay.classList.remove('show');
            });
            
            // Close on overlay click
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.classList.remove('show');
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay.classList.contains('show')) {
                    overlay.classList.remove('show');
                }
            });
        }
        
        // Show the popup with a slight delay for smooth transition
        setTimeout(() => {
            overlay.classList.add('show');
        }, 100);
    }

})();
