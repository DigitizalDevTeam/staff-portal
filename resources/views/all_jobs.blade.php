<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Find Jobs - JobPortal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

@php
    use Illuminate\Support\Str;
        $locations = $jobs->pluck('location')->unique()->filter()->values();
        $types = $jobs->pluck('type')->unique()->filter()->values();
@endphp

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        /* ===== ORANGE TOP BAR - Trade Assist Exact ===== */
        .top-bar {
            background: #1e40af;
            padding: 12px 0;
            font-size: 14px;
        }
        
        .top-bar-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar-left {
            font-weight: 500;
            color: white;
        }
        
        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .top-bar a, .top-bar span {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .top-bar a:hover {
            text-decoration: underline;
        }
        
        .lang-selector {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            cursor: pointer;
        }
        
        .lang-selector svg {
            width: 20px;
            height: 20px;
        }
        
        /* ===== HERO SECTION - Trade Assist Exact ===== */
        .hero {
            background: linear-gradient(to right, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.2) 50%, rgba(0,0,0,0.1) 100%), 
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80');
            background-size: cover;
            background-position: center right;
            min-height: 600px;
            position: relative;
        }
        
        .main-nav {
            padding: 30px 0;
        }
        
        .nav-inner {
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
            gap: 14px;
            text-decoration: none;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-icon svg {
            width: 48px;
            height: 48px;
            fill: white;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-name {
            color: white;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .logo-tagline {
            color: rgba(255,255,255,0.8);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .nav-center {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            font-size: 15px;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        
        .nav-link:hover {
            opacity: 0.8;
        }
        
        .nav-btn {
            background: transparent;
            color: white;
            padding: 14px 30px;
            border-radius: 50px;
            border: 2px solid white;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.25s;
        }
        
        .nav-btn:hover {
            background: white;
            color: #333;
        }
        
        .nav-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* Hero Content - Trade Assist Exact */
        .hero-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 50px 140px;
        }
        
        .hero h1 {
            color: white;
            font-size: 58px;
            font-weight: 400;
            line-height: 1.15;
            max-width: 650px;
            margin-bottom: 50px;
        }
        
        .hero h1 em {
            font-style: italic;
        }
        
        /* Filters Row - Trade Assist Exact */
        .filters-row {
            display: flex;
            align-items: center;
            gap: 20px;
            max-width: 100%;
        }
        
        .filters-left {
            display: flex;
            gap: 20px;
        }
        
        .filters-right {
            margin-left: auto;
        }
        
        .filter-select {
            appearance: none;
            background: transparent;
            border: 2px solid rgba(255,255,255,0.7);
            border-radius: 50px;
            padding: 18px 55px 18px 28px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            color: white;
            cursor: pointer;
            min-width: 240px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 22px center;
            background-size: 24px;
            transition: border-color 0.2s;
        }
        
        .filter-select:hover, .filter-select:focus {
            border-color: white;
            outline: none;
        }
        
        .filter-select option {
            background: #333;
            color: white;
        }
        
        .filter-select-white {
            background: white;
            border: 2px solid white;
            color: #333;
            min-width: 200px;
            background-repeat: no-repeat;
            background-position: right 22px center;
    background-size: 24px;
    transition: border-color 0.2s;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23333'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        }
        
        .filter-select-white option {
            background: white;
            color: #333;
        }
        
        /* Curved Bottom - Trade Assist Exact */
        .hero-curve {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: #f5f5f5;
            border-radius: 50% 50% 0 0 / 0% 930% 0 0;
        }
        
        /* ===== MAIN CONTENT - 3 COLUMN GRID ===== */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 40px 80px;
        }
        
        .jobs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 25px;
        }
        
        /* ===== JOB CARD - Trade Assist Style ===== */
        .job-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            border: 1px solid #e5e5e5;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }
        
        .job-card:hover {
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transform: translateY(-3px);
        }
        
        .job-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: #333;
            background: white;
            border: 1px solid #d0d0d0;
        }
        
        .job-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 18px;
            line-height: 1.25;
            text-transform: lowercase;
        }
        
        .job-bullets {
            list-style: none;
            margin-bottom: 25px;
            flex-grow: 1;
        }
        
        .job-bullets li {
            position: relative;
            padding-left: 18px;
            margin-bottom: 10px;
            color: #444;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .job-bullets li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #333;
            font-size: 14px;
        }
        
        .job-actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 30px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background: #1e40af;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: white;
            color: #333;
            border: 1.5px solid #d0d0d0;
        }
        
        .btn-secondary:hover {
            border-color: #333;
        }
        
        .btn svg {
            width: 16px;
            height: 16px;
        }
        
        /* ===== SIDEBAR BANNER - Blue with Yellow Badge ===== */
        .sidebar-card {
            background: #2563eb;
            border-radius: 25px;
            padding: 35px 30px 30px;
            color: white;
            position: relative;
            overflow: visible;
            display: flex;
            flex-direction: column;
            min-height: 380px;
        }
        
        .sidebar-badge {
            position: absolute;
            top: -20px;
            right: -10px;
            width: 140px;
            height: 140px;
            background: #d4f542;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            transform: rotate(-16deg);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .sidebar-badge::before {
            content: '';
            position: absolute;
            inset: -8px;
            background: #d4f542;
            border-radius: 50%;
            z-index: -1;
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
        }
        
        .sidebar-badge-emoji {
            font-size: 63px;
            margin-bottom: 2px;
        }
        
        .sidebar-badge-text {
            font-size: 17px;
            font-weight: 700;
            color: #2563eb;
            line-height: 1.2;
            padding: 0 10px;
        }
        
        .sidebar-title {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.2;
            /* margin-top: 80px; */
            margin-bottom: auto;
        }
        
        .sidebar-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .sidebar-arrow {
            width: 50px;
            height: 50px;
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .sidebar-arrow:hover {
            background: white;
            color: #2563eb;
        }
        
        .sidebar-arrow svg {
            width: 20px;
            height: 20px;
        }
        
        .sidebar-terms {
            font-size: 12px;
            opacity: 0.8;
        }
        
        /* ===== LOAD MORE - Trade Assist Exact ===== */
        .load-more-section {
            text-align: center;
            padding: 60px 20px;
        }
        
        .load-more-text {
            color: #1a1a1a;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 25px;
        }
        
        .load-more-text strong {
            font-weight: 600;
        }
        
        .load-more-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 18px 50px;
            background: white;
            border: 1.5px solid #d0d0d0;
            color: #1a1a1a;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
        }
        
        .load-more-btn:hover {
            border-color: #333;
            background: #fafafa;
        }
        
        .load-more-btn svg {
            width: 16px;
            height: 16px;
        }
        
        /* ===== NO RESULTS ===== */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            display: none;
            grid-column: 1 / -1;
        }
        
        .no-results h3 {
            color: #1a1a1a;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        /* ===== TESTIMONIALS - Trade Assist Exact ===== */
        .testimonials {
            position: relative;
            overflow: visible;
        }
        
        /* Orange Top Section */
        .testimonials-top {
            background: linear-gradient(135deg, #ff8c00 0%, #1e40af 100%);
            text-align: center;
            padding: 60px 20px 173px;
            position: relative;
            z-index: 2;
        }
        
        .rating-badge {
            display: inline-block;
            background: rgba(0,0,0,0.3);
            color: white;
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
        }
        
        .testimonials-quote {
            color: white;
            font-size: 36px;
            font-weight: 600;
            max-width: 900px;
            margin: 0 auto 20px;
            line-height: 1.35;
        }
        
        .testimonials-author {
            color: white;
            font-size: 16px;
            margin-bottom: 35px;
        }
        
        .google-reviews-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 35px;
            background: transparent;
            border: 2px solid white;
            color: white;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .google-reviews-btn:hover {
            background: white;
            color: #1e40af;
        }
        
        .google-reviews-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* Testimonials Bottom with Background Image */
        .testimonials-bottom {
            position: relative;
            min-height: 350px;
            background: linear-gradient(to top, rgba(0,0,0,0.3) 0%, transparent 60%),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding-top: 0;
            padding-bottom: 80px;
        }
        
        /* Cards Container - Positioned between orange and image */
        .testimonial-cards-container {
            position: relative;
            margin-top: -150px;
    z-index: 10;
    padding-top: 20px;
    margin-bottom: -164px;
        }
        
        /* Verified Reviews Badge - Trade Assist Exact */
        .verified-badge {
            position: fixed;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: #424246;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 3px 2px 5px 0 rgba(210,210,210,.2);
            z-index: 1000;
            text-align: center;
            width: 100px;
        }
        
        .verified-badge-rating {
            font-size: 21px;
            font-weight: 700;
            color: #fff;
            line-height: 1;
            margin-bottom: 4px;
        }
        
        .verified-badge-stars {
            color: #f9a825;
            font-size: 14px;
            letter-spacing: 0;
            margin-bottom: 8px;
            display: block;
        }
        
        .verified-badge-text {
            font-size: 12px;
            color: #fff;
            line-height: 1.2;
            font-weight: 600;
            border-top: 1px solid #ddd;
            padding-top: 6px;
            margin-bottom: 6px;
            display: block;
        }
        
        .verified-badge-logo {
            font-size: 12px;
            color: #4CAF50;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            background: #e8f5e9;
            padding: 3px 6px;
            border-radius: 3px;
        }
        
        .verified-badge-logo svg {
            width: 8px;
            height: 8px;
        }
        
        @media (max-width: 768px) {
            .verified-badge {
                display: none;
            }
        }
        
        /* Testimonial Cards Slider - Trade Assist Exact */
        .testimonial-slider-wrapper {
            position: relative;
            width: 100%;
            overflow: visible;
        }
        
        .testimonial-slider {
            display: flex;
            gap: 25px;
            padding: 0 80px;
            overflow-x: auto;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            cursor: grab;
        }
        
        .testimonial-slider:active {
            cursor: grabbing;
        }
        
        .testimonial-slider::-webkit-scrollbar {
            display: none;
        }
        
        .testimonial-card {
            flex: 0 0 320px;
            min-height: 160px;
            background: linear-gradient(160deg, #ffc451 0%, #ff9f1c 30%, #ff8c00 100%);
            border-radius: 15px;
            padding: 22px 25px;
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .testimonial-card .card-stars {
            color: white;
            font-size: 13px;
            margin-bottom: 12px;
            letter-spacing: 2px;
        }
        
        .testimonial-card p {
            color: white;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 12px;
            flex-grow: 1;
            font-weight: 400;
        }
        
        .testimonial-card .card-author {
            font-weight: 500;
            color: white;
            font-size: 11px;
            text-align: right;
        }
        
        /* Slider Navigation Arrows */
        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.95);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.2s;
        }
        
        .slider-arrow:hover {
            background: white;
            transform: translateY(-50%) scale(1.05);
        }
        
        .slider-arrow svg {
            width: 20px;
            height: 20px;
            stroke: #333;
        }
        
        .slider-arrow-left {
            left: 20px;
        }
        
        .slider-arrow-right {
            right: 20px;
        }
        
        /* ===== CTA - Trade Assist Exact ===== */
        .cta {
            background: #f5f5f5;
            padding: 80px 20px;
            text-align: center;
        }
        
        .cta h2 {
            color: #1e40af;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 40px;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .cta-btn-primary {
            background: #1e40af;
            color: white;
        }
        
        .cta-btn-primary:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .cta-btn-secondary {
            background: transparent;
            color: #333;
            border: 2px solid #333;
        }
        
        .cta-btn-secondary:hover {
            background: #333;
            color: white;
        }
        
        /* ===== FOOTER - Trade Assist Exact ===== */
        .footer {
            background: linear-gradient(135deg, #ff8c00 0%, #1e40af 100%);
            padding: 60px 40px 40px;
            position: relative;
        }
        
        .footer-inner {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Back to Top Button */
        .back-to-top {
            position: absolute;
            top: 30px;
            right: 40px;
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
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .back-to-top svg {
            width: 24px;
            height: 24px;
            stroke: #1e40af;
        }
        
        .footer-top {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1fr;
            gap: 60px;
            padding-bottom: 40px;
        }
        
        /* Footer Brand Section */
        .footer-brand .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
            text-decoration: none;
        }
        
        .footer-logo-icon {
            width: 50px;
            height: 50px;
        }
        
        .footer-logo-icon svg {
            width: 50px;
            height: 50px;
            fill: white;
        }
        
        .footer-logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .footer-logo-name {
            color: white;
            font-size: 28px;
            font-weight: 700;
        }
        
        .footer-logo-tagline {
            color: rgba(255,255,255,0.8);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        /* Footer Buttons */
        .footer-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .footer-btn-phone {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #1e40af;
            padding: 14px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .footer-btn-phone:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .footer-btn-phone svg {
            width: 18px;
            height: 18px;
        }
        
        .footer-btn-job {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: white;
            padding: 14px 28px;
            border: 2px solid white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .footer-btn-job:hover {
            background: white;
            color: #1e40af;
        }
        
        .footer-btn-job svg {
            width: 18px;
            height: 18px;
        }
        
        /* Social Links */
        .social-links {
            display: flex;
            gap: 25px;
        }
        
        .social-links a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        
        .social-links a:hover {
            opacity: 0.8;
        }
        
        .social-links svg {
            width: 20px;
            height: 20px;
        }
        
        /* Footer Columns */
        .footer-col h4 {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 25px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col li {
            margin-bottom: 15px;
        }
        
        .footer-col a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 400;
            transition: opacity 0.2s;
        }
        
        .footer-col a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
        
        .footer-bottom {
            padding-top: 30px;
            color: white;
            font-size: 14px;
        }
        
        /* ===== SUCCESS MESSAGE ===== */
        .success-msg {
            background: #e8f5e9;
            border-radius: 15px;
            padding: 18px 22px;
            margin-bottom: 25px;
            color: #2e7d32;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            grid-column: 1 / -1;
        }
        
        /* ===== RESPONSIVE ===== */
        /* ===== RESPONSIVE - ALL SCREENS ===== */
        
        /* Extra Large Screens (1400px+) */
        @media (min-width: 1400px) {
            .main-content {
                max-width: 1500px;
            }
            
            .hero h1 {
                font-size: 62px;
            }
        }
        
        /* Large Screens (1200px - 1399px) */
        @media (max-width: 1399px) {
            .nav-center {
                gap: 5px;
            }
            
            .nav-link {
                padding: 10px 14px;
                font-size: 14px;
            }
            
            .hero h1 {
                font-size: 48px;
            }
            
            .footer-top {
                gap: 40px;
            }
        }
        
        /* Medium-Large Screens (992px - 1199px) */
        @media (max-width: 1199px) {
            .jobs-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .sidebar-card {
                grid-column: 1 / -1;
                max-width: 100%;
            }
            
            .nav-center {
                display: none;
            }
            
            .nav-inner {
                padding: 0 30px;
            }
            
            .hero-content {
                padding: 60px 30px 130px;
            }
            
            .filters-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .filters-left {
                flex-direction: column;
                width: 100%;
                gap: 15px;
            }
            
            .filters-right {
                margin-left: 0;
                width: 100%;
            }
            
            .filter-select {
                width: 100%;
                min-width: unset;
            }
            
            .main-content {
                padding: 30px 30px 60px;
            }
            
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
            
            .testimonials-quote {
                font-size: 30px;
            }
            
            .testimonial-slider {
                padding: 0 40px;
            }
            
            .slider-arrow-left {
                left: 10px;
            }
            
            .slider-arrow-right {
                right: 10px;
            }
        }
        
        /* Tablet Screens (768px - 991px) */
        @media (max-width: 991px) {
            .top-bar {
                padding: 10px 0;
            }
            
            .top-bar-inner {
                padding: 0 20px;
                gap: 20px;
            }
            
            .hero {
                min-height: 500px;
            }
            
            .hero h1 {
                font-size: 40px;
                max-width: 100%;
            }
            
            .nav-btn {
                padding: 12px 22px;
                font-size: 14px;
            }
            
            .job-card {
                padding: 25px;
            }
            
            .job-title {
                font-size: 20px;
            }
            
            .btn {
                padding: 12px 24px;
                font-size: 13px;
            }
            
            .testimonials-top {
                padding: 50px 20px 100px;
            }
            
            .testimonials-quote {
                font-size: 26px;
            }
            
            .testimonial-card {
                flex: 0 0 280px;
            }
            
            .cta h2 {
                font-size: 28px;
            }
            
            .cta-btn {
                padding: 14px 30px;
                font-size: 14px;
            }
            
            .footer {
                padding: 50px 25px 35px;
            }
            
            .footer-logo-name {
                font-size: 24px;
            }
        }
        
        /* Small Tablet / Large Phone (576px - 767px) */
        @media (max-width: 767px) {
            .top-bar-inner {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .top-bar-left {
                font-size: 13px;
            }
            
            .top-bar-right {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
            
            .hero {
                min-height: 450px;
            }
            
            .main-nav {
                padding: 20px 0;
            }
            
            .nav-inner {
                padding: 0 20px;
            }
            
            .logo-name {
                font-size: 24px;
            }
            
            .logo-tagline {
                font-size: 8px;
            }
            
            .nav-btn {
                padding: 10px 18px;
                font-size: 13px;
                gap: 8px;
            }
            
            .hero-content {
                padding: 40px 20px 100px;
            }
            
            .hero h1 {
                font-size: 32px;
                margin-bottom: 35px;
            }
            
            .filter-select {
                padding: 14px 45px 14px 20px;
                font-size: 14px;
            }
            
            .jobs-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .main-content {
                padding: 25px 20px 50px;
            }
            
            .job-card {
                padding: 22px;
                border-radius: 20px;
            }
            
            .job-badges {
                gap: 6px;
            }
            
            .badge {
                padding: 6px 12px;
                font-size: 11px;
            }
            
            .job-title {
                font-size: 18px;
                margin-bottom: 14px;
            }
            
            .job-bullets li {
                font-size: 13px;
            }
            
            .job-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .sidebar-card {
                padding: 25px;
                min-height: auto;
            }
            
            .sidebar-badge {
                width: 100px;
                height: 100px;
                top: -15px;
                right: -5px;
            }
            
            .sidebar-badge-emoji {
                font-size: 40px;
            }
            
            .sidebar-badge-text {
                font-size: 12px;
            }
            
            .sidebar-title {
                font-size: 26px;
            }
            
            .load-more-section {
                padding: 40px 15px;
            }
            
            .load-more-btn {
                padding: 14px 35px;
                font-size: 14px;
            }
            
            .testimonials-top {
                padding: 40px 15px 90px;
            }
            
            .rating-badge {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .testimonials-quote {
                font-size: 22px;
                padding: 0 10px;
            }
            
            .testimonials-author {
                font-size: 14px;
            }
            
            .google-reviews-btn {
                padding: 14px 28px;
                font-size: 14px;
            }
            
            .testimonial-cards-container {
                margin-top: -60px;
            }
            
            .testimonial-slider {
                padding: 0 20px;
                gap: 15px;
            }
            
            .testimonial-card {
                flex: 0 0 260px;
                padding: 20px;
                min-height: 150px;
            }
            
            .slider-arrow {
                width: 38px;
                height: 38px;
            }
            
            .slider-arrow-left {
                left: 5px;
            }
            
            .slider-arrow-right {
                right: 5px;
            }
            
            .testimonials-bottom {
                min-height: 250px;
            }
            
            .cta {
                padding: 50px 20px;
            }
            
            .cta h2 {
                font-size: 24px;
                margin-bottom: 30px;
            }
            
            .cta-buttons {
                flex-direction: column;
                gap: 15px;
            }
            
            .cta-btn {
                width: 100%;
                justify-content: center;
            }
            
            .footer-top {
                grid-template-columns: 1fr;
                gap: 35px;
            }
            
            .footer-buttons {
                flex-direction: column;
                gap: 12px;
            }
            
            .footer-btn-phone,
            .footer-btn-job {
                text-align: center;
                justify-content: center;
                width: 100%;
            }
            
            .social-links {
                flex-wrap: wrap;
                gap: 15px;
                justify-content: flex-start;
            }
            
            .footer-col h4 {
                font-size: 16px;
                margin-bottom: 18px;
            }
            
            .footer-col a {
                font-size: 14px;
            }
            
            .back-to-top {
                top: 20px;
                right: 20px;
                width: 42px;
                height: 42px;
            }
            
            .verified-badge {
                display: none;
            }
        }
        
        /* Mobile Phones (max-width: 575px) */
        @media (max-width: 575px) {
            .top-bar {
                padding: 8px 0;
                font-size: 12px;
            }
            
            .top-bar-right {
                gap: 10px;
            }
            
            .top-bar-right a {
                font-size: 12px;
            }
            
            .lang-selector {
                font-size: 12px;
            }
            
            .hero {
                min-height: 400px;
            }
            
            .logo-icon {
                width: 40px;
                height: 40px;
            }
            
            .logo-icon svg {
                width: 40px;
                height: 40px;
            }
            
            .logo-name {
                font-size: 20px;
            }
            
            .nav-btn {
                padding: 8px 14px;
                font-size: 12px;
            }
            
            .hero-content {
                padding: 30px 15px 90px;
            }
            
            .hero h1 {
                font-size: 26px;
                line-height: 1.25;
                margin-bottom: 30px;
            }
            
            .filter-select {
                padding: 12px 40px 12px 16px;
                font-size: 13px;
            }
            
            .hero-curve {
                height: 50px;
            }
            
            .main-content {
                padding: 20px 15px 40px;
            }
            
            .job-card {
                padding: 18px;
                border-radius: 16px;
            }
            
            .badge {
                padding: 5px 10px;
                font-size: 10px;
            }
            
            .job-title {
                font-size: 16px;
            }
            
            .job-bullets li {
                font-size: 12px;
                padding-left: 15px;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 12px;
            }
            
            .sidebar-card {
                padding: 20px;
                border-radius: 18px;
            }
            
            .sidebar-badge {
                width: 85px;
                height: 85px;
            }
            
            .sidebar-badge-emoji {
                font-size: 32px;
            }
            
            .sidebar-badge-text {
                font-size: 10px;
            }
            
            .sidebar-title {
                font-size: 22px;
            }
            
            .sidebar-arrow {
                width: 40px;
                height: 40px;
            }
            
            .load-more-text {
                font-size: 14px;
            }
            
            .load-more-btn {
                padding: 12px 28px;
                font-size: 13px;
                width: 100%;
                justify-content: center;
            }
            
            .testimonials-top {
                padding: 35px 15px 80px;
            }
            
            .rating-badge {
                padding: 8px 16px;
                font-size: 12px;
                margin-bottom: 20px;
            }
            
            .testimonials-quote {
                font-size: 18px;
                line-height: 1.4;
            }
            
            .testimonials-author {
                font-size: 13px;
                margin-bottom: 25px;
            }
            
            .google-reviews-btn {
                padding: 12px 22px;
                font-size: 13px;
            }
            
            .testimonial-cards-container {
                margin-top: -50px;
            }
            
            .testimonial-slider {
                padding: 0 15px;
                gap: 12px;
            }
            
            .testimonial-card {
                flex: 0 0 240px;
                padding: 18px;
                border-radius: 12px;
            }
            
            .testimonial-card .card-stars {
                font-size: 12px;
                margin-bottom: 10px;
            }
            
            .testimonial-card p {
                font-size: 11px;
                line-height: 1.6;
            }
            
            .testimonial-card .card-author {
                font-size: 10px;
            }
            
            .slider-arrow {
                width: 32px;
                height: 32px;
            }
            
            .slider-arrow svg {
                width: 16px;
                height: 16px;
            }
            
            .testimonials-bottom {
                min-height: 200px;
            }
            
            .cta {
                padding: 40px 15px;
            }
            
            .cta h2 {
                font-size: 20px;
                line-height: 1.3;
            }
            
            .cta-btn {
                padding: 12px 25px;
                font-size: 13px;
            }
            
            .footer {
                padding: 40px 15px 30px;
            }
            
            .footer-logo-icon {
                width: 40px;
                height: 40px;
            }
            
            .footer-logo-name {
                font-size: 22px;
            }
            
            .footer-logo-tagline {
                font-size: 8px;
            }
            
            .footer-btn-phone,
            .footer-btn-job {
                padding: 12px 20px;
                font-size: 13px;
            }
            
            .social-links a {
                font-size: 12px;
                gap: 6px;
            }
            
            .social-links svg {
                width: 16px;
                height: 16px;
            }
            
            .footer-col h4 {
                font-size: 15px;
                margin-bottom: 15px;
            }
            
            .footer-col li {
                margin-bottom: 12px;
            }
            
            .footer-col a {
                font-size: 13px;
            }
            
            .footer-bottom {
                font-size: 12px;
                padding-top: 25px;
            }
            
            .back-to-top {
                width: 38px;
                height: 38px;
                top: 15px;
                right: 15px;
            }
            
            .back-to-top svg {
                width: 18px;
                height: 18px;
            }
        }
        
        /* Extra Small Phones (max-width: 375px) */
        @media (max-width: 375px) {
            .hero h1 {
                font-size: 22px;
            }
            
            .logo-name {
                font-size: 18px;
            }
            
            .nav-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
            
            .job-title {
                font-size: 15px;
            }
            
            .testimonials-quote {
                font-size: 16px;
            }
            
            .sidebar-title {
                font-size: 20px;
            }
            
            .cta h2 {
                font-size: 18px;
            }
            
            .footer-logo-name {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Verified Badge - Fixed Position -->
<div class="verified-badge">
    <div class="verified-badge-rating">4.75</div>
    <div class="verified-badge-stars">★★★★★</div>
    <div class="verified-badge-text">Verified Customer Reviews</div>
    <div class="verified-badge-logo">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
        source
            </div>
            </div>

<!-- Orange Top Bar - Trade Assist Exact -->
<!-- <div class="top-bar">
    <div class="top-bar-inner">
        <div class="top-bar-left">
            Call us 0800 999 599
        </div>
        <div class="top-bar-right">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:white;cursor:pointer;font-weight:500;font-size:14px;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register today!</a>
            @endauth
            <a href="#">Payroll Login</a>
            <div class="lang-selector">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                English
    </div>
        </div>
    </div>
</div> -->

<!-- Hero Section - Trade Assist Exact -->
<section class="hero">
    <!-- <nav class="main-nav">
        <div class="nav-inner">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 50 50" fill="white">
                        <path d="M25 5L5 20L25 35L45 20L25 5Z"/>
                        <path d="M25 40L10 28V35L25 45L40 35V28L25 40Z" opacity="0.8"/>
                    </svg>
                </div>
                <div class="logo-text">
                    <span class="logo-name">JobPortal</span>
                    <span class="logo-tagline">Staffing + Recruitment</span>
                </div>
            </a>
            
            <div class="nav-center">
                <a href="#" class="nav-link">Why Trade Assist</a>
                <a href="#" class="nav-link">Employers</a>
                <a href="#" class="nav-link">Our Sectors</a>
                <a href="#" class="nav-link">About Us</a>
                <a href="/contact" class="nav-link">Contact</a>
                <a href="#" class="nav-link">Resources</a>
            </div>
            
            <a href="{{ route('candidates') }}" class="nav-btn">
                Search jobs
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </nav> -->
    
    <div class="hero-content">
        <h1>let's find <em>what</em><br>you're looking for</h1>
        
        <div class="filters-row">
            <div class="filters-left">
                <select id="locationFilter" class="filter-select">
                    <option value="">All of New Zealand</option>
                    @foreach($locations as $location)
                        <option value="{{ strtolower($location) }}">{{ $location }}</option>
                    @endforeach
                </select>
                
                <select id="typeFilter" class="filter-select">
                    <option value="">All Industries</option>
                    @foreach($types as $type)
                        <option value="{{ strtolower($type) }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="filters-right">
                <select id="sortFilter" class="filter-select filter-select-white">
                    <option value="latest">Sort by latest</option>
                    <option value="alphabetical">Alphabetical</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="hero-curve"></div>
</section>

<!-- Main Content -->
<div class="main-content">
    @if(session('success'))
        <div class="success-msg">
            <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="jobs-grid" id="jobsContainer">
        @php $counter = 0; @endphp
        @forelse ($jobs as $job)
            @php $counter++; @endphp
            
            {{-- Show sidebar after every 2 job cards --}}
            @if($counter == 3)
                <div class="sidebar-card">
                    <div class="sidebar-badge">
                        <!-- <span class="sidebar-badge-emoji">🙌</span> -->
                        <span class="sidebar-badge-text">did you say candidate benefits?</span>
        </div>
                    <h3 class="sidebar-badge-emoji">🙌</h3>
                    <h3 class="sidebar-title">candidate care like no other</h3>
                    <div class="sidebar-footer">
                        <a href="/contact" class="sidebar-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <span class="sidebar-terms">*terms and conditions apply</span>
                    </div>
                </div>
            @endif
            
            <article class="job-card"
                     data-title="{{ strtolower($job->title) }}"
                     data-location="{{ strtolower($job->location ?? '') }}"
                     data-type="{{ strtolower($job->type ?? '') }}"
                     data-date="{{ $job->created_at ?? now() }}">
                
                <div class="job-badges">
                    @if($job->location)
                        <span class="badge">{{ strtolower($job->location) }}</span>
                    @endif
                    @if($job->type)
                        <span class="badge">{{ strtolower($job->type) }}</span>
                    @endif
                    @if($job->salary)
                        <span class="badge">{{ $job->salary }}</span>
                    @endif
                </div>
                
                <h2 class="job-title">{{ strtolower($job->title) }}</h2>
                
                <ul class="job-bullets">
                    @php
                        $lines = array_filter(array_map('trim', explode("\n", $job->description ?? '')));
                        $lines = array_slice($lines, 0, 3);
                    @endphp
                    
                    @if(count($lines) > 1)
                        @foreach($lines as $line)
                            <li>{{ Str::limit($line, 60) }}</li>
                        @endforeach
    @else
                        <li>{{ Str::limit($job->description, 80) }}</li>
                    @endif
                </ul>
                
                <div class="job-actions">
                    <a href="{{ route('apply_job', $job->id) }}" class="btn btn-primary">
                        Apply
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('view_job', $job->id) }}" class="btn btn-secondary">
                        More
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                        </div>
            </article>
        @empty
            <div class="no-results" style="display:block;">
                <h3>No jobs available</h3>
                <p>Check back soon for new opportunities</p>
                    </div>
        @endforelse
        
        {{-- Show sidebar if less than 3 jobs --}}
        @if($jobs->count() > 0 && $jobs->count() < 3)
            <div class="sidebar-card">
                <div class="sidebar-badge">
                    <span class="sidebar-badge-emoji">🙌</span>
                    <span class="sidebar-badge-text">did you say candidate benefits?</span>
                        </div>
                <h3 class="sidebar-title">candidate care like no other</h3>
                <div class="sidebar-footer">
                    <a href="/contact" class="sidebar-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <span class="sidebar-terms">*terms and conditions apply</span>
                        </div>
                        </div>
        @endif
    </div>
    
    <div id="noResults" class="no-results">
        <h3>there are no jobs for that location or filter</h3>
        <p>Try adjusting your search criteria</p>
    </div>
    
    <!-- Load More Section - Trade Assist Exact -->
    @if($jobs->count() > 0)
    <div class="load-more-section">
        <p class="load-more-text">displaying <strong id="visibleCount">{{ min(8, $jobs->count()) }}</strong> of <strong>{{ $jobs->count() }}</strong> jobs</p>
        @if($jobs->count() > 8)
        <button class="load-more-btn" id="loadMoreBtn">
            Load more jobs
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12l7 7 7-7"/>
            </svg>
        </button>
        @endif
        </div>
    @endif
</div>

<!-- Testimonials - Trade Assist Exact -->
<!-- <section class="testimonials">
    <div class="testimonials-top">
        <div class="rating-badge">4.6/5 on Google Reviews</div>
        
        <h2 class="testimonials-quote">"Such good communication. Always helpful and always there. Love working with them!!"</h2>
        <p class="testimonials-author">- Darsh Preet</p>
        
        <a href="#" class="google-reviews-btn">
            Read our Google Reviews
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
</div>

    <div class="testimonial-cards-container">
        <div class="testimonial-slider-wrapper">
            <button class="slider-arrow slider-arrow-left" id="sliderPrev">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
            
            <div class="testimonial-slider" id="testimonialSlider">
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>One of the best temping agency's I've been to and they are by far the best. Contacted me a couple days later. Found me a great job where I'm guaranteed 40+ hours a week and he is always getting in contact with me to see how I'm doing. If you are ever having trouble finding a job Andrew is your guy to see.</p>
                    <span class="card-author">Brayden Wilson</span>
                </div>
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>Thanks to Rachel for helping me get a job and a career path. Such good communication. Always helpful and always there. Love working with them !!</p>
                    <span class="card-author">Darsh Preet</span>
                </div>
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>Crazy good place to find work, staff are friendly and professional. A huge thanks to Rachel, she genuinely cares about you when you're under her wing. I highly recommend her for anyone who wishes to apply there.</p>
                    <span class="card-author">Jimmy Ngumo</span>
                </div>
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>Trade assist is one of the few temping agency's I've been to and they are by far the best. After applying online and had met at their office a couple days later, 2 hours a week. Andrew is my temping agent and he is always getting in contact making sure things are running smoothly. If you are ever having trouble finding a job!</p>
                    <span class="card-author">Michael Chen</span>
                </div>
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>Amazing agency! They helped me find a great job within a week. The staff is very professional and caring. I would definitely recommend Trade Assist to anyone looking for employment opportunities.</p>
                    <span class="card-author">Sarah Johnson</span>
                </div>
                <div class="testimonial-card">
                    <div class="card-stars">★ ★ ★ ★ ★</div>
                    <p>Best recruitment agency I've ever worked with. They genuinely care about placing you in the right role. Thanks to the whole team for their support and guidance throughout my job search!</p>
                    <span class="card-author">David Williams</span>
                </div>
            </div>
            
            <button class="slider-arrow slider-arrow-right" id="sliderNext">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>
        </div>
    </div>
    
    <div class="testimonials-bottom"></div>
</section> -->

<!-- CTA - Trade Assist Exact -->
<!-- <section class="cta">
    <h2>ready to join the trade assist team?</h2>
    <div class="cta-buttons">
        <a href="{{ route('candidates') }}" class="cta-btn cta-btn-primary">
            View our Job Opportunities
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
        <a href="/contact" class="cta-btn cta-btn-secondary">
            Let's get started
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</section> -->

<!-- Footer - Trade Assist Exact -->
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
                            <path d="M20 18h10v6H20z" fill="white"/>
                        </svg>
                    </div>
                    <div class="footer-logo-text">
                        <span class="footer-logo-name">JobPortal</span>
                        <span class="footer-logo-tagline">Staffing + Recruitment</span>
                    </div>
                </a>
                
                <div class="footer-buttons">
                    <a href="tel:0800999599" class="footer-btn-phone">
                        0800 999 599
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('candidates') }}" class="footer-btn-job">
                        Let's find you a job
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                
                <div class="social-links">
                    <a href="#">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        facebook
                    </a>
                    <a href="#">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg>
                        instagram
                    </a>
                    <a href="#">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        linkedin
                    </a>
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
                    <li><a href="#">Our Vision</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Careers</a></li>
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
            © {{ date('Y') }} Trade Assist New Zealand
        </div>
    </div>
</footer> -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const locationFilter = document.getElementById('locationFilter');
    const typeFilter = document.getElementById('typeFilter');
    const sortFilter = document.getElementById('sortFilter');
    const jobsContainer = document.getElementById('jobsContainer');
    const noResults = document.getElementById('noResults');
    const visibleCount = document.getElementById('visibleCount');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    
    let allJobs = Array.from(document.querySelectorAll('.job-card'));
    const totalJobs = allJobs.length;
    const jobsPerPage = 8;
    let currentlyShowing = jobsPerPage;
    
    // Initially hide jobs beyond first 8
    function initializeJobs() {
        allJobs.forEach((job, index) => {
            if (index >= jobsPerPage) {
                job.style.display = 'none';
            }
        });
        updateVisibleCount();
    }
    
    function updateVisibleCount() {
        const visibleJobs = allJobs.filter(job => job.style.display !== 'none').length;
        if (visibleCount) {
            visibleCount.textContent = visibleJobs;
        }
        
        // Hide load more button if all jobs are visible
        if (loadMoreBtn) {
            if (currentlyShowing >= totalJobs) {
                loadMoreBtn.style.display = 'none';
            } else {
                loadMoreBtn.style.display = 'inline-flex';
            }
        }
    }
    
    // Load more jobs
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const nextBatch = currentlyShowing + jobsPerPage;
            
            allJobs.forEach((job, index) => {
                if (index < nextBatch) {
                    job.style.display = '';
                }
            });
            
            currentlyShowing = Math.min(nextBatch, totalJobs);
            updateVisibleCount();
        });
    }
    
    function filterJobs() {
        const location = locationFilter.value.toLowerCase();
        const type = typeFilter.value.toLowerCase();
        
        let visible = 0;
        
        allJobs.forEach((job, index) => {
            const jobLocation = job.dataset.location || '';
            const jobType = job.dataset.type || '';
            
            const matchesLocation = !location || jobLocation === location;
            const matchesType = !type || jobType === type;
            
            if (matchesLocation && matchesType) {
                job.style.display = '';
                visible++;
            } else {
                job.style.display = 'none';
            }
        });
        
        if (visibleCount) visibleCount.textContent = visible;
        
        if (visible === 0 && allJobs.length > 0) {
            noResults.style.display = 'block';
        } else {
            noResults.style.display = 'none';
        }
        
        // Hide load more when filtering
        if (loadMoreBtn) {
            loadMoreBtn.style.display = (location || type) ? 'none' : 'inline-flex';
        }
    }
    
    function sortJobs() {
        const sort = sortFilter.value;
        
        allJobs.sort((a, b) => {
            if (sort === 'alphabetical') {
                return (a.dataset.title || '').localeCompare(b.dataset.title || '');
            } else {
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            }
        });
        
        allJobs.forEach(job => jobsContainer.appendChild(job));
    }
    
    // Initialize
    initializeJobs();
    
    locationFilter.addEventListener('change', filterJobs);
    typeFilter.addEventListener('change', filterJobs);
    sortFilter.addEventListener('change', () => {
        sortJobs();
        filterJobs();
    });
    
    // Testimonial Slider
    const slider = document.getElementById('testimonialSlider');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    
    if (slider && prevBtn && nextBtn) {
        const scrollAmount = 360; // card width + gap
        
        prevBtn.addEventListener('click', () => {
            slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });
        
        nextBtn.addEventListener('click', () => {
            slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
        
        // Drag to scroll
        let isDown = false;
        let startX;
        let scrollLeft;
        
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        
        slider.addEventListener('mouseleave', () => {
            isDown = false;
        });
        
        slider.addEventListener('mouseup', () => {
            isDown = false;
        });
        
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
        
        // Touch support
        slider.addEventListener('touchstart', (e) => {
            startX = e.touches[0].pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        
        slider.addEventListener('touchmove', (e) => {
            const x = e.touches[0].pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
    }
});
</script>

</body>
</html>
