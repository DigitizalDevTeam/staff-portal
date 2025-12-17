	<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JobPortal - Your Recruitment Agency</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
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
        
        /* ===== HEADER ===== */
        .header {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-top {
            background: #1e40af;
            padding: 10px 0;
        }
        
        .header-top-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            display: flex;
            justify-content: flex-end;
            gap: 25px;
        }
        
        .header-top a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        
        .header-main {
            padding: 15px 0;
        }
        
        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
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
            width: 50px;
            height: 50px;
            background: #1e40af;
    border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-icon svg {
            width: 30px;
            height: 30px;
            fill: white;
        }
        
        .logo-text {
            font-size: 26px;
            font-weight: 700;
            color: #1e40af;
        }
        
        .nav-btn {
            background: #1e40af;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .nav-btn:hover {
            background: #1e3a8a;
        }
        
        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 100px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=1200&q=80') center/cover;
            opacity: 0.15;
        }
        
        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            margin-bottom: 25px;
            max-width: 600px;
        }
        
        .hero p {
            font-size: 18px;
            line-height: 1.7;
            opacity: 0.9;
            max-width: 550px;
            margin-bottom: 35px;
        }
        
        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #1e40af;
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s;
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .hero-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== SECTION ===== */
        .section {
            padding: 80px 0;
        }
        
        .section-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }
        
        .section-header p {
            font-size: 16px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* ===== BENEFITS GRID ===== */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .benefit-card {
            background: #f8fafc;
            border-radius: 20px;
            padding: 35px;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .benefit-card:hover {
    transform: translateY(-5px);
            border-color: #1e40af;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }
        
        .benefit-icon {
            width: 60px;
            height: 60px;
            background: #1e40af;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .benefit-icon svg {
            width: 28px;
            height: 28px;
            stroke: white;
        }
        
        .benefit-card h3 {
            font-size: 20px;
    font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 12px;
}

        .benefit-card p {
    font-size: 14px;
            color: #666;
            line-height: 1.7;
        }
        
        /* ===== HOW IT WORKS ===== */
        .how-section {
            background: #f8fafc;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }
        
        .step-card {
            text-align: center;
            padding: 30px 20px;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            font-weight: 700;
            color: white;
        }
        
        .step-card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .step-card p {
    font-size: 14px;
    color: #666;
            line-height: 1.6;
        }
        
        /* ===== FAQ ===== */
        .faq-list {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .faq-question {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .faq-question:hover {
            background: #f8fafc;
        }
        
        .faq-question h3 {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
        }
        
        .faq-question svg {
            width: 20px;
            height: 20px;
            stroke: #666;
            transition: transform 0.3s;
        }
        
        .faq-item.active .faq-question svg {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            padding: 0 25px 20px;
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
        
        /* ===== CTA ===== */
        .cta-section {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 80px 0;
            text-align: center;
            color: white;
        }
        
        .cta-section h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 35px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #1e40af;
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s;
        }
        
        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: #0f172a;
            color: white;
            padding: 50px 0 30px;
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
        
        /* ===== RESPONSIVE - All Screens ===== */
        
        /* Large Desktop (1400px+) */
        @media (min-width: 1400px) {
            .hero h1 {
                font-size: 56px;
            }
        }
        
        /* Desktop (1200px - 1399px) */
        @media (max-width: 1399px) {
            .header-top-inner,
            .header-inner,
            .hero-inner,
            .section-inner,
            .footer-inner {
                padding: 0 40px;
            }
        }
        
        /* Tablet Landscape (992px - 1199px) */
        @media (max-width: 1199px) {
            .hero h1 {
                font-size: 44px;
            }
            
            .hero p {
                font-size: 16px;
            }
            
            .section-header h2 {
                font-size: 32px;
            }
            
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            
            .steps-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 20px;
            }
            
            .cta-section h2 {
                font-size: 34px;
            }
        }
        
        /* Tablet Portrait (768px - 991px) */
        @media (max-width: 991px) {
            .header-top-inner,
            .header-inner,
            .hero-inner,
            .section-inner,
            .footer-inner {
                padding: 0 30px;
            }
            
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 38px;
                max-width: 100%;
            }
            
            .hero p {
                max-width: 100%;
            }
            
            .section {
                padding: 60px 0;
            }
            
            .section-header h2 {
                font-size: 30px;
            }
            
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            
            .step-card {
                padding: 25px 15px;
            }
            
            .cta-section {
                padding: 60px 0;
            }
            
            .cta-section h2 {
                font-size: 30px;
            }
            
            .cta-section p {
                font-size: 16px;
            }
        }
        
        /* Mobile Landscape / Large Mobile (576px - 767px) */
        @media (max-width: 767px) {
            .header-top-inner {
                padding: 0 20px;
                justify-content: center;
                gap: 20px;
            }
            
            .header-top a {
                font-size: 12px;
            }
            
            .header-inner {
                padding: 0 20px;
            }
            
            .logo-icon {
                width: 42px;
                height: 42px;
            }
            
            .logo-icon svg {
                width: 24px;
                height: 24px;
            }
            
            .logo-text {
                font-size: 22px;
            }
            
            .nav-btn {
                padding: 10px 18px;
                font-size: 13px;
            }
            
            .hero {
                padding: 60px 0;
            }
            
            .hero-inner {
                padding: 0 20px;
            }
            
            .hero h1 {
                font-size: 32px;
                margin-bottom: 20px;
            }
            
            .hero p {
                font-size: 15px;
                margin-bottom: 25px;
            }
            
            .hero-btn {
                padding: 14px 28px;
                font-size: 14px;
            }
            
            .section {
                padding: 50px 0;
            }
            
            .section-inner {
                padding: 0 20px;
            }
            
            .section-header {
                margin-bottom: 35px;
            }
            
            .section-header h2 {
                font-size: 26px;
                margin-bottom: 12px;
            }
            
            .section-header p {
                font-size: 14px;
            }
            
            .benefits-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .benefit-card {
                padding: 28px;
            }
            
            .benefit-icon {
                width: 50px;
                height: 50px;
            }
            
            .benefit-icon svg {
                width: 24px;
                height: 24px;
            }
            
            .benefit-card h3 {
                font-size: 18px;
            }
            
            .steps-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .step-card {
                padding: 20px;
                display: flex;
                align-items: center;
                gap: 20px;
                text-align: left;
            }
            
            .step-number {
                margin: 0;
                flex-shrink: 0;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .step-card h3 {
                margin-bottom: 5px;
            }
            
            .faq-question {
                padding: 16px 20px;
            }
            
            .faq-question h3 {
                font-size: 14px;
            }
            
            .faq-answer {
                padding: 0 20px 16px;
            }
            
            .faq-answer p {
                font-size: 13px;
            }
            
            .cta-section {
                padding: 50px 20px;
            }
            
            .cta-section h2 {
                font-size: 26px;
            }
            
            .cta-section p {
                font-size: 15px;
                margin-bottom: 25px;
            }
            
            .cta-btn {
                padding: 14px 28px;
                font-size: 14px;
            }
            
            .footer {
                padding: 40px 0 25px;
            }
            
            .footer-inner {
                padding: 0 20px;
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px 20px;
            }
        }
        
        /* Small Mobile (max-width: 575px) */
        @media (max-width: 575px) {
            .header-top-inner {
                gap: 15px;
            }
            
            .header-top a {
                font-size: 11px;
            }
            
            .logo-icon {
                width: 38px;
                height: 38px;
            }
            
            .logo-text {
                font-size: 20px;
            }
            
            .nav-btn {
                padding: 8px 14px;
                font-size: 12px;
            }
            
            .hero {
                padding: 45px 0;
            }
            
            .hero h1 {
                font-size: 26px;
                line-height: 1.3;
            }
            
            .hero p {
                font-size: 14px;
                line-height: 1.6;
            }
            
            .hero-btn {
                padding: 12px 24px;
                font-size: 13px;
                width: 100%;
                justify-content: center;
            }
            
            .section {
                padding: 40px 0;
            }
            
            .section-header h2 {
                font-size: 22px;
            }
            
            .section-header p {
                font-size: 13px;
            }
            
            .benefit-card {
                padding: 22px;
            }
            
            .benefit-icon {
                width: 45px;
                height: 45px;
                margin-bottom: 15px;
            }
            
            .benefit-card h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }
            
            .benefit-card p {
                font-size: 13px;
            }
            
            .step-card {
                padding: 16px;
                gap: 15px;
            }
            
            .step-number {
                width: 44px;
                height: 44px;
                font-size: 18px;
            }
            
            .step-card h3 {
                font-size: 15px;
            }
            
            .step-card p {
                font-size: 12px;
            }
            
            .faq-question {
                padding: 14px 16px;
            }
            
            .faq-question h3 {
                font-size: 13px;
            }
            
            .faq-answer p {
                font-size: 12px;
            }
            
            .cta-section h2 {
                font-size: 22px;
            }
            
            .cta-section p {
                font-size: 14px;
            }
            
            .cta-btn {
                width: 100%;
                justify-content: center;
            }
            
            .footer p {
                font-size: 12px;
            }
            
            .footer-links a {
                font-size: 12px;
            }
        }
        
        /* Extra Small Mobile (max-width: 380px) */
        @media (max-width: 380px) {
            .header-top-inner {
                gap: 10px;
            }
            
            .header-top a {
                font-size: 10px;
            }
            
            .logo-text {
                font-size: 18px;
            }
            
            .hero h1 {
                font-size: 22px;
            }
            
            .hero p {
                font-size: 13px;
            }
            
            .section-header h2 {
                font-size: 20px;
            }
            
            .cta-section h2 {
                font-size: 20px;
            }
        }
			</style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="header-top">
        <div class="header-top-inner">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
            <a href="{{ route('timesheets') }}">Timesheets</a>
        </div>
    </div>
    
    <div class="header-main">
        <div class="header-inner">
            <a href="{{ route('candidates') }}" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 50 50">
                        <circle cx="25" cy="12" r="8"/>
                        <path d="M15 22h20c3 0 5 2 5 5v15c0 2-1 3-3 3H13c-2 0-3-1-3-3V27c0-3 2-5 5-5z"/>
                    </svg>
                </div>
                <span class="logo-text">JobPortal</span>
            </a>
            
            <a href="{{ route('candidates') }}" class="nav-btn">Browse Jobs</a>
                                    </div>
                                </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="hero-inner">
        <h1>Find Your Dream Job in New Zealand</h1>
        <p>
            We connect talented individuals with the best career opportunities across New Zealand. 
            Let us help you take the next step in your professional journey.
        </p>
        <a href="{{ route('candidates') }}" class="hero-btn">
            Browse Jobs
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section>

<!-- Benefits Section -->
<section class="section" id="benefits">
    <div class="section-inner">
        <div class="section-header">
            <h2>Candidate Benefits</h2>
            <p>We go above and beyond to support our candidates throughout their career journey</p>
                            </div>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                        </div>
                <h3>Career Growth</h3>
                <p>Access to training, upskilling opportunities, and career progression pathways to help you reach your full potential.</p>
                    </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
                <h3>Flexible Work</h3>
                <p>Choose from full-time, part-time, or casual roles that fit your lifestyle and personal commitments.</p>
                </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2"/>
                        <path d="M1 10h22"/>
                    </svg>
                </div>
                <h3>Weekly Pay</h3>
                <p>Get paid weekly with competitive rates and transparent payslips. No more waiting for your hard-earned money.</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
            </div>
                <h3>Dedicated Support</h3>
                <p>Your personal consultant is always just a call away to help with any questions or concerns.</p>
        </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
    </div>
                <h3>PPE Provided</h3>
                <p>We supply all necessary personal protective equipment to ensure your safety on every job site.</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
							</div>
                <h3>Refer a Friend</h3>
                <p>Earn rewards when you refer friends to JobPortal. Help your mates find great jobs and get rewarded!</p>
						</div>
					</div>	
				</div>	
			</section>

<!-- How It Works -->
<section class="section how-section">
    <div class="section-inner">
        <div class="section-header">
            <h2>How It Works</h2>
            <p>Getting started with JobPortal is quick and easy</p>
						</div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Register</h3>
                <p>Create your free account and complete your profile with your skills and experience.</p>
									</div>
            
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Browse Jobs</h3>
                <p>Search through our extensive job listings and find roles that match your skills.</p>
								</div>
            
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Apply</h3>
                <p>Submit your application with just a few clicks. Our team will review it promptly.</p>
									</div>
            
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Start Working</h3>
                <p>Once placed, enjoy the benefits of working with a supportive recruitment partner.</p>
								</div>									
							</div>						
						</div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="section-inner">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Got questions? We've got answers</p>
					</div>
        
        <div class="faq-list">
            <div class="faq-item active">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>How do I register with JobPortal?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
				</div>	
                <div class="faq-answer">
                    <p>Simply click the "Register" button and fill out our online form. You'll need to provide your contact details, work history, and upload your CV. Once submitted, our team will be in touch within 24-48 hours.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>How long does the recruitment process take?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
							</div>
                <div class="faq-answer">
                    <p>The process varies depending on the role and client requirements, but we typically aim to place candidates within 1-2 weeks of registration. Some urgent roles can be filled even faster.</p>
						</div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>What types of jobs do you offer?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
                <div class="faq-answer">
                    <p>We specialize in construction, manufacturing, logistics, and agriculture sectors. We offer temporary, permanent, and contract positions across New Zealand.</p>
												</div>
											</div> 
										
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>How often will I get paid?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
											</div> 
                <div class="faq-answer">
                    <p>All our workers are paid weekly. Simply submit your timesheet by the required deadline each week, and your payment will be processed promptly.</p>
										</div>		
								</div>		
            
            <div class="faq-item">
                <div class="faq-question" onclick="this.parentElement.classList.toggle('active')">
                    <h3>Do I need to bring my own tools or equipment?</h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
							</div>
                <div class="faq-answer">
                    <p>For most roles, all necessary tools and equipment are provided by the client. We also supply PPE (Personal Protective Equipment) to ensure your safety on the job.</p>
						</div>
							</div>
						</div>						
					</div>
</section>

<!-- CTA -->
<section class="cta-section">
    <h2>Ready to Start Your Journey?</h2>
    <p>Join thousands of workers who have found great jobs through JobPortal</p>
    <a href="{{ route('register') }}" class="cta-btn">
        Register Now
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </a>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <p>© {{ date('Y') }} JobPortal. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="{{ route('candidates') }}">Home</a>
            <a href="candidates">Jobs</a>
            <a href="{{ route('blog') }}">Blog</a>
            <a href="{{ route('contact') }}">Contact</a>
					</div>
				</div>
			</footer>

		</body>
	</html>

