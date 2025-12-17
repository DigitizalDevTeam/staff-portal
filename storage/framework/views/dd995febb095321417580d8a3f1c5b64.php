<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>For Clients - Labour Hire Services | JobPortal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff;
            color: #1a1a2e;
            line-height: 1.6;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        /* ===== TOP BAR ===== */
        .top-bar {
            background: #1e40af;
            display: flex;
        }
        
        .top-tab {
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .top-tab.active {
            background: #1e3a8a;
        }
        
        .top-tab:hover {
            background: #1e3a8a;
        }
        
        /* ===== HEADER ===== */
        .header {
            background: #1e3a8a;
            padding: 18px 0;
        }
        
        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: #1e40af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #3b82f6;
        }
        
        .logo-icon span {
            font-size: 28px;
            font-weight: 800;
            color: white;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-name {
            font-size: 28px;
            font-weight: 800;
            color: white;
            letter-spacing: 1px;
        }
        
        .logo-tagline {
            font-size: 10px;
            color: rgba(255,255,255,0.7);
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            color: white;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-link svg {
            width: 12px;
            height: 12px;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-btn {
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        /* ===== MOBILE MENU ===== */
        .mobile-menu-toggle {
            display: none;
            background: transparent;
            border: none;
            color: white;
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
            background: #1e3a8a;
            padding: 20px;
            overflow-y: auto;
            transition: right 0.3s;
            z-index: 9999;
            pointer-events: auto;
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
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .mobile-menu-close {
            background: transparent;
            border: none;
            color: white;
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
            color: white;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 15px;
            font-weight: 500;
        }
        
        .mobile-nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .mobile-nav-link svg {
            width: 18px;
            height: 18px;
        }
        
        .mobile-header-btns {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .mobile-header-btn {
            width: 100%;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: all 0.2s;
        }

        .btn-signin {
    background: #3b82f6;
    color: white;
}
        
        .btn-outline {
            border: 2px solid white;
            color: white;
        }
        
        .btn-outline:hover {
            background: white;
            color: #1e3a8a;
        }
        
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
        }
        
        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(to right, rgb(10 48 95 / 90%) 0%, rgb(10 47 95 / 70%) 50%, rgb(11 41 111 / 40%) 100%), url(https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80);
            background-size: cover;
            background-position: center;
            min-height: 550px;
            display: flex;
            align-items: center;
            padding: 80px 0;
        }
        
        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .hero-content {
            color: white;
        }
        
        .trusted-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .trusted-icon {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .trusted-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }
        
        .trusted-text {
            font-size: 15px;
            color: white;
            font-weight: 500;
        }
        
        .hero h1 {
            font-size: 52px;
            line-height: 1.15;
            margin-bottom: 25px;
        }
        
        .hero h1 .light {
            font-weight: 400;
        }
        
        .hero h1 .highlight {
            font-weight: 800;
        }
        
        .hero-subtitle {
            font-size: 16px;
            color: rgba(255,255,255,0.9);
            line-height: 1.8;
            margin-bottom: 35px;
        }
        
        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #1e3a8a;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.2s;
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .hero-btn svg {
            width: 18px;
            height: 18px;
        }
        
        .hero-image {
            display: flex;
            justify-content: flex-end;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }
        
        /* ===== SECTION STYLES ===== */
        .section {
            padding: 80px 0;
        }
        
        #process.section {
            padding-bottom: 0;
            margin-bottom: 0;
        }
        
        .engagement-section {
            padding-top: 0;
            margin-top: 0;
        }
        
        /* Ensure continuous flow - no gaps between sections */
        #process + .engagement-section {
            padding-top: 0 !important;
            margin-top: 0 !important;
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
            font-size: 38px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }
        
        .section-header p {
            font-size: 16px;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }
        
        /* ===== PROCESS SECTION - Max People Style ===== */
        .process-top {
            display: grid;
            grid-template-columns: 450px 1fr;
            gap: 60px;
            align-items: start;
            margin-bottom: 0;
        }
        
        .process-image {
            position: sticky;
            top: 20px;
            order: 1;
            align-self: start;
        }
        
        .process-image img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 0 80px 0 80px;
        }
        
        .process-item-content_h {
            order: 2;
        }
        
        .process-item-content_h {
            padding-left: 20px;
        }
        
        .process-intro h2 {
            font-size: 42px;
            font-weight: 400;
            font-style: italic;
            color: #1a1a2e;
            line-height: 1.2;
            margin-bottom: 25px;
        }
        
        .process-intro p {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
        }
        
        .process-items {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 50px 80px;
        }
        
        .process-item {
            display: flex;
            gap: 20px;
        }
        
        .process-item-icon {
            flex-shrink: 0;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 5px;
        }
        
        .process-item-icon svg {
            width: 35px;
            height: 35px;
            fill: #1e40af;
        }
        

        .process-item-content_h {
            padding-top: 20px;
        }
        
        .process-item-content_h h3 {
            font-size: 52px;
            font-weight: 600;
            color: #1a1a1a;
            line-height: 1.15;
            margin-bottom: 25px;
        }
        
        .process-item-content_h > p {
            font-size: 16px;
            color: #333;
            line-height: 1.8;
            margin-bottom: 35px;
        }
        
        .process-item-content {
            padding-left: 0;
            border-left: none;
            margin-bottom: 35px;
        }
        
        .process-item-content h3 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            display: block;
        }
        
        .process-item-content p {
            font-size: 16px;
            color: #334155;
            line-height: 1.85;
            margin-bottom: 0;
        }
        
        /* ===== ENGAGEMENT SECTION - Max People Style ===== */
        .engagement-section {
            background: #f0f4ff;
        }
        
        .engagement-row {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1fr;
            gap: 50px;
            align-items: start;
        }
        
        .engagement-intro h2 {
            font-size: 42px;
            font-weight: 400;
            font-style: italic;
            color: #1e40af;
            line-height: 1.2;
            margin-bottom: 25px;
        }
        
        .engagement-intro > p {
            font-size: 15px;
            color: #444;
            line-height: 1.8;
        }
        
        .engagement-card {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .engagement-card-icon {
            width: 28px;
            height: 28px;
            color: #1e40af;
        }
        
        .engagement-card-icon svg {
            width: 100%;
            height: 100%;
            fill: #1e40af;
        }
        
        .engagement-card h3 {
            font-size: 28px;
            font-weight: 700;
            font-style: italic;
            color: #1e40af;
            line-height: 1.2;
        }
        
        .engagement-card p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
        }
        
        /* Legacy styles for other uses */
        .engagement-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        .engagement-content h2 {
            font-size: 38px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 20px;
        }
        
        .engagement-content > p {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 35px;
        }
        
        .engagement-item {
            margin-bottom: 30px;
            padding-left: 25px;
            border-left: 3px solid #1e40af;
        }
        
        .engagement-item h4 {
            font-size: 17px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        
        .engagement-item p {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
        }
        
        .engagement-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        }
        
        .engagement-image img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }
        
        /* ===== SOURCING SECTION ===== */
        .sourcing-section {
            background: #1e40af;
            color: white;
        }
        
        .sourcing-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        .sourcing-content h2 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 25px;
        }
        
        .sourcing-content .quote {
            font-size: 18px;
            font-style: italic;
            color: rgba(255,255,255,0.9);
            margin-bottom: 25px;
            padding-left: 20px;
            border-left: 3px solid #3b82f6;
        }
        
        .sourcing-content p {
            font-size: 16px;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .sourcing-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #1e40af;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.2s;
        }
        
        .sourcing-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .sourcing-btn svg {
            width: 18px;
            height: 18px;
        }
        
        .sourcing-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        
        .sourcing-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        /* ===== ASSESSMENT SECTION - Max People Style ===== */
        .assessment-section {
            background: #f0f4ff;
        }
        
        .assessment-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }
        
        .assessment-content h2 {
            font-size: 42px;
            font-weight: 400;
            font-style: italic;
            color: #1a1a2e;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        
        .assessment-content > p {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 40px;
        }
        
        .assessment-items {
            display: flex;
            flex-direction: column;
            gap: 35px;
        }
        
        .assessment-item {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }
        
        .assessment-item-icon {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            color: #1e40af;
        }
        
        .assessment-item-icon svg {
            width: 100%;
            height: 100%;
            fill: #1e40af;
        }
        
        .assessment-item-text h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 10px;
            line-height: 1.2;
        }
        
        .assessment-item-text p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
        }
        
        .assessment-image {
            position: relative;
        }

        .assessment-image_i img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 0 80px 0 80px;
        }
        
        .assessment-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 0 0 0 80px;
        }
        
        /* ===== EXPERTISE BANNER - Max People Style ===== */
        .expertise-section {
            padding: 60px 50px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .expertise-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 500px;
            overflow: hidden;
        }
        
        .expertise-image {
            position: relative;
        }
        
        .expertise-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 80px 0 0 0;
        }
        
        .expertise-content {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 60px 50px;
            border-radius: 0px 0 80px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .expertise-label {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }
        
        .expertise-content h2 {
            font-size: 42px;
            font-weight: 400;
            font-style: italic;
            color: white;
            line-height: 1.2;
            margin-bottom: 25px;
        }
        
        .expertise-content p {
            font-size: 15px;
            color: rgba(255,255,255,0.9);
            line-height: 1.8;
            margin-bottom: 35px;
        }
        
        .expertise-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #2563eb;
            color: white;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s;
            width: fit-content;
        }
        
        .expertise-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: #0f172a;
            color: white;
            padding: 70px 0 40px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
        }
        
        .footer-brand {
            max-width: 280px;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .footer-logo-icon {
            width: 45px;
            height: 45px;
            background: #1e40af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #3b82f6;
        }
        
        .footer-logo-icon span {
            font-size: 22px;
            font-weight: 800;
            color: white;
        }
        
        .footer-logo-text {
            font-size: 22px;
            font-weight: 800;
        }
        
        .footer-brand p {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.7;
        }
        
        .footer-col h4 {
            font-size: 13px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col li {
            margin-bottom: 12px;
        }
        
        .footer-col a {
            font-size: 14px;
            color: #94a3b8;
            transition: color 0.2s;
        }
        
        .footer-col a:hover {
            color: white;
        }
        
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid #1e293b;
        }
        
        .footer-bottom p {
            font-size: 14px;
            color: #64748b;
        }
        
        .footer-bottom-links {
            display: flex;
            gap: 30px;
        }
        
        .footer-bottom-links a {
            font-size: 14px;
            color: #64748b;
            transition: color 0.2s;
        }
        
        .footer-bottom-links a:hover {
            color: white;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .hero h1 {
                font-size: 42px;
            }
            
            .process-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu {
                display: none !important;
            }
        }
        
        @media (max-width: 992px) {
            .header-left {
                gap: 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .logo-text {
                display: none;
            }
            
            .hero-inner {
                grid-template-columns: 1fr;
            }
            
            .hero-image {
                display: none;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .process-top {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .process-items {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .engagement-row {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
            
            .assessment-row {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .assessment-image {
                order: -1;
            }
            
            .engagement-grid, .sourcing-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .engagement-image, .sourcing-image {
                order: -1;
            }
            
            .assessment-grid {
                grid-template-columns: 1fr;
            }
            
            .expertise-wrapper {
                grid-template-columns: 1fr;
            }
            
            .expertise-image {
                order: -1;
            }
            
            .expertise-image img {
                height: 350px;
                border-radius: 0 0 30px 30px;
            }
            
            .expertise-content {
                border-radius: 0;
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-inner, .hero-inner, .section-inner {
                padding-left: 20px;
                padding-right: 20px;
            }
            
            .top-bar {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .top-tab {
                padding: 10px 16px;
                font-size: 12px;
                flex: 1;
                text-align: center;
                min-width: 0;
            }
            
            .header-left {
                gap: 20px;
            }
            
            .logo-text {
                display: none;
            }
            
            .header-right {
                gap: 8px;
            }
            
            .header-right .nav-link {
                display: none;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .header-btn {
                padding: 10px 16px;
                font-size: 13px;
            }
            
            .btn-register {
                display: none;
            }
            
            .hero {
                min-height: auto;
                padding: 40px 0 60px;
            }
            
            .hero-inner {
                padding: 0 20px;
            }
            
            .trusted-badge {
                margin-bottom: 20px;
                flex-wrap: wrap;
                gap: 8px;
            }
            
            .trusted-icon {
                width: 32px;
                height: 32px;
            }
            
            .trusted-icon svg {
                width: 18px;
                height: 18px;
            }
            
            .trusted-text {
                font-size: 13px;
            }
            
            .hero h1 {
                font-size: 28px;
                line-height: 1.2;
                margin-bottom: 20px;
            }
            
            .hero h1 br {
                display: none;
            }
            
            .hero-subtitle {
                font-size: 15px;
                line-height: 1.6;
                margin-bottom: 30px;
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
            
            .section-header h2, .engagement-content h2, .sourcing-content h2, .assessment-content h2, .process-intro h2, .engagement-intro h2 {
                font-size: 28px;
            }
            
            .expertise-section {
                padding: 40px 20px;
            }
            
            .expertise-content {
                padding: 40px 25px;
            }
            
            .expertise-content h2 {
                font-size: 28px;
            }
            
            .assessment-item-text h3 {
                font-size: 22px;
            }
            
            .assessment-image img {
                height: 350px;
            }
            
            .engagement-row {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .engagement-card h3 {
                font-size: 22px;
            }
            
            .process-item-content h3 {
                font-size: 22px;
            }
            
            .process-image img {
                height: 280px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
        
        @media (max-width: 576px) {
            .hero-inner, .section-inner {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .top-tab {
                padding: 8px 12px;
                font-size: 11px;
            }
            
            .header-inner {
                padding: 0 12px;
            }
            
            .logo-icon {
                width: 36px;
                height: 36px;
            }
            
            .logo-icon span {
                font-size: 18px;
            }
            
            .logo-name {
                font-size: 18px;
            }
            
            .header-btn {
                padding: 8px 12px;
                font-size: 11px;
            }
            
            .mobile-menu-content {
                width: 280px;
            }
            
            .hero {
                padding: 30px 0 50px;
            }
            
            .trusted-badge {
                margin-bottom: 15px;
            }
            
            .trusted-icon {
                width: 28px;
                height: 28px;
            }
            
            .trusted-icon svg {
                width: 16px;
                height: 16px;
            }
            
            .trusted-text {
                font-size: 12px;
            }
            
            .hero h1 {
                font-size: 24px;
                margin-bottom: 15px;
            }
            
            .hero-subtitle {
                font-size: 14px;
                margin-bottom: 25px;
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
            
            .section-header h2, .engagement-content h2, .sourcing-content h2, .assessment-content h2, .process-intro h2, .engagement-intro h2 {
                font-size: 24px;
            }
            
            .section-header p {
                font-size: 14px;
            }
            
            .expertise-content {
                padding: 30px 20px;
            }
            
            .expertise-content h2 {
                font-size: 24px;
            }
            
            .assessment-item-text h3, .engagement-card h3, .process-item-content h3 {
                font-size: 20px;
            }
            
            .process-image img, .assessment-image img {
                height: 250px;
            }
        }
        
        @media (max-width: 480px) {
            .top-tab {
                padding: 8px 10px;
                font-size: 10px;
            }
            
            .logo-text {
                display: none;
            }
            
            .header-btn {
                padding: 7px 10px;
                font-size: 10px;
            }
            
            .mobile-menu-content {
                width: 100%;
                max-width: 100vw;
            }
            
            .hero h1 {
                font-size: 22px;
            }
            
            .hero-subtitle {
                font-size: 13px;
            }
            
            .section-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<!-- Top Bar -->
<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-content">
            <div class="trusted-badge">
                <div class="trusted-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M16 13H8"/>
                        <path d="M16 17H8"/>
                        <path d="M10 9H8"/>
                    </svg>
                </div>
                <span class="trusted-text">Trusted by Hawkins, Downer, and more</span>
            </div>
            
            <h1>
                <span class="light">Build Your Ideal Team with our</span> <span class="highlight">New Zealand</span> <span class="light">Labour Hire Services</span>
            </h1>
            
            <p class="hero-subtitle">
                At JobPortal, excellence is at the heart of what we do. We stand by our promises, fulfilling our duties with the utmost honesty. We tackle challenges head-on, remaining committed and dedicated to adding value for our clients and our people.
            </p>
            
            <a href="#process" class="hero-btn">
                Learn more
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&q=80" alt="Professional team meeting">
        </div>
    </div>
</section>

<!-- Our Effective Labour Hire Process - Max People Style -->
<section class="section" id="process">
    <div class="section-inner">
        <div class="process-top">
            <div class="process-image">
                <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&q=80" alt="Professional business meeting">
            </div>
            <div class="process-item-content_h">
                <h3>Our Effective<br>Labour Hire<br>Process</h3>
                <p>Our labour hire process is thorough, swift, and effective. We prioritise transparent communication with our clients, customising our strategies to align with their goals. Our comprehensive procedure involves:</p>
                <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Sourcing<br>candidates</h3>
                    <p>Utilising our expansive pipeline of local and international candidates, we adopt diverse strategies to match the right people to the right roles.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Interviewing</h3>
                    <p>Each prospective hire undergoes a comprehensive interview where we assess their skills, previous experiences, and suitability with the role and our client's culture.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                        <path d="M22 4L12 14.01l-3-3"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Candidate<br>Screening</h3>
                    <p>We conduct thorough scrutiny of every candidate, including reference checks, initial drug tests, and verification of current certifications.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                        <path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Job Offers</h3>
                    <p>We work in collaboration with our clients to ensure a cultural fit, discovering the perfect candidate for their role.</p>
                </div>
            </div>
        </div>
        </div>
        
        <!-- <div class="process-items">
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Sourcing<br>candidates</h3>
                    <p>Utilising our expansive pipeline of local and international candidates, we adopt diverse strategies to match the right people to the right roles.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Interviewing</h3>
                    <p>Each prospective hire undergoes a comprehensive interview where we assess their skills, previous experiences, and suitability with the role and our client's culture.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                        <path d="M22 4L12 14.01l-3-3"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Candidate<br>Screening</h3>
                    <p>We conduct thorough scrutiny of every candidate, including reference checks, initial drug tests, and verification of current certifications.</p>
                </div>
            </div>
            
            <div class="process-item">
                <div class="process-item-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                        <path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                    </svg>
                </div>
                <div class="process-item-content">
                    <h3>Job Offers</h3>
                    <p>We work in collaboration with our clients to ensure a cultural fit, discovering the perfect candidate for their role.</p>
                </div>
            </div>
        </div> -->
    </div>
</section>

<!-- Client Engagement Section - Max People Style -->
<section class="section engagement-section">
    <div class="section-inner">
        <div class="engagement-row">
            <div class="engagement-intro">
                <h2>Client<br>Engagement</h2>
                <p>Building robust relationships is vital to us. We strive to deeply understand our client's hiring requirements, objectives, and culture. Our comprehensive services include</p>
            </div>
            
            <div class="engagement-card">
                <div class="engagement-card-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                    </svg>
                </div>
                <h3>Conduct<br>client<br>interviews</h3>
                <p>We invest time to understand our client's distinct needs and cultures, enabling us to identify the most suitable candidates.</p>
            </div>
            
            <div class="engagement-card">
                <div class="engagement-card-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M16 13H8"/>
                        <path d="M16 17H8"/>
                        <path d="M10 9H8"/>
                    </svg>
                </div>
                <h3>Create job<br>descriptions</h3>
                <p>In partnership with our clients, we craft detailed job descriptions that accurately reflect the role and its requirements.</p>
            </div>
            
            <div class="engagement-card">
                <div class="engagement-card-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="M22 7l-10 7L2 7"/>
                    </svg>
                </div>
                <h3>Provide<br>regular<br>updates</h3>
                <p>We keep our clients informed throughout the recruitment process, providing regular progress reports and updates on the candidate pool.</p>
            </div>
        </div>
    </div>
</section>

<!-- Candidate Sourcing Section -->
<section class="section sourcing-section">
    <div class="section-inner">
        <div class="sourcing-grid">
        <div class="process-image">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&q=80" alt="Professional team collaboration">
            </div>
            <div class="sourcing-content">
                <h2>Candidate Sourcing</h2>
                <p class="quote">It's not just about what you know, it's also about who you know!</p>
                <p>
                    We leverage our wide network of local and international talent, utilising diverse strategies to match the right individuals with the right opportunities. Following a rigorous vetting process, we work closely with our clients during the offer stage, ensuring the perfect candidate for each role.
                </p>
                <a href="<?php echo e(route('contact')); ?>" class="sourcing-btn">
                    Inquire Now
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
          
        </div>
    </div>
</section>

<!-- Candidate Assessment Section - Max People Style -->
<section class="section assessment-section">
    <div class="section-inner">
        <div class="assessment-row">
            <div class="assessment-content">
                <h2>Candidate<br>Assessment</h2>
                <p>We adhere to a meticulous assessment process to ensure candidates align with our client's needs and expectations. This includes:</p>
                
                <div class="assessment-items">
                    <div class="assessment-item">
                        <div class="assessment-item-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M14.7 6.3a1 1 0 000-1.4l-3-3a1 1 0 00-1.4 0l-10 10a1 1 0 000 1.4l3 3a1 1 0 001.4 0l10-10z"/>
                                <path d="M21 21l-7-7"/>
                            </svg>
                        </div>
                        <div class="assessment-item-text">
                            <h3>Skills testing</h3>
                            <p>We assess candidates' skills, verifying their CVs to ensure they're a suitable match for the job.</p>
                        </div>
                    </div>
                    
                    <div class="assessment-item">
                        <div class="assessment-item-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                                <path d="M22 4L12 14.01l-3-3"/>
                            </svg>
                        </div>
                        <div class="assessment-item-text">
                            <h3>Reference checks</h3>
                            <p>We carry out a minimum of three reference checks to confirm candidates' past employment.</p>
                        </div>
                    </div>
                    
                    <div class="assessment-item">
                        <div class="assessment-item-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <path d="M14 2v6h6"/>
                                <path d="M9 15l2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="assessment-item-text">
                            <h3>Culture fit</h3>
                            <p>We gauge candidates' fit with our clients' cultures, ensuring they'll thrive in their new roles.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="assessment-image_i">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80" alt="Professional office team">
            </div>
        </div>
    </div>
</section>

<!-- Expertise Section - Max People Style -->
<section class="expertise-section">
    <div class="expertise-wrapper">
        <div class="expertise-image">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80" alt="Modern corporate building">
        </div>
        <div class="expertise-content">
            <span class="expertise-label">GET STARTED</span>
            <h2>Our Company's<br>Expertise is Expanding!</h2>
            <p>
                At JobPortal, we are a leading construction recruitment agency that provides high-quality outsourced labour hire solutions to the top construction companies in New Zealand's civil, commercial, and residential sectors. Our success has enabled us to expand our services and offer exceptional labour solutions to the agriculture, manufacturing, and logistics sectors. We are pleased to be your preferred agency for all your recruitment needs.
            </p>
            <a href="<?php echo e(route('contact')); ?>" class="expertise-btn">Inquire Now</a>
        </div>
    </div>
</section>

<!-- Footer -->
<?php echo $__env->make('partials._footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!--<footer class="footer">-->
<!--    <div class="section-inner">-->
<!--        <div class="footer-grid">-->
<!--            <div class="footer-brand">-->
<!--                <div class="footer-logo">-->
<!--                    <div class="footer-logo-icon">-->
<!--                        <span>JP</span>-->
<!--                    </div>-->
<!--                    <span class="footer-logo-text">JobPortal</span>-->
<!--                </div>-->
<!--                <p>Our mission is to deliver unparalleled service, tailored to your unique recruitment needs. Trust us to find the right people for the right results.</p>-->
<!--            </div>-->
            
<!--            <div class="footer-col">-->
<!--                <h4>For Candidates</h4>-->
<!--                <ul>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>">Browse Jobs</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>">Candidate Perks</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>">Work & Live in NZ</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>">FAQs</a></li>-->
<!--                </ul>-->
<!--            </div>-->
            
<!--            <div class="footer-col">-->
<!--                <h4>For Employers</h4>-->
<!--                <ul>-->
<!--                    <li><a href="/clients">Recruitment</a></li>-->
<!--                    <li><a href="/clients">Overseas Hiring</a></li>-->
<!--                    <li><a href="/clients#faq">FAQs</a></li>-->
<!--                </ul>-->
<!--            </div>-->
            
<!--            <div class="footer-col">-->
<!--                <h4>Sectors</h4>-->
<!--                <ul>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>?type=manufacturing">Manufacturing</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>?type=logistics">Logistics</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>?type=agriculture">Agriculture</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>?type=construction">Construction</a></li>-->
<!--                </ul>-->
<!--            </div>-->
            
<!--            <div class="footer-col">-->
<!--                <h4>About Us</h4>-->
<!--                <ul>-->
<!--                    <li><a href="/contact">Get In Touch</a></li>-->
<!--                    <li><a href="<?php echo e(route('candidates')); ?>">Our Story</a></li>-->
<!--                    <li><a href="/blog">Blog</a></li>-->
<!--                    <li><a href="/timesheets">Timesheets</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--        </div>-->
        
<!--        <div class="footer-bottom">-->
<!--            <p>© <?php echo e(date('Y')); ?> JobPortal. All Rights Reserved.</p>-->
<!--            <div class="footer-bottom-links">-->
<!--                <a href="#">Terms of Business</a>-->
<!--                <a href="#">Terms of Website</a>-->
<!--                <a href="#">Privacy Policy</a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</footer>-->

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/clients.blade.php ENDPATH**/ ?>