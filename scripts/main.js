// Wedding Website JavaScript

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeWebsite();
    initSplash();
});

function initializeWebsite() {
    // Initialize all components
    initNavigation();
    initScrollAnimations();
    initGallery();
    initRSVPForm();
    initSmoothScroll();
    initParallax();
    initBackgroundMusic();

    // Initialize signature wedding enhancements
    initFloatingHearts();
    initCursorTrail();
    initTypewriterEffect();
    initScrollReveal();
    // initSakura(); // Disabled - falling petals effect was causing performance issues

    // Set wedding date from PHP config - only if countdown elements exist
    if (document.getElementById('days')) {
        const weddingDateStr = window.WEDDING_DATE || '2026-01-24';
        const weddingTimeStr = window.WEDDING_TIME || '14:00:00';
        const weddingDate = new Date(weddingDateStr + 'T' + weddingTimeStr).getTime();
        startCountdown(weddingDate);
    }
}

// Navigation Functions
function initNavigation() {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    
    if (!navbar) {
        return;
    }
    
    // Sticky navigation
    let lastScrollTop = 0;
    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Mobile menu toggle
    const mobileMenuToggle = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active');
        });
        
        // Close mobile menu when clicking a link
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            });
        });
    }
}

function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    if (!sections.length || !navLinks.length) {
        return;
    }
    
    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 80;
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop - navbarHeight - 100;
        const sectionBottom = sectionTop + section.offsetHeight;
        const sectionId = section.getAttribute('id');
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
}

// Countdown Timer
function startCountdown(weddingDate) {
    const countdownElements = {
        days: document.getElementById('days'),
        hours: document.getElementById('hours'),
        minutes: document.getElementById('minutes'),
        seconds: document.getElementById('seconds')
    };
    
    // Check if all elements exist
    if (!countdownElements.days || !countdownElements.hours || 
        !countdownElements.minutes || !countdownElements.seconds) {
        return;
    }
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = weddingDate - now;
        
        if (distance < 0) {
            // Wedding day has passed - show zeros
            countdownElements.days.textContent = '0';
            countdownElements.hours.textContent = '0';
            countdownElements.minutes.textContent = '0';
            countdownElements.seconds.textContent = '0';
            
            // Optional: Change countdown labels to show it's the wedding day
            const labels = document.querySelectorAll('.countdown-label');
            if (labels.length > 0) {
                labels.forEach(label => {
                    label.style.color = '#9C947D';
                    label.style.fontWeight = 'bold';
                });
            }
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Update with zero-padding for single digits
        countdownElements.days.textContent = days;
        countdownElements.hours.textContent = hours;
        countdownElements.minutes.textContent = minutes;
        countdownElements.seconds.textContent = seconds;
    }
    
    // Update immediately (prevents flash)
    updateCountdown();
    
    // Then update every second
    setInterval(updateCountdown, 1000);
}

// Scroll Animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
                
                // Special handling for different elements
                if (entry.target.classList.contains('timeline-item')) {
                    setTimeout(() => {
                        entry.target.classList.add('animate');
                    }, 200);
                }
                
                if (entry.target.classList.contains('gallery-item')) {
                    const delay = Array.from(entry.target.parentNode.children).indexOf(entry.target) * 100;
                    setTimeout(() => {
                        entry.target.classList.add('animate');
                    }, delay);
                }
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animatedElements = document.querySelectorAll(
        '.timeline-item, .detail-card, .gallery-item, .fade-in-up, .animate-on-scroll'
    );
    
    animatedElements.forEach(el => {
        observer.observe(el);
    });
}

// Gallery Functions
function initGallery() {
    const toggleButtons = document.querySelectorAll('.gallery-toggle-btn');
    const galleryGrids = document.querySelectorAll('.gallery-grid[data-gallery]');
    const galleryItems = document.querySelectorAll('.gallery-grid .gallery-item');

    if (!galleryGrids.length) {
        return;
    }

    const images = document.querySelectorAll('.gallery-grid .gallery-item img');
    images.forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjOUM5NDdEIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iI0ZGRjVGMyIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdhbGxlcnkgSW1hZ2U8L3RleHQ+PC9zdmc+';
        });

        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
    });

    const activateGallery = (target) => {
        galleryGrids.forEach(grid => {
            const isActive = grid.dataset.gallery === target;
            grid.classList.toggle('active', isActive);
        });
    };

    const selectButton = (button) => {
        toggleButtons.forEach(btn => {
            btn.classList.remove('active');
            btn.setAttribute('aria-pressed', 'false');
        });

        button.classList.add('active');
        button.setAttribute('aria-pressed', 'true');
        activateGallery(button.dataset.target);
    };

    toggleButtons.forEach(button => {
        if (button.disabled) {
            return;
        }

        button.addEventListener('click', () => {
            if (button.classList.contains('active')) {
                return;
            }
            selectButton(button);
        });
    });

    let activatedFromParam = false;
    const params = new URLSearchParams(window.location.search);
    const requestedTab = params.get('tab');

    if (requestedTab) {
        const targetButton = Array.from(toggleButtons).find(btn => btn.dataset.target === requestedTab && !btn.disabled);
        if (targetButton) {
            selectButton(targetButton);
            activatedFromParam = true;
            history.replaceState(null, '', window.location.pathname + (window.location.hash ? window.location.hash : ''));
        }
    }

    if (!activatedFromParam) {
        const defaultButton = Array.from(toggleButtons).find(btn => btn.classList.contains('active') && !btn.disabled);
        if (defaultButton) {
            activateGallery(defaultButton.dataset.target);
        } else {
            const firstGrid = galleryGrids[0];
            if (firstGrid) {
                firstGrid.classList.add('active');
            }
        }
    }

    galleryItems.forEach(item => {
        item.addEventListener('click', () => {
            const imgElement = item.querySelector('img');
            if (!imgElement) {
                return;
            }

            const imgSrc = imgElement.src;
            const imgAlt = imgElement.alt;
            openLightbox(imgSrc, imgAlt);
        });
    });
}

// RSVP Form Functions
function initRSVPForm() {
    const form = document.getElementById('rsvpForm');
    const attendingRadios = document.querySelectorAll('input[name="attending"]');
    const guestCountGroup = document.getElementById('guestCountGroup');
    const modal = document.getElementById('successModal');
    const closeModal = document.getElementById('closeModal');

    // If the page is using the advanced RSVP handler, skip legacy bindings
    if (form && form.dataset.rsvpHandler === 'advanced') {
        return;
    }
    
    // Show/hide guest count based on attendance
    attendingRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'yes' && radio.checked) {
                guestCountGroup.style.display = 'block';
                guestCountGroup.classList.add('fade-in-up');
            } else if (radio.value === 'no' && radio.checked) {
                guestCountGroup.style.display = 'none';
            }
        });
    });
    
    // Form submission
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = form.querySelector('.rsvp-submit-btn');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoader = submitBtn.querySelector('.btn-loader');
            
            // Show loading state
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline';
            submitBtn.disabled = true;
            
            // Collect form data
            const formData = new FormData(form);
            const rsvpData = Object.fromEntries(formData.entries());
            
            try {
                // Simulate form submission (replace with actual API call)
                await simulateFormSubmission(rsvpData);
                
                // Show success modal
                showModal(modal);
                
                // Reset form
                form.reset();
                guestCountGroup.style.display = 'none';
                
            } catch (error) {
                console.error('RSVP submission error:', error);
                alert('There was an error submitting your RSVP. Please try again.');
            } finally {
                // Reset button state
                btnText.style.display = 'inline';
                btnLoader.style.display = 'none';
                submitBtn.disabled = false;
            }
        });
    }
    
    // Modal close handlers
    if (closeModal) {
        closeModal.addEventListener('click', () => {
            hideModal(modal);
        });
    }
    
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                hideModal(modal);
            }
        });
    }
}

// Simulate form submission (replace with actual API integration)
async function simulateFormSubmission(data) {
    return new Promise((resolve) => {
        setTimeout(() => {
            console.log('RSVP Data:', data);
            // Here you would typically send data to your backend
            // Example: await fetch('/api/rsvp', { method: 'POST', body: JSON.stringify(data) });
            resolve();
        }, 2000);
    });
}

// Modal Functions
function showModal(modal) {
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function hideModal(modal) {
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Smooth Scroll
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            
            const targetId = link.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = targetSection.offsetTop - navbarHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Parallax Effect
function initParallax() {
    const parallaxElements = document.querySelectorAll('.parallax');
    
    if (parallaxElements.length > 0) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            parallaxElements.forEach(element => {
                element.style.transform = `translateY(${rate}px)`;
            });
        });
    }
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Lazy Loading for Images (if needed)
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('image-lazy');
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Performance optimizations
const optimizedScrollHandler = throttle(() => {
    updateActiveNavLink();
}, 100);

const optimizedResizeHandler = debounce(() => {
    // Handle any resize-related updates
    console.log('Window resized');
}, 250);

window.addEventListener('scroll', optimizedScrollHandler);
window.addEventListener('resize', optimizedResizeHandler);

// Add loading class removal after page load
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
    
    // Initialize any lazy loading
    initLazyLoading();
    
    // Add entrance animations with delay
    setTimeout(() => {
        const heroElements = document.querySelectorAll('.hero .fade-in');
        heroElements.forEach((el, index) => {
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, index * 200);
        });
    }, 500);
});

// Handle form field animations
document.addEventListener('DOMContentLoaded', () => {
    const formInputs = document.querySelectorAll('.form-group input, .form-group textarea, .form-group select');
    
    formInputs.forEach(input => {
        // Add focus effects
        input.addEventListener('focus', () => {
            input.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', () => {
            input.parentElement.classList.remove('focused');
            if (input.value.trim() !== '') {
                input.parentElement.classList.add('has-value');
            } else {
                input.parentElement.classList.remove('has-value');
            }
        });
        
        // Check initial values
        if (input.value.trim() !== '') {
            input.parentElement.classList.add('has-value');
        }
    });
});

// Lightbox Functions
function initLightbox() {
    // Create lightbox if it doesn't exist
    if (!document.querySelector('.lightbox-overlay')) {
        createLightboxHTML();
    }
    
    const lightboxOverlay = document.querySelector('.lightbox-overlay');
    const lightboxClose = document.querySelector('.lightbox-close');
    const lightboxPrev = document.querySelector('.lightbox-prev');
    const lightboxNext = document.querySelector('.lightbox-next');
    
    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }
    
    if (lightboxOverlay) {
        lightboxOverlay.addEventListener('click', (e) => {
            if (e.target === lightboxOverlay) {
                closeLightbox();
            }
        });
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (lightboxOverlay && lightboxOverlay.classList.contains('active')) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                navigateLightboxPrev();
            } else if (e.key === 'ArrowRight') {
                navigateLightboxNext();
            }
        }
    });
}

function createLightboxHTML() {
    const lightboxHTML = `
        <div class="lightbox-overlay">
            <div class="lightbox-content" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
                <button class="lightbox-close" type="button" aria-label="Close photo viewer"><span aria-hidden="true">&times;</span></button>
                <div class="lightbox-media">
                    <button class="lightbox-prev" type="button" aria-label="View previous photo"><span aria-hidden="true">&#8249;</span></button>
                    <div class="lightbox-frame">
                        <img class="lightbox-image" src="" alt="">
                    </div>
                    <button class="lightbox-next" type="button" aria-label="View next photo"><span aria-hidden="true">&#8250;</span></button>
                </div>
                <div class="lightbox-info">
                    <p class="lightbox-counter"></p>
                    <h3 class="lightbox-title"></h3>
                </div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', lightboxHTML);
}

let currentLightboxIndex = 0;
let lightboxImages = [];
let lightboxPrevHandler = null;
let lightboxNextHandler = null;

function openLightbox(imgSrc, imgAlt) {
    const lightboxOverlay = document.querySelector('.lightbox-overlay');
    const lightboxImage = document.querySelector('.lightbox-image');
    const lightboxTitle = document.querySelector('.lightbox-title');

    if (lightboxOverlay && lightboxImage) {
        const activeGrid = document.querySelector('.gallery-grid.active');
        if (activeGrid) {
            lightboxImages = Array.from(activeGrid.querySelectorAll('.gallery-item img'));
        } else {
            lightboxImages = Array.from(document.querySelectorAll('.gallery-item img'));
        }
        currentLightboxIndex = lightboxImages.findIndex(img => img.src === imgSrc);

        if (currentLightboxIndex === -1) {
            currentLightboxIndex = 0;
        }

        lightboxImage.src = imgSrc;
        lightboxImage.alt = imgAlt;

        if (lightboxTitle) {
            lightboxTitle.textContent = imgAlt || 'Wedding Photo';
        }

        updateLightboxCounter();
        setupLightboxNavigation();
        setupLightboxSwipe();
        updateLightboxControlsState();

        lightboxOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lightboxOverlay = document.querySelector('.lightbox-overlay');
    if (lightboxOverlay) {
        lightboxOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function navigateLightboxPrev() {
    if (!lightboxImages.length) {
        return;
    }
    currentLightboxIndex = currentLightboxIndex > 0 ? currentLightboxIndex - 1 : lightboxImages.length - 1;
    updateLightboxImage();
}

function navigateLightboxNext() {
    if (!lightboxImages.length) {
        return;
    }
    currentLightboxIndex = currentLightboxIndex < lightboxImages.length - 1 ? currentLightboxIndex + 1 : 0;
    updateLightboxImage();
}

function setupLightboxNavigation() {
    const lightboxPrev = document.querySelector('.lightbox-prev');
    const lightboxNext = document.querySelector('.lightbox-next');

    if (!lightboxPrev || !lightboxNext) {
        return;
    }

    if (lightboxPrevHandler) {
        lightboxPrev.removeEventListener('click', lightboxPrevHandler);
    }

    if (lightboxNextHandler) {
        lightboxNext.removeEventListener('click', lightboxNextHandler);
    }

    lightboxPrevHandler = (event) => {
        event.preventDefault();
        navigateLightboxPrev();
    };

    lightboxNextHandler = (event) => {
        event.preventDefault();
        navigateLightboxNext();
    };

    lightboxPrev.addEventListener('click', lightboxPrevHandler);
    lightboxNext.addEventListener('click', lightboxNextHandler);
}

function setupLightboxSwipe() {
    const lightboxMedia = document.querySelector('.lightbox-media');
    
    if (!lightboxMedia) {
        return;
    }
    
    let touchStartX = 0;
    let touchEndX = 0;
    let touchStartY = 0;
    let touchEndY = 0;
    
    // Remove existing listeners if any by using named functions
    if (lightboxMedia.swipeStartHandler) {
        lightboxMedia.removeEventListener('touchstart', lightboxMedia.swipeStartHandler);
    }
    if (lightboxMedia.swipeEndHandler) {
        lightboxMedia.removeEventListener('touchend', lightboxMedia.swipeEndHandler);
    }
    
    lightboxMedia.swipeStartHandler = (e) => {
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
    };
    
    lightboxMedia.swipeEndHandler = (e) => {
        touchEndX = e.changedTouches[0].screenX;
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe();
    };
    
    lightboxMedia.addEventListener('touchstart', lightboxMedia.swipeStartHandler, { passive: true });
    lightboxMedia.addEventListener('touchend', lightboxMedia.swipeEndHandler, { passive: true });
    
    function handleSwipe() {
        const swipeThreshold = 50; // Minimum distance for a swipe
        const horizontalSwipe = Math.abs(touchEndX - touchStartX);
        const verticalSwipe = Math.abs(touchEndY - touchStartY);
        
        // Only trigger if horizontal swipe is more significant than vertical
        if (horizontalSwipe > verticalSwipe && horizontalSwipe > swipeThreshold) {
            if (touchEndX < touchStartX) {
                // Swiped left - go to next image
                if (lightboxImages.length > 0) {
                    currentLightboxIndex = currentLightboxIndex < lightboxImages.length - 1 ? currentLightboxIndex + 1 : 0;
                    updateLightboxImage();
                }
            } else if (touchEndX > touchStartX) {
                // Swiped right - go to previous image
                if (lightboxImages.length > 0) {
                    currentLightboxIndex = currentLightboxIndex > 0 ? currentLightboxIndex - 1 : lightboxImages.length - 1;
                    updateLightboxImage();
                }
            }
        }
    }
}

function updateLightboxImage() {
    const lightboxImage = document.querySelector('.lightbox-image');
    const lightboxTitle = document.querySelector('.lightbox-title');

    if (lightboxImage && lightboxImages[currentLightboxIndex]) {
        lightboxImage.src = lightboxImages[currentLightboxIndex].src;
        lightboxImage.alt = lightboxImages[currentLightboxIndex].alt;

        if (lightboxTitle) {
            lightboxTitle.textContent = lightboxImages[currentLightboxIndex].alt || 'Wedding Photo';
        }

        updateLightboxCounter();
        updateLightboxControlsState();
    }
}

function updateLightboxCounter() {
    const lightboxCounter = document.querySelector('.lightbox-counter');
    if (lightboxCounter && lightboxImages.length > 0) {
        lightboxCounter.textContent = `${currentLightboxIndex + 1} of ${lightboxImages.length}`;
    }
}

function updateLightboxControlsState() {
    const lightboxPrev = document.querySelector('.lightbox-prev');
    const lightboxNext = document.querySelector('.lightbox-next');
    const totalImages = lightboxImages.length;

    if (!lightboxPrev || !lightboxNext) {
        return;
    }

    const shouldHideControls = totalImages <= 1;

    [lightboxPrev, lightboxNext].forEach((button) => {
        button.classList.toggle('is-hidden', shouldHideControls);
        button.disabled = shouldHideControls;

        if (shouldHideControls) {
            button.setAttribute('tabindex', '-1');
            button.setAttribute('aria-hidden', 'true');
        } else {
            button.removeAttribute('tabindex');
            button.removeAttribute('aria-hidden');
        }
    });
}

// RSVP Form Enhancement
function updateRSVPFormHandling() {
    const attendingRadios = document.querySelectorAll('input[name="attending"]');
    const conditionalSections = document.querySelectorAll('.conditional-section');
    
    attendingRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            conditionalSections.forEach(section => {
                if (radio.value === 'yes' && radio.checked) {
                    section.style.display = 'block';
                    setTimeout(() => {
                        section.classList.add('fade-in-up');
                    }, 10);
                } else if (radio.value === 'no' && radio.checked) {
                    section.style.display = 'none';
                    section.classList.remove('fade-in-up');
                }
            });
        });
    });
}

// Initialize additional functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add lightbox initialization to existing init
    initLightbox();
    updateRSVPFormHandling();
});

// Background Music Control
function initBackgroundMusic() {
    const music = document.getElementById('backgroundMusic');
    const musicBtn = document.getElementById('musicBtn');
    const musicControl = document.getElementById('musicControl');
    
    if (!music || !musicBtn) {
        console.error('❌ Music elements not found:', { music: !!music, musicBtn: !!musicBtn });
        return;
    }
    
    console.log('✓ Music elements found, initializing...');
    console.log('🔍 Music button element:', musicBtn);
    console.log('🔍 Music button ID:', musicBtn.id);
    console.log('🔍 Music button class:', musicBtn.className);
    console.log('🔍 Music element:', music);
    console.log('🔍 Music source:', music.querySelector('source')?.src);
    
    // Check for saved music preference
    const musicPreference = localStorage.getItem('weddingMusicPlaying');
    const hasVisitedBefore = localStorage.getItem('weddingVisited');
    const storedVolume = parseFloat(localStorage.getItem('weddingMusicVolume'));
    const storedTime = parseFloat(localStorage.getItem('weddingMusicTime')) || 0;
    const targetVolume = Number.isFinite(storedVolume) ? Math.min(Math.max(storedVolume, 0.1), 1) : 0.4;
    let isPlaying = false;
    let userHasInteracted = false;
    let hasAutoStarted = false;

    // Set initial volume
    music.volume = targetVolume;
    music.muted = false;
    
    // Restore playback position if music was playing
    if (storedTime > 0 && musicPreference === 'true') {
        music.currentTime = storedTime;
        console.log('⏱️ Restored playback position:', storedTime.toFixed(2), 'seconds');
    }
    
    // Make sure button is enabled
    musicBtn.disabled = false;
    
    // Add a visible indicator for debugging
    if (musicControl) {
        musicControl.style.opacity = '1';
        musicControl.style.pointerEvents = 'auto';
    }

    // Function to update button visual state
    function updateButtonState(playing) {
        isPlaying = playing;
        musicBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        musicBtn.setAttribute('data-playing', playing ? 'true' : 'false');
        
        if (playing) {
            musicBtn.classList.remove('muted');
            musicBtn.classList.add('playing');
            console.log('🎵 Button state: PLAYING');
        } else {
            musicBtn.classList.add('muted');
            musicBtn.classList.remove('playing');
            console.log('🔇 Button state: MUTED');
        }
    }

    function savePreference(playing) {
        localStorage.setItem('weddingMusicPlaying', playing ? 'true' : 'false');
        localStorage.setItem('weddingMusicVolume', music.volume.toFixed(2));
        // Save current playback position
        if (playing && !music.paused) {
            localStorage.setItem('weddingMusicTime', music.currentTime.toFixed(2));
        }
    }
    
    // Save playback position periodically while playing
    function savePlaybackPosition() {
        if (!music.paused) {
            localStorage.setItem('weddingMusicTime', music.currentTime.toFixed(2));
        }
    }

    // Smooth fade-in from current volume to target
    function fadeInVolume(target, duration = 1000) {
        const startVolume = music.volume;
        const volumeChange = target - startVolume;
        const steps = 20;
        const stepDuration = duration / steps;
        let currentStep = 0;
        
        console.log(`🔊 Fading volume from ${startVolume.toFixed(2)} to ${target.toFixed(2)}`);
        
        const fadeInterval = setInterval(() => {
            currentStep++;
            const progress = currentStep / steps;
            const easeProgress = progress * (2 - progress); // Ease out
            music.volume = Math.min(startVolume + (volumeChange * easeProgress), target);
            
            if (currentStep >= steps) {
                clearInterval(fadeInterval);
                music.volume = target;
                savePreference(true);
                console.log('✓ Fade complete at volume:', music.volume.toFixed(2));
            }
        }, stepDuration);
    }

    // Function to play music
    function playMusic(withFade = true) {
        console.log('▶️ Attempting to play music...');
        
        const startVolume = withFade ? 0.1 : targetVolume;
        music.volume = startVolume;
        
        const playPromise = music.play();
        
        if (playPromise !== undefined) {
            playPromise.then(() => {
                console.log('✅ Music.play() SUCCESS');
                updateButtonState(true);
                
                if (withFade) {
                    fadeInVolume(targetVolume, 1200);
                } else {
                    savePreference(true);
                }
                
                userHasInteracted = true;
            }).catch(error => {
                console.error('❌ Music.play() FAILED:', error.name, error.message);
                updateButtonState(false);
                
                // Show user they need to click the button
                if (musicControl) {
                    musicControl.style.animation = 'pulse 1s ease-in-out 3';
                }
            });
        }
    }

    // Function to pause music
    function pauseMusic() {
        console.log('⏸️ Pausing music...');
        music.pause();
        updateButtonState(false);
        savePreference(false);
    }

    // Set initial button state based on preference
    if (musicPreference === 'true') {
        updateButtonState(false); // Will update when music actually starts playing
    } else {
        updateButtonState(false);
    }

    // Auto-start music ONLY on FIRST VISIT to the website
    // After that, respect user's saved preference
    let autoStartHandler = null;
    
    // Only enable auto-start if this is the first visit AND user hasn't explicitly turned music off
    if (!hasVisitedBefore && musicPreference !== 'false') {
        autoStartHandler = function(event) {
            if (hasAutoStarted || userHasInteracted) return;
            
            console.log('👆 First visit - auto-starting music on first interaction:', event.type);
            hasAutoStarted = true;
            userHasInteracted = true;
            
            // Mark that user has visited
            localStorage.setItem('weddingVisited', 'true');
            
            // NO setTimeout - play immediately while we have the user gesture!
            if (!isPlaying && music.paused) {
                console.log('🎵 Auto-starting music with user gesture...');
                playMusic(true);
            }
            
            // Remove all listeners after first use
            document.removeEventListener('click', autoStartHandler, true);
            document.removeEventListener('touchstart', autoStartHandler, true);
            document.removeEventListener('touchend', autoStartHandler, true);
            document.removeEventListener('keydown', autoStartHandler, true);
            document.removeEventListener('keypress', autoStartHandler, true);
        };
        
        // Listen ONLY for TRUSTED user gestures (click, touch, keypress)
        document.addEventListener('click', autoStartHandler, true);
        document.addEventListener('touchstart', autoStartHandler, true);
        document.addEventListener('touchend', autoStartHandler, true);
        document.addEventListener('keydown', autoStartHandler, true);
        document.addEventListener('keypress', autoStartHandler, true);
        
        console.log('⏳ First visit detected - music will auto-start on first interaction...');
    } else {
        console.log('🔄 Returning visitor - respecting saved preference:', musicPreference);
        // Mark as visited if not already
        if (!hasVisitedBefore) {
            localStorage.setItem('weddingVisited', 'true');
        }
        
        // Resume music if it was left playing
        if (musicPreference === 'true') {
            console.log('▶️ Resuming music from saved preference...');
            // Need user interaction to play, so set up auto-resume on first click
            const resumeHandler = function(event) {
                if (hasAutoStarted || userHasInteracted) return;
                
                hasAutoStarted = true;
                userHasInteracted = true;
                
                console.log('🎵 Auto-resuming music with user gesture...');
                playMusic(true);
                
                // Remove all listeners after first use
                document.removeEventListener('click', resumeHandler, true);
                document.removeEventListener('touchstart', resumeHandler, true);
                document.removeEventListener('touchend', resumeHandler, true);
                document.removeEventListener('keydown', resumeHandler, true);
                document.removeEventListener('keypress', resumeHandler, true);
            };
            
            document.addEventListener('click', resumeHandler, true);
            document.addEventListener('touchstart', resumeHandler, true);
            document.addEventListener('touchend', resumeHandler, true);
            document.addEventListener('keydown', resumeHandler, true);
            document.addEventListener('keypress', resumeHandler, true);
        } else {
            console.log('🔇 Music was left off - not resuming');
        }
    }

    // Direct music button click - HIGHEST PRIORITY
    console.log('🎯 Adding click listener to music button...');
    
    // Listen on BOTH button and its parent for maximum compatibility
    const clickHandler = function(e) {
        console.log('🎛️ CLICK EVENT RECEIVED!');
        console.log('🎛️ Event details:', {
            type: e.type,
            target: e.target.tagName || e.target.className,
            currentTarget: e.currentTarget.id,
            button: e.button
        });
        
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        console.log('🎛️ Music button clicked! Current state:', music.paused ? 'PAUSED' : 'PLAYING');
        
        hasAutoStarted = true;
        userHasInteracted = true;
        
        // Remove auto-start listener if it exists
        if (autoStartHandler) {
            document.removeEventListener('click', autoStartHandler, true);
            document.removeEventListener('touchstart', autoStartHandler, true);
            document.removeEventListener('touchend', autoStartHandler, true);
            document.removeEventListener('keydown', autoStartHandler, true);
            document.removeEventListener('keypress', autoStartHandler, true);
            autoStartHandler = null;
        }

        if (music.paused) {
            playMusic(true);
        } else {
            pauseMusic();
        }
    };
    
    // Add listener to button
    musicBtn.addEventListener('click', clickHandler, true);
    
    // ALSO add to all child elements inside button (SVGs, divs)
    const buttonChildren = musicBtn.querySelectorAll('*');
    console.log(`🔍 Found ${buttonChildren.length} child elements in button`);
    buttonChildren.forEach((child, index) => {
        child.addEventListener('click', clickHandler, true);
        console.log(`  ✓ Listener added to child ${index}: ${child.tagName}`);
    });
    
    console.log('✓ Click listener added successfully');
    
    // FALLBACK: Also add onclick directly (in case addEventListener is blocked)
    musicBtn.onclick = function(e) {
        console.log('🎛️ ONCLICK HANDLER TRIGGERED!');
        e.preventDefault();
        e.stopPropagation();
        
        if (music.paused) {
            console.log('▶️ Playing via onclick...');
            playMusic(true);
        } else {
            console.log('⏸️ Pausing via onclick...');
            pauseMusic();
        }
    };
    
    // ALSO listen on the parent music-control div
    if (musicControl) {
        musicControl.addEventListener('click', function(e) {
            console.log('🎛️ Music control container clicked!', e.target);
            // Only trigger if not already handled by button
            if (e.target !== musicBtn && !musicBtn.contains(e.target)) {
                return;
            }
        }, true);
    }
    
    // Test click programmatically to verify handler is working
    console.log('🧪 Testing if click handler is attached...');
    const testEvent = new MouseEvent('click', { bubbles: true, cancelable: true });
    console.log('🧪 Dispatching test click event...');
    // Don't actually dispatch it, just log that we could
    console.log('🧪 Handler attachment test complete');

    // Sync button state if playback changes externally
    music.addEventListener('play', () => {
        console.log('🔊 Music play event fired');
        updateButtonState(true);
    });

    music.addEventListener('pause', () => {
        console.log('🔇 Music pause event fired');
        updateButtonState(false);
        // Save position when paused
        savePlaybackPosition();
    });
    
    // Save playback position every 2 seconds while playing
    music.addEventListener('timeupdate', () => {
        if (!music.paused) {
            // Throttle saves to every 2 seconds
            const currentTime = music.currentTime;
            const lastSavedTime = parseFloat(localStorage.getItem('weddingMusicTime')) || 0;
            if (currentTime - lastSavedTime >= 2) {
                savePlaybackPosition();
            }
        }
    });
    
    music.addEventListener('ended', () => {
        console.log('🔁 Music ended, looping...');
        // Reset saved time when song ends and loops
        localStorage.setItem('weddingMusicTime', '0');
        music.currentTime = 0;
        playMusic(false);
    });
    
    music.addEventListener('error', (e) => {
        console.error('❌ Music loading error:', e);
        console.error('Error details:', music.error);
    });
    
    music.addEventListener('canplay', () => {
        console.log('✓ Music file loaded and ready to play');
    });

    // Keyboard shortcut (M key to toggle)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'm' || e.key === 'M') {
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault();
                console.log('⌨️ M key pressed');
                musicBtn.click();
            }
        }
    });
    
    // Save playback position before page unload
    window.addEventListener('beforeunload', () => {
        if (musicPreference === 'true' && !music.paused) {
            savePlaybackPosition();
            console.log('💾 Saved playback position before page unload:', music.currentTime.toFixed(2));
        }
    });
    
    // Set initial button state based on saved preference
    if (musicPreference === 'true') {
        updateButtonState(true);  // Show as playing (will auto-resume on click)
        console.log('🎵 Initial state: Music will resume on interaction');
    } else {
        updateButtonState(false); // Show as muted
        console.log('🔇 Initial state: Music is off');
    }
    
    console.log('✓ Music control initialized. Volume:', targetVolume, 'First visit:', !hasVisitedBefore);
}

// ====================================
// UNIQUE WEDDING FEATURES
// ====================================

// Floating Hearts Animation
function initFloatingHearts() {
    const container = document.getElementById('floatingHearts');
    if (!container) return;

    const hearts = ['♥', '♡', '❤', '💕', '💖', '💗'];
    const heartCount = 15;

    function createHeart() {
        const heart = document.createElement('div');
        heart.className = 'floating-heart';
        heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
        
        // Random horizontal position
        heart.style.left = Math.random() * 100 + '%';
        
        // Random animation duration (slower = more elegant)
        const duration = 15 + Math.random() * 20; // 15-35 seconds
        heart.style.animationDuration = duration + 's';
        
        // Random delay
        heart.style.animationDelay = Math.random() * 5 + 's';
        
        container.appendChild(heart);
        
        // Remove and recreate after animation
        setTimeout(() => {
            heart.remove();
            createHeart();
        }, (duration + 5) * 1000);
    }

    // Create initial hearts
    for (let i = 0; i < heartCount; i++) {
        setTimeout(() => createHeart(), i * 500);
    }
}

// Elegant Cursor Trail
function initCursorTrail() {
    const canvas = document.getElementById('cursorCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const particles = [];
    const particleCount = 3;
    let mouseX = 0;
    let mouseY = 0;
    // Color definitions
    // Default heart color: Rose Gold #DEA193
    const OLIVE = { r: 222, g: 161, b: 147 }; // #DEA193 (kept variable name for compatibility)
    const IVORY = { r: 255, g: 245, b: 243 }; // #FFF5F3
    let currentColor = OLIVE;

    function updateColorAt(x, y) {
        // Disabled dynamic color detection: particles are always the default color (rose gold)
        currentColor = OLIVE;
    }

    // Firework particle (radial explosion)
    class Particle {
        constructor(x, y, vx, vy, color) {
            this.x = x;
            this.y = y;
            this.vx = vx;
            this.vy = vy;
    // Larger initial size for heart particles (even bigger hearts)
    this.size = Math.random() * 4.6 + 4.6; // ~3.6 - 7.2
    // Longer life so larger hearts remain visible
    this.life = 100 + Math.floor(Math.random() * 50); // 100-149
    this.maxLife = this.life;
            this.color = color || { r: currentColor.r, g: currentColor.g, b: currentColor.b };
            this.friction = 0.99;
            this.gravity = 0.04;
        }

        update() {
            this.vx *= this.friction;
            this.vy *= this.friction;
            this.vy += this.gravity;
            this.x += this.vx;
            this.y += this.vy;
            this.life--;
            // Slow down shrink for larger hearts
            this.size *= 0.995;
        }

        draw() {
            // Draw a heart shape for each particle
            const alpha = Math.max(0, this.life / this.maxLife);
            const { r, g, b } = this.color;
            const s = Math.max(0.6, this.size);

            ctx.save();
            ctx.translate(this.x, this.y);
            // Slight rotation as particle ages for a lively look
            const rot = (1 - alpha) * 0.8 * (Math.PI / 8);
            ctx.rotate(rot);

            // Heart path using Bezier curves, scaled by `s`
            ctx.beginPath();
            ctx.moveTo(0, -s);
            ctx.bezierCurveTo(s * 0.9, -s * 1.45, s * 2.0, -s * 0.2, 0, s * 1.5);
            ctx.bezierCurveTo(-s * 2.0, -s * 0.2, -s * 0.9, -s * 1.45, 0, -s);
            ctx.closePath();

            ctx.fillStyle = `rgba(${r}, ${g}, ${b}, ${alpha})`;
            ctx.fill();

            // Glow/shadow
            ctx.shadowBlur = Math.max(0, 14 * alpha);
            ctx.shadowColor = `rgba(${r}, ${g}, ${b}, ${Math.max(0.08, alpha * 0.6)})`;

            ctx.restore();
        }
    }

    // Create an explosion/firework at (x,y)
    function createExplosion(x, y, color) {
        // Very small chance to spawn 1-2 particles; otherwise zero to keep trail sparse
        const spawnChance = Math.random();
        if (spawnChance > 1) return; // 50% chance to spawn any particles
        const count = 1 + Math.floor(Math.random() * 1); // 1-2 particles when spawning
        for (let i = 0; i < count; i++) {
            if (particles.length > 120) break; // lower global cap for performance
            const angle = Math.random() * Math.PI * 2;
            // Slightly lower speeds so hearts stay near the cursor
            const speed = Math.random() * 1.6 + 0.6;
            const vx = Math.cos(angle) * speed;
            const vy = Math.sin(angle) * speed;
            particles.push(new Particle(x, y, vx, vy, color));
        }
    }

    // Throttle explosions on move to avoid creating too many fireworks
    let lastSpawn = 0;
    const SPAWN_THROTTLE_MS = 220; // min time between explosions on move (reduced density)

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        updateColorAt(mouseX, mouseY);

        const now = Date.now();
        if (now - lastSpawn > SPAWN_THROTTLE_MS) {
            // small chance to create a large explosion; otherwise small burst
            const color = { r: currentColor.r, g: currentColor.g, b: currentColor.b };
            createExplosion(mouseX, mouseY, color);
            lastSpawn = now;
        }
    });

    // Also spawn particles on touchmove so touch devices (mobile/tablet) show the trail
    document.addEventListener('touchmove', (e) => {
        if (!e.touches || e.touches.length === 0) return;
        const t = e.touches[0];
        mouseX = t.clientX;
        mouseY = t.clientY;
        updateColorAt(mouseX, mouseY);
        const now = Date.now();
        if (now - lastSpawn > SPAWN_THROTTLE_MS) {
            const color = { r: currentColor.r, g: currentColor.g, b: currentColor.b };
            createExplosion(mouseX, mouseY, color);
            lastSpawn = now;
        }
    }, { passive: true });

    // Also trigger fireworks on click/tap for a more fireworks-like feel
    document.addEventListener('click', (e) => {
        const x = e.clientX;
        const y = e.clientY;
        updateColorAt(x, y);
        const color = { r: currentColor.r, g: currentColor.g, b: currentColor.b };
        createExplosion(x, y, color);
    });
    document.addEventListener('touchstart', (e) => {
        if (!e.touches || e.touches.length === 0) return;
        const t = e.touches[0];
        updateColorAt(t.clientX, t.clientY);
        const color = { r: currentColor.r, g: currentColor.g, b: currentColor.b };
        createExplosion(t.clientX, t.clientY, color);
    }, { passive: true });

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.shadowBlur = 0;

        for (let i = particles.length - 1; i >= 0; i--) {
            particles[i].update();
            particles[i].draw();

            if (particles[i].life <= 0 || particles[i].size <= 0.1) {
                particles.splice(i, 1);
            }
        }

        requestAnimationFrame(animate);
    }

    animate();

    window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });

    // On small screens the canvas is hidden via CSS. Enable it briefly when the user scrolls
    // or touches so the trail is visible during interaction, then hide after inactivity.
    if (window.innerWidth <= 1024) {
        // Ensure canvas starts hidden (CSS may already do this)
        canvas.style.display = 'none';

        let hideTimer = null;

        const showCanvasTemporarily = () => {
            // Show canvas (inline style overrides media query)
            canvas.style.display = 'block';

            // Clear previous timer
            if (hideTimer) clearTimeout(hideTimer);

            // Hide after 2000ms of no scroll/touch
            hideTimer = setTimeout(() => {
                canvas.style.display = 'none';
            }, 2000);
        };

        window.addEventListener('scroll', showCanvasTemporarily, { passive: true });
        window.addEventListener('touchmove', showCanvasTemporarily, { passive: true });
    }
}

// Typewriter Effect for Couple Names
function initTypewriterEffect() {
    const element = document.getElementById('coupleNames');
    if (!element) return;

    const text = element.getAttribute('data-text');
    if (!text) return;

    let index = 0;
    const speed = 100; // milliseconds per character
    const startDelay = 0; // No delay needed (monogram animation disabled)

    setTimeout(() => {
        element.textContent = '';
        element.style.opacity = '1';

        function type() {
            if (index < text.length) {
                const char = text.charAt(index);
                if (char === '\n') {
                    element.innerHTML += '<br>';
                } else {
                    element.innerHTML += char;
                }
                index++;
                setTimeout(type, speed);
            }
        }

        type();
    }, startDelay);
}

// Scroll Reveal Animations
function initScrollReveal() {
    const revealElements = document.querySelectorAll('.reveal-on-scroll, .reveal-slide-left, .reveal-slide-right, .reveal-scale');
    
    if (revealElements.length === 0) return;

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(el => {
        revealObserver.observe(el);
    });
}

// Update RSVP Stats with animations
function updateRSVPStats(stats) {
    const totalGuests = stats.total || 0;
    const confirmed = stats.confirmed || 0;
    const pending = stats.pending || 0;
    const declined = stats.declined || 0;
    
    // Calculate percentages
    const confirmedPercent = totalGuests > 0 ? Math.round((confirmed / totalGuests) * 100) : 0;
    const pendingPercent = totalGuests > 0 ? Math.round((pending / totalGuests) * 100) : 0;
    const declinedPercent = totalGuests > 0 ? Math.round((declined / totalGuests) * 100) : 0;
    
    // Update numbers with animation
    animateValue('totalGuests', 0, totalGuests, 1500);
    animateValue('confirmedGuests', 0, confirmed, 1500);
    animateValue('pendingRsvps', 0, pending, 1500);
    animateValue('declinedGuests', 0, declined, 1500);
    
    // Update percentages
    setTimeout(() => {
        const confirmedPercentEl = document.getElementById('confirmedPercentage');
        const pendingPercentEl = document.getElementById('pendingPercentage');
        const declinedPercentEl = document.getElementById('declinedPercentage');
        
        if (confirmedPercentEl) confirmedPercentEl.textContent = confirmedPercent + '%';
        if (pendingPercentEl) pendingPercentEl.textContent = pendingPercent + '%';
        if (declinedPercentEl) declinedPercentEl.textContent = declinedPercent + '%';
        
        // Update progress bars
        const confirmedProgress = document.getElementById('confirmedProgress');
        const pendingProgress = document.getElementById('pendingProgress');
        const declinedProgress = document.getElementById('declinedProgress');
        
        if (confirmedProgress) confirmedProgress.style.width = confirmedPercent + '%';
        if (pendingProgress) pendingProgress.style.width = pendingPercent + '%';
        if (declinedProgress) declinedProgress.style.width = declinedPercent + '%';
    }, 500);
}

// Animate number counting
function animateValue(elementId, start, end, duration) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 16);
}

// Initialize stats animation on scroll
if (document.querySelector('.rsvp-stats-section')) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Fetch real stats from API and animate
                fetch('rsvp_stats.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.stats) {
                            updateRSVPStats({
                                total: data.stats.total_seats,
                                confirmed: data.stats.confirmed_seats,
                                pending: data.stats.pending_seats,
                                declined: data.stats.declined_seats
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching RSVP stats:', error);
                    });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    
    observer.observe(document.querySelector('.rsvp-stats-section'));
}

// Export functions for testing (if needed)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        initializeWebsite,
        startCountdown,
        showModal,
        hideModal,
        openLightbox,
        closeLightbox,
        initBackgroundMusic,
        updateRSVPStats
    };
}

// Splash screen handlers
function initSplash() {
    const splash = document.getElementById('splash');
    if (!splash) return;

    // If user has already seen the splash this session (or previously), skip showing it
    try {
        const seen = localStorage.getItem('splashSeen');
        if (seen === 'true') {
            // immediately hide splash and don't block scroll
            splash.classList.add('splash-hidden');
            splash.setAttribute('aria-hidden', 'true');
            return;
        }
    } catch (err) {
        // localStorage may be unavailable; ignore
    }

    // Hide splash after window load or when user clicks/taps
    const hide = () => {
        splash.classList.add('splash-hidden');
        // remove from accessibility tree
        splash.setAttribute('aria-hidden', 'true');
        // ensure body scroll is enabled
        document.body.classList.remove('no-scroll');
        try {
            localStorage.setItem('splashSeen', 'true');
        } catch (err) {
            // ignore
        }
    };

    // Prevent background scroll while splash is visible
    document.body.classList.add('no-scroll');

    // Configurable splash duration (ms)
    const SPLASH_DURATION_MS = 1200;
    // Maximum total time before hiding splash (2.5 seconds)
    const MAX_SPLASH_TIME_MS = 2500;

    // Set a maximum timeout to ensure splash doesn't stay longer than 2.5 seconds
    const maxTimeout = setTimeout(hide, MAX_SPLASH_TIME_MS);

    window.addEventListener('load', () => {
        // Respect reduced-motion preference: skip delay if user prefers reduced motion
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            clearTimeout(maxTimeout);
            hide();
            return;
        }

        // small delay so user sees the logo briefly
        setTimeout(() => {
            clearTimeout(maxTimeout); // Clear the max timeout since we're hiding now
            hide();
        }, SPLASH_DURATION_MS);
    });

    splash.addEventListener('click', () => {
        clearTimeout(maxTimeout);
        hide();
    });
    splash.addEventListener('touchstart', () => {
        clearTimeout(maxTimeout);
        hide();
    }, { passive: true });
}

// Sakura petals animation (falling petals)
function initSakura() {
    if (typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return; // avoid animation for users who prefer reduced motion
    }

    const containerId = 'sakuraContainer';
    let container = document.getElementById(containerId);
    if (!container) {
        container = document.createElement('div');
        container.id = containerId;
        container.className = 'sakura-container';
        document.body.appendChild(container);
    }

    const petals = [];
    const MAX_PETALS = 15; // increased cap for denser petals

    function spawnPetal() {
        if (petals.length >= MAX_PETALS) return;

        const el = document.createElement('div');
        el.className = 'sakura-petal';
        container.appendChild(el);

        const vw = Math.max(document.documentElement.clientWidth || 0, window.innerWidth || 0);
        const vh = Math.max(document.documentElement.clientHeight || 0, window.innerHeight || 0);

        // petal initial properties
        const startX = Math.random() * vw;
        const startY = -20 - Math.random() * 60; // start slightly above view
    // Use the provided sakura image and make petals small
    const size = (10 + Math.random() * 8); // 10 - 18px
    el.style.width = `${Math.round(size)}px`;
    el.style.height = `${Math.round(size)}px`;
    el.style.backgroundImage = "url('imgs/sakura.png')";

        // motion properties
        const vx = (Math.random() - 0.5) * 0.3 * (Math.random() * 1.5); // slow horizontal drift
        const vy = 0.4 + Math.random() * 0.6; // vertical speed
        const sway = 0.5 + Math.random() * 1.5; // sway magnitude
        const rot = Math.random() * 360;
        const rotSpeed = (Math.random() - 0.5) * 2; // degrees per frame-ish

        const life = 8000 + Math.random() * 9000; // ms
        const birth = performance.now();

        const petal = { el, x: startX, y: startY, vx, vy, sway, rot, rotSpeed, size, life, birth };
        el.style.left = `${startX}px`;
        el.style.top = `${startY}px`;
        petals.push(petal);
    }

    // spawn initial set (bigger burst)
    for (let i = 0; i < 20; i++) {
        setTimeout(spawnPetal, i * 160);
    }

    // continuous spawn (more frequent)
    const spawnInterval = setInterval(() => {
        spawnPetal();
    }, 350);

    // animation loop
    let rafId = null;

    function animate(now) {
        for (let i = petals.length - 1; i >= 0; i--) {
            const p = petals[i];
            const age = now - p.birth;

            // Update position using a combination of vy and horizontal sway
            p.x += p.vx * (1 + age / 8000);
            p.y += p.vy * (1 + age / 9000);

            // sway effect
            const swayX = Math.sin((age / 1000) * (0.5 + p.sway)) * (20 + p.sway * 12);
            p.el.style.transform = `translate(${Math.round(p.x + swayX)}px, ${Math.round(p.y)}px) rotate(${p.rot}deg)`;

            // rotate gradually
            p.rot += p.rotSpeed;

            // fade near end of life
            const lifeProgress = age / p.life;
            if (lifeProgress > 0.85) {
                p.el.style.opacity = String(Math.max(0, 1 - (lifeProgress - 0.85) / 0.15));
            }

            // Remove when below viewport or past life
            if (p.y > (window.innerHeight + 200) || age > p.life + 2000) {
                p.el.remove();
                petals.splice(i, 1);
            }
        }

        rafId = requestAnimationFrame(animate);
    }

    rafId = requestAnimationFrame(animate);

    // cleanup
    window.addEventListener('beforeunload', () => {
        clearInterval(spawnInterval);
        if (rafId) cancelAnimationFrame(rafId);
    });
}