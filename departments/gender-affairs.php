<?php
// Bootstrap: load config and helpers so get_setting() and DB are available
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

// Page configuration
$page_title = "Gender Affairs Department - Federal Ministry of Women Affairs";
$department_name = "Gender Affairs";
$show_maintenance_notice = false; // Set to true if you want to show maintenance notice

// Include header
include '../components/header.php';
?>

<!-- Department Title Bar -->
<section class="department-title-bar text-white py-4" style="background: linear-gradient(135deg, #013a04 0%, #025a06 100%); margin-top: 0; padding-top: 3rem !important;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-2 fw-bold" style="color: #ffffff !important; font-size: 1.5rem !important; display: block !important; opacity: 1 !important; visibility: visible !important;"><?php echo $department_name; ?> Department</h1>
                <p class="mb-0" style="font-size: 0.85rem; line-height: 1.3; max-width: 650px; margin: 0 auto;">Promoting gender equality and mainstreaming gender perspectives in policies, programs, and development initiatives.</p>
            </div>
        </div>
    </div>
</section>
