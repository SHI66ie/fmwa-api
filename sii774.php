<?php
require_once 'config.php';
require_once 'includes/helpers.php';

$site_name = get_setting('site_name', 'Federal Ministry of Women Affairs');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sii 774 Grants for Women - Federal Ministry of Women Affairs</title>
    <meta name="description" content="Social Impact Interventions (Sii) – 774: Non-repayable grants of ₦50,000 to ₦10 million for Nigerian women to start or grow a business, equip a cooperative or switch to clean cooking gas.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/2025_07_14_13_42_IMG_2808.PNG">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/department-navigation.css">
    <link rel="stylesheet" href="css/logo-position-fix.css?v=1.1">
    <link rel="stylesheet" href="css/welcome-banner.css">
    <link rel="stylesheet" href="css/visitor-counter.css">
    
    <!-- Include components -->
    <?php include_once 'includes/js-config.php'; ?>
    <script src="js/include-components.js" defer></script>
    
    <style>
        body {
            padding-top: 120px;
        }
        
        .page-hero {
            background: linear-gradient(135deg, #013a04 0%, #025a06 100%);
            color: white;
            padding: 60px 0 50px;
            margin-bottom: 0;
        }
        
        .page-hero h1 {
            font-weight: 700;
            margin-bottom: 12px;
        }
        
        .page-hero .lead {
            opacity: 0.95;
            max-width: 720px;
        }
        
        .content-section {
            padding: 50px 0;
        }
        
        .section-title {
            color: #013a04;
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #ffc107;
        }
        
        .section-title.text-center:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #013a04;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        
        .feature-card .icon {
            font-size: 2.4rem;
            color: #013a04;
            margin-bottom: 16px;
        }
        
        .feature-card h4 {
            color: #013a04;
            font-weight: 600;
            margin-bottom: 12px;
            font-size: 1.15rem;
        }
        
        .grant-tier {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 22px;
            height: 100%;
            border-left: 4px solid #ffc107;
        }
        
        .grant-tier h5 {
            color: #013a04;
            font-weight: 600;
        }
        
        .cta-box {
            background: linear-gradient(135deg, #013a04 0%, #025a06 100%);
            color: white;
            border-radius: 14px;
            padding: 40px 30px;
            text-align: center;
        }
        
        .cta-box .btn-warning {
            color: #013a04;
            font-weight: 600;
        }
        
        .highlight-badge {
            display: inline-block;
            background: #ffc107;
            color: #013a04;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
        
        .stat-item {
            text-align: center;
            padding: 18px 10px;
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #013a04;
            display: block;
        }
        
        .stat-label {
            color: #555;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .process-step {
            text-align: center;
            padding: 20px 15px;
        }
        
        .process-step .step-num {
            width: 48px;
            height: 48px;
            background: #013a04;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 14px;
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            .page-hero {
                padding: 40px 0 30px;
            }
            .page-hero h1 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation inserted by js/include-components.js -->

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <span class="highlight-badge"><i class="fas fa-hand-holding-heart me-1"></i> Official Programme</span>
            <h1>Social Impact Interventions (Sii) – 774</h1>
            <p class="lead mb-3">When she rises, Nigeria rises.</p>
            <p class="mb-4 opacity-90" style="max-width: 680px;">Non-repayable grants of ₦50,000 to ₦10 million for Nigerian women to start or grow a business, equip a cooperative, or switch to clean cooking gas — delivered across all 774 local government areas.</p>
            <a href="https://sii774.ng/" target="_blank" rel="noopener noreferrer" class="btn btn-warning btn-lg me-2 mb-2">
                <i class="fas fa-external-link-alt me-2"></i>Visit Official Site – sii774.ng
            </a>
            <a href="https://sii774.ng/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-lg mb-2">Apply Now</a>
        </div>
    </section>

    <!-- Key Facts -->
    <section class="content-section bg-light">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">774</span>
                        <span class="stat-label">Local Government Areas</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">₦10m</span>
                        <span class="stat-label">Largest Grant (non-repayable)</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">Free</span>
                        <span class="stat-label">To Apply – No Agents</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">Direct</span>
                        <span class="stat-label">Payment to Your Account</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Sii -->
    <section class="content-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="section-title">About Sii 774</h2>
                    <p class="lead">Social Impact Interventions (Sii) – 774 is the Federal Ministry of Women Affairs and Social Development’s flagship initiative for women, children, families and vulnerable people, especially in underserved communities.</p>
                    <p>From 2025 to 2028 it invests in economic inclusion, education, leadership and community resilience in all 774 local government areas. <strong>Sii Grants for Women</strong> put capital directly in women’s hands.</p>
                    <p>The programme aligns fully with the Ministry’s mandate to empower women, promote gender equality, and ensure that women are drivers of household and community growth across Nigeria.</p>
                </div>
                <div class="col-lg-5">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-quote-left"></i></div>
                        <p class="mb-3 fst-italic">“We must empower women, not just for their sake, but for the sake of our entire nation. When we have empowered families, communities are viable.”</p>
                        <p class="mb-0 fw-semibold text-success">— His Excellency, Bola Ahmed Tinubu, GCFR<br><small class="text-muted">President of the Federal Republic of Nigeria</small></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why it matters / Pillars -->
    <section class="content-section bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Nine Areas, One Mission</h2>
            <p class="text-center text-muted mb-5 mx-auto" style="max-width: 700px;">Sii brings the Ministry’s work for women, children and families together. Grants are currently open in three of the nine areas.</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-briefcase"></i></div>
                        <h4>Empower Her <span class="badge bg-success ms-1">Grants Open</span></h4>
                        <p class="mb-0">Grants, incubation, mentorship and market access for women entrepreneurs, artisans and creatives — from first-time vendors to growing enterprises.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-seedling"></i></div>
                        <h4>WAVE 774 <span class="badge bg-success ms-1">Grants Open</span></h4>
                        <p class="mb-0">Women Agro Value Expansion: processing hubs, inputs, machinery, storage and market links for women in farming and agro-processing.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-fire"></i></div>
                        <h4>PowerHer 774 <span class="badge bg-success ms-1">Grants Open</span></h4>
                        <p class="mb-0">Clean, affordable energy for homes and businesses — supporting the switch from firewood or kerosene to LPG and other clean solutions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-laptop"></i></div>
                        <h4>Digit Her</h4>
                        <p class="mb-0">Digital skills, devices, digital finance and online selling for women and girls.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-shield-alt"></i></div>
                        <h4>Her Safeguard</h4>
                        <p class="mb-0">Maternal and menstrual health, and protection and support for survivors of violence.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-landmark"></i></div>
                        <h4>SheRuns</h4>
                        <p class="mb-0">Leadership training and mentorship for women in politics, public service and traditional institutions.</p>
                    </div>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">Other pillars include Her SafeHaven, FutureNow and Families First — covering safe spaces, child protection and family support.</p>
        </div>
    </section>

    <!-- How it works -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">How It Works</h2>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="process-step">
                        <div class="step-num">1</div>
                        <h5>Register</h5>
                        <p class="small text-muted mb-0">Fill the online form in about 15 minutes. Your answers save as you go.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="process-step">
                        <div class="step-num">2</div>
                        <h5>Upload Documents</h5>
                        <p class="small text-muted mb-0">Add the PDFs required for your grant category (max 300 KB each).</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="process-step">
                        <div class="step-num">3</div>
                        <h5>Verification & Review</h5>
                        <p class="small text-muted mb-0">NIN, BVN and bank account are confirmed; applications are assessed fairly.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="process-step">
                        <div class="step-num">4</div>
                        <h5>Payment</h5>
                        <p class="small text-muted mb-0">Approved grants go by electronic transfer straight to your own bank account.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eligibility & Safety -->
    <section class="content-section bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h2 class="section-title">Who Can Apply</h2>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Female Nigerian citizens aged 18 or older</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Valid NIN and BVN</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Active Nigerian bank account in your legal name</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Resident in any of the 774 LGAs (36 states + FCT)</li>
                    </ul>
                    <p class="mt-3"><strong>Important:</strong> Applying is completely free. No official, agent or association may ask you for money to apply, to be shortlisted, or to receive your grant. Report anyone who does.</p>
                </div>
                <div class="col-lg-6">
                    <div class="feature-card">
                        <div class="icon"><i class="fas fa-info-circle"></i></div>
                        <h4>Aligned with FMWA Mandate</h4>
                        <p>Sii 774 advances the Ministry’s core responsibilities: women’s economic empowerment, gender equality, social protection, and inclusive development. It puts capital, skills and clean energy solutions directly into the hands of women so they can lift their households and communities.</p>
                        <p class="mb-0 small text-muted">Delivered through Women Empowerment Hubs, shared programme data, technical working groups and private-sector partnerships.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="content-section">
        <div class="container">
            <div class="cta-box">
                <h2 class="mb-3">Your business can grow with Sii</h2>
                <p class="lead mb-4 opacity-90">Applying takes about 15 minutes and is free. No one may charge you to apply.</p>
                <a href="https://sii774.ng/" target="_blank" rel="noopener noreferrer" class="btn btn-warning btn-lg px-4 me-2 mb-2">
                    <i class="fas fa-external-link-alt me-2"></i>Go to sii774.ng
                </a>
                <a href="https://sii774.ng/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-lg px-4 mb-2">Start Application</a>
                <p class="mt-4 mb-0 small opacity-75">An official programme of the Federal Ministry of Women Affairs and Social Development</p>
            </div>
        </div>
    </section>

    <!-- Footer will be inserted by components -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
