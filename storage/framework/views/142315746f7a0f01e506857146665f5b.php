<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($blog->title ?? 'Blog Post'); ?> - JobPortal</title>
    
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
            background: #f8fafc;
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
        
        .nav-link {
            color: white !important;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1) !important;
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
        
        .mobile-menu-toggle {
            color: white !important;
        }
        
        /* ===== MOBILE MENU COLORS ===== */
        .mobile-menu-content {
            background: white !important;
        }
        
        .mobile-menu-header {
            border-bottom: 1px solid #e5e7eb !important;
        }
        
        .mobile-menu-close {
            color: #666 !important;
        }
        
        .mobile-menu-close:hover {
            color: #333 !important;
        }
        
        .mobile-nav-link {
            color: #666 !important;
        }
        
        .mobile-nav-link:hover {
            background: #f0f4ff !important;
            color: #1e40af !important;
        }
        
        .mobile-nav-link svg {
            stroke: #666 !important;
        }
        
        .mobile-nav-link:hover svg {
            stroke: #1e40af !important;
        }
        
        .mobile-header-btns {
            border-top: 1px solid #e5e7eb !important;
        }
        
        .mobile-header-btn.btn-signin {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        .mobile-header-btn.btn-signin:hover {
            background: #1e40af !important;
        }
        
        .mobile-header-btn.btn-register {
            background: #2563eb !important;
            color: white !important;
        }
        
        .mobile-header-btn.btn-register:hover {
            background: #1d4ed8 !important;
        }
        
        .back-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }
        
        .back-link:hover {
            gap: 12px;
            color: rgba(255,255,255,0.9) !important;
        }
        
        .back-link svg {
            width: 18px;
            height: 18px;
            stroke: white;
        }
        
        /* ===== ARTICLE ===== */
        .article-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 50px 80px;
        }
        
        .article-header {
            margin-bottom: 40px;
        }
        
        .article-category {
            display: inline-block;
            background: #f0f4ff;
            color: #1e40af;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .article-title {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.3;
            margin-bottom: 20px;
        }
        
        .article-meta {
            display: flex;
            align-items: center;
            gap: 25px;
            color: #666;
            font-size: 14px;
        }
        
        .article-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .article-meta svg {
            width: 16px;
            height: 16px;
        }
        
        .article-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            border-radius: 20px;
            margin-bottom: 40px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .article-image svg {
            width: 80px;
            height: 80px;
            stroke: #1e40af;
            opacity: 0.3;
        }
        
        .article-content {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.05);
        }
        
        .article-content p {
            font-size: 17px;
            line-height: 1.9;
            color: #444;
            margin-bottom: 25px;
        }
        
        .article-content h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 40px 0 20px;
        }
        
        .article-content h3 {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 30px 0 15px;
        }
        
        .article-content ul, .article-content ol {
            margin: 20px 0;
            padding-left: 25px;
        }
        
        .article-content li {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
            margin-bottom: 10px;
        }
        
        .article-content blockquote {
            background: #f0f4ff;
            border-left: 4px solid #1e40af;
            padding: 25px 30px;
            margin: 30px 0;
            border-radius: 0 12px 12px 0;
            font-style: italic;
            font-size: 18px;
            color: #1e40af;
        }
        
        /* ===== SHARE ===== */
        .share-section {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e5e7eb;
        }
        
        .share-section span {
            font-weight: 600;
            color: #333;
        }
        
        .share-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #666;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .share-btn:hover {
            background: #1e40af;
            color: white;
        }
        
        .share-btn svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== RELATED POSTS ===== */
        .related-section {
            margin-top: 60px;
        }
        
        .related-section h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 30px;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        
        .related-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .related-image {
            height: 140px;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .related-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .related-image svg {
            width: 40px;
            height: 40px;
            stroke: #1e40af;
            opacity: 0.5;
        }
        
        .related-content {
            padding: 20px;
        }
        
        .related-card h3 {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
            line-height: 1.4;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: #0f172a;
            color: white;
            padding: 50px 0 30px;
            margin-top: 80px;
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
        @media (max-width: 1200px) {
            .header {
                background: #1e3a8a !important;
            }
            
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
                color: white !important;
            }
        }
        
        @media (max-width: 992px) {
            .header {
                background: #1e3a8a !important;
                padding: 12px 0 !important;
            }
            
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
                color: white !important;
            }
            
            .logo-icon {
                background: #1e40af !important;
                border: 3px solid #3b82f6 !important;
            }
            
            .logo-icon span {
                color: white !important;
            }
            
            .logo-name {
                color: white !important;
            }
            
            .header-btn {
                background: #3b82f6 !important;
                color: white !important;
            }
            
            .header-btn:hover {
                background: #1e40af !important;
            }
            
            .article-container {
                padding: 50px 30px 60px;
            }
            
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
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
                background: #1e3a8a !important;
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
                background: #1e40af !important;
                border: 3px solid #3b82f6 !important;
            }
            
            .logo-icon span {
                font-size: 20px !important;
                color: white !important;
            }
            
            .logo-text {
                display: none !important;
            }
            
            .logo-name {
                font-size: 20px !important;
                color: white !important;
            }
            
            .header-right {
                gap: 8px !important;
            }
            
            .header-btn {
                padding: 8px 14px !important;
                font-size: 12px !important;
                background: #3b82f6 !important;
                color: white !important;
            }
            
            .header-btn:hover {
                background: #1e40af !important;
            }
            
            .btn-register {
                display: none !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
                color: white !important;
            }
            
            .article-container {
                padding: 40px 20px 50px;
            }
            
            .article-header {
                margin-bottom: 30px;
            }
            
            .article-category {
                padding: 7px 16px;
                font-size: 12px;
                margin-bottom: 15px;
            }
            
            .article-title {
                font-size: 28px;
                margin-bottom: 15px;
            }
            
            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                font-size: 13px;
            }
            
            .article-image {
                height: 250px;
                border-radius: 16px;
                margin-bottom: 30px;
            }
            
            .article-content {
                padding: 30px 20px;
                border-radius: 16px;
            }
            
            .article-content p {
                font-size: 15px;
                line-height: 1.8;
                margin-bottom: 20px;
            }
            
            .article-content h2 {
                font-size: 24px;
                margin: 30px 0 15px;
            }
            
            .article-content h3 {
                font-size: 20px;
                margin: 25px 0 12px;
            }
            
            .article-content blockquote {
                padding: 20px 25px;
                font-size: 16px;
                margin: 25px 0;
            }
            
            .share-section {
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 30px;
                padding-top: 25px;
            }
            
            .share-btn {
                width: 38px;
                height: 38px;
            }
            
            .related-section {
                margin-top: 50px;
            }
            
            .related-section h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            
            .related-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .footer {
                padding: 40px 0 25px;
                margin-top: 60px;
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
                gap: 15px;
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
                background: #1e40af !important;
                border: 3px solid #3b82f6 !important;
            }
            
            .logo-icon span {
                font-size: 18px !important;
                color: white !important;
            }
            
            .logo-name {
                font-size: 18px !important;
                color: white !important;
            }
            
            .header-right {
                gap: 6px !important;
            }
            
            .header-btn {
                padding: 8px 12px !important;
                font-size: 11px !important;
                background: #3b82f6 !important;
                color: white !important;
            }
            
            .header-btn:hover {
                background: #1e40af !important;
            }
            
            .mobile-menu-toggle {
                padding: 6px !important;
                color: white !important;
            }
            
            .mobile-menu-toggle svg {
                width: 20px !important;
                height: 20px !important;
                stroke: white !important;
            }
            
            .article-container {
                padding: 35px 15px 40px;
            }
            
            .article-category {
                padding: 6px 14px;
                font-size: 11px;
            }
            
            .article-title {
                font-size: 24px;
            }
            
            .article-meta {
                font-size: 12px;
            }
            
            .article-image {
                height: 200px;
                border-radius: 14px;
            }
            
            .article-content {
                padding: 25px 18px;
                border-radius: 14px;
            }
            
            .article-content p {
                font-size: 14px;
                margin-bottom: 18px;
            }
            
            .article-content h2 {
                font-size: 22px;
            }
            
            .article-content h3 {
                font-size: 18px;
            }
            
            .article-content blockquote {
                padding: 18px 20px;
                font-size: 15px;
            }
            
            .share-section {
                margin-top: 25px;
                padding-top: 20px;
            }
            
            .share-btn {
                width: 36px;
                height: 36px;
            }
            
            .related-section h2 {
                font-size: 22px;
            }
            
            .related-content {
                padding: 18px;
            }
            
            .related-card h3 {
                font-size: 15px;
            }
        }
        
        @media (max-width: 480px) {
            /* Header Responsive */
            .top-tab {
                padding: 8px 10px !important;
                font-size: 10px !important;
            }
            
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
                background: #1e40af !important;
                border: 3px solid #3b82f6 !important;
            }
            
            .logo-icon span {
                font-size: 16px !important;
                color: white !important;
            }
            
            .logo-name {
                font-size: 16px !important;
                color: white !important;
            }
            
            .header-right {
                gap: 4px !important;
            }
            
            .header-btn {
                padding: 7px 10px !important;
                font-size: 10px !important;
                background: #3b82f6 !important;
                color: white !important;
            }
            
            .header-btn:hover {
                background: #1e40af !important;
            }
            
            .mobile-menu-toggle {
                padding: 5px !important;
                color: white !important;
            }
            
            .mobile-menu-toggle svg {
                width: 18px !important;
                height: 18px !important;
                stroke: white !important;
            }
            
            .mobile-menu-content {
                width: 100% !important;
                max-width: 100vw !important;
            }
            
            .article-container {
                padding: 30px 12px 35px;
            }
            
            .article-title {
                font-size: 22px;
            }
            
            .article-image {
                height: 180px;
            }
            
            .article-content {
                padding: 20px 15px;
            }
            
            .article-content p {
                font-size: 13px;
            }
            
            .article-content h2 {
                font-size: 20px;
            }
            
            .article-content h3 {
                font-size: 17px;
            }
            
            .share-section span {
                font-size: 13px;
            }
            
            .related-section h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Article -->
<article class="article-container">
    <header class="article-header">
        <?php if(isset($blog->category)): ?>
            <span class="article-category"><?php echo e($blog->category->title ?? $blog->category->name); ?></span>
        <?php endif; ?>
        
        <h1 class="article-title"><?php echo e($blog->title ?? 'Blog Post Title'); ?></h1>
        
        <div class="article-meta">
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <?php echo e(isset($blog->created_at) ? $blog->created_at->format('F d, Y') : 'Recently'); ?>

            </span>
            <?php if(isset($blog->views)): ?>
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <?php echo e(intval($blog->views ?? 0)); ?> views
            </span>
            <?php endif; ?>
        </div>
    </header>
    
    <div class="article-image">
        <?php if(isset($blog->image) && $blog->image): ?>
            <img src="<?php echo e(asset('images/'.$blog->image)); ?>" alt="<?php echo e($blog->title); ?>">
        <?php else: ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
            </svg>
        <?php endif; ?>
    </div>
    
    <div class="article-content">
        <?php echo $blog->content ?? '<p>Blog content goes here...</p>'; ?>

        
        <div class="share-section">
            <span>Share this article:</span>
            <a href="#" class="share-btn">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
            </a>
            <a href="#" class="share-btn">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                </svg>
            </a>
            <a href="#" class="share-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/>
                    <polyline points="16 6 12 2 8 6"/>
                    <line x1="12" y1="2" x2="12" y2="15"/>
                </svg>
            </a>
        </div>
    </div>
    
    <!-- Related Posts -->
    <?php if(isset($relatedPosts) && $relatedPosts->count() > 0): ?>
    <section class="related-section">
        <h2>Related Articles</h2>
        <div class="related-grid">
            <?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('blog.show', $related->slug ?? $related->id)); ?>" class="related-card">
                <div class="related-image">
                    <?php if($related->image): ?>
                        <img src="<?php echo e(asset('images/'.$related->image)); ?>" alt="<?php echo e($related->title); ?>">
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    <?php endif; ?>
                </div>
                <div class="related-content">
                    <h3><?php echo e($related->title); ?></h3>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <?php endif; ?>
</article>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <p>© <?php echo e(date('Y')); ?> JobPortal. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="<?php echo e(route('candidates')); ?>">Home</a>
            <a href="<?php echo e(route('candidates')); ?>">Jobs</a>
            <a href="<?php echo e(route('blog')); ?>">Blog</a>
            <a href="<?php echo e(route('contact')); ?>">Contact</a>
        </div>
    </div>
</footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/view_blog.blade.php ENDPATH**/ ?>