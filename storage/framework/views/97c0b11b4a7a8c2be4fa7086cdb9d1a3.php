<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Blog - JobPortal</title>
    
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
        
        /* Ensure header styles are not overridden */
        .top-bar {
            background: #1e40af !important;
            display: flex !important;
        }
        
        .top-tab {
            padding: 12px 28px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            color: white !important;
            cursor: pointer !important;
            transition: background 0.2s !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        
        .top-tab.active {
            background: #1e3a8a !important;
        }
        
        .top-tab:hover {
            background: #1e3a8a !important;
        }
        
        .header {
            background: #1e3a8a !important;
            padding: 18px 0 !important;
        }
        
        .header-inner {
            max-width: 1400px !important;
            margin: 0 auto !important;
            padding: 0 50px !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }
        
        .header-left {
            display: flex !important;
            align-items: center !important;
            gap: 50px !important;
        }
        
        .logo {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            text-decoration: none !important;
        }
        
        .logo-icon {
            width: 50px !important;
            height: 50px !important;
            background: #1e40af !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 3px solid #3b82f6 !important;
        }
        
        .logo-icon span {
            font-size: 28px !important;
            font-weight: 800 !important;
            color: white !important;
        }
        
        .logo-text {
            display: flex !important;
            flex-direction: column !important;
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
        
        .nav-links {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }
        
        .nav-link {
            display: flex !important;
            align-items: center !important;
            gap: 5px !important;
            padding: 10px 16px !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            color: white !important;
            border-radius: 6px !important;
            transition: all 0.2s !important;
            text-decoration: none !important;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1) !important;
        }
        
        .header-right {
            display: flex !important;
            align-items: center !important;
            gap: 15px !important;
        }
        
        .header-btn {
            padding: 12px 28px !important;
            border-radius: 6px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            transition: all 0.2s !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        
        .btn-signin {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        .btn-signin:hover {
            background: #1e40af !important;
        }
        
        .btn-register {
            background: #2563eb !important;
            color: white !important;
        }
        
        .btn-register:hover {
            background: #1d4ed8 !important;
        }
        
        .mobile-menu-toggle {
            display: none !important;
            background: transparent !important;
            border: none !important;
            color: white !important;
            font-size: 24px !important;
            cursor: pointer !important;
            padding: 8px !important;
            line-height: 1 !important;
        }
        
        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 60px 0;
            color: white;
            text-align: center;
        }
        
        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 50px;
        }
        
        .hero h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 50px 80px;
        }
        
        /* ===== FILTERS ===== */
        .filters {
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .filter-form {
            display: flex;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 200px;
        }
        
        .filter-label {
            font-size: 13px;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .filter-select {
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            background: white;
            color: #333;
            cursor: pointer;
            transition: all 0.2s;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .filter-select:hover {
            border-color: #1e40af;
        }
        
        .filter-submit-btn {
            padding: 12px 28px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
        }
        
        .filter-submit-btn:hover {
            background: #1e3a8a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .filter-clear-btn {
            padding: 12px 28px;
            background: #f3f4f6;
            color: #666;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
            display: inline-block;
        }
        
        .filter-clear-btn:hover {
            background: #e5e7eb;
            color: #333;
            border-color: #d1d5db;
        }
        
        /* ===== BLOG GRID ===== */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            width: 100%;
        }
        
        .blog-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .blog-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }
        
        .blog-card-link:hover {
            text-decoration: none;
        }
        
        .blog-image {
            height: 200px;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .blog-image svg {
            width: 60px;
            height: 60px;
            stroke: #1e40af;
            opacity: 0.5;
        }
        
        .blog-content {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .blog-category {
            display: inline-block;
            background: #f0f4ff;
            color: #1e40af;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .blog-card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .blog-card h3 a {
            color: inherit;
            text-decoration: none;
        }
        
        .blog-card h3 a:hover {
            color: #1e40af;
        }
        
        .blog-excerpt {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .blog-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f1f5f9;
            font-size: 13px;
            color: #888;
            margin-top: auto;
        }
        
        .blog-date {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .blog-date svg {
            width: 14px;
            height: 14px;
        }
        
        .read-more {
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .read-more:hover {
            gap: 8px;
        }
        
        .read-more svg {
            width: 14px;
            height: 14px;
        }
        
        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #e5e7eb;
        }
        
        .pagination-info {
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        
        .pagination-info .font-medium {
            font-weight: 600;
            color: #333;
        }
        
        .pagination-nav {
            display: flex;
            justify-content: center;
        }
        
        .pagination {
            display: inline-flex;
            align-items: stretch;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 0;
            list-style: none;
            margin: 0;
            overflow: hidden;
        }
        
        .pagination li {
            display: flex;
            margin: 0;
            border-right: 1px solid #d1d5db;
        }
        
        .pagination li:last-child {
            border-right: none;
        }
        
        .pagination a, .pagination span {
            padding: 0;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            height: 40px;
            background: #ffffff;
            color: #374151;
            cursor: pointer;
            border: none;
            border-radius: 0;
        }
        
        .pagination a:hover {
            background: #f3f4f6;
            color: #111827;
        }
        
        .pagination .active span {
            background: #f3f4f6;
            color: #111827;
            font-weight: 500;
        }
        
        .pagination .disabled span {
            background: #ffffff;
            color: #9ca3af;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .pagination .disabled span:hover {
            background: #ffffff;
        }
        
        @media (min-width: 640px) {
            .pagination-wrapper {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
            
            .pagination-info {
                text-align: left;
            }
        }
        
        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        
        .empty-state svg {
            width: 80px;
            height: 80px;
            stroke: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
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
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .hero-inner {
                padding: 0 40px;
            }
            
            .main-content {
                padding: 50px 40px 70px;
            }
            
            .search-input {
                width: 280px;
            }
            
            /* Header Responsive */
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
        }
        
        @media (max-width: 992px) {
            .hero-inner {
                padding: 0 30px;
            }
            
            .main-content {
                padding: 50px 30px 60px;
            }
            
            .hero {
                padding: 50px 0;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .hero p {
                font-size: 16px;
            }
            
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
            
            .filters {
                gap: 15px;
                align-items: flex-start;
            }
            
            .category-filter {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 8px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                margin-right: 0;
            }
            
            .category-filter::-webkit-scrollbar {
                height: 4px;
            }
            
            .category-filter::-webkit-scrollbar-thumb {
                background: #d1d5db;
                border-radius: 2px;
            }
            
            .category-filter::-webkit-scrollbar-track {
                background: #f1f5f9;
            }
            
            .filter-btn {
                white-space: nowrap;
                flex-shrink: 0;
            }
            
            .search-box {
                width: 100%;
                max-width: 100%;
            }
            
            .search-input {
                width: 100%;
                max-width: 300px;
            }
            
            .blog-card h3 {
                font-size: 17px;
            }
            
            /* Header Responsive */
            .top-bar {
                flex-wrap: wrap !important;
            }
            
            .top-tab {
                padding: 10px 20px !important;
                font-size: 13px !important;
                flex: 1 !important;
                min-width: 120px !important;
                text-align: center !important;
            }
            
            .header {
                padding: 14px 0 !important;
            }
            
            .header-inner {
                padding: 0 20px !important;
            }
            
            .header-left {
                gap: 20px !important;
                flex: 1 !important;
                min-width: 0 !important;
            }
            
            .logo {
                flex-shrink: 0 !important;
            }
            
            .logo-text {
                display: none !important;
            }
            
            .header-right {
                gap: 10px !important;
                flex-shrink: 0 !important;
            }
            
            .header-right .nav-link {
                display: none !important;
            }
            
            .header-btn {
                padding: 10px 18px !important;
                font-size: 13px !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 40px 0;
            }
            
            .hero-inner {
                padding: 0 20px;
            }
            
            .hero h1 {
                font-size: 32px;
                margin-bottom: 12px;
                line-height: 1.2;
            }
            
            .hero p {
                font-size: 15px;
                line-height: 1.5;
            }
            
            .main-content {
                padding: 40px 20px 60px;
            }
            
            .filters {
                padding: 20px;
                margin-bottom: 30px;
            }
            
            .filter-form {
                flex-direction: column;
                gap: 15px;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .filter-select {
                width: 100%;
            }
            
            .filter-submit-btn,
            .filter-clear-btn {
                width: 100%;
                text-align: center;
            }
            
            .filter-btn {
                padding: 8px 16px;
                font-size: 13px;
                white-space: nowrap;
                flex-shrink: 0;
            }
            
            .filter-btn.active {
                background: #1e40af;
                color: white;
                border-color: #1e40af;
            }
            
            .search-box {
                justify-content: stretch;
                width: 100%;
                flex-shrink: 0;
            }
            
            .search-form {
                width: 100%;
                display: flex;
            }
            
            .search-input {
                width: 100%;
                max-width: 100%;
                padding: 12px 18px;
                font-size: 14px;
                min-width: 0;
            }
            
            .blog-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .blog-card {
                border-radius: 12px;
            }
            
            .blog-image {
                height: 180px;
            }
            
            .blog-content {
                padding: 20px;
            }
            
            .blog-card h3 {
                font-size: 17px;
                line-height: 1.3;
            }
            
            .blog-excerpt {
                font-size: 13px;
                line-height: 1.5;
            }
            
            .blog-meta {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .read-more {
                font-size: 12px;
            }
            
            .pagination {
                margin-top: 40px;
                flex-wrap: wrap;
                gap: 6px;
                justify-content: center;
            }
            
            .pagination a,
            .pagination span {
                padding: 8px 12px;
                font-size: 13px;
                min-width: 36px;
            }
            
            .empty-state {
                padding: 60px 20px;
            }
            
            .empty-state svg {
                width: 60px;
                height: 60px;
            }
            
            .empty-state h3 {
                font-size: 20px;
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
                gap: 15px;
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
                min-width: 0 !important;
            }
            
            .header {
                padding: 12px 0 !important;
            }
            
            .header-inner {
                padding: 0 15px !important;
                flex-wrap: nowrap !important;
            }
            
            .header-left {
                gap: 12px !important;
                flex: 1 !important;
                min-width: 0 !important;
                overflow: hidden !important;
            }
            
            .logo {
                flex-shrink: 0 !important;
            }
            
            .logo-icon {
                width: 40px !important;
                height: 40px !important;
                flex-shrink: 0 !important;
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
            
            .logo-tagline {
                font-size: 8px !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
                flex-shrink: 0 !important;
            }
            
            .header-right {
                gap: 8px !important;
                flex-shrink: 0 !important;
                display: flex !important;
                align-items: center !important;
            }
            
            .header-btn {
                padding: 8px 14px !important;
                font-size: 12px !important;
                white-space: nowrap !important;
            }
            
            .btn-register {
                display: none !important;
            }
        }
        
        @media (max-width: 576px) {
            .hero {
                padding: 30px 0;
            }
            
            .hero-inner {
                padding: 0 15px;
            }
            
            .hero h1 {
                font-size: 28px;
                margin-bottom: 10px;
                line-height: 1.2;
            }
            
            .hero p {
                font-size: 14px;
                line-height: 1.5;
            }
            
            .main-content {
                padding: 30px 15px 50px;
            }
            
            .filters {
                padding: 18px 15px;
                margin-bottom: 25px;
            }
            
            .filter-form {
                gap: 12px;
            }
            
            .filter-label {
                font-size: 12px;
            }
            
            .filter-select {
                padding: 10px 14px;
                font-size: 13px;
                padding-right: 35px;
            }
            
            .filter-submit-btn,
            .filter-clear-btn {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .blog-grid {
                gap: 15px;
            }
            
            .blog-image {
                height: 160px;
            }
            
            .blog-content {
                padding: 18px;
            }
            
            .blog-card h3 {
                font-size: 16px;
                line-height: 1.3;
            }
            
            .blog-excerpt {
                font-size: 12px;
                line-height: 1.5;
            }
            
            .blog-meta {
                font-size: 12px;
                padding-top: 12px;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .read-more {
                align-self: flex-start;
            }
            
            .pagination {
                margin-top: 35px;
                gap: 5px;
                justify-content: center;
            }
            
            .pagination a,
            .pagination span {
                padding: 7px 10px;
                font-size: 12px;
                min-width: 32px;
            }
            
            .empty-state {
                padding: 50px 15px;
            }
            
            .empty-state svg {
                width: 50px;
                height: 50px;
            }
            
            .empty-state h3 {
                font-size: 18px;
            }
            
            .empty-state p {
                font-size: 14px;
            }
            
            /* Header Responsive */
            .top-bar {
                padding: 0 !important;
            }
            
            .top-tab {
                padding: 8px 12px !important;
                font-size: 11px !important;
                flex: 1 !important;
            }
            
            .header {
                padding: 10px 0 !important;
            }
            
            .header-inner {
                padding: 0 12px !important;
                flex-wrap: nowrap !important;
            }
            
            .header-left {
                gap: 10px !important;
                min-width: 0 !important;
            }
            
            .logo-icon {
                width: 36px !important;
                height: 36px !important;
                flex-shrink: 0 !important;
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
            
            .mobile-menu-content {
                width: 280px !important;
                max-width: 85vw !important;
            }
        }
        
        @media (max-width: 480px) {
            .hero {
                padding: 25px 0;
            }
            
            .hero-inner {
                padding: 0 12px;
            }
            
            .hero h1 {
                font-size: 24px;
                margin-bottom: 8px;
            }
            
            .hero p {
                font-size: 13px;
            }
            
            .main-content {
                padding: 25px 12px 40px;
            }
            
            .filters {
                margin-bottom: 20px;
                gap: 10px;
            }
            
            .filter-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
            
            .search-input {
                padding: 8px 14px;
                font-size: 11px;
            }
            
            .blog-grid {
                gap: 12px;
            }
            
            .blog-image {
                height: 140px;
            }
            
            .blog-content {
                padding: 15px;
            }
            
            .blog-card h3 {
                font-size: 15px;
            }
            
            .blog-excerpt {
                font-size: 11px;
            }
            
            .blog-category {
                font-size: 11px;
                padding: 4px 10px;
            }
            
            .pagination {
                margin-top: 30px;
                gap: 4px;
                justify-content: center;
            }
            
            .pagination a,
            .pagination span {
                padding: 6px 8px;
                font-size: 11px;
                min-width: 28px;
            }
            
            /* Header Responsive */
            .top-bar {
                padding: 0 !important;
            }
            
            .top-tab {
                padding: 8px 10px !important;
                font-size: 10px !important;
                flex: 1 !important;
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
            
            .logo-text {
                display: none !important;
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
        }
        
        @media (max-width: 360px) {
            .hero h1 {
                font-size: 22px;
            }
            
            .hero p {
                font-size: 12px;
            }
            
            .filter-btn {
                padding: 5px 10px;
                font-size: 10px;
            }
            
            .blog-image {
                height: 120px;
            }
            
            .blog-content {
                padding: 12px;
            }
            
            .blog-card h3 {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Hero -->
<section class="hero">
    <div class="hero-inner">
    <h1>Our Blog</h1>
    <p>News, tips, and insights from the recruitment industry</p>
    </div>
</section>

<!-- Main Content -->
<main class="main-content">
    <!-- Filters -->
    <div class="filters">
        <form method="GET" action="<?php echo e(route('blog')); ?>" class="filter-form" id="filterForm">
            <div class="filter-group">
                <label for="category" class="filter-label">Category</label>
                <select name="category" id="category" class="filter-select">
                    <option value="">All Categories</option>
            <?php if(isset($categories) && $categories->count() > 0): ?>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>>
                        <?php echo e($category->title); ?>

                            </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
                </select>
        </div>
        
            <div class="filter-group">
                <label for="tag" class="filter-label">Tag</label>
                <select name="tag" id="tag" class="filter-select">
                    <option value="" <?php echo e(empty(request('tag')) ? 'selected' : ''); ?>>All Tags</option>
                    <?php if(isset($allTags) && $allTags->isNotEmpty()): ?>
                        <?php $__currentLoopData = $allTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $tag = trim($tag);
                            ?>
                            <?php if(!empty($tag)): ?>
                                <option value="<?php echo e($tag); ?>" <?php echo e(request('tag') == $tag ? 'selected' : ''); ?>>
                                    <?php echo e($tag); ?>

                                </option>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <option value="" disabled style="color: #999; font-style: italic;">No tags available</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <?php if(request('search')): ?>
                <input type="hidden" name="search" value="<?php echo e(request('search')); ?>">
            <?php endif; ?>
            
            <button type="submit" class="filter-submit-btn">Apply Filters</button>
            <?php if(request('category') || request('tag')): ?>
                <a href="<?php echo e(route('blog')); ?>" class="filter-clear-btn">Clear</a>
            <?php endif; ?>
            </form>
</div>

    <!-- Blog Grid -->
    <?php if(isset($posts) && $posts->count() > 0): ?>
    <div class="blog-grid" id="blogGrid">
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $blogUrl = route('blog.show', $post->slug ?: \Illuminate\Support\Str::slug($post->title));
        ?>
        <article class="blog-card" data-title="<?php echo e(strtolower($post->title)); ?>">
            <a href="<?php echo e($blogUrl); ?>" class="blog-card-link">
                <div class="blog-image">
                    <?php if($post->image): ?>
                        <img src="<?php echo e(asset('images/'.$post->image)); ?>" alt="<?php echo e($post->title); ?>">
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    <?php endif; ?>
                </div>
            </a>
            <div class="blog-content">
                <?php if($post->category): ?>
                    <span class="blog-category"><?php echo e($post->category->title ?? $post->category->name); ?></span>
                <?php endif; ?>
                <h3><a href="<?php echo e($blogUrl); ?>"><?php echo e($post->title); ?></a></h3>
                <p class="blog-excerpt"><?php echo e(Str::limit($post->short_description ?? strip_tags($post->content ?? ''), 120)); ?></p>
                <div class="blog-meta">
                    <span class="blog-date">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <?php echo e($post->created_at ? $post->created_at->format('M d, Y') : 'Recently'); ?>

                    </span>
                    <a href="<?php echo e($blogUrl); ?>" class="read-more">
                        Read More
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

    <!-- Pagination -->
    <?php if($posts->hasPages()): ?>
        <?php echo e($posts->appends(request()->except('page'))->links('pagination.blog')); ?>

    <?php endif; ?>
    
    <?php else: ?>
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
        </svg>
        <h3>No blog posts yet</h3>
        <p>Check back soon for new articles and insights!</p>
    </div>
    <?php endif; ?>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <p>© <?php echo e(date('Y')); ?> JobPortal. All Rights Reserved.</p>
        <div class="footer-links">
            <a href="/">Home</a>
            <a href="<?php echo e(route('candidates')); ?>">Jobs</a>
            <a href="<?php echo e(route('candidates')); ?>">For Candidates</a>
            <a href="<?php echo e(route('contact')); ?>">Contact</a>
        </div>
</div>
</footer>

<script>
// Auto-submit filter form on change
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const categorySelect = document.getElementById('category');
    const tagSelect = document.getElementById('tag');
    
    if (filterForm) {
        // Auto-submit when category or tag changes
        if (categorySelect) {
            categorySelect.addEventListener('change', function() {
                filterForm.submit();
            });
        }
        
        if (tagSelect) {
            tagSelect.addEventListener('change', function() {
                // If "All Tags" is selected (empty value), remove tag from URL and submit
                if (this.value === '') {
                    // Remove tag parameter from form
                    const tagInput = filterForm.querySelector('input[name="tag"]');
                    if (tagInput) {
                        tagInput.remove();
                    }
                    // Remove tag from URL and submit
                    const url = new URL(window.location.href);
                    url.searchParams.delete('tag');
                    // Preserve other parameters
                    const category = filterForm.querySelector('select[name="category"]');
                    const search = filterForm.querySelector('input[name="search"]');
                    if (category && category.value) {
                        url.searchParams.set('category', category.value);
                    }
                    if (search && search.value) {
                        url.searchParams.set('search', search.value);
                    }
                    window.location.href = url.toString();
                } else {
                    filterForm.submit();
                }
            });
        }
    }
});
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/blog_list.blade.php ENDPATH**/ ?>