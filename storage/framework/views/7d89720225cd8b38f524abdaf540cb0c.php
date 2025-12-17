<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Timesheets - JobPortal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        <?php echo $__env->make('partials._header_footer_styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4ff;
            color: #333;
            min-height: 100vh;
        }
        
        /* ===== HEADER ===== */
        .header {
            background: #1e3a8a !important;
            padding: 18px 0 !important;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: none !important;
        }
        
        .header-inner {
            max-width: 1400px !important;
            margin: 0 auto;
            padding: 0 50px !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo-icon {
            width: 50px !important;
            height: 50px !important;
            background: #1e40af !important;
            border-radius: 50% !important;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #3b82f6 !important;
        }
        
        .logo-icon span {
            font-size: 28px !important;
            font-weight: 800 !important;
            color: white !important;
        }
        
        .logo-icon svg {
            width: 30px;
            height: 30px;
            fill: white;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-name {
            font-size: 28px !important;
            font-weight: 800 !important;
            color: white !important;
            letter-spacing: 1px !important;
        }
        
        .logo-tagline {
            font-size: 10px !important;
            color: rgba(255,255,255,0.7) !important;
            letter-spacing: 3px !important;
            text-transform: uppercase !important;
        }
        
        .header-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .nav-link {
            color: white !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            padding: 10px 16px;
            border-radius: 6px;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1) !important;
            color: white !important;
        }
        
        .nav-btn {
            background: #3b82f6 !important;
            color: white !important;
            padding: 12px 28px !important;
            border-radius: 6px !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .nav-btn:hover {
            background: #1e40af !important;
        }
        
        .header-btn.btn-signin {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        .header-btn.btn-signin:hover {
            background: #1e40af !important;
        }
        
        .header-btn.btn-register {
            background: #2563eb !important;
            color: white !important;
        }
        
        .header-btn.btn-register:hover {
            background: #1d4ed8 !important;
        }
        
        /* ===== MOBILE MENU ===== */
        .mobile-menu-toggle {
            display: none;
            background: transparent;
            border: none;
            color: white !important;
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
            line-height: 1;
        }
        
        .mobile-menu {
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            pointer-events: none;
        }
        
        .mobile-menu.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        
        .mobile-menu-content {
            position: fixed;
            top: 0;
            right: -100%;
            width: 300px;
            max-width: 85vw;
            height: 100vh;
            background: white;
            padding: 20px;
            overflow-y: auto;
            transition: right 0.3s;
            z-index: 9999;
            pointer-events: auto;
            box-shadow: -5px 0 20px rgba(0,0,0,0.1);
        }
        
        .mobile-menu.active .mobile-menu-content {
            right: 0;
        }
        
        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .mobile-menu-close {
            background: transparent;
            border: none;
            color: #666;
            font-size: 28px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
        
        .mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #666;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
        }
        
        .mobile-nav-link:hover {
            background: #f0f4ff;
            color: #1e40af;
        }
        
        .mobile-header-btns {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .mobile-header-btn {
            width: 100%;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 50px 80px;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-header h1 {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }
        
        .page-header p {
            font-size: 18px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* ===== ACTION CARDS ===== */
        .action-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 60px;
        }
        
        .action-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            border-color: #1e40af;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .action-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        
        .action-icon svg {
            width: 40px;
            height: 40px;
            stroke: white;
        }
        
        .action-card h3 {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 12px;
        }
        
        .action-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #1e40af;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .action-btn:hover {
            background: #1e3a8a;
        }
        
        .action-btn.outline {
            background: transparent;
            color: #1e40af;
            border: 2px solid #1e40af;
        }
        
        .action-btn.outline:hover {
            background: #1e40af;
            color: white;
        }
        
        .action-btn svg {
            width: 16px;
            height: 16px;
        }
        
        .action-badge {
            display: inline-block;
            background: #f0f4ff;
            color: #1e40af;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        /* ===== FAQ SECTION ===== */
        .faq-section {
            background: white;
            border-radius: 20px;
            padding: 45px;
        }
        
        .faq-section h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .faq-list {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .faq-item:last-child {
            border-bottom: none;
        }
        
        .faq-question {
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .faq-question:hover {
            color: #1e40af;
        }
        
        .faq-question h3 {
            font-size: 16px;
            font-weight: 600;
            color: inherit;
        }
        
        .faq-question svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            transition: transform 0.3s;
            flex-shrink: 0;
        }
        
        .faq-item.active .faq-question svg {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            padding: 0 0 20px;
            display: none;
        }
        
        .faq-item.active .faq-answer {
            display: block;
        }
        
        .faq-answer p {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
        }
        
        .faq-answer ul {
            margin: 15px 0;
            padding-left: 20px;
        }
        
        .faq-answer li {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: #0f172a;
            color: white;
            padding: 50px 0 30px;
            margin-top: 60px;
        }
        
        .footer-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .footer p {
            color: #64748b;
            font-size: 14px;
        }
        
        .footer-links {
            display: flex;
            gap: 25px;
        }
        
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (min-width: 769px) {
            .mobile-menu {
                display: none !important;
            }
        }
        
        @media (max-width: 1200px) {
            .header-inner {
                padding: 0 30px !important;
            }
            
            .main-content {
                padding: 50px 40px 70px;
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
            
            .action-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .main-content {
                padding: 50px 30px 60px;
            }
        }
        
        @media (max-width: 768px) {
            .header-inner, .main-content, .footer-inner {
                padding-left: 20px;
                padding-right: 20px;
            }
            
            .header-inner {
                padding: 15px 20px !important;
            }
            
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
                background: #1e3a8a !important;
                padding: 12px 0 !important;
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
            
            .header-nav {
                display: none;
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
            
            .main-content {
                padding: 40px 20px 60px;
            }
            
            .page-header {
                margin-bottom: 40px;
            }
            
            .page-header h1 {
                font-size: 32px;
                margin-bottom: 12px;
            }
            
            .page-header p {
                font-size: 16px;
            }
            
            .action-cards {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 50px;
            }
            
            .action-card {
                padding: 30px 25px;
            }
            
            .action-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 20px;
            }
            
            .action-icon svg {
                width: 35px;
                height: 35px;
            }
            
            .action-card h3 {
                font-size: 20px;
            }
            
            .action-card p {
                font-size: 13px;
            }
            
            .action-btn {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .faq-section {
                padding: 30px 20px;
            }
            
            .faq-section h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            
            .faq-question {
                padding: 16px 0;
            }
            
            .faq-question h3 {
                font-size: 15px;
            }
            
            .footer {
                padding: 40px 0 25px;
                margin-top: 50px;
            }
            
            .footer-inner {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .header-inner {
                padding: 12px 15px !important;
            }
            
            /* Header Responsive */
            .top-bar {
                padding: 0 !important;
            }
            
            .top-tab {
                padding: 8px 12px !important;
                font-size: 11px !important;
            }
            
            .header {
                background: #1e3a8a !important;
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
            
            .logo-text {
                display: none !important;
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
            
            .main-content {
                padding: 30px 15px 50px;
            }
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .page-header p {
                font-size: 15px;
            }
            
            .action-cards {
                gap: 15px;
                margin-bottom: 40px;
            }
            
            .action-card {
                padding: 25px 20px;
            }
            
            .action-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 18px;
            }
            
            .action-icon svg {
                width: 30px;
                height: 30px;
            }
            
            .action-card h3 {
                font-size: 18px;
            }
            
            .action-card p {
                font-size: 12px;
            }
            
            .action-btn {
                padding: 10px 18px;
                font-size: 12px;
                width: 100%;
                justify-content: center;
            }
            
            .faq-section {
                padding: 25px 15px;
            }
            
            .faq-section h2 {
                font-size: 22px;
            }
            
            .faq-question h3 {
                font-size: 14px;
            }
            
            .mobile-menu-content {
                width: 280px;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                background: #1e3a8a !important;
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
            
            .page-header h1 {
                font-size: 24px;
            }
            
            .page-header p {
                font-size: 14px;
            }
            
            .action-card {
                padding: 20px 15px;
            }
            
            .action-icon {
                width: 55px;
                height: 55px;
            }
            
            .action-card h3 {
                font-size: 16px;
            }
            
            .faq-section h2 {
                font-size: 20px;
            }
        }
        
        @media (max-width: 360px) {
            .page-header h1 {
                font-size: 22px;
            }
            
            .action-card {
                padding: 18px 12px;
            }
            
            .action-icon {
                width: 50px;
                height: 50px;
            }
            
            .action-card h3 {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Main Content -->
<main class="main-content">
    <div class="page-header">
        <h1>Timesheets</h1>
        <p>Submit your hours, check your history, and get help with our timesheet system</p>
    </div>
    
    <div class="action-cards">
        <div class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                    <path d="M9 16l2 2 4-4"/>
                </svg>
            </div>
            <h3>Submit Timesheet</h3>
            <p>Log in to submit your weekly hours. Make sure to submit before the weekly deadline.</p>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('staff.dashboard')); ?>" class="action-btn">
                    Submit Now
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="action-btn">
                    Login to Submit
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
        
        <div class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3>How To Guide</h3>
            <p>New to our timesheet system? Download our step-by-step guide to get started.</p>
            <a href="#" class="action-btn outline">
                Download PDF
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
            </a>
        </div>
        
        <div class="action-card">
            <span class="action-badge">Coming Soon</span>
            <div class="action-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                    <line x1="8" y1="21" x2="16" y2="21"/>
                    <line x1="12" y1="17" x2="12" y2="21"/>
                </svg>
            </div>
            <h3>Online Portal</h3>
            <p>Our new online timesheet portal is launching soon. Stay tuned for updates!</p>
            <button type="button" onclick="openNotifyModal()" class="action-btn outline">
                Get Notified
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
            </button>
        </div>
    </div>
    
    <div class="faq-section">
        <h2>Timesheet FAQs</h2>
        
        <div class="faq-list">
            <div class="faq-item active">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>When is the timesheet submission deadline?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>Timesheets must be submitted by <strong>10:00 AM on Monday</strong> for the previous week's hours. Late submissions may result in delayed payment.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>How do I submit my timesheet?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>You can submit your timesheet through our online system:</p>
                    <ul>
                        <li>Log in to your account</li>
                        <li>Go to the Timesheets section</li>
                        <li>Enter your hours for each day</li>
                        <li>Get your supervisor's approval if required</li>
                        <li>Click Submit</li>
                    </ul>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>What if I make a mistake on my timesheet?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>If you notice an error after submitting, contact your consultant immediately. For minor corrections before the deadline, you may be able to resubmit. After the deadline, adjustments will be made on your next pay period.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>When will I get paid?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>Payments are processed every <strong>Wednesday</strong> for timesheets submitted by the Monday deadline. Funds typically arrive in your account on <strong>Thursday or Friday</strong>, depending on your bank.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>How do I record overtime or public holidays?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>Record all hours worked as normal. Overtime and public holiday rates are calculated automatically based on your employment agreement. If you have questions about rates, contact your consultant.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>I forgot my login details - what should I do?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>Click the "Forgot Password" link on the login page to reset your password. If you need further assistance, contact our support team at <strong>support@jobportal.com</strong> or call <strong>0800 999 599</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <p>© <?php echo e(date('Y')); ?> JobPortal. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="<?php echo e(route('candidates')); ?>">Home</a>
            <a href="<?php echo e(route('candidates')); ?>">Jobs</a>
            <a href="<?php echo e(route('candidates')); ?>">For Candidates</a>
            <a href="<?php echo e(route('contact')); ?>">Contact</a>
        </div>
    </div>
</footer>

<!-- Get Notified Modal -->
<div id="notifyModal" class="notify-modal" style="display: none;">
    <div class="notify-modal-overlay" onclick="closeNotifyModal()"></div>
    <div class="notify-modal-content">
        <button class="notify-modal-close" onclick="closeNotifyModal()">&times;</button>
        <div class="notify-modal-header">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 01-3.46 0"/>
            </svg>
            <h3>Get Notified</h3>
            <p>We'll notify you when our online timesheet portal launches!</p>
        </div>
        <form id="notifyForm" method="POST" action="<?php echo e(route('contact.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="subject" value="Get Notified - Online Portal">
            <div class="notify-form-group">
                <label for="notify_name">Full Name *</label>
                <input type="text" id="notify_name" name="name" required>
            </div>
            <div class="notify-form-group">
                <label for="notify_email">Email Address *</label>
                <input type="email" id="notify_email" name="email" required>
            </div>
            <div class="notify-form-group">
                <label for="notify_phone">Phone Number</label>
                <input type="tel" id="notify_phone" name="phone">
            </div>
            <div class="notify-form-group">
                <label for="notify_message">Message</label>
                <textarea id="notify_message" name="message" rows="4" placeholder="I'd like to be notified when the online portal launches...">I'd like to be notified when the online portal launches.</textarea>
            </div>
            <button type="submit" class="notify-submit-btn">Submit</button>
        </form>
    </div>
</div>

<style>
.notify-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notify-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.notify-modal-content {
    position: relative;
    background: white;
    border-radius: 16px;
    padding: 30px;
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    z-index: 10001;
}

.notify-modal-close {
    position: absolute;
    top: 15px;
    right: 15px;
    background: none;
    border: none;
    font-size: 28px;
    color: #999;
    cursor: pointer;
    line-height: 1;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notify-modal-close:hover {
    color: #333;
}

.notify-modal-header {
    text-align: center;
    margin-bottom: 25px;
}

.notify-modal-header svg {
    width: 48px;
    height: 48px;
    color: #1e40af;
    margin-bottom: 15px;
}

.notify-modal-header h3 {
    font-size: 24px;
    font-weight: 700;
    color: #111;
    margin: 0 0 8px;
}

.notify-modal-header p {
    font-size: 14px;
    color: #666;
    margin: 0;
}

.notify-form-group {
    margin-bottom: 20px;
}

.notify-form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.notify-form-group input,
.notify-form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s;
    font-family: inherit;
    box-sizing: border-box;
}

.notify-form-group input:focus,
.notify-form-group textarea:focus {
    outline: none;
    border-color: #1e40af;
    box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
}

.notify-submit-btn {
    width: 100%;
    padding: 14px;
    background: #1e40af;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.notify-submit-btn:hover {
    background: #1e3a8a;
}
</style>

<script>
function openNotifyModal() {
    document.getElementById('notifyModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeNotifyModal() {
    document.getElementById('notifyModal').style.display = 'none';
    document.body.style.overflow = '';
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeNotifyModal();
    }
});

// Handle form submission
document.getElementById('notifyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('.notify-submit-btn');
    const originalText = submitBtn.textContent;
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value
        }
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            alert('Thank you! We\'ll notify you when the online portal launches.');
            form.reset();
            closeNotifyModal();
        } else {
            alert('Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Fallback to normal form submission
        form.submit();
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });
});
</script>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/timesheets.blade.php ENDPATH**/ ?>