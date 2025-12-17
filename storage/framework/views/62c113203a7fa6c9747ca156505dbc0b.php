<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($job->title); ?> - JobPortal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <?php
        use Illuminate\Support\Str;
        $relatedJobs = \App\Models\Job::where('id', '!=', $job->id)->limit(3)->get();
    ?>
    
    <style>
        <?php echo $__env->make('partials._header_footer_styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: #333;
        }
        
        /* ===== HERO SECTION WITH IMAGE ===== */
        .hero-section {
            position: relative;
            min-height: 350px;
            background: linear-gradient(to right, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.2) 100%),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .hero-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 50px;
            position: relative;
            z-index: 2;
        }
        
        /* Logo */
        .hero-logo {
            margin-bottom: 80px;
        }
        
        .hero-logo svg {
            width: 80px;
            height: 80px;
            fill: white;
        }
        
        /* Navigation Buttons */
        .hero-nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #333;
            padding: 16px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .btn-back svg {
            width: 18px;
            height: 18px;
        }
        
        .btn-apply-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 16px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }
        
        .btn-apply-hero:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 64, 175, 0.4);
        }
        
        .btn-apply-hero svg {
            width: 18px;
            height: 18px;
        }
        
        /* Curved White Section */
        .hero-curve {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: white;
            border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px 80px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 60px;
        }
        
        /* Left Column - Job Details */
        .job-details {
            padding-top: 20px;
        }
        
        .job-title {
            font-size: 52px;
            font-weight: 600;
            color: #1a1a1a;
            line-height: 1.15;
            margin-bottom: 25px;
            text-transform: lowercase;
        }
        
        .job-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 35px;
        }
        
        .job-tag {
            display: inline-block;
            background: white;
            color: #333;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #d0d0d0;
        }
        
        .job-intro {
            font-size: 16px;
            color: #333;
            line-height: 1.8;
            margin-bottom: 35px;
        }
        
        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            display: block;
        }
        
        .section-content {
            font-size: 16px;
            color: #334155;
            line-height: 1.85;
            margin-bottom: 35px;
        }
        
        .section-content p {
            margin-bottom: 0;
        }
        
        .section-content .intro-text {
            margin-bottom: 25px;
        }
        
        .section-content ul {
            list-style: none;
            margin-top: 0;
        }
        
        .section-content li {
            position: relative;
            padding-left: 22px;
            margin-bottom: 10px;
            color: #334155;
            line-height: 1.7;
            font-size: 15px;
        }
        
        .section-content li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #1e293b;
            font-size: 18px;
            font-weight: bold;
        }
        
        /* Note Section */
        .note-section {
            font-size: 15px;
            font-style: italic;
            color: #334155;
            line-height: 1.8;
            margin-bottom: 40px;
            position: relative;
        }
        
        /* Benefits Badge */
        .benefits-badge-container {
            position: relative;
            margin-bottom: 40px;
        }
        
        .benefits-badge {
            position: absolute;
            right: -80px;
            top: -120px;
            width: 180px;
            height: 180px;
            background: #fff5eb;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            /* Starburst effect */
            clip-path: polygon(50% 0%, 61% 11%, 75% 5%, 80% 20%, 95% 25%, 88% 39%, 100% 50%, 88% 61%, 95% 75%, 80% 80%, 75% 95%, 61% 89%, 50% 100%, 39% 89%, 25% 95%, 20% 80%, 5% 75%, 12% 61%, 0% 50%, 12% 39%, 5% 25%, 20% 20%, 25% 5%, 39% 11%);
        }
        
        .benefits-badge-text {
            font-size: 20px;
            font-weight: 700;
            color: #1e40af;
            line-height: 1.2;
        }
        
        .benefits-badge-emojis {
            font-size: 22px;
            margin-top: 5px;
        }
        
        .benefits-arrow {
            position: absolute;
            right: 0;
            top: 50px;
            width: 60px;
            height: 80px;
        }
        
        .benefits-arrow svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: #1e40af;
            stroke-width: 3;
        }
        
        /* Divider */
        .section-divider {
            width: 100%;
            height: 1px;
            background: #e5e7eb;
            margin: 30px 0;
        }
        
        /* Accordion Sections */
        .accordion-section {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .accordion-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 25px 0;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .accordion-title {
            font-size: 18px;
            font-weight: 500;
            color: #1e40af;
        }
        
        .accordion-icon {
            width: 24px;
            height: 24px;
            color: #1e40af;
            transition: transform 0.3s;
        }
        
        .accordion-section.active .accordion-icon {
            transform: rotate(180deg);
        }
        
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .accordion-section.active .accordion-content {
            max-height: 500px;
        }
        
        .accordion-content-inner {
            padding-bottom: 25px;
        }
        
        .accordion-content ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .accordion-content li {
            position: relative;
            padding-left: 22px;
            margin-bottom: 10px;
            color: #334155;
            line-height: 1.7;
            font-size: 15px;
        }
        
        .accordion-content li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #1e293b;
            font-size: 18px;
            font-weight: bold;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        
        .btn-apply {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .btn-apply:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .btn-apply svg {
            width: 18px;
            height: 18px;
        }
        
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #333;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            border: 1.5px solid #d0d0d0;
            transition: all 0.2s;
        }
        
        .btn-secondary:hover {
            border-color: #333;
        }
        
        .btn-secondary svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== RIGHT SIDEBAR - TEAM ===== */
        .team-sidebar {
            padding-top: 20px;
        }
        
        .team-card {
            text-align: left;
            position: sticky;
            top: 30px;
            padding-left: 40px;
        }
        
        .team-photo {
            width: 220px;
            height: 260px;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #e0e0e0 0%, #f5f5f5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .team-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .team-name {
            font-size: 32px;
            font-weight: 400;
            color: #1e40af;
            margin-bottom: 0;
            line-height: 1.2;
        }
        
        .team-surname {
            font-size: 32px;
            font-weight: 400;
            color: #1e40af;
            margin-bottom: 15px;
            line-height: 1.2;
        }
        
        .team-role {
            font-size: 16px;
            color: #1e40af;
            margin-bottom: 25px;
            line-height: 1.5;
            font-weight: 400;
        }
        
        .team-divider {
            width: 100%;
            height: 1px;
            background: #e5e5e5;
            margin-bottom: 25px;
        }
        
        .team-linkedin {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #1e40af;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 20px;
            transition: opacity 0.2s;
        }
        
        .team-linkedin:hover {
            opacity: 0.8;
        }
        
        .team-linkedin svg {
            width: 22px;
            height: 22px;
            fill: #1e40af;
        }
        
        .team-phone {
            display: flex;
            align-items: center;
            gap: 0;
            color: #1e293b;
            font-weight: 400;
            font-size: 16px;
        }
        
        .team-profile-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1e40af;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            margin-top: 20px;
        }
        
        .team-profile-link:hover {
            text-decoration: underline;
        }
        
        .team-profile-link svg {
            width: 16px;
            height: 16px;
        }
        
        /* ===== RELATED JOBS ===== */
        .related-section {
            background: #fff5eb;
            padding: 80px 0;
        }
        
        .related-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
        }
        
        .related-title {
            font-size: 34px;
            font-weight: 400;
            font-style: italic;
            color: #1e40af;
            margin-bottom: 50px;
            text-align: center;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .related-card {
            background: white;
            border-radius: 25px;
            padding: 35px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            min-height: 380px;
        }
        
        .related-card:hover {
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transform: translateY(-5px);
        }
        
        .related-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .related-tag {
            background: white;
            border: 1px solid #d0d0d0;
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 12px;
            color: #333;
            font-weight: 400;
        }
        
        .related-card-title {
            font-size: 26px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 18px;
            text-transform: lowercase;
            line-height: 1.3;
        }
        
        .related-card-desc {
            font-size: 15px;
            color: #444;
            line-height: 1.7;
            margin-bottom: 25px;
            flex-grow: 1;
        }
        
        .related-btn-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 16px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
            align-self: flex-start;
        }
        
        .related-btn-more:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .related-btn-more svg {
            width: 18px;
            height: 18px;
        }
        
        .related-btn-more svg {
            width: 16px;
            height: 16px;
        }
        
        /* ===== TESTIMONIALS ===== */
        .testimonials-section {
            background: linear-gradient(135deg, #ff8c00 0%, #1e40af 100%);
            padding: 70px 0;
            position: relative;
        }
        
        .testimonials-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
        }
        
        .testimonials-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        
        .testimonials-title {
            font-size: 26px;
            font-weight: 600;
            color: white;
        }
        
        .google-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 25px;
            border: 2px solid white;
            border-radius: 50px;
            transition: all 0.2s;
        }
        
        .google-link:hover {
            background: white;
            color: #1e40af;
        }
        
        .google-link svg {
            width: 16px;
            height: 16px;
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        
        .testimonial-card {
            background: linear-gradient(145deg, #ffc451 0%, #ff9f1c 30%, #ff8c00 100%);
            border-radius: 18px;
            padding: 25px;
            color: white;
        }
        
        .testimonial-stars {
            font-size: 14px;
            margin-bottom: 12px;
            letter-spacing: 2px;
        }
        
        .testimonial-text {
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 15px;
        }
        
        .testimonial-author {
            font-weight: 600;
            font-size: 13px;
            text-align: right;
        }
        
        /* ===== CTA ===== */
        .cta-section {
            background: #f5f5f5;
            padding: 70px 0;
            text-align: center;
        }
        
        .cta-title {
            font-size: 32px;
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 35px;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .cta-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .cta-btn-primary:hover {
            background: #1e3a8a;
        }
        
        .cta-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #333;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            border: 2px solid #333;
            transition: all 0.2s;
        }
        
        .cta-btn-secondary:hover {
            background: #333;
            color: white;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: linear-gradient(135deg, #ff8c00 0%, #1e40af 100%);
            padding: 60px 50px 40px;
            position: relative;
        }
        
        .footer-inner {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .back-to-top {
            position: absolute;
            top: 30px;
            right: 50px;
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
        }
        
        .back-to-top svg {
            width: 24px;
            height: 24px;
            stroke: #1e40af;
        }
        
        .footer-top {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 40px;
        }
        
        .footer-brand .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            text-decoration: none;
        }
        
        .footer-logo-icon svg {
            width: 45px;
            height: 45px;
            fill: white;
        }
        
        .footer-logo-name {
            color: white;
            font-size: 26px;
            font-weight: 700;
        }
        
        .footer-logo-tagline {
            color: rgba(255,255,255,0.8);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .footer-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .footer-btn-phone {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #1e40af;
            padding: 12px 22px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
        }
        
        .footer-btn-job {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: white;
            padding: 12px 22px;
            border: 2px solid white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
        }
        
        .footer-btn-job:hover {
            background: white;
            color: #1e40af;
        }
        
        .social-links {
            display: flex;
            gap: 20px;
        }
        
        .social-links a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
        }
        
        .social-links svg {
            width: 18px;
            height: 18px;
        }
        
        .footer-col h4 {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col li {
            margin-bottom: 12px;
        }
        
        .footer-col a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }
        
        .footer-col a:hover {
            text-decoration: underline;
        }
        
        .footer-bottom {
            padding-top: 25px;
            color: white;
            font-size: 14px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .header-inner {
                padding: 0 30px !important;
            }
            
            .header-left {
                gap: 30px !important;
            }
            
            .nav-links {
                display: none !important;
            }
            
            .header-right .nav-link {
                display: none !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
            
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .team-sidebar {
                order: -1;
            }
            
            .team-card {
                position: relative;
                top: 0;
            }
            
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }
        
        @media (max-width: 992px) {
            .header-inner {
                padding: 0 20px !important;
            }
            
            .header-left {
                gap: 20px !important;
            }
            
            .logo-text {
                display: none !important;
            }
            
            .header-right .nav-link {
                display: none !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
            
            .hero-content {
                padding: 35px 30px;
            }
            
            .hero-section {
                min-height: 300px;
            }
            
            .main-content {
                padding: 0 30px 60px;
            }
        }
        
        @media (max-width: 768px) {
            /* Header Responsive */
            .top-bar {
                justify-content: center !important;
                flex-wrap: wrap !important;
            }
            
            .top-tab {
                padding: 10px 16px !important;
                font-size: 12px !important;
                flex: 1 !important;
                text-align: center !important;
            }
            
            .header {
                padding: 12px 0 !important;
            }
            
            .header-inner {
                padding: 0 15px !important;
            }
            
            .header-left {
                gap: 12px !important;
            }
            
            .logo-icon {
                width: 40px !important;
                height: 40px !important;
            }
            
            .logo-icon span {
                font-size: 20px !important;
            }
            
            .logo-text {
                display: none !important;
            }
            
            .logo-name {
                font-size: 20px !important;
            }
            
            .header-right {
                gap: 8px !important;
            }
            
            .header-btn {
                padding: 8px 14px !important;
                font-size: 12px !important;
            }
            
            .btn-register {
                display: none !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
            
            .hero-section {
                min-height: 280px;
            }
            
            .hero-content {
                padding: 25px 20px;
            }
            
            .hero-logo {
                margin-bottom: 40px;
            }
            
            .hero-logo svg {
                width: 50px;
                height: 50px;
            }
            
            .hero-nav {
                flex-direction: column;
                gap: 12px;
            }
            
            .btn-back, .btn-apply-hero {
                width: 100%;
                justify-content: center;
                padding: 14px 28px;
                font-size: 14px;
            }
            
            .btn-back svg, .btn-apply-hero svg {
                width: 16px;
                height: 16px;
            }
            
            .hero-curve {
                height: 60px;
            }
            
            .main-content {
                padding: 0 20px 50px;
                gap: 40px;
            }
            
            .job-details {
                padding-top: 15px;
            }
            
            .job-title {
                font-size: 32px;
                margin-bottom: 20px;
            }
            
            .job-tags {
                gap: 8px;
                margin-bottom: 25px;
            }
            
            .job-tag {
                padding: 8px 16px;
                font-size: 12px;
            }
            
            .job-intro {
                font-size: 15px;
                margin-bottom: 25px;
            }
            
            .section-title {
                font-size: 16px;
                margin-bottom: 8px;
            }
            
            .section-content {
                font-size: 15px;
                margin-bottom: 25px;
            }
            
            .section-content li {
                font-size: 14px;
            }
            
            .note-section {
                font-size: 14px;
                margin-bottom: 30px;
            }
            
            .team-card {
                padding: 0;
                padding-left: 0;
                text-align: center;
            }
            
            .team-photo {
                width: 100%;
                max-width: 300px;
                height: 350px;
                margin: 0 auto 20px;
            }
            
            .team-name,
            .team-surname {
                font-size: 28px;
            }
            
            .team-role {
                font-size: 15px;
                margin-bottom: 20px;
            }
            
            .team-linkedin {
                justify-content: center;
                font-size: 14px;
            }
            
            .team-phone {
                justify-content: center;
                font-size: 15px;
            }
            
            .team-profile-link {
                justify-content: center;
                font-size: 13px;
            }
            
            .related-section {
                padding: 60px 0;
            }
            
            .related-inner {
                padding: 0 20px;
            }
            
            .related-title {
                font-size: 30px;
                margin-bottom: 40px;
            }
            
            .related-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .related-card {
                padding: 30px;
                min-height: auto;
            }
            
            .related-card-title {
                font-size: 24px;
            }
            
            .related-card-desc {
                font-size: 14px;
            }
            
            .related-btn-more {
                padding: 14px 30px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }
            
            .testimonials-section {
                padding: 60px 0;
            }
            
            .testimonials-inner {
                padding: 0 20px;
            }
            
            .testimonials-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .testimonials-title {
                font-size: 24px;
            }
            
            .google-link {
                padding: 12px 24px;
                font-size: 13px;
                width: 100%;
                justify-content: center;
            }
            
            .testimonials-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .testimonial-card {
                padding: 22px;
            }
            
            .testimonial-text {
                font-size: 12px;
            }
            
            .cta-section {
                padding: 60px 20px;
            }
            
            .cta-title {
                font-size: 28px;
                margin-bottom: 30px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 12px;
            }
            
            .cta-btn-primary,
            .cta-btn-secondary {
                padding: 16px 35px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }
            
            .benefits-badge-container {
                margin-bottom: 30px;
            }
            
            .benefits-badge {
                position: relative;
                right: 0;
                top: 0;
                width: 150px;
                height: 150px;
                margin: 0 auto 20px;
            }
            
            .benefits-badge-text {
                font-size: 18px;
            }
            
            .benefits-badge-emojis {
                font-size: 20px;
            }
            
            .benefits-arrow {
                display: none;
            }
            
            .accordion-header {
                padding: 22px 0;
            }
            
            .accordion-title {
                font-size: 17px;
            }
            
            .section-divider {
                margin: 25px 0;
            }
            
            .footer-top {
                grid-template-columns: 1fr;
            }
            
            .footer {
                padding: 50px 25px 30px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 12px;
                margin-top: 35px;
            }
            
            .btn-apply, .btn-secondary {
                width: 100%;
                justify-content: center;
                padding: 16px 35px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 576px) {
            /* Header Responsive */
            .top-bar {
                padding: 0 !important;
            }
            
            .top-tab {
                padding: 8px 12px !important;
                font-size: 11px !important;
            }
            
            .header {
                padding: 10px 0 !important;
            }
            
            .header-inner {
                padding: 0 12px !important;
            }
            
            .header-left {
                gap: 10px !important;
            }
            
            .logo-icon {
                width: 36px !important;
                height: 36px !important;
            }
            
            .logo-icon span {
                font-size: 18px !important;
            }
            
            .logo-name {
                font-size: 18px !important;
            }
            
            .header-right {
                gap: 6px !important;
            }
            
            .header-btn {
                padding: 8px 12px !important;
                font-size: 11px !important;
            }
            
            .mobile-menu-toggle {
                padding: 6px !important;
            }
            
            .mobile-menu-toggle svg {
                width: 20px !important;
                height: 20px !important;
            }
            
            .hero-section {
                min-height: 250px;
            }
            
            .hero-content {
                padding: 20px 15px;
            }
            
            .hero-logo {
                margin-bottom: 30px;
            }
            
            .hero-logo svg {
                width: 45px;
                height: 45px;
            }
            
            .btn-back, .btn-apply-hero {
                padding: 12px 24px;
                font-size: 13px;
            }
            
            .hero-curve {
                height: 50px;
            }
            
            .main-content {
                padding: 0 15px 40px;
                gap: 30px;
            }
            
            .job-title {
                font-size: 28px;
                margin-bottom: 18px;
            }
            
            .job-tags {
                gap: 6px;
                margin-bottom: 20px;
            }
            
            .job-tag {
                padding: 7px 14px;
                font-size: 11px;
            }
            
            .job-intro {
                font-size: 14px;
                margin-bottom: 20px;
            }
            
            .section-title {
                font-size: 15px;
            }
            
            .section-content {
                font-size: 14px;
                margin-bottom: 20px;
            }
            
            .team-card {
                padding: 0;
                padding-left: 0;
                text-align: center;
            }
            
            .team-photo {
                width: 100%;
                max-width: 280px;
                height: 320px;
                margin: 0 auto 20px;
            }
            
            .team-name,
            .team-surname {
                font-size: 24px;
            }
            
            .team-role {
                font-size: 14px;
                margin-bottom: 20px;
            }
            
            .team-linkedin {
                justify-content: center;
                font-size: 14px;
            }
            
            .team-phone {
                justify-content: center;
                font-size: 15px;
            }
            
            .team-profile-link {
                justify-content: center;
                font-size: 13px;
            }
            
            .related-section {
                padding: 50px 0;
            }
            
            .related-inner {
                padding: 0 20px;
            }
            
            .related-title {
                font-size: 28px;
                margin-bottom: 35px;
            }
            
            .related-card {
                padding: 25px;
                min-height: auto;
            }
            
            .related-card-title {
                font-size: 22px;
            }
            
            .related-card-desc {
                font-size: 14px;
            }
            
            .related-btn-more {
                padding: 14px 28px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }
            
            .testimonials-section {
                padding: 50px 0;
            }
            
            .testimonials-inner {
                padding: 0 20px;
            }
            
            .testimonials-title {
                font-size: 22px;
            }
            
            .google-link {
                padding: 10px 20px;
                font-size: 13px;
                width: 100%;
                justify-content: center;
            }
            
            .testimonial-card {
                padding: 20px;
            }
            
            .testimonial-text {
                font-size: 12px;
            }
            
            .cta-section {
                padding: 50px 20px;
            }
            
            .cta-title {
                font-size: 26px;
                margin-bottom: 25px;
            }
            
            .cta-btn-primary,
            .cta-btn-secondary {
                padding: 14px 30px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }
            
            .benefits-badge-container {
                margin-bottom: 30px;
            }
            
            .benefits-badge {
                position: relative;
                right: 0;
                top: 0;
                width: 140px;
                height: 140px;
                margin: 0 auto 20px;
            }
            
            .benefits-badge-text {
                font-size: 16px;
            }
            
            .benefits-badge-emojis {
                font-size: 18px;
            }
            
            .benefits-arrow {
                display: none;
            }
            
            .accordion-header {
                padding: 20px 0;
            }
            
            .accordion-title {
                font-size: 16px;
            }
            
            .section-divider {
                margin: 25px 0;
            }
        }
        
        @media (max-width: 480px) {
            /* Header Responsive */
            .top-tab {
                padding: 8px 10px !important;
                font-size: 10px !important;
            }
            
            .header {
                padding: 8px 0 !important;
            }
            
            .header-inner {
                padding: 0 10px !important;
            }
            
            .header-left {
                gap: 8px !important;
            }
            
            .logo-icon {
                width: 32px !important;
                height: 32px !important;
            }
            
            .logo-icon span {
                font-size: 16px !important;
            }
            
            .logo-name {
                font-size: 16px !important;
            }
            
            .header-right {
                gap: 4px !important;
            }
            
            .header-btn {
                padding: 7px 10px !important;
                font-size: 10px !important;
            }
            
            .mobile-menu-toggle {
                padding: 5px !important;
            }
            
            .mobile-menu-toggle svg {
                width: 18px !important;
                height: 18px !important;
            }
            
            .mobile-menu-content {
                width: 100% !important;
                max-width: 100vw !important;
            }
            
            .hero-section {
                min-height: 220px;
            }
            
            .hero-content {
                padding: 18px 12px;
            }
            
            .hero-logo svg {
                width: 40px;
                height: 40px;
            }
            
            .btn-back, .btn-apply-hero {
                padding: 11px 20px;
                font-size: 12px;
            }
            
            .main-content {
                padding: 0 12px 35px;
            }
            
            .job-title {
                font-size: 24px;
            }
            
            .job-tag {
                padding: 6px 12px;
                font-size: 10px;
            }
            
            .job-intro,
            .section-content {
                font-size: 13px;
            }
            
            .team-photo {
                max-width: 100%;
                height: 280px;
            }
            
            .team-name,
            .team-surname {
                font-size: 20px;
            }
            
            .team-role {
                font-size: 13px;
            }
            
            .related-section {
                padding: 40px 0;
            }
            
            .related-inner {
                padding: 0 15px;
            }
            
            .related-title {
                font-size: 24px;
                margin-bottom: 30px;
            }
            
            .related-card {
                padding: 20px;
            }
            
            .related-card-title {
                font-size: 20px;
            }
            
            .related-card-desc {
                font-size: 13px;
            }
            
            .related-btn-more {
                padding: 12px 24px;
                font-size: 13px;
            }
            
            .testimonials-section {
                padding: 40px 0;
            }
            
            .testimonials-inner {
                padding: 0 15px;
            }
            
            .testimonials-title {
                font-size: 20px;
            }
            
            .google-link {
                padding: 9px 18px;
                font-size: 12px;
            }
            
            .testimonial-card {
                padding: 18px;
            }
            
            .testimonial-text {
                font-size: 11px;
            }
            
            .cta-section {
                padding: 40px 15px;
            }
            
            .cta-title {
                font-size: 22px;
                margin-bottom: 20px;
            }
            
            .cta-btn-primary,
            .cta-btn-secondary {
                padding: 12px 25px;
                font-size: 13px;
            }
            
            .benefits-badge {
                width: 120px;
                height: 120px;
            }
            
            .benefits-badge-text {
                font-size: 14px;
            }
            
            .benefits-badge-emojis {
                font-size: 16px;
            }
            
            .accordion-header {
                padding: 18px 0;
            }
            
            .accordion-title {
                font-size: 15px;
            }
            
            .accordion-content-inner {
                padding-bottom: 18px;
            }
            
            .action-buttons {
                margin-top: 30px;
            }
            
            .btn-apply,
            .btn-secondary {
                padding: 14px 30px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Hero Section with Image -->
<section class="hero-section">
    <div class="hero-content">
        <!-- Logo -->
        <div class="hero-logo">
            <!-- <svg viewBox="0 0 100 100">
                <circle cx="50" cy="25" r="15" fill="white"/>
                <path d="M30 45 L50 65 L70 45 L65 40 L50 55 L35 40 Z" fill="white"/>
                <path d="M25 75 L50 95 L75 75 L70 70 L50 85 L30 70 Z" fill="white"/>
            </svg> -->
        </div>
        
        <!-- Navigation Buttons -->
        <div class="hero-nav">
            <a href="<?php echo e(route('candidates')); ?>" class="btn-back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                Back to jobs
            </a>
            <a href="<?php echo e(route('apply_job', $job->id)); ?>" class="btn-apply-hero">
                Apply now
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    
    <!-- Curved Bottom -->
    <div class="hero-curve"></div>
</section>

<!-- Main Content -->
<div class="main-content">
    <!-- Left - Job Details -->
    <div class="job-details">
        <h1 class="job-title"><?php echo e(strtolower($job->title)); ?></h1>
        
        <div class="job-tags">
            <?php if($job->location): ?>
            <span class="job-tag"><?php echo e(strtolower($job->location)); ?></span>
            <?php endif; ?>
            <?php if($job->type): ?>
            <span class="job-tag"><?php echo e(strtolower($job->type)); ?></span>
            <?php endif; ?>
            <?php if($job->salary): ?>
            <span class="job-tag"><?php echo e($job->salary); ?></span>
            <?php endif; ?>
        </div>
        
        <?php
            $descLines = array_filter(array_map('trim', explode("\n", $job->description ?? '')));
            $intro = count($descLines) > 0 ? array_shift($descLines) : '';
        ?>
        
        <?php if($intro): ?>
        <p class="job-intro"><?php echo e($intro); ?></p>
        <?php endif; ?>
        
        <!-- About the Role -->
        <div class="section-content">
            <p class="section-title">About the Role:</p>
            <p class="intro-text">As a <?php echo e($job->title); ?>, you will play a pivotal role in our client's team. This position involves working in a collaborative and fast-paced environment where teamwork and dedication are highly valued. The successful candidate will join a hardworking and supportive team that takes pride in achieving goals together.</p>
        </div>
        
        <!-- What we're looking for -->
        <div class="section-content">
            <p class="section-title">What we're looking for:</p>
            <ul>
                <?php if(count($descLines) > 0): ?>
                    <?php $__currentLoopData = $descLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($line); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                <li>Previous experience using RF scanning</li>
                <li>Picking and packing products according to order specifications</li>
                <li>Collaborating with team members to ensure efficient workflow</li>
                <li>Maintaining a positive and inclusive team culture</li>
                <li>Contributing to a safe and productive work environment</li>
                <li>Adhering to quality standards and company policies</li>
                <li>Inward and outwards goods experience</li>
                <li>Great attitude!</li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- What's in it for you -->
        <div class="section-content">
            <p class="section-title">What's in it for you:</p>
            <ul>
                <li><?php echo e($job->salary ?? '$24.00 + depending on experience'); ?></li>
                <li>Monday to Friday shifts</li>
                <li>Various <?php echo e($job->location ?? 'Auckland'); ?> locations</li>
                <li>Meet different people who are part of the cool teams you'll work with!</li>
            </ul>
        </div>
        
        <!-- Benefits Badge -->
        <div class="benefits-badge-container">
            <div class="benefits-badge">
                <span class="benefits-badge-text">amazing<br>benefits!</span>
                <span class="benefits-badge-emojis">🤑🍕✈️</span>
            </div>
            <div class="benefits-arrow">
                <svg viewBox="0 0 60 80">
                    <path d="M50 5 Q 55 40, 30 70 L 25 60 M 30 70 L 40 65" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
        
        <!-- Note -->
        <p class="note-section">If you're interested please apply today! Please Note - All applicants for this position must pass a Pre-employment drug and alcohol test and MOJ check.</p>
        
        <!-- Divider -->
        <div class="section-divider"></div>
        
        <!-- Accordion: What is on offer? -->
        <div class="accordion-section" id="accordion-offer">
            <div class="accordion-header" onclick="toggleAccordion('accordion-offer')">
                <span class="accordion-title">What is on offer?</span>
                <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            <div class="accordion-content">
                <div class="accordion-content-inner">
                    <ul>
                        <li><?php echo e($job->salary ?? 'Competitive pay rates'); ?></li>
                        <li>Weekly pay</li>
                        <li>Health & Safety gear provided</li>
                        <li>Ongoing training and development</li>
                        <li>Friendly and supportive team environment</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Accordion: To be successful you will need -->
        <div class="accordion-section" id="accordion-success">
            <div class="accordion-header" onclick="toggleAccordion('accordion-success')">
                <span class="accordion-title">To be successful you will need</span>
                <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            <div class="accordion-content">
                <div class="accordion-content-inner">
                    <ul>
                        <li>Relevant experience in <?php echo e(strtolower($job->type ?? 'the field')); ?></li>
                        <li>Strong communication skills</li>
                        <li>Ability to work in a team</li>
                        <li>Reliable transportation to <?php echo e($job->location ?? 'work location'); ?></li>
                        <li>Positive attitude and willingness to learn</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="<?php echo e(route('apply_job', $job->id)); ?>" class="btn-apply">
                Apply now
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="<?php echo e(route('contact')); ?>" class="btn-secondary">
                Ask a question
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    
    <!-- Right - Team Sidebar -->
    <div class="team-sidebar">
        <div class="team-card">
            <div class="team-photo">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80" alt="Recruitment Consultant">
            </div>
            <div class="team-name">Our</div>
            <div class="team-surname">Team</div>
            <p class="team-role">Recruitment Consultant<br><?php echo e($job->type ?? 'Full-time'); ?> - <?php echo e($job->location ?? 'Various Locations'); ?></p>
            
            <div class="team-divider"></div>
            
            <a href="<?php echo e(route('contact')); ?>" class="team-linkedin">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Contact Us
            </a>
            
            <div class="team-phone"><?php echo e($job->salary ?? 'Competitive Salary'); ?></div>
            
            <a href="<?php echo e(route('contact')); ?>" class="team-profile-link">
                Ask a Question
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>

<!-- Related Jobs -->
<?php if($relatedJobs->count() > 0): ?>
<section class="related-section">
    <div class="related-inner">
        <h2 class="related-title">more jobs you may be interested in...</h2>
        
        <div class="related-grid">
            <?php $__currentLoopData = $relatedJobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedJob): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="related-card">
                <div class="related-tags">
                    <?php if($relatedJob->location): ?>
                    <span class="related-tag"><?php echo e(strtolower($relatedJob->location)); ?></span>
                    <?php endif; ?>
                    <?php if($relatedJob->type): ?>
                    <span class="related-tag"><?php echo e(strtolower($relatedJob->type)); ?></span>
                    <?php endif; ?>
                    <span class="related-tag">contract or temp</span>
                </div>
                <h3 class="related-card-title"><?php echo e(strtolower($relatedJob->title)); ?></h3>
                <p class="related-card-desc"><?php echo e(Str::limit($relatedJob->description, 150)); ?></p>
                <a href="<?php echo e(route('view_job', $relatedJob->id)); ?>" class="related-btn-more">
                    More info
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<section class="testimonials-section">
    <div class="testimonials-inner">
        <div class="testimonials-header">
            <h2 class="testimonials-title">what our candidates say about us</h2>
            <a href="#" class="google-link">
                Read our Google Reviews
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">★ ★ ★ ★ ★</div>
                <p class="testimonial-text">Thanks to Rachel for helping me get a job and a career path. Such good communication. Always helpful and always there. Love working with them !!</p>
                <span class="testimonial-author">Darsh Preet</span>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★ ★ ★ ★ ★</div>
                <p class="testimonial-text">Crazy good place to find work, staff are friendly and professional. A huge thanks to Rachel, she genuinely cares about you.</p>
                <span class="testimonial-author">Jimmy Ngumo</span>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★ ★ ★ ★ ★</div>
                <p class="testimonial-text">One of the best agencies I've been to. Found me a great job where I'm guaranteed 40+ hours a week!</p>
                <span class="testimonial-author">Brayden Wilson</span>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <h2 class="cta-title">ready to join the trade assist team?</h2>
    <div class="cta-buttons">
        <a href="<?php echo e(route('apply_job', $job->id)); ?>" class="cta-btn-primary">
            Let's get started
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
        <a href="#" class="cta-btn-secondary">
            Read our FAQs
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

<!-- Footer -->
<!-- <footer class="footer">
    <a href="#" class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </a>
    
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="/" class="footer-logo">
                    <div class="footer-logo-icon">
                        <svg viewBox="0 0 50 50" fill="white">
                            <circle cx="25" cy="12" r="8"/>
                            <path d="M15 22h20c3 0 5 2 5 5v15c0 2-1 3-3 3H13c-2 0-3-1-3-3V27c0-3 2-5 5-5z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="footer-logo-name">JobPortal</div>
                        <div class="footer-logo-tagline">Staffing + Recruitment</div>
                    </div>
                </a>
                
                <div class="footer-buttons">
                    <a href="tel:0800999599" class="footer-btn-phone">
                        0800 999 599
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="<?php echo e(route('candidates')); ?>" class="footer-btn-job">
                        Let's find you a job
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                
                <div class="social-links">
                    <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg> facebook</a>
                    <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg> instagram</a>
                    <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg> linkedin</a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Why Us?</h4>
                <ul>
                    <li><a href="#">Benefits & Perks</a></li>
                    <li><a href="#">Candidate Care</a></li>
                    <li><a href="#">Testimonials</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>About Us</h4>
                <ul>
                    <li><a href="#">About JobPortal</a></li>
                    <li><a href="#">Branch Locations</a></li>
                    <li><a href="#">Latest News</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Help & Support</h4>
                <ul>
                    <li><a href="/contact">Get in touch</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            © <?php echo e(date('Y')); ?> JobPortal New Zealand
        </div>
    </div>
</footer> -->

<script>
function toggleAccordion(id) {
    const section = document.getElementById(id);
    section.classList.toggle('active');
}
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/view_job.blade.php ENDPATH**/ ?>