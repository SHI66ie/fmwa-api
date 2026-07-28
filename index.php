<?php 
require_once 'config.php'; 
require_once 'includes/helpers.php'; 

// Fetch site-wide settings
$site_name = get_setting('site_name', 'Federal Ministry of Women Affairs');
$site_desc = get_setting('site_description', 'Official website of the Federal Ministry of Women Affairs');
$maintenance_mode = get_setting('maintenance_mode', false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" href="images/2025_07_14_13_42_IMG_2808.PNG">
    <link rel="apple-touch-icon" href="images/2025_07_14_13_42_IMG_2808.PNG">
    <link rel="manifest" href="/site.webmanifest">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    <!-- Load optimized CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/department-navigation.css">
    <link rel="stylesheet" href="css/logo-position-fix.css?v=1.1">
    <link rel="stylesheet" href="css/welcome-banner.css">
    <link rel="stylesheet" href="css/visitor-counter.css">
    
    <!-- Profile Image Fix -->
    <style>
        .profile-image-container {
            width: 200px;
            height: 250px;
            margin: 0 auto 20px auto;
            overflow: hidden;
            border-radius: 8px;
            border: 4px solid #f8f9fa;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        /* Ensure both images are the same size */
        .profile-image-container.minister .profile-image,
        .profile-image-container .profile-image {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }
        
        /* Force logo to be 100px */
        .fmwa-logo {
            height: 100px !important;
            width: auto !important;
        }
        
        .logo-divider {
            height: 80px !important;
            background-color: white !important;
        }
        
        /* Green header with white text */
        .navbar {
            background: linear-gradient(135deg, #013a04 0%, #025a06 100%) !important;
        }
        
        .navbar-brand .fmwa-navbar-title {
            color: white !important;
        }
        
        .nav-link {
            color: white !important;
        }
        
        .nav-link:hover {
            color: #ffc107 !important;
        }
        
        .navbar-toggler-icon {
            filter: invert(1);
        }
        
        /* Compact dropdown styling */
        .dropdown-menu {
            min-width: 200px !important;
            padding: 0.25rem 0 !important;
            font-size: 0.875rem !important;
            border-radius: 6px !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
        }
        
        .dropdown-item {
            padding: 0.375rem 0.75rem !important;
            font-size: 0.875rem !important;
            line-height: 1.4 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa !important;
            color: #025a06 !important;
        }
        
        @media (max-width: 768px) {
            .fmwa-logo {
                height: 70px !important;
            }
            .logo-divider {
                height: 60px !important;
            }
        }
        
        @media (max-width: 576px) {
            .fmwa-logo {
                height: 60px !important;
            }
            .logo-divider {
                height: 50px !important;
            }
        }

        /* Horizontal layout for Latest News & Updates section */
        .news-horizontal-container {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            padding: 20px 0;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #013a04 #f0f0f0;
        }

        .news-horizontal-container::-webkit-scrollbar {
            height: 8px;
        }

        .news-horizontal-container::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 4px;
        }

        .news-horizontal-container::-webkit-scrollbar-thumb {
            background-color: #013a04;
            border-radius: 4px;
        }

        .news-item-horizontal {
            flex: 0 0 300px;
        }

        .news-item-horizontal .news-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
    </style>
    
    <!-- Include components -->
    <?php include_once 'includes/js-config.php'; ?>
    <script src="js/include-components.js" defer></script>
    <script src="js/visitor-counter.js" defer></script>
    
    <!-- Include dynamic configuration for JS components -->
    <!-- Preload critical images -->
    <link rel="preload" href="images/2025_07_14_13_42_IMG_2808.PNG" as="image">
</head>
<body>
    <!-- Header will be inserted here by components/header.js -->
    
    <?php if ($maintenance_mode): ?>
    <!-- Maintenance Notice Section -->
    <div class="maintenance-banner bg-warning text-dark py-2" style="margin-top: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <div class="scrolling-text">
                        <i class="fas fa-tools"></i>
                        <strong>Notice:</strong> This website is currently under maintenance. Some features may be temporarily unavailable. We apologize for any inconvenience.
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Hero Carousel Section -->
    <?php
        // get_setting already decodes JSON type, so it returns an array directly
        $carousel_imgs = get_setting('hero_carousel_images');
        
        // Ensure it's a valid, non-empty array of strings
        if (!is_array($carousel_imgs) || empty($carousel_imgs)) {
            $carousel_imgs = [
                get_setting('carousel_image_1', 'images/2025_07_11_16_37_IMG_2804.JPG'),
                get_setting('carousel_image_2', 'images/2025_07_11_16_39_IMG_2805.JPG'),
                get_setting('carousel_image_3', 'images/2025_07_11_16_40_IMG_2806.JPG')
            ];
        }
        
        // Strip any empty/null entries that may have been saved from unfilled form slots
        $carousel_imgs = array_values(array_filter($carousel_imgs, function($v) {
            return is_string($v) && trim($v) !== '';
        }));
        
        // Final safety net
        if (empty($carousel_imgs)) {
            $carousel_imgs = ['images/2025_07_11_16_37_IMG_2804.JPG'];
        }
        
        $carousel_count = count($carousel_imgs);
    ?>
    <style>
        /* ===== MODERN HERO CAROUSEL ===== */
        .hero-carousel-wrapper {
            position: relative;
            width: 100%;
            margin-top: 80px; /* account for fixed header */
            overflow: hidden;
        }
        
        #heroCarousel .carousel-item {
            height: 520px;
            position: relative;
            overflow: hidden;
        }
        
        @media (max-width: 768px) {
            #heroCarousel .carousel-item { height: 320px; }
            .hero-carousel-wrapper { margin-top: 60px; }
        }
        
        .hero-slide-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: transform 6s ease-in-out;
            z-index: 2;
        }
        
        /* Blurred background fill behind contained image */
        .hero-slide-bg-blur {
            position: absolute;
            inset: -20px;
            width: calc(100% + 40px);
            height: calc(100% + 40px);
            object-fit: cover;
            object-position: center;
            filter: blur(20px) brightness(0.5);
            z-index: 1;
        }
        
        #heroCarousel .carousel-item.active .hero-slide-bg {
            transform: scale(1.0); /* Ken-Burns zoom-out on active */
        }
        
        .hero-slide-overlay {
            position: absolute;
            inset: 0;
            z-index: 3;
            background: linear-gradient(
                135deg,
                rgba(1, 58, 4, 0.35) 0%,
                rgba(0, 0, 0, 0.15) 50%,
                rgba(1, 58, 4, 0.35) 100%
            );
        }
        
        .hero-slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 4;
            padding: 30px 50px 40px;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            color: white;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.7s ease 0.3s;
        }
        
        #heroCarousel .carousel-item.active .hero-slide-content {
            transform: translateY(0);
            opacity: 1;
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(255, 193, 7, 0.9);
            color: #013a04;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
        
        .hero-slide-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            line-height: 1.3;
        }
        
        @media (max-width: 768px) {
            .hero-slide-content { padding: 16px 20px 24px; }
            .hero-slide-title { font-size: 1.15rem; }
        }
        
        /* Custom controls */
        #heroCarousel .carousel-control-prev,
        #heroCarousel .carousel-control-next {
            width: 52px;
            height: 52px;
            top: 50%;
            transform: translateY(-50%);
            bottom: auto;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.3s ease, background 0.3s ease;
        }
        
        .hero-carousel-wrapper:hover #heroCarousel .carousel-control-prev,
        .hero-carousel-wrapper:hover #heroCarousel .carousel-control-next {
            opacity: 1;
        }
        
        #heroCarousel .carousel-control-prev:hover,
        #heroCarousel .carousel-control-next:hover {
            background: rgba(255,255,255,0.3) !important;
        }
        
        #heroCarousel .carousel-control-prev { left: 18px; }
        #heroCarousel .carousel-control-next { right: 18px; }
        
        /* Pill indicator dots */
        #heroCarousel .carousel-indicators {
            margin-bottom: 12px;
            gap: 6px;
        }
        
        #heroCarousel .carousel-indicators [data-bs-target] {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            border: none;
            transition: all 0.3s ease;
            opacity: 1;
        }
        
        #heroCarousel .carousel-indicators .active {
            background: #ffc107;
            width: 28px;
            border-radius: 5px;
        }
        
        /* Smooth fade transition */
        #heroCarousel.carousel-fade .carousel-item {
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }
        #heroCarousel.carousel-fade .carousel-item.active { opacity: 1; }
    </style>
    
    <div class="hero-carousel-wrapper">
        <?php $duration = get_setting('hero_carousel_duration', '5000'); ?>
        <div id="heroCarousel" class="carousel carousel-fade slide" data-bs-ride="carousel" data-bs-interval="<?php echo (int)$duration; ?>">
            <!-- Indicators -->
            <?php if ($carousel_count > 1): ?>
            <div class="carousel-indicators">
                <?php for ($i = 0; $i < $carousel_count; $i++): ?>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $i; ?>"
                    <?php echo $i === 0 ? 'class="active" aria-current="true"' : ''; ?>
                    aria-label="Slide <?php echo $i + 1; ?>"></button>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
            
            <div class="carousel-inner">
                <?php foreach ($carousel_imgs as $idx => $img_src): ?>
                <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($img_src); ?>"
                         class="hero-slide-bg-blur"
                         alt="" aria-hidden="true">
                    <img src="<?php echo htmlspecialchars($img_src); ?>"
                         class="hero-slide-bg"
                         alt="FMWA Event Image <?php echo $idx + 1; ?>"
                         onerror="this.src='images/2025_07_11_16_37_IMG_2804.JPG'">
                    <div class="hero-slide-overlay"></div>
                    <div class="hero-slide-content">
                        <span class="hero-badge"><i class="fas fa-star me-1"></i> Official</span>
                        <h2 class="hero-slide-title">Federal Ministry of Women Affairs</h2>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($carousel_count > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Leadership Section -->
    <section class="leadership-section py-5">
        <?php
        // Fetch Leadership data from Settings
        $minister_name = get_setting('minister_name', 'Hajiya Imaan Sulaiman-Ibrahim');
        $minister_title = get_setting('minister_title', 'Honourable Minister');
        $minister_image = get_setting('minister_image', 'images/imaan_sulaiman.jpg');
        $minister_desc = get_setting('minister_description', 'The Honourable Minister of Women Affairs is committed to advancing gender equality and protecting women\'s rights across Nigeria.');
        
        $perm_sec_name = get_setting('perm_sec_name', 'Dr. Maryam Ismaila Keshinro');
        $perm_sec_title = get_setting('perm_sec_title', 'Permanent Secretary');
        $perm_sec_image = get_setting('perm_sec_image', 'images/2025_07_11_16_37_IMG_2803.JPG');
        $perm_sec_desc = get_setting('perm_sec_description', 'The Permanent Secretary brings extensive experience in public administration to the Ministry.');
        ?>
        <div class="container">
            <h2 class="section-title text-center mb-5">Leadership</h2>
            
            <div class="row justify-content-center">
                <!-- Minister -->
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="profile-image-container minister mx-auto">
                                <?php $m_v = file_exists($minister_image) ? filemtime($minister_image) : time(); ?>
                                <img src="<?php echo htmlspecialchars($minister_image); ?>?v=<?php echo $m_v; ?>" class="profile-image" alt="<?php echo htmlspecialchars($minister_name); ?>">
                            </div>
                            <h5 class="text-muted mb-2"><?php echo htmlspecialchars($minister_title); ?></h5>
                            <h4 class="mb-3"><?php echo htmlspecialchars($minister_name); ?></h4>
                            <p class="card-text"><?php echo htmlspecialchars($minister_desc); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Permanent Secretary -->
                <div class="col-md-5">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="profile-image-container mx-auto">
                                <?php $ps_v = file_exists($perm_sec_image) ? filemtime($perm_sec_image) : time(); ?>
                                <img src="<?php echo htmlspecialchars($perm_sec_image); ?>?v=<?php echo $ps_v; ?>" class="profile-image" alt="<?php echo htmlspecialchars($perm_sec_name); ?>">
                            </div>
                            <h5 class="text-muted mb-2"><?php echo htmlspecialchars($perm_sec_title); ?></h5>
                            <h4 class="mb-3"><?php echo htmlspecialchars($perm_sec_name); ?></h4>
                            <p class="card-text"><?php echo htmlspecialchars($perm_sec_desc); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about-section" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div id="mandate-section" class="feature-box">
                        <h3><i class="fas fa-landmark me-2"></i>Our Mandate</h3>
                        <p><?php echo htmlspecialchars(get_setting('our_mandate', 'The broad mandate of the Ministry is to advise government on Gender and Children issues...')); ?></p>
                        
                        <a href="mandate.php" class="read-more">
                            Read More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div id="vision-section" class="feature-box">
                        <h3><i class="fas fa-eye me-2"></i>Our Vision</h3>
                        <p><?php echo htmlspecialchars(get_setting('our_vision', 'To help build a Nigerian Society that guarantees equal access to social, economic and wealth creation opportunities to all...')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div id="mission-section" class="feature-box">
                        <h3><i class="fas fa-bullseye me-2"></i>Our Mission</h3>
                        <p><?php echo htmlspecialchars(get_setting('our_mission', 'To formulate, implement and monitor policies and programs that promote the advancement and empowerment of women.')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="feature-box">
                        <h3><i class="fas fa-users me-2"></i>Who We Are</h3>
                        <p>Federal Ministry of Women Affairs and Social Development was created consequent upon of the response to The United Nations agreement to establish Institutional Mechanisms for the...</p>
                        <a href="about.php" class="read-more" target="_blank" rel="noopener noreferrer">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links / Videos Panel -->
    <section class="quick-links-panel py-4 bg-light">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <?php
                // Default: always show these 3 YouTube videos
                $display_videos = [
                    ['source' => 'youtube', 'url' => 'bcVwzskL0PI', 'title' => 'Latest Announcements Video'],
                    ['source' => 'youtube', 'url' => 'DDfjkhRuLKA', 'title' => 'Upcoming Events Video'],
                    ['source' => 'youtube', 'url' => 'eq7B3EjqYuU', 'title' => 'YouTube video player']
                ];

                // Try to replace with database videos if available
                try {
                    if (isset($pdo)) {
                        $db_videos = [];
                        
                        // 1. YouTube videos from DB
                        try {
                            $stmt = $pdo->query("SELECT id, title, video_id as url, 'youtube' as source, created_at FROM youtube_videos ORDER BY created_at DESC LIMIT 6");
                            if ($stmt) { foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) { $db_videos[] = $row; } }
                        } catch (Exception $e) {}

                        // 2. Embedded videos
                        try {
                            $stmt = $pdo->query("SELECT id, title, embed_code as url, 'embed' as source, created_at FROM embed_videos ORDER BY created_at DESC LIMIT 6");
                            if ($stmt) { foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) { $db_videos[] = $row; } }
                        } catch (Exception $e) {}

                        // Only replace defaults if we actually got results from DB
                        if (!empty($db_videos)) {
                            foreach ($db_videos as &$v) {
                                $v['_ts'] = isset($v['created_at']) ? strtotime($v['created_at']) : 0;
                            }
                            unset($v);
                            usort($db_videos, function($a, $b) { return $b['_ts'] - $a['_ts']; });
                            $display_videos = array_slice($db_videos, 0, 6);
                        }
                    }
                } catch (Exception $e) {}

                // Helper to extract YouTube ID
                if (!function_exists('getYouTubeId')) {
                    function getYouTubeId($url) {
                        if (strlen($url) <= 11) return $url;
                        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
                            return $match[1];
                        }
                        return $url;
                    }
                }

                // Ensure we have exactly 6 slots
                for ($i = 0; $i < 6; $i++): 
                    $vid = $display_videos[$i] ?? null;
                ?>
                <div class="col-md-4">
                    <div class="bg-white rounded shadow-sm overflow-hidden h-100" style="<?php echo !$vid ? 'opacity: 0.3; min-height: 200px; border: 2px dashed #eee;' : ''; ?>">
                        <div class="ratio ratio-16x9 bg-dark">
                            <?php if ($vid): ?>
                                <?php if ($vid['source'] === 'youtube'): ?>
                                    <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars(getYouTubeId($vid['url'])); ?>" 
                                            title="<?php echo htmlspecialchars($vid['title'] ?? 'YouTube Video'); ?>" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allowfullscreen
                                            class="w-100">
                                    </iframe>
                                <?php elseif ($vid['source'] === 'embed'): ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                        <?php echo $vid['url']; ?>
                                    </div>
                                <?php elseif ($vid['source'] === 'uploaded'): ?>
                                    <video controls class="w-100 h-100" style="object-fit: cover;" preload="metadata">
                                        <source src="<?php echo htmlspecialchars($vid['url']); ?>" type="<?php echo htmlspecialchars($vid['mime_type'] ?? 'video/mp4'); ?>">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary">
                                    <i class="fas fa-video-slash mb-2"></i>
                                    <small>Empty Video Slot</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- News & Updates -->
    <?php
        require_once __DIR__ . '/includes/Post.php';
        $postModel = new Post();
        try {
            $latestPosts = $postModel->getPublished(4, 0);
        } catch (Exception $e) {
            $latestPosts = [];
        }
    ?>
    <section class="news-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="section-title">Latest News & Updates</h2>
                    <div class="news-horizontal-container">
                        <?php if (!empty($latestPosts)): ?>
                            <?php foreach ($latestPosts as $post): ?>
                                <?php
                                    $image = !empty($post->featured_image) ? $post->featured_image : 'latest-news/IMG-20250731-WA0019.jpg';
                                    $dateSource = !empty($post->published_at) ? $post->published_at : ($post->created_at ?? '');
                                    $dateFormatted = $dateSource ? date('F j, Y', strtotime($dateSource)) : '';
                                    $rawText = strip_tags($post->excerpt ?: ($post->content ?? ''));
                                    $rawText = trim($rawText);
                                    $excerpt = strlen($rawText) > 160 ? substr($rawText, 0, 160) . '...' : $rawText;
                                ?>
                                <div class="news-item-horizontal">
                                    <div class="news-item">
                                        <img src="<?php echo htmlspecialchars($image); ?>" loading="lazy" alt="<?php echo htmlspecialchars($post->title); ?>" class="img-fluid news-image">
                                        <?php if ($dateFormatted): ?>
                                            <span class="news-date"><i class="far fa-calendar-alt me-2"></i><?php echo htmlspecialchars($dateFormatted); ?></span>
                                        <?php endif; ?>
                                        <h4 class="news-title"><?php echo htmlspecialchars($post->title); ?></h4>
                                        <?php if ($excerpt): ?>
                                            <p><?php echo htmlspecialchars($excerpt); ?></p>
                                        <?php endif; ?>
                                        <a href="news.php?id=<?php echo (int) $post->id; ?><?php echo !empty($post->slug) ? '&amp;slug=' . urlencode($post->slug) : ''; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Fallback static items when there are no posts yet -->
                            <div class="news-item-horizontal">
                                <div class="news-item">
                                    <img src="latest-news/IMG-20250731-WA0019.jpg" loading="lazy" alt="ACTU Committee Inauguration" class="img-fluid news-image">
                                    <span class="news-date"><i class="far fa-calendar-alt me-2"></i>July 31, 2025</span>
                                    <h4 class="news-title">FMWA Inaugurates ACTU Committee to Bolster Transparency and Ethical Governance</h4>
                                    <p>In a landmark move toward institutional integrity, the Federal Ministry of Women Affairs inaugurated its Anti-Corruption and Transparency Unit (ACTU) Committee.</p>
                                    <a href="press-release-actu-inauguration.php" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="news-item-horizontal">
                                <div class="news-item">
                                    <img src="latest-news/2025-07-28at12.08.39PM.jpeg" loading="lazy" alt="Super Falcons WAFCON Victory" class="img-fluid news-image">
                                    <span class="news-date"><i class="far fa-calendar-alt me-2"></i>July 28, 2025</span>
                                    <h4 class="news-title">Women Affairs Minister Congratulates Super Falcons on Historic 10th WAFCON Victory</h4>
                                    <p>The Honourable Minister of Women Affairs, Hon. Imaan Sulaiman Ibrahim, congratulates Nigeria's Super Falcons on their record-breaking victory.</p>
                                    <a href="press-statement-super-falcons.php" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="news-item-horizontal">
                                <div class="news-item">
                                    <div class="news-placeholder" style="height: 200px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                        <i class="far fa-newspaper fa-3x mb-3"></i>
                                        <p>More News Coming Soon</p>
                                    </div>
                                    <h4 class="news-title mt-3">Stay Tuned for Updates</h4>
                                    <p>Check back later for the latest news and updates from the Federal Ministry of Women Affairs.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-3">
                        <a href="news.php" class="btn btn-success btn-sm">View all news &amp; updates</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Downloads Section -->
    <section class="downloads-section py-3 bg-light">
        <div class="container">
            <h2 class="section-title">Publications & Downloads</h2>
            <div class="row">
                <?php
                // Fetch dynamic downloads if the table exists
                try {
                    // Check if $pdo exists and is connected
                    if (isset($pdo) && $pdo) {
                        $stmt = $pdo->query("SELECT * FROM downloads ORDER BY created_at DESC");
                        $dynamicDownloads = ($stmt) ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
                    } else {
                        $dynamicDownloads = [];
                    }
                } catch (Exception $e) {
                    $dynamicDownloads = [];
                }

                if (!empty($dynamicDownloads)):
                    foreach ($dynamicDownloads as $download):
                        $file_ext = pathinfo($download['file_path'], PATHINFO_EXTENSION);
                        $iconClass = 'fa-file-pdf'; // Default
                        switch (strtolower($file_ext)) {
                            case 'doc':
                            case 'docx':
                                $iconClass = 'fa-file-word';
                                break;
                            case 'xls':
                            case 'xlsx':
                                $iconClass = 'fa-file-excel';
                                break;
                            case 'zip':
                            case 'rar':
                            case '7z':
                                $iconClass = 'fa-file-archive';
                                break;
                            case 'txt':
                            case 'csv':
                                $iconClass = 'fa-file-alt';
                                break;
                        }
                ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas <?php echo $iconClass; ?> fa-2x mb-2"></i>
                            <h5><?php echo htmlspecialchars($download['title']); ?></h5>
                            <?php if ($download['description']): ?>
                                <p class="text-muted small mb-2"><?php echo htmlspecialchars($download['description']); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo htmlspecialchars($download['file_path']); ?>" class="btn btn-outline-primary btn-sm" download>Download <?php echo strtoupper($file_ext); ?></a>
                        </div>
                    </div>
                </div>
                <?php
                    endforeach;
                else: // Fallback to hardcoded ones
                ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-pdf fa-2x mb-2"></i>
                            <h5>Public Service Rules</h5>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="alert('This file is currently being updated. Please try again later.'); return false;">Download PDF</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-word fa-2x mb-2"></i>
                            <h5>Annual Report 2024</h5>
                            <p class="text-muted small mb-2">Published: January 2025</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="alert('This file is currently being updated. Please try again later.'); return false;">Download DOC</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-excel fa-2x text-success mb-2"></i>
                            <h5>Performance Data</h5>
                            <p class="text-muted small">Q2 2025</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="alert('This file is currently being updated. Please try again later.'); return false;">Download XLS</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" id="policy-card">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-archive fa-3x text-warning mb-3"></i>
                            <h5>Policy Documents</h5>
                            <p class="text-muted small">Collection</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="alert('This file was recently edited but no file was uploaded. Please use the new Downloads tab to upload the document.'); return false;">Download PDF</a>
                        </div>
                    </div>
                </div>
                <!-- Invisible Placeholders for adding more downloadables -->
                <div class="col-md-6 col-lg-3 mb-4 d-none placeholder-download">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-pdf fa-2x mb-2 text-secondary"></i>
                            <h5>Untitled Publication 1</h5>
                            <p class="text-muted small">Placeholder</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="return false;">Download</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4 d-none placeholder-download">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-pdf fa-2x mb-2 text-secondary"></i>
                            <h5>Untitled Publication 2</h5>
                            <p class="text-muted small">Placeholder</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="return false;">Download</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4 d-none placeholder-download">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-pdf fa-2x mb-2 text-secondary"></i>
                            <h5>Untitled Publication 3</h5>
                            <p class="text-muted small">Placeholder</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="return false;">Download</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4 d-none placeholder-download">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-pdf fa-2x mb-2 text-secondary"></i>
                            <h5>Untitled Publication 4</h5>
                            <p class="text-muted small">Placeholder</p>
                            <a href="#" class="btn btn-outline-primary btn-sm" onclick="return false;">Download</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-3">
                <a href="publications.php" class="btn btn-success">View All Publications</a>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-5 text-white stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="display-4 fw-bold">50+</div>
                    <p>MDAs Served</p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="display-4 fw-bold">150K+</div>
                    <p>Public Servants</p>
                </div>
                <div class="col-md-3 col-6">
                    <div class="display-4 fw-bold">24/7</div>
                    <p>Service Delivery</p>
                </div>
                <div class="col-md-3 col-6">
                    <div class="display-4 fw-bold">100+</div>
                    <p>Training Programs</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3"><?php echo htmlspecialchars($site_name); ?></h5>
                    <p class="text-light"><?php echo htmlspecialchars(get_setting('footer_about_text', 'Empowering women and promoting gender equality across Nigeria...')); ?></p>
                    <div class="social-links mt-3">
                        <?php if ($fb = get_setting('social_facebook')): ?>
                            <a href="<?php echo htmlspecialchars($fb); ?>" class="text-light me-3" title="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($tw = get_setting('social_twitter')): ?>
                            <a href="<?php echo htmlspecialchars($tw); ?>" class="text-light me-3" title="X (Twitter)" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($ig = get_setting('social_instagram')): ?>
                            <a href="<?php echo htmlspecialchars($ig); ?>" class="text-light me-3" title="Instagram" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($yt = get_setting('social_youtube')): ?>
                            <a href="<?php echo htmlspecialchars($yt); ?>" class="text-light" title="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="mandate.php" class="text-muted text-decoration-none">Our Mandate</a></li>
                        <li class="mb-2"><a href="organogram.php" class="text-muted text-decoration-none">Organogram</a></li>
                        <li class="mb-2"><a href="publications.php" class="text-muted text-decoration-none">Publications</a></li>
                    </ul>
                </div>
                
                <!-- Departments -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Key Departments</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="departments/women-development.php" class="text-muted text-decoration-none">Women Development</a></li>
                        <li class="mb-2"><a href="departments/child-development.php" class="text-muted text-decoration-none">Child Development</a></li>
                        <li class="mb-2"><a href="departments/gender-affairs.php" class="text-muted text-decoration-none">Gender Affairs</a></li>
                        <li class="mb-2"><a href="departments/nutrition.php" class="text-muted text-decoration-none">Nutrition</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-3">Contact Us</h5>
                    <div class="contact-info">
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                            <?php echo nl2br(htmlspecialchars(get_setting('contact_address', 'Federal Secretariat Complex, Abuja'))); ?>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-phone me-2 text-warning"></i>
                            <?php echo htmlspecialchars(get_setting('contact_phone', '+234-9-461-0000')); ?>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-envelope me-2 text-warning"></i>
                            <?php echo htmlspecialchars(get_setting('contact_email', 'info@fmwa.gov.ng')); ?>
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-clock me-2 text-warning"></i>
                            <?php echo htmlspecialchars(get_setting('contact_hours', 'Mon - Fri: 8:00 AM - 4:00 PM')); ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom border-top border-secondary pt-4 mt-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">
                            &copy; <?php echo date('Y'); ?> Federal Ministry of Women Affairs. All rights reserved.
                        </p>
                        <p class="text-muted mb-0 small">
                            Developed by <a href="https://www.linkedin.com/in/yusuf-barkido-shibkau-4b975b194/" target="_blank" rel="noopener noreferrer" class="text-warning text-decoration-none">Yusuf Barkido Shibkau</a>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                        <a href="#" class="text-muted text-decoration-none me-3">Terms of Service</a>
                        <a href="#" class="text-muted text-decoration-none">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous" 
            defer></script>
    
    <!-- Custom Scripts -->
    <script>
    // Initialize components
    document.addEventListener('DOMContentLoaded', function() {
        // Remove any existing offcanvas backdrops
        document.querySelectorAll('.offcanvas-backdrop').forEach(el => el.remove());
        
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
    </script>
    
    <!-- Initialize components with defer -->
    <script defer>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        if (typeof bootstrap !== 'undefined') {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Initialize popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            popoverTriggerList.forEach(function (popoverTriggerEl) {
                new bootstrap.Popover(popoverTriggerEl);
            });
        }
    });
    </script>

    <!-- Visitor Counter Display -->
    <div id="visitor-counter"></div>

</body>
</html>
