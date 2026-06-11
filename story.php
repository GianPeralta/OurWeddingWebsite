<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Page-specific variables
$page_title = 'Our Story';
$page_description = 'Journey with ' . COUPLE_NAME_1 . ' and ' . COUPLE_NAME_2 . ' through their prenup moments and the unforgettable proposal.';

/**
 * Retrieve a curated set of story images.
 *
 * @param string $directory Absolute path containing the assets.
 * @param string $urlPrefix Public path prefix for src attributes.
 * @param int    $limit     Number of images to return.
 * @return array<int, string>
 */
function get_story_images(string $directory, string $urlPrefix, int $limit = 4): array
{
    if (!is_dir($directory)) {
        return [];
    }

    $pattern = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}';
    $images = glob($pattern, GLOB_BRACE) ?: [];

    if (empty($images)) {
        return [];
    }

    natsort($images);
    $images = array_slice(array_values($images), 0, $limit);

    return array_map(static function (string $imagePath) use ($urlPrefix): string {
        return $urlPrefix . basename($imagePath);
    }, $images);
}

$prenupDir = __DIR__ . '/imgs/prenup/';
$proposalDir = __DIR__ . '/imgs/proposal/';

$prenupImages = get_story_images($prenupDir, 'imgs/prenup/', 5);

$preferredPrenupImages = [
    'imgs/prenup/BP2_8724.jpg',
    'imgs/prenup/BP2_8926.jpg',
    'imgs/prenup/BP2_9341.jpg',
    'imgs/prenup/BP2_9422.jpg',
];

$availablePreferred = array_values(array_filter($preferredPrenupImages, static function (string $relativePath) use ($prenupDir): bool {
    return file_exists($prenupDir . basename($relativePath));
}));

if (!empty($availablePreferred)) {
    $prenupImages = $availablePreferred;
}

if (empty($prenupImages)) {
    $prenupImages = get_story_images(__DIR__ . '/imgs/', 'imgs/', 5);
}

$proposalImages = get_story_images($proposalDir, 'imgs/proposal/', 4);

// Include header
include 'includes/header.php';
?>

    <!-- Story Hero Section -->
    <section class="page-hero story-hero story-hero-reimagined">
        <div class="hero-content">
            <div class="hero-text fade-in">
                <h1 class="hero-title">Our Story</h1>
                <div class="hero-divider"></div>
            </div>
        </div>
        <div class="hero-bg-overlay"></div>
    </section>

    <!-- Proposal Chapter -->
    <section class="story-chapter story-chapter-proposal">
        <div class="container">
            <div class="story-split story-split-proposal">
                <div class="story-media">
                    <div class="story-video-frame">
                        <iframe src="https://www.youtube.com/embed/zbCL9pIl8go?si=u5igWROYH0lMKNXe" title="Our Proposal Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"></iframe>
                    </div>
                    <?php if (!empty($proposalImages)): ?>
                        <div class="story-media-gallery">
                            <?php 
                            $proposalDisplay = array_slice($proposalImages, 0, 3);
                            $proposalTotal = count($proposalImages);
                            foreach ($proposalDisplay as $index => $imageUrl): 
                                $isLastItem = ($index === 2);
                            ?>
                                <figure class="story-media-item<?php echo $isLastItem ? ' has-see-more' : ''; ?>">
                                    <a href="gallery.php?tab=proposal" aria-label="View more proposal photos in the gallery">
                                        <img src="<?php echo e($imageUrl); ?>" alt="Proposal memory <?php echo $index + 1; ?>" loading="lazy">
                                        <?php if ($isLastItem): ?>
                                        <span class="see-more-overlay">
                                            <span class="see-more-text">See More</span>
                                            <span class="see-more-icon">→</span>
                                        </span>
                                        <?php endif; ?>
                                    </a>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="story-split-content">
                    <span class="story-eyebrow">The Proposal</span>
                    <h2 class="story-heading">A Midday Promise Amid Baguio Pines</h2>
                    <p class="story-text">High noon on February 18, 2024 at Camp John Hay, Gian’s sisters whisked Arnemie away with a casual stroll while he gathered their families under the pine canopy. When she turned back, there he was—on one knee—flanked by their parents holding a hand-painted “Will you marry me?” banner that shimmered in the daylight.</p>
                    <p class="story-text">Hidden just beyond the trees, a violinist played the softest rendition of their song, the melody floating between laughter, happy tears, and the quiet gasp that slipped from Arnemie’s lips. She answered with a tearful embrace that said everything, sealing a surprise orchestrated with love, intention, and every heartbeat of the people closest to them.</p>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Prenup Chapter -->
    <section class="story-chapter story-chapter-prenup">
        <div class="container">
            <div class="story-split story-split-prenup">
                <div class="story-split-content">
                    <span class="story-eyebrow">Prenup Sessions</span>
                    <h2 class="story-heading">Framing Forever in La Union's Breeze</h2>
                    <p class="story-text">Our prenup took us on a joyful road trip—from a cozy tree-lined camp near the beach, to a sunlit shoreline, all the way to Patio by Balai Norte in San Juan, La Union. Each scene told a piece of our story: the seaside breeze threading through the camp, the barefoot laughter by the water, and the coastal elegance of Patio by Balai Norte as dusk settled in.</p>
                    <p class="story-text">The camera caught playful spins beneath towering trees, gentle embraces framed by rolling waves, and elegant strolls through the hotel halls and beside the pool. Every setting echoed who we are—adventurous, grounded, and always choosing each other.</p>
                    
                </div>
                <div class="story-gallery">
                    <?php if (!empty($prenupImages)): ?>
                        <div class="story-mosaic story-mosaic-3">
                            <?php 
                            $prenupDisplay = array_slice($prenupImages, 0, 3);
                            foreach ($prenupDisplay as $index => $imageUrl): 
                                $highlightClass = ($index === 0) ? ' is-highlight' : '';
                                $isLastItem = ($index === 2);
                            ?>
                                <figure class="story-mosaic-item<?php echo $highlightClass; ?><?php echo $isLastItem ? ' has-see-more' : ''; ?>">
                                    <a href="gallery.php?tab=prenup" aria-label="View more prenup photos in the gallery">
                                        <img src="<?php echo e($imageUrl); ?>" alt="Prenup moment <?php echo $index + 1; ?>" loading="lazy">
                                        <?php if ($isLastItem): ?>
                                        <span class="see-more-overlay">
                                            <span class="see-more-text">See More</span>
                                            <span class="see-more-icon">→</span>
                                        </span>
                                        <?php endif; ?>
                                    </a>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="story-gallery-empty">
                            <p>Our prenup gallery is being polished. Come back soon for the finished collection.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing Note -->
    <section class="story-closing">
        <div class="container">
            <div class="story-closing-card">
                <p class="story-closing-text">From the playful twirls of our prenup shoot to the quiet, breathtaking pause of our proposal, these chapters capture the heart of our journey. The next page is our wedding day—and we cannot wait to share it with you.</p>
                <span class="story-closing-signoff">With love,<br><?php echo e(COUPLE_NAME_1 . ' & ' . COUPLE_NAME_2); ?></span>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
