<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Gallery';
$page_description = 'View our beautiful collection of photos from our journey together';

// Include header
include 'includes/header.php';
?>

    <!-- Gallery Hero Section -->
    <section class="page-hero gallery-hero">
        <div class="hero-content">
            <div class="hero-text fade-in">
                <h1 class="hero-title">Our Gallery</h1>
                <p class="hero-subtitle">Capturing moments from our journey together</p>
                <div class="hero-divider"></div>
            </div>
        </div>
        <div class="hero-bg-overlay"></div>
    </section>

    <?php
    /**
     * Helper to gather gallery images with graceful fallbacks.
     *
     * @param string $directory Absolute path to scan.
     * @param string $urlPrefix Relative URL prefix for the images.
     * @return array<int, string> Array of image URLs relative to the web root.
     */
    function get_gallery_images(string $directory, string $urlPrefix): array
    {
        if (!is_dir($directory)) {
            return [];
        }

        $pattern = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}';
        $images = glob($pattern, GLOB_BRACE) ?: [];

        if (empty($images)) {
            return [];
        }

        // Natural sort ensures files like 1.jpg appear before 10.jpg
        natsort($images);

        $relativeImages = [];
        foreach ($images as $imagePath) {
            $relativeImages[] = $urlPrefix . basename($imagePath);
        }

        return array_values($relativeImages);
    }

    $prenupDir = __DIR__ . '/imgs/prenup/';
    $proposalDir = __DIR__ . '/imgs/proposal/';

    $prenupImages = get_gallery_images($prenupDir, 'imgs/prenup/');

    // Fallback to root imgs folder if dedicated prenup directory is not used yet.
    if (empty($prenupImages)) {
        $prenupImages = get_gallery_images(__DIR__ . '/imgs/', 'imgs/');
    }

    $proposalImages = get_gallery_images($proposalDir, 'imgs/proposal/');
    $hasProposalImages = !empty($proposalImages);
    ?>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-toggle" role="tablist" aria-label="Gallery categories">
                <button type="button" class="gallery-toggle-btn active" data-target="prenup" aria-pressed="true">Prenup</button>
                <button type="button" class="gallery-toggle-btn" data-target="proposal" aria-pressed="false"<?php echo $hasProposalImages ? '' : ' disabled aria-disabled="true"'; ?>>Proposal</button>
            </div>

            <!-- Prenup Gallery Grid -->
            <div class="gallery-grid active" data-gallery="prenup">
                <?php if (!empty($prenupImages)): ?>
                    <?php foreach ($prenupImages as $index => $imageUrl): ?>
                        <div class="gallery-item" data-category="prenup">
                            <?php $placeholder = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='14'%3E%3Crect width='100%25' height='100%25' fill='%23E9E4E6'/%3E%3C/svg%3E"; ?>
                            <img src="<?php echo $placeholder; ?>" data-src="<?php echo e($imageUrl); ?>" alt="Prenup Photo <?php echo $index + 1; ?>" class="image-lazy" loading="lazy">
                            <div class="gallery-overlay">
                                <div class="gallery-info">
                                    <h3>Prenup Photo <?php echo $index + 1; ?></h3>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="gallery-empty-state">
                        <p>No prenup photos available just yet. Check back soon!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Proposal Gallery Grid -->
            <div class="gallery-grid" data-gallery="proposal">
                <div class="proposal-video-card">
                    <div class="proposal-video-wrapper">
                        <iframe src="https://www.youtube.com/embed/zbCL9pIl8go?si=u5igWROYH0lMKNXe" title="Our Proposal Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"></iframe>
                    </div>
                    <div class="proposal-video-caption">
                        <h3>Our Forever Began Here</h3>
                        <p>Press play to relive the beautiful moment Gian asked Arnemie to spend a lifetime together.</p>
                    </div>
                </div>
                <?php if ($hasProposalImages): ?>
                    <?php foreach ($proposalImages as $index => $imageUrl): ?>
                        <div class="gallery-item" data-category="proposal">
                            <?php $placeholder = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='14'%3E%3Crect width='100%25' height='100%25' fill='%23E9E4E6'/%3E%3C/svg%3E"; ?>
                            <img src="<?php echo $placeholder; ?>" data-src="<?php echo e($imageUrl); ?>" alt="Proposal Photo <?php echo $index + 1; ?>" class="image-lazy" loading="lazy">
                            <div class="gallery-overlay">
                                <div class="gallery-info">
                                    <h3>Proposal Photo <?php echo $index + 1; ?></h3>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="gallery-empty-state">
                        <p>Proposal photos are coming soon. Stay tuned for the big moment!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Special Thanks Section (only for Prenup tab) -->
    <div id="special-thanks-wrapper" data-gallery="prenup">
        <section class="special-thanks-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Special Thanks</h2>
                    <div class="section-divider"></div>
                    <p class="section-subtitle">To the amazing team who captured our prenuptial photos</p>
                </div>
                <div class="thanks-grid">
                    <a href="https://www.facebook.com/elepisode" target="_blank" rel="noopener noreferrer" class="thanks-card thanks-card-link fade-in-up">
                        <div class="thanks-icon">✨</div>
                        <h3>Event Organizer</h3>
                        <p class="vendor-name">El Episode</p>
                    </a>
                    <a href="https://www.facebook.com/bpascualphotography" target="_blank" rel="noopener noreferrer" class="thanks-card thanks-card-link fade-in-up">
                        <div class="thanks-icon">📸</div>
                        <h3>Photography & Videography</h3>
                        <p class="vendor-name">Bpascual Photography</p>
                    </a>
                    <a href="https://www.facebook.com/joyce.acopiado" target="_blank" rel="noopener noreferrer" class="thanks-card thanks-card-link fade-in-up">
                        <div class="thanks-icon">💄</div>
                        <h3>Makeup Artist</h3>
                        <p class="vendor-name">Joyce Mendoza</p>
                    </a>
                    <a href="https://www.facebook.com/shoo.kitss" target="_blank" rel="noopener noreferrer" class="thanks-card thanks-card-link fade-in-up">
                        <div class="thanks-icon">💇</div>
                        <h3>Hair Stylist</h3>
                        <p class="vendor-name">Ja De</p>
                    </a>

                </div>
                <div class="thanks-message">
                    <p>Thank you for making our prenuptial shoot absolutely perfect and memorable! 💕</p>
                </div>
            </div>
        </section>
    </div>
    <script>
    // Toggle Special Thanks section based on active gallery tab
    document.addEventListener('DOMContentLoaded', function() {
        const thanksSection = document.getElementById('special-thanks-wrapper');
        const galleryBtns = document.querySelectorAll('.gallery-toggle-btn');
        function updateThanksVisibility() {
            const activeBtn = document.querySelector('.gallery-toggle-btn.active');
            if (activeBtn && activeBtn.dataset.target === 'prenup') {
                thanksSection.style.display = '';
            } else {
                thanksSection.style.display = 'none';
            }
        }
        galleryBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                setTimeout(updateThanksVisibility, 10);
            });
        });
        updateThanksVisibility();
    });
    </script>
 
    <!-- Photo Upload Section -->
    <section class="photo-upload-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Share Your Photos</h2>
                <div class="section-divider"></div>
                <p class="section-subtitle">Help us capture every moment by sharing your photos from our special day</p>
            </div>
            <div class="upload-content">
                <div class="upload-methods">
                    <div class="upload-method">
                        <div class="upload-icon">📱</div>
                        <h3>Instagram</h3>
                        <p>Tag us in your posts and use our wedding hashtag</p>
                        <p class="hashtag">#GianAndArnemie</p>
                    </div>
                    <div class="upload-method">
                        <div class="upload-icon">📧</div>
                        <h3>Email</h3>
                        <p>Send your favorite photos directly to us</p>
                        <p class="email-address">wedding@gianlovesnemie.com</p>
                    </div>
                    <div class="upload-method">
                        <div class="upload-icon">☁️</div>
                        <h3>Shared Album</h3>
                        <p>Access our shared photo album to upload and view all wedding photos</p>
                        <a href="#" class="upload-link">Access Album</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal (Hidden by default) -->
    <div class="lightbox-overlay" id="lightbox">
                <div class="lightbox-content" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
                    <button class="lightbox-close" id="lightbox-close" type="button" aria-label="Close photo viewer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="lightbox-media">
                        <button class="lightbox-prev" id="lightbox-prev" type="button" aria-label="View previous photo">
                            <span aria-hidden="true">&#8249;</span>
                        </button>
                        <div class="lightbox-frame">
                            <img class="lightbox-image" id="lightbox-image" src="" alt="">
                        </div>
                        <button class="lightbox-next" id="lightbox-next" type="button" aria-label="View next photo">
                            <span aria-hidden="true">&#8250;</span>
                        </button>
                    </div>
                    <div class="lightbox-info">
                        <p class="lightbox-counter" id="lightbox-counter"></p>
                        <h3 class="lightbox-title" id="lightbox-title"></h3>
                    </div>
                </div>
            </div>

<?php include 'includes/footer.php'; ?>

<script>
// Additional error handling for gallery images
window.addEventListener('error', function(e) {
    if (e.target && e.target.tagName === 'IMG') {
        console.warn('Image failed to load:', e.target.src);
    }
});

// Ensure all images are properly handled
window.addEventListener('load', function() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    images.forEach(img => {
        if (!img.complete) {
            img.style.opacity = '0.5';
        }
    });
});
</script>