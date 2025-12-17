<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>For Candidates - JobPortal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <?php
        use Illuminate\Support\Str;
    ?>
    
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
        
        /* Include Header/Footer Styles */
        <?php echo $__env->make('partials._header_footer_styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        
        /* ===== HERO SECTION - Background Image ===== */
        .hero {
            background: linear-gradient(to right, rgb(10 48 95 / 90%) 0%, rgb(10 47 95 / 70%) 50%, rgb(11 41 111 / 40%) 100%), url(https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80);
            background-size: cover;
            background-position: center right;
            min-height: 600px;
            padding: 80px 0 100px;
            display: flex;
            align-items: center;
        }
        
        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
            width: 100%;
        }
        
        .trusted-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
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
            font-size: 68px;
            color: white;
            line-height: 1.1;
            margin-bottom: 30px;
            max-width: 750px;
        }
        
        .hero h1 .highlight {
            font-weight: 800;
        }
        
        .hero h1 .light {
            font-weight: 400;
        }
        
        .hero-subtitle {
            font-size: 17px;
            color: rgba(255,255,255,0.9);
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 600px;
        }
        
        /* Search Box - Max People Style */
        .search-box {
            display: flex;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            max-width: 700px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .search-input-group {
            display: flex;
            align-items: center;
            flex: 1;
            padding: 0 20px;
            border-right: 1px solid #e5e7eb;
        }
        
        .search-input-group svg {
            width: 20px;
            height: 20px;
            stroke: #9ca3af;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .search-input-group input {
            flex: 1;
            border: none;
            padding: 20px 0;
            font-size: 15px;
            font-family: inherit;
            color: #333;
        }
        
        .search-input-group input:focus {
            outline: none;
        }
        
        .search-input-group input::placeholder {
            color: #9ca3af;
        }
        
        .search-select-group {
            display: flex;
            align-items: center;
            padding: 0 20px;
        }
        
        .search-select-group svg {
            width: 20px;
            height: 20px;
            stroke: #9ca3af;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .search-select-group select {
            border: none;
            padding: 20px 30px 20px 0;
            font-size: 15px;
            font-family: inherit;
            color: #333;
            background: transparent;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0 center;
            min-width: 150px;
        }
        
        .search-select-group select:focus {
            outline: none;
        }
        
        .search-btn {
            padding: 20px 35px;
            background: #2563eb;
            color: white;
            border: none;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        
        .search-btn:hover {
            background: #1d4ed8;
        }
        
        /* ===== JOBS SECTION ===== */
        .section {
            padding: 40px 0;
        }
        
        .section-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        
        .section-title {
            font-size: 36px;
            font-weight: 800;
            color: #0f172a;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #1e40af, #3b82f6);
            border-radius: 2px;
        }
        
        .see-all-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #1e40af;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 20px;
            background: #eff6ff;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .see-all-link:hover {
            gap: 14px;
            background: #dbeafe;
            transform: translateX(4px);
        }
        
        .see-all-link svg {
            width: 18px;
            height: 18px;
            transition: transform 0.3s;
        }
        
        .see-all-link:hover svg {
            transform: translateX(4px);
        }
        
        /* Job Cards - Modern Professional Style */
        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        
        .job-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #1e40af 0%, #3b82f6 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .job-card:hover {
            border-color: #1e40af;
            box-shadow: 0 20px 50px rgba(30, 64, 175, 0.15);
            transform: translateY(-6px);
        }
        
        .job-card:hover::before {
            opacity: 1;
        }
        
        .job-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .job-date {
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #f1f5f9;
            padding: 3px 8px;
            border-radius: 5px;
        }
        
        .job-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            line-height: 1.3;
            transition: color 0.2s;
        }
        
        .job-card h3 a:hover {
            color: #1e40af;
        }
        
        .job-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .job-tag {
            padding: 6px 12px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #bfdbfe;
            transition: all 0.2s;
        }
        
        .job-tag:hover {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            transform: translateY(-1px);
        }
        
        .job-tag.type {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #b45309;
            border-color: #fcd34d;
        }
        
        .job-highlights {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .job-highlight {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #334155;
            font-weight: 700;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #bbf7d0;
        }
        
        .job-highlight svg {
            width: 14px;
            height: 14px;
            stroke: #16a34a;
        }
        
        .job-description {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .job-card-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            margin-top: 0;
        }
        
        .job-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .job-btn svg {
            width: 14px !important;
            height: 14px !important;
        }
        
        .job-btn-primary {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }
        
        .job-btn-primary:hover {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
        }
        
        .job-btn-outline {
            border: 2px solid #e2e8f0;
            color: #334155;
            background: white;
        }
        
        .job-btn-outline:hover {
            border-color: #1e40af;
            color: #1e40af;
            background: #eff6ff;
            transform: translateY(-2px);
        }
        
        /* ===== SOLUTION SECTION ===== */
        .solution-section {
            background: #f8fafa;
        }
        
        .solution-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        .solution-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        }
        
        .solution-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        .solution-content h2 {
            font-size: 38px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .solution-content p {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .solution-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.2s;
        }
        
        .solution-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .solution-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== SECTORS SECTION ===== */
        .sectors-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .sectors-header h2 {
            font-size: 38px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }
        
        .sectors-header p {
            font-size: 16px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .sectors-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        
        .sector-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .sector-card:hover {
            border-color: #1e40af;
            box-shadow: 0 15px 40px rgba(13, 115, 119, 0.1);
            transform: translateY(-5px);
        }
        
        .sector-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .sector-icon svg {
            width: 32px;
            height: 32px;
            stroke: white;
        }
        
        .sector-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .sector-card p {
            font-size: 13px;
            color: #888;
            line-height: 1.6;
        }
        
        /* ===== WHY SECTION ===== */
        .why-section {
            background: #1e40af;
        }
        
        .why-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        .why-content h2 {
            font-size: 38px;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .why-content p {
            font-size: 16px;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .why-btn {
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
        
        .why-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .why-btn svg {
            width: 18px;
            height: 18px;
        }
        
        .why-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        
        .why-image img {
            width: 100%;
            height: 380px;
            object-fit: cover;
        }
        
        /* ===== CTA SECTION ===== */
        .cta-section {
            background: #f8fafa;
        }
        
        .cta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .cta-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 45px;
            transition: all 0.3s;
        }
        
        .cta-card:hover {
            border-color: #1e40af;
            box-shadow: 0 15px 40px rgba(13, 115, 119, 0.1);
        }
        
        .cta-label {
            font-size: 12px;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }
        
        .cta-card h3 {
            font-size: 28px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 15px;
        }
        
        .cta-card p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
        }
        
        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .cta-btn-primary {
            background: #1e40af;
            color: white;
        }
        
        .cta-btn-primary:hover {
            background: #1e3a8a;
        }
        
        .cta-btn-outline {
            border: 2px solid #1e40af;
            color: #1e40af;
        }
        
        .cta-btn-outline:hover {
            background: #1e40af;
            color: white;
        }
        
        .cta-btn svg {
            width: 16px;
            height: 16px;
        }
        
        /* Footer styles now in partials/_header_footer_styles.blade.php */
        
        /* ===== GUIDE SECTION ===== */
        .guide-section {
            background: #f0f4ff;
        }
        
        .guide-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        
        .guide-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            display: flex;
            align-items: flex-start;
            gap: 25px;
            border: 2px solid transparent;
            transition: all 0.3s;
            position: relative;
        }
        
        .guide-card:hover {
            border-color: #1e40af;
            box-shadow: 0 15px 40px rgba(30, 64, 175, 0.1);
            transform: translateY(-5px);
        }
        
        .guide-card.coming-soon {
            background: linear-gradient(135deg, #f8fafc 0%, #f0f4ff 100%);
        }
        
        .coming-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .guide-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .guide-icon svg {
            width: 32px;
            height: 32px;
            stroke: white;
        }
        
        .guide-content h3 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .guide-content p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        
        .guide-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1e40af;
            color: white;
            padding: 14px 28px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .guide-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .guide-btn.outline {
            background: transparent;
            color: #1e40af;
            border: 2px solid #1e40af;
        }
        
        .guide-btn.outline:hover {
            background: #1e40af;
            color: white;
        }
        
        .guide-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .hero h1 {
                font-size: 52px;
            }
            
            .sectors-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }
        
        @media (max-width: 992px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 42px;
            }
            
            .jobs-grid {
                grid-template-columns: 1fr;
            }
            
            .solution-grid, .why-grid, .cta-grid, .guide-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .solution-image, .why-image {
                order: -1;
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
            }
            
            .header-right {
                gap: 8px;
            }
            
            .header-btn {
                padding: 10px 16px;
                font-size: 13px;
            }
            
            .hero {
                min-height: auto;
                padding: 40px 0 60px;
                background-position: center;
            }
            
            .hero-inner {
                padding: 0 20px;
            }
            
            .trusted-badge {
                margin-bottom: 20px;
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
                font-size: 32px;
                line-height: 1.2;
                margin-bottom: 20px;
            }
            
            .hero-subtitle {
                font-size: 15px;
                line-height: 1.6;
                margin-bottom: 30px;
            }
            
            .search-box {
                flex-direction: column;
                max-width: 100%;
            }
            
            .search-input-group, .search-select-group {
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
                padding: 15px 20px;
            }
            
            .search-input-group input, .search-select-group select {
                padding: 15px 0;
                font-size: 14px;
            }
            
            .search-select-group select {
                min-width: auto;
                width: 100%;
            }
            
            .search-btn {
                border-radius: 0 0 12px 12px;
                padding: 18px 30px;
                font-size: 14px;
            }
            
            .section {
                padding: 50px 0;
            }
            
            .section-inner {
                padding: 0 20px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .section-title, .solution-content h2, .sectors-header h2, .why-content h2 {
                font-size: 28px;
            }
            
            .sectors-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-card {
                padding: 30px;
            }
            
            .guide-card {
                flex-direction: column;
                padding: 30px;
                text-align: center;
            }
            
            .guide-icon {
                margin: 0 auto;
            }
            
            .guide-btn {
                width: 100%;
                justify-content: center;
            }
            
            .cta-card h3 {
                font-size: 22px;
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
            
            .hero {
                padding: 30px 0 50px;
            }
            
            .trusted-badge {
                flex-wrap: wrap;
                gap: 8px;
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
                font-size: 26px;
                margin-bottom: 15px;
            }
            
            .hero h1 br {
                display: none;
            }
            
            .hero-subtitle {
                font-size: 14px;
                margin-bottom: 25px;
            }
            
            .search-box {
                border-radius: 10px;
            }
            
            .search-input-group, .search-select-group {
                padding: 12px 15px;
            }
            
            .search-input-group input, .search-select-group select {
                padding: 12px 0;
                font-size: 13px;
            }
            
            .search-btn {
                padding: 15px 25px;
                font-size: 13px;
            }
            
            .section {
                padding: 40px 0;
            }
            
            .section-title, .solution-content h2, .sectors-header h2, .why-content h2 {
                font-size: 24px;
            }
            
            .job-card {
                padding: 16px;
            }
            
            .cta-card {
                padding: 25px;
            }
            
            .guide-card {
                padding: 25px;
            }
        }
        
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 22px;
            }
            
            .hero-subtitle {
                font-size: 13px;
            }
            
            .search-input-group svg, .search-select-group svg {
                width: 18px;
                height: 18px;
            }
            
            .section-title {
                font-size: 22px;
            }
        }
        
        /* ===== SUCCESS TOAST NOTIFICATION ===== */
        .success-toast {
            position: fixed;
            top: 100px;
            right: 30px;
            z-index: 9999;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            padding: 20px 28px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 20px 50px rgba(5, 150, 105, 0.35), 0 8px 16px rgba(0,0,0,0.1);
            animation: slideInRight 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55), fadeOut 0.5s ease 4.5s forwards;
            max-width: 420px;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }
        
        .success-toast::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 50%);
            border-radius: 16px;
            pointer-events: none;
        }
        
        .success-toast-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            animation: scaleIn 0.4s ease 0.2s both;
        }
        
        .success-toast-icon svg {
            width: 26px;
            height: 26px;
            fill: white;
        }
        
        .success-toast-content {
            flex: 1;
        }
        
        .success-toast-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }
        
        .success-toast-message {
            font-size: 14px;
            opacity: 0.92;
            line-height: 1.4;
        }
        
        .success-toast-close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 26px;
            height: 26px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .success-toast-close:hover {
            background: rgba(255,255,255,0.35);
            transform: rotate(90deg);
        }
        
        .success-toast-close svg {
            width: 14px;
            height: 14px;
            stroke: white;
            stroke-width: 2.5;
        }
        
        .success-toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: rgba(255,255,255,0.4);
            border-radius: 0 0 16px 16px;
            animation: progressShrink 5s linear forwards;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(120%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            to {
                transform: translateX(30px);
                opacity: 0;
                visibility: hidden;
            }
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        @keyframes progressShrink {
            from {
                width: 100%;
            }
            to {
                width: 0%;
            }
        }
        
        @keyframes checkmark {
            0% {
                stroke-dashoffset: 100;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }
        
        .success-toast-icon .checkmark-circle {
            animation: checkmark 0.6s ease 0.3s both;
        }
        
        @media (max-width: 576px) {
            .success-toast {
                right: 15px;
                left: 15px;
                top: 80px;
                max-width: none;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Hero Section - Max People Style with Background Image -->
<section class="hero">
    <div class="hero-inner">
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
            <span class="highlight">Your Recruitment<br>Agency</span> <span class="light">For Your<br>Future Career</span>
        </h1>
        
        <p class="hero-subtitle">
            At JobPortal, we excel at bridging the gap between individuals and career opportunities, as a leading recruitment agency. We aim to assist with your career aspirations and contribute positively to your chosen field.
        </p>
        
        <form action="<?php echo e(route('candidates')); ?>" method="GET" class="search-box">
            <div class="search-input-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" name="keyword" placeholder="Job title or keyword" value="<?php echo e(request('keyword')); ?>">
            </div>
            <div class="search-select-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <select name="location">
                    <option value="">Select a region</option>
                    <?php if(isset($locations) && $locations->count() > 0): ?>
                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($loc); ?>" <?php echo e(request('location') == $loc ? 'selected' : ''); ?>>
                                <?php echo e($loc); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <option value="Northland" <?php echo e(request('location') == 'Northland' ? 'selected' : ''); ?>>Northland</option>
                        <option value="Auckland" <?php echo e(request('location') == 'Auckland' ? 'selected' : ''); ?>>Auckland</option>
                        <option value="Waikato" <?php echo e(request('location') == 'Waikato' ? 'selected' : ''); ?>>Waikato</option>
                        <option value="Bay of Plenty" <?php echo e(request('location') == 'Bay of Plenty' ? 'selected' : ''); ?>>Bay of Plenty</option>
                        <option value="Gisborne" <?php echo e(request('location') == 'Gisborne' ? 'selected' : ''); ?>>Gisborne</option>
                        <option value="Hawke's Bay" <?php echo e(request('location') == "Hawke's Bay" ? 'selected' : ''); ?>>Hawke's Bay</option>
                        <option value="Taranaki" <?php echo e(request('location') == 'Taranaki' ? 'selected' : ''); ?>>Taranaki</option>
                        <option value="Wellington" <?php echo e(request('location') == 'Wellington' ? 'selected' : ''); ?>>Wellington</option>
                        <option value="Marlborough" <?php echo e(request('location') == 'Marlborough' ? 'selected' : ''); ?>>Marlborough</option>
                        <option value="Canterbury" <?php echo e(request('location') == 'Canterbury' ? 'selected' : ''); ?>>Canterbury</option>
                        <option value="Otago" <?php echo e(request('location') == 'Otago' ? 'selected' : ''); ?>>Otago</option>
                        <option value="Southland" <?php echo e(request('location') == 'Southland' ? 'selected' : ''); ?>>Southland</option>
                    <?php endif; ?>
                </select>
            </div>
            <button type="submit" class="search-btn">Search Jobs</button>
        </form>
    </div>
</section>

<!-- Success Toast Notification -->
<?php if(session('success')): ?>
    <div class="success-toast" id="successToast">
        <div class="success-toast-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path class="checkmark-circle" d="M20 6L9 17l-5-5" stroke-dasharray="100" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="success-toast-content">
            <div class="success-toast-title">Success!</div>
            <div class="success-toast-message"><?php echo e(session('success')); ?></div>
        </div>
        <button class="success-toast-close" onclick="document.getElementById('successToast').style.display='none'">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
        <div class="success-toast-progress"></div>
    </div>
<?php endif; ?>

<!-- Main Content -->
<div class="main-content">
           

<!-- Browse Jobs Section -->
<section class="section">
    <div class="section-inner">
        <div class="section-header">
            <h2 class="section-title">Browse Jobs</h2>
            <a href="<?php echo e(route('candidates')); ?>" class="see-all-link">
                See All Jobs
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="jobs-grid">
            <?php $__currentLoopData = $jobs->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="job-card">
                <div class="job-card-header">
                    <span class="job-date">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <?php echo e($job->created_at ? $job->created_at->format('M d, Y') : 'New'); ?>

                    </span>
                </div>
                
                <h3><a href="<?php echo e(route('view_job', $job->id)); ?>"><?php echo e($job->title); ?></a></h3>
                
                <div class="job-meta">
                    <?php if($job->location): ?>
                    <span class="job-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <?php echo e($job->location); ?>

                    </span>
                    <?php endif; ?>
                    <?php if($job->type): ?>
                    <span class="job-tag type">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <?php echo e($job->type); ?>

                    </span>
                    <?php endif; ?>
                </div>
                <?php if($job->salary): ?>
                <div class="job-highlights">
                    <span class="job-highlight">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                        <?php echo e($job->salary); ?>

                    </span>
                </div>
                <?php endif; ?>
                
                <p class="job-description"><?php echo e(Str::limit($job->description, 100)); ?></p>
                
                <div class="job-card-footer">
                    <a href="<?php echo e(route('view_job', $job->id)); ?>" class="job-btn job-btn-outline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        View
                    </a>
                    <a href="<?php echo e(route('apply_job', $job->id)); ?>" class="job-btn job-btn-primary">
                        Apply
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Your Recruitment Agency Solution -->
<section class="section solution-section">
    <div class="section-inner">
        <div class="solution-grid">
            <div class="solution-image">
                <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800&q=80" alt="Workers in factory">
            </div>
            <div class="solution-content">
                <h2>Your Recruitment Agency Solution</h2>
                <p>
                    Your search for a reliable recruitment agency in New Zealand ends with JobPortal. We respond to your unique needs with tailored solutions. Our comprehensive understanding of diverse sectors empowers us to create personal strategies and guide you towards success.
                </p>
                <a href="<?php echo e(route('candidates')); ?>" class="solution-btn">
                    Find Out More
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- New Job Opportunities -->
<section class="section" style="background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);">
    <div class="section-inner">
        <div class="section-header">
            <h2 class="section-title">New Opportunities</h2>
            <a href="<?php echo e(route('candidates')); ?>" class="see-all-link">
                View All
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="jobs-grid">
            <?php $__currentLoopData = $jobs->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="job-card">
                <div class="job-card-header">
                    <span class="job-date">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <?php echo e($job->created_at ? $job->created_at->format('M d, Y') : 'New'); ?>

                    </span>
                </div>
                
                <h3><a href="<?php echo e(route('view_job', $job->id)); ?>"><?php echo e($job->title); ?></a></h3>
                
                <div class="job-meta">
                    <?php if($job->location): ?>
                    <span class="job-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <?php echo e($job->location); ?>

                    </span>
                    <?php endif; ?>
                    <?php if($job->type): ?>
                    <span class="job-tag type">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px;margin-right:4px;display:inline;vertical-align:middle;">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <?php echo e($job->type); ?>

                    </span>
                    <?php endif; ?>
                </div>
                
                <?php if($job->salary): ?>
                <div class="job-highlights">
                    <span class="job-highlight">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                        <?php echo e($job->salary); ?>

                    </span>
                </div>
                <?php endif; ?>
                
                <p class="job-description"><?php echo e(Str::limit($job->description, 100)); ?></p>
                
                <div class="job-card-footer">
                    <a href="<?php echo e(route('view_job', $job->id)); ?>" class="job-btn job-btn-outline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        Details
                    </a>
                    <a href="<?php echo e(route('apply_job', $job->id)); ?>" class="job-btn job-btn-primary">
                        Apply Now
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Job Search Simplified - Sectors -->
<section class="section" id="sectors">
    <div class="section-inner">
        <div class="sectors-header">
            <h2>Job Search Simplified</h2>
            <p>At JobPortal, we simplify your onboarding process, helping you secure the ideal job in our four core sectors.</p>
        </div>
        
        <div class="sectors-grid">
            <a href="<?php echo e(route('candidates')); ?>?type=construction" class="sector-card">
                <div class="sector-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 20h20M5 20V10l7-5 7 5v10"/>
                        <path d="M9 20v-6h6v6"/>
                    </svg>
                </div>
                <h3>Construction Jobs</h3>
                <p>General labourers, plumbing, carpenters, and more</p>
            </a>
            
            <a href="<?php echo e(route('candidates')); ?>?type=manufacturing" class="sector-card">
                <div class="sector-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                    </svg>
                </div>
                <h3>Manufacturing Jobs</h3>
                <p>Process workers, factory assistants, and more</p>
            </a>
            
            <a href="<?php echo e(route('candidates')); ?>?type=logistics" class="sector-card">
                <div class="sector-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13"/>
                        <path d="M16 8h4l3 3v5h-7V8z"/>
                        <circle cx="5.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                </div>
                <h3>Logistics Jobs</h3>
                <p>Drivers, couriers, Freight handlers, and more</p>
            </a>
            
            <a href="<?php echo e(route('candidates')); ?>?type=agriculture" class="sector-card">
                <div class="sector-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3>Agriculture Jobs</h3>
                <p>Forestry, horticulture, farming, and more</p>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose JobPortal -->
<section class="section why-section">
    <div class="section-inner">
        <div class="why-grid">
            <div class="why-content">
                <h2>Why Choose JobPortal?</h2>
                <p>
                    JobPortal, started as a specialised construction recruitment agency and has been a trailblazer in providing customised labour-hire solutions to leading construction firms throughout New Zealand. We've since expanded our reach into the agriculture, manufacturing, and logistics sectors. Begin your career journey with JobPortal today!
                </p>
                <a href="<?php echo e(route('candidates')); ?>" class="why-btn">
                    Find Out More
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="why-image">
                <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80" alt="New Zealand Farm Land">
            </div>
        </div>
    </div>
</section>

<!-- For Job Seekers / For Clients -->
<section class="section cta-section">
    <div class="section-inner">
        <div class="cta-grid">
            <div class="cta-card">
                <div class="cta-label">For Candidates</div>
                <h3>For Job Seekers</h3>
                <p>
                    Are you on the hunt for a job that matches your qualifications and ambitions? You've come to the right place! With our recruitment proficiency and bespoke solutions, we'll lead you towards the next milestone in your career.
                </p>
                <a href="<?php echo e(route('register')); ?>" class="cta-btn cta-btn-primary">
                    Register Now
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            
            <div class="cta-card">
                <div class="cta-label">For Employers</div>
                <h3>For Clients</h3>
                <p>
                    JobPortal serves as a conduit between competent candidates and clients across diverse sectors. We offer tailored labour-hire solutions designed to help you achieve your business goals. Let's elevate your business to new heights.
                </p>
                <a href="<?php echo e(route('clients')); ?>" class="cta-btn cta-btn-outline">
                    Find Out More
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- How To Guide Section -->
<section class="section guide-section">
    <div class="section-inner">
        <div class="guide-grid">
            <div class="guide-card">
                <div class="guide-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M16 13H8"/>
                        <path d="M16 17H8"/>
                        <path d="M10 9H8"/>
                    </svg>
                </div>
                <div class="guide-content">
                    <h3>How To Guide</h3>
                    <p>New to our timesheet system? Download our step-by-step guide to get started.</p>
                    <a href="#" class="guide-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download PDF
                    </a>
                </div>
            </div>
            
            <div class="guide-card coming-soon">
                <span class="coming-badge">Coming Soon</span>
                <div class="guide-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                        <line x1="8" y1="21" x2="16" y2="21"/>
                        <line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <div class="guide-content">
                    <h3>Online Portal</h3>
                    <p>Our new online timesheet portal is launching soon. Stay tuned for updates!</p>
                    <button type="button" onclick="openNotifyModal()" class="guide-btn outline">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 01-3.46 0"/>
                        </svg>
                        Get Notified
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php echo $__env->make('partials._footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/candidates.blade.php ENDPATH**/ ?>