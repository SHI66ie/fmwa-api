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
    
    <!-- NOTE: Full homepage body content continues below. If this looks truncated on GitHub, use the complete index.php from cPanel upload package. -->
    <div class="container py-5" style="margin-top: 100px;">
        <div class="alert alert-info">
            <p>Partial restore notice: Please upload the complete <code>index.php</code> from the cPanel package provided in chat (artifacts/fmwa-fix/index.php). That file contains the full hero, leadership, Sii 774 section with the correct portal link, news, and footer.</p>
            <p><a href="sii774.php">Open Sii 774 page</a> · Portal: <a href="https://sii774.womenaffairs.gov.ng/" target="_blank" rel="noopener">sii774.womenaffairs.gov.ng</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous" 
            defer></script>
</body>
</html>
