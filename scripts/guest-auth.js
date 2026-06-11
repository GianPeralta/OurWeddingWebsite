// RSVP Authentication and Form Unlocking
(function() {
    'use strict';

    const AUTH_ENDPOINT = 'check_guest.php';
    const RSVP_PAGE = /rsvp\.php$/i.test(window.location.pathname);

    const authState = {
        authenticated: false,
        name: '',
        seats: 0,
        gender: '',
        type: ''
    };

    let rsvpFormContainer = null;
    let rsvpForm = null;
    let contactEmail = '';

    /**
     * Format guest greeting with titles based on guest type and gender
     * - Only principal sponsors and sponsors get Ninang/Ninong titles
     * - Regular guests get just their first name
     * - married principal: Ninong [HusbandFirstName] & Ninang [WifeFirstName]
     */
    function formatGreeting(fullName, gender, guestType) {
        console.log('formatGreeting called:', { fullName, gender, guestType }); // Debug log
        
        if (!fullName) {
            console.log('Missing fullName, returning empty');
            return fullName;
        }

        // Check if guest is principal sponsor or sponsor
        const isPrincipal = guestType === 'principal' || guestType === 'sponsor';
        
        // Handle married couples (names separated by &)
        if (gender === 'married' && fullName.includes('&') && isPrincipal) {
            const names = fullName.split('&').map(n => n.trim());
            if (names.length === 2) {
                // First name is husband, second is wife
                const husbandFirstName = names[0].split(' ')[0];
                const wifeFirstName = names[1].split(' ')[0];
                const result = `Ninong ${husbandFirstName} & Ninang ${wifeFirstName}`;
                console.log('Married couple greeting (principal):', result);
                return result;
            }
        }

        // Handle single guests
        const firstName = fullName.split(' ')[0];
        
        // Only add titles for principal sponsors
        if (isPrincipal && gender) {
            if (gender === 'male') {
                const result = `Ninong ${firstName}`;
                console.log('Male principal greeting:', result);
                return result;
            } else if (gender === 'female') {
                const result = `Ninang ${firstName}`;
                console.log('Female principal greeting:', result);
                return result;
            }
        }

        // Regular guests or no gender: return first name only
        console.log('Regular guest or no title, returning firstName:', firstName);
        return firstName;
    }

    document.addEventListener('DOMContentLoaded', () => {
        rsvpFormContainer = document.querySelector('.rsvp-form-container[data-requires-auth="true"]');
        rsvpForm = document.getElementById('rsvpForm');

        if (rsvpFormContainer && rsvpFormContainer.dataset.requiresAuth !== 'true') {
            rsvpFormContainer = null;
            rsvpForm = null;
        }

        if (rsvpFormContainer) {
            contactEmail = rsvpFormContainer.dataset.contactEmail || '';
        }

        initExistingNavProfile();

        if (RSVP_PAGE && rsvpFormContainer && rsvpForm) {
            lockRSVPForm(true);
        }

        checkAuthenticationStatus(true);
    });

    async function checkAuthenticationStatus(initial = false) {
        try {
            const response = await fetch(AUTH_ENDPOINT, {
                method: 'GET',
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`Status ${response.status}`);
            }

            const data = await response.json();
            console.log('Authentication status data:', data); // Debug log

            if (data.authenticated) {
                applyAuthenticatedState(data.name, data.seats, data.gender, data.type, initial);
            } else {
                applyUnauthenticatedState(initial);
            }
        } catch (error) {
            console.error('Error checking authentication:', error);
            applyUnauthenticatedState(initial);
        }
    }

    function applyAuthenticatedState(name, seats, gender, guestType, initial) {
        authState.authenticated = true;
        authState.name = name;
        authState.seats = seats;
        authState.gender = gender || '';
        authState.type = guestType || '';

        addGuestProfileToNav(name, seats);
        displayWelcomeMessage(name, seats);
        initGuestProfileDropdown();
        unlockRSVPForm();
    }

    function applyUnauthenticatedState(initial) {
        authState.authenticated = false;
        authState.name = '';
        authState.seats = 0;
        authState.gender = '';
        authState.type = '';

        if (RSVP_PAGE && rsvpFormContainer && rsvpForm) {
            lockRSVPForm(initial);
        }
    }

    function lockRSVPForm(initial = false) {
        if (!rsvpFormContainer || !rsvpForm) return;

        rsvpFormContainer.classList.add('is-locked');
        toggleFormInputs(true);
        createOrShowRSVPGate(initial);
    }

    function unlockRSVPForm() {
        if (!rsvpFormContainer || !rsvpForm) return;

        toggleFormInputs(false);
        rsvpFormContainer.classList.remove('is-locked');

        const gate = document.getElementById('rsvpAuthBlocker');
        if (gate) {
            gate.remove();
        }

        // Show the personalized greeting with the guest's name
        if (authState.authenticated && authState.name) {
            const greetingContainer = document.getElementById('guestGreeting');
            const guestNameDisplay = document.getElementById('guestNameDisplay');
            
            if (greetingContainer && guestNameDisplay) {
                // Use formatted greeting with titles (only for principal sponsors)
                const formattedGreeting = formatGreeting(authState.name, authState.gender, authState.type);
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
        
        // Dispatch custom event to notify rsvp-handler that form is now unlocked
        window.dispatchEvent(new CustomEvent('rsvpFormUnlocked', {
            detail: {
                name: authState.name,
                seats: authState.seats,
                gender: authState.gender,
                type: authState.type
            }
        }));
    }

    function toggleFormInputs(disabled) {
        if (!rsvpForm) return;

        const controls = rsvpForm.querySelectorAll('input, select, textarea, button');
        controls.forEach(control => {
            if (disabled) {
                control.setAttribute('data-disabled-by-auth', 'true');
                control.disabled = true;
            } else if (control.getAttribute('data-disabled-by-auth') === 'true') {
                control.disabled = false;
                control.removeAttribute('data-disabled-by-auth');
            }
        });
    }

    function createOrShowRSVPGate(initial) {
        if (!rsvpFormContainer) return;

        let gate = document.getElementById('rsvpAuthBlocker');

        if (!gate) {
            gate = document.createElement('div');
            gate.id = 'rsvpAuthBlocker';
            gate.className = 'rsvp-auth-blocker';
            gate.innerHTML = buildRSVPGateMarkup();
            const placeholder = document.getElementById('rsvpAuthGateRoot') || rsvpFormContainer;
            placeholder.insertAdjacentElement('afterbegin', gate);

            const authForm = gate.querySelector('#rsvpAuthForm');
            authForm.addEventListener('submit', handleRSVPGateSubmit);
        }

        resetGateFeedback(initial);
    }

    function buildRSVPGateMarkup() {
        const email = contactEmail || 'wedding@gianlovesnemie.com';

        return `
            <div class="rsvp-auth-card">
                <h3 class="rsvp-auth-copy">Yay, welcome! Please enter your first and last name below to access your confirmation form and tell us your plans.</h3>
             
                <form id="rsvpAuthForm" class="rsvp-auth-form" novalidate>
                    <div class="rsvp-auth-input-group">
                        <label for="rsvpGuestFirstName" class="rsvp-auth-label">First Name</label>
                        <input
                            type="text"
                            id="rsvpGuestFirstName"
                            name="guestFirstName"
                            class="rsvp-auth-input"
                            placeholder="e.g., Alex"
                            autocomplete="given-name"
                            required
                        />
                    </div>
                    <div class="rsvp-auth-input-group">
                        <label for="rsvpGuestLastName" class="rsvp-auth-label">Last Name</label>
                        <input
                            type="text"
                            id="rsvpGuestLastName"
                            name="guestLastName"
                            class="rsvp-auth-input"
                            placeholder="e.g., Rivera"
                            autocomplete="family-name"
                            required
                        />
                        <p class="rsvp-auth-hint">💡 If you have two last names (like Garcia-Lopez), please include both with the dash.</p>
                    </div>
                    <button type="submit" class="rsvp-auth-submit">
                        <span class="auth-btn-label">Access Form</span>
                        <span class="auth-btn-loader" aria-hidden="true"></span>
                    </button>
                    <p class="rsvp-auth-feedback" id="rsvpAuthFeedback" role="alert" aria-live="polite"></p>
                </form>
                <p class="rsvp-auth-help">
                    Need a hand? Email us at
                    <a href="mailto:${email}">${email}</a>
                    and we'll be happy to assist.
                </p>
            </div>
        `;
    }

    function resetGateFeedback(initial) {
        const feedback = document.getElementById('rsvpAuthFeedback');
        const firstNameInput = document.getElementById('rsvpGuestFirstName');

        if (feedback) {
            feedback.textContent = '';
            feedback.classList.remove('success');
        }

        if (firstNameInput && !initial) {
            firstNameInput.focus();
        }
    }

    async function handleRSVPGateSubmit(event) {
        event.preventDefault();

        const form = event.currentTarget;
        const firstNameInput = form.querySelector('#rsvpGuestFirstName');
        const lastNameInput = form.querySelector('#rsvpGuestLastName');
        const feedback = form.querySelector('.rsvp-auth-feedback');
        const submitBtn = form.querySelector('.rsvp-auth-submit');

        if (!firstNameInput || !lastNameInput) return;

        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();

        if (!firstName || !lastName) {
            showGateError(feedback, 'Please enter both your first and last name so we can find your invitation.');
            if (!firstName) {
                firstNameInput.focus();
            } else {
                lastNameInput.focus();
            }
            return;
        }

        const guestName = `${firstName} ${lastName}`;

        setGateLoading(submitBtn, true);
        showGateError(feedback, '');

        try {
            const response = await fetch(AUTH_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ name: guestName })
            });

            if (!response.ok) {
                throw new Error(`Status ${response.status}`);
            }

            const data = await response.json();
            console.log('Login response data:', data); // Debug log

            if (data.success) {
                // Use formatted greeting for welcome message (only for principal sponsors)
                const formattedGreeting = formatGreeting(data.name, data.gender, data.type);
                showGateSuccess(feedback, `Welcome, ${formattedGreeting}! Loading your confirmation form...`);
                applyAuthenticatedState(data.name, data.seats, data.gender, data.type, false);
            } else {
                showGateError(feedback, data.message || 'We could not find your name. Please double-check the spelling or reach out to us directly.');
            }
        } catch (error) {
            console.error('Authentication error:', error);
            showGateError(feedback, 'Something went wrong. Please try again in a moment.');
        } finally {
            setGateLoading(submitBtn, false);
        }
    }

    function showGateError(feedback, message) {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.classList.remove('success');
    }

    function showGateSuccess(feedback, message) {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.classList.add('success');
    }

    function setGateLoading(button, isLoading) {
        if (!button) return;
        button.disabled = isLoading;
        button.classList.toggle('is-loading', isLoading);
    }

    function initExistingNavProfile() {
        const profile = document.getElementById('guestProfile');
        if (profile) {
            initGuestProfileDropdown();
        }
    }

    function addGuestProfileToNav(name, seats) {
        const navContainer = document.querySelector('.nav-container');
        const hamburger = document.querySelector('.hamburger');

        if (!navContainer || !hamburger) return;

        const firstName = name.split(' ')[0];
        let profile = document.getElementById('guestProfile');

        if (!profile) {
            const profileHTML = `
                <div class="guest-profile" id="guestProfile">
                    <button class="guest-profile-btn" id="guestProfileBtn" type="button">
                        <span class="guest-name">${firstName}</span>
                        <svg class="dropdown-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true">
                            <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    <div class="guest-dropdown" id="guestDropdown">
                        <div class="mobile-handle" aria-hidden="true"></div>
                        <div class="guest-dropdown-header">
                            <div class="guest-dropdown-name">${name}</div>
                            <div class="guest-dropdown-seats">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z" fill="currentColor"></path>
                                    <path d="M8 9C5.33 9 3 10.34 3 12V14H13V12C13 10.34 10.67 9 8 9Z" fill="currentColor"></path>
                                </svg>
                                <span>${seats} ${seats === 1 ? 'Seat' : 'Seats'} Reserved</span>
                            </div>
                        </div>
                        <div class="guest-dropdown-divider"></div>
                        <a href="rsvp.php" class="guest-dropdown-item">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M14 2H2C1.44772 2 1 2.44772 1 3V13C1 13.5523 1.44772 14 2 14H14C14.5523 14 15 13.5523 15 13V3C15 2.44772 14.5523 2 14 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M1 6H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Confirm Attendance</span>
                        </a>
                        <button class="guest-dropdown-item logout-btn" id="logoutBtn" type="button">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M6 14H3C2.44772 14 2 13.5523 2 13V3C2 2.44772 2.44772 2 3 2H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M11 11L14 8L11 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M14 8H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </div>
                </div>
            `;
            hamburger.insertAdjacentHTML('beforebegin', profileHTML);
        } else {
            const nameEl = profile.querySelector('.guest-name');
            const dropdownName = profile.querySelector('.guest-dropdown-name');
            const dropdownSeats = profile.querySelector('.guest-dropdown-seats span');

            if (nameEl) nameEl.textContent = firstName;
            if (dropdownName) dropdownName.textContent = name;
            if (dropdownSeats) dropdownSeats.textContent = `${seats} ${seats === 1 ? 'Seat' : 'Seats'} Reserved`;
        }
    }

    function displayWelcomeMessage(name, seats) {
        const heroSubtitle = document.querySelector('.hero-subtitle');
        if (heroSubtitle && window.location.pathname.toLowerCase().includes('index')) {
            const firstName = name.split(' ')[0];
            const seatLabel = seats === 1 ? 'seat' : 'seats';
            heroSubtitle.textContent = `Welcome ${firstName}! We saved ${seats} ${seatLabel} just for you.`;
        }
    }

    function initGuestProfileDropdown() {
        const profileBtn = document.getElementById('guestProfileBtn');
        const dropdown = document.getElementById('guestDropdown');
        const logoutBtn = document.getElementById('logoutBtn');

        if (!profileBtn || !dropdown) return;

        if (profileBtn.dataset.authInitialised === 'true') {
            return;
        }

        profileBtn.dataset.authInitialised = 'true';

        profileBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            const isOpen = dropdown.classList.contains('show');
            if (isOpen) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        document.addEventListener('click', function(event) {
            if (!dropdown.contains(event.target) && !profileBtn.contains(event.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && dropdown.classList.contains('show')) {
                closeDropdown();
                profileBtn.focus();
            }
        });

        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(event) {
                event.preventDefault();
                if (logoutBtn.disabled) return;

                if (confirm('Are you sure you want to logout?')) {
                    logoutBtn.disabled = true;
                    logoutBtn.innerHTML = '<span>Logging out...</span>';
                    window.location.href = 'logout.php';
                }
            });
        }

        function openDropdown() {
            // Calculate viewport coordinates of the profile button
            try {
                const rect = profileBtn.getBoundingClientRect();
                // Use fixed positioning so the dropdown is placed in viewport space
                dropdown.style.position = 'fixed';
                // Place dropdown below the button (8px gap)
                const top = Math.round(rect.bottom + 8);
                dropdown.style.top = top + 'px';
                // Align dropdown's right edge with the button's right edge where possible
                // Compute preferred left so dropdown is within viewport
                const dropdownWidth = Math.min(dropdown.offsetWidth || 260, window.innerWidth - 16);
                let left = Math.round(rect.right - dropdownWidth);
                if (left < 8) left = 8;
                if (left + dropdownWidth > window.innerWidth - 8) left = window.innerWidth - dropdownWidth - 8;
                dropdown.style.left = left + 'px';
                dropdown.style.right = 'auto';
            } catch (e) {
                // ignore measurement errors and fall back to CSS-based positioning
                dropdown.style.position = '';
                dropdown.style.top = '';
                dropdown.style.left = '';
            }
            dropdown.classList.add('show');
            profileBtn.classList.add('active');
            profileBtn.setAttribute('aria-expanded', 'true');
        }

        function closeDropdown() {
            dropdown.classList.remove('show');
            profileBtn.classList.remove('active');
            profileBtn.setAttribute('aria-expanded', 'false');
            // clear inline positioning set during open
            dropdown.style.position = '';
            dropdown.style.top = '';
            dropdown.style.left = '';
            dropdown.style.right = '';
        }
    }
})();
