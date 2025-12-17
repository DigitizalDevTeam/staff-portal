<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Apply - <?php echo e($job->title); ?> - JobPortal</title>
    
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
        
        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 50px !important;
        }
        
        /* Header navigation links - white on blue */
        .header .nav-link {
            color: white !important;
        }
        
        .header .nav-link:hover {
            color: #e0e7ff !important;
        }
        
        .header .logo-text,
        .header .logo-name {
            color: white !important;
        }
        
        .header .header-btn {
            background: white !important;
            color: #1e40af !important;
        }
        
        .header .header-btn:hover {
            background: #e0e7ff !important;
        }
        
        .mobile-menu-toggle {
            color: white !important;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: gap 0.2s;
        }
        
        .back-link:hover {
            gap: 15px;
            color: #e0e7ff;
        }
        
        .back-link svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== MAIN CONTAINER ===== */
        .main-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 120px 24px 60px;
        }
        
        /* ===== JOB HEADER ===== */
        .job-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .job-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #1e40af;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }
        
        .job-badge svg {
            width: 16px;
            height: 16px;
        }
        
        .job-title {
            font-size: 36px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 12px;
            line-height: 1.2;
        }
        
        .job-meta {
            display: flex;
            justify-content: center;
            gap: 25px;
            color: #666;
            font-size: 15px;
        }
        
        .job-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .job-meta svg {
            width: 18px;
            height: 18px;
            color: #1e40af;
        }
        
        /* ===== FORM CARD ===== */
        .form-card {
            background: white;
            border-radius: 25px;
            padding: 45px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }
        
        .form-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a1a1a;
        }
        
        .form-subtitle {
            color: #666;
            font-size: 15px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e5e5;
        }
        
        /* ===== FORM FIELDS ===== */
        .form-group {
            margin-bottom: 22px;
        }
        
        .field-error {
            color: #ef4444;
            font-size: 13px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }
        
        .field-error svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }
        
        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 10px;
            color: #333;
            font-size: 14px;
        }
        
        .form-label .required {
            color: #ef4444;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.1);
        }
        
        .form-input::placeholder {
            color: #999;
        }
        
        textarea.form-input {
            resize: vertical;
            min-height: 120px;
        }
        
        /* ===== FILE UPLOAD ===== */
        .upload-area {
            position: relative;
            border: 2px dashed #d0d0d0;
            border-radius: 15px;
            padding: 35px 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
        }
        
        .upload-area:hover {
            border-color: #1e40af;
            background: #f8faff;
        }
        
        .upload-area.has-file {
            border-color: #22c55e;
            border-style: solid;
            background: #f0fdf4;
        }
        
        .upload-area.error {
            border-color: #ef4444;
            border-style: dashed;
            background: #fef2f2;
        }
        
        .upload-area.error:hover {
            border-color: #ef4444;
            background: #fee2e2;
        }
        
        .upload-area input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 1;
        }
        
        .upload-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            background: #1e40af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .upload-icon svg {
            width: 26px;
            height: 26px;
        }
        
        .upload-text {
            font-size: 15px;
            color: #333;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .upload-hint {
            font-size: 13px;
            color: #999;
        }
        
        .file-preview {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            padding: 12px 16px;
            background: white;
            border-radius: 10px;
            font-size: 14px;
            color: #22c55e;
            font-weight: 500;
        }
        
        .upload-area.has-file .file-preview {
            display: flex;
        }
        
        .file-preview svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== WORK RIGHTS ===== */
        .work-rights-section {
            background: #f8faff;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 22px;
            border: 1px solid #e5e5e5;
        }
        
        .work-rights-question {
            font-weight: 500;
            margin-bottom: 15px;
            font-size: 14px;
            color: #333;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .radio-option input {
            width: 20px;
            height: 20px;
            accent-color: #1e40af;
            cursor: pointer;
        }
        
        .work-rights-details {
            display: none;
        }
        
        .work-rights-details.show {
            display: block;
        }
        
        /* ===== AUTO-FILLED ROLE ===== */
        .role-display {
            background: #f8faff;
            border-radius: 15px;
            padding: 18px 22px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid #e5e5e5;
        }
        
        .role-icon {
            width: 45px;
            height: 45px;
            background: #1e40af;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }
        
        .role-icon svg {
            width: 22px;
            height: 22px;
        }
        
        .role-info {
            flex: 1;
        }
        
        .role-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
            margin-bottom: 2px;
        }
        
        .role-title {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
        }
        
        /* ===== GDPR CONSENT ===== */
        .consent-section {
            background: #fff8f4;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #fed7aa;
        }
        
        .consent-label {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
            font-size: 13px;
            color: #92400e;
            line-height: 1.7;
        }
        
        .consent-label input {
            width: 22px;
            height: 22px;
            margin-top: 2px;
            accent-color: #1e40af;
            flex-shrink: 0;
            cursor: pointer;
        }
        
        .consent-label a {
            color: #1e40af;
            text-decoration: underline;
        }
        
        .consent-label a:hover {
            color: #1e3a8a;
        }
        
        /* ===== SUBMIT BUTTON ===== */
        .submit-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #1e40af;
            color: white;
            padding: 20px 40px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }
        
        .submit-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 64, 175, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .submit-btn svg {
            width: 20px;
            height: 20px;
        }
        
        /* ===== ERROR MESSAGES ===== */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        
        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        
        .alert svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        
        .alert ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }
        
        /* ===== SUCCESS STATE ===== */
        .success-container {
            display: none;
            text-align: center;
            padding: 50px 40px;
        }
        
        .success-container.active {
            display: block;
        }
        
        .success-icon {
            width: 85px;
            height: 85px;
            background: #22c55e;
            border-radius: 50%;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            animation: scaleIn 0.5s ease;
        }
        
        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        .success-icon svg {
            width: 42px;
            height: 42px;
        }
        
        .success-title {
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 12px;
        }
        
        .success-text {
            color: #666;
            font-size: 15px;
            margin-bottom: 30px;
            max-width: 340px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        
        .success-btn {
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
        
        .success-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 64, 175, 0.4);
        }
        
        .success-btn svg {
            width: 18px;
            height: 18px;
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
            
            .main-container {
                padding: 110px 30px 50px;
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
            
            .header {
                padding: 16px 20px !important;
            }
            
            .main-container {
                padding: 100px 16px 40px;
            }
            
            .job-header {
                margin-bottom: 30px;
            }
            
            .job-badge {
                padding: 8px 18px;
                font-size: 12px;
            }
            
            .job-title {
                font-size: 28px;
            }
            
            .job-meta {
                flex-direction: column;
                gap: 10px;
                font-size: 14px;
            }
            
            .form-card {
                padding: 30px 25px;
                border-radius: 20px;
            }
            
            .form-title {
                font-size: 22px;
            }
            
            .form-subtitle {
                font-size: 14px;
                margin-bottom: 25px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-input {
                padding: 14px 18px;
                font-size: 14px;
            }
            
            .upload-area {
                padding: 30px 20px;
            }
            
            .upload-icon {
                width: 50px;
                height: 50px;
            }
            
            .upload-icon svg {
                width: 24px;
                height: 24px;
            }
            
            .work-rights-section {
                padding: 20px;
            }
            
            .radio-group {
                flex-direction: column;
                gap: 12px;
            }
            
            .submit-btn {
                padding: 16px 35px;
                font-size: 15px;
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
            
            .header {
                padding: 12px 15px !important;
            }
            
            .main-container {
                padding: 90px 15px 35px;
            }
            
            .job-header {
                margin-bottom: 25px;
            }
            
            .job-badge {
                padding: 7px 16px;
                font-size: 11px;
                margin-bottom: 15px;
            }
            
            .job-title {
                font-size: 24px;
                margin-bottom: 10px;
            }
            
            .job-meta {
                font-size: 13px;
                gap: 8px;
            }
            
            .job-meta svg {
                width: 16px;
                height: 16px;
            }
            
            .form-card {
                padding: 25px 20px;
                border-radius: 18px;
            }
            
            .form-title {
                font-size: 20px;
            }
            
            .form-subtitle {
                font-size: 13px;
                margin-bottom: 20px;
            }
            
            .form-label {
                font-size: 13px;
                margin-bottom: 8px;
            }
            
            .form-input {
                padding: 12px 16px;
                font-size: 14px;
            }
            
            textarea.form-input {
                min-height: 100px;
            }
            
            .upload-area {
                padding: 25px 18px;
            }
            
            .upload-icon {
                width: 45px;
                height: 45px;
                margin-bottom: 12px;
            }
            
            .upload-icon svg {
                width: 22px;
                height: 22px;
            }
            
            .upload-text {
                font-size: 14px;
            }
            
            .upload-hint {
                font-size: 12px;
            }
            
            .work-rights-section {
                padding: 18px;
            }
            
            .work-rights-question {
                font-size: 13px;
            }
            
            .radio-option {
                font-size: 14px;
            }
            
            .role-display {
                padding: 18px;
            }
            
            .role-icon {
                width: 45px;
                height: 45px;
            }
            
            .role-icon svg {
                width: 22px;
                height: 22px;
            }
            
            .role-label {
                font-size: 12px;
            }
            
            .role-title {
                font-size: 15px;
            }
            
            .submit-btn {
                padding: 14px 30px;
                font-size: 14px;
            }
            
            .success-container {
                padding: 30px 20px;
            }
            
            .success-title {
                font-size: 22px;
            }
            
            .success-text {
                font-size: 14px;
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
            
            .header {
                padding: 10px 12px !important;
            }
            
            .main-container {
                padding: 85px 12px 30px;
            }
            
            .job-badge {
                padding: 6px 14px;
                font-size: 10px;
            }
            
            .job-title {
                font-size: 22px;
            }
            
            .job-meta {
                font-size: 12px;
            }
            
            .form-card {
                padding: 20px 15px;
                border-radius: 16px;
            }
            
            .form-title {
                font-size: 18px;
            }
            
            .form-subtitle {
                font-size: 12px;
            }
            
            .form-input {
                padding: 11px 14px;
                font-size: 13px;
            }
            
            .upload-area {
                padding: 20px 15px;
            }
            
            .upload-icon {
                width: 40px;
                height: 40px;
            }
            
            .upload-icon svg {
                width: 20px;
                height: 20px;
            }
            
            .work-rights-section {
                padding: 15px;
            }
            
            .role-display {
                padding: 15px;
            }
            
            .submit-btn {
                padding: 12px 25px;
                font-size: 13px;
            }
        }
        
        @media (max-width: 360px) {
            .job-title {
                font-size: 20px;
            }
            
            .form-card {
                padding: 18px 12px;
            }
            
            .form-input {
                padding: 10px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Main Container -->
<main class="main-container">
    
    <!-- Job Header -->
    <div class="job-header">
        <div class="job-badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Applying For
        </div>
        <h1 class="job-title"><?php echo e($job->title); ?></h1>
        <div class="job-meta">
            <?php if($job->location): ?>
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <?php echo e($job->location); ?>

            </span>
            <?php endif; ?>
            <?php if($job->type): ?>
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <?php echo e($job->type); ?>

            </span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Form Card -->
    <div class="form-card">
        
        <!-- Success Message (shown after submit) -->
        <?php if(session('success')): ?>
        <div class="success-container active">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
            </div>
            <h2 class="success-title">Application Submitted!</h2>
            <p class="success-text">Thank you for your interest. We'll review your application and be in touch soon.</p>
            <a href="<?php echo e(route('all_jobs')); ?>" class="success-btn">
                Browse More Jobs
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <?php else: ?>
        
        <h2 class="form-title">Your Details</h2>
        <p class="form-subtitle">Please fill out the form below to apply for this position.</p>
        
        <!-- Error Messages -->
        <?php if(session('error')): ?>
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <strong><?php echo e(session('error')); ?></strong>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
        
        <form action="<?php echo e(route('job.apply.submit', $job->id)); ?>" method="POST" enctype="multipart/form-data" id="applyForm">
            <?php echo csrf_field(); ?>
            
            <!-- Full Name -->
            <div class="form-group">
                <label class="form-label">Full Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-input" placeholder="Enter your full name" value="<?php echo e(old('name')); ?>" required>
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email Address <span class="required">*</span></label>
                <input type="email" name="email" class="form-input" placeholder="your@email.com" value="<?php echo e(old('email')); ?>" required>
            </div>
            
            <!-- Phone -->
            <div class="form-group">
                <label class="form-label">Phone Number <span class="required">*</span></label>
                <input type="tel" name="phone" class="form-input" placeholder="+64 XX XXX XXXX" value="<?php echo e(old('phone')); ?>" required>
            </div>
            
            <!-- CV Upload -->
            <div class="form-group">
                <label class="form-label">CV / Resume <span class="required">*</span></label>
                <label class="upload-area <?php echo e($errors->has('resume') ? 'error' : ''); ?>" id="cvUpload">
                    <input type="file" name="resume" accept=".pdf,.doc,.docx" onchange="handleFileUpload(this, 'cvUpload', 'cvFileName')" required>
                    <div class="upload-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                        </svg>
                    </div>
                    <p class="upload-text">Click to upload your CV</p>
                    <p class="upload-hint">PDF, DOC or DOCX (max 2MB)</p>
                    <div class="file-preview">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                        <span id="cvFileName">File uploaded</span>
                    </div>
                </label>
                <?php $__errorArgs = ['resume'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="field-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span><?php echo e($message); ?></span>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <!-- Work Rights -->
            <div class="work-rights-section">
                <p class="work-rights-question">Do you have the right to work in New Zealand? <span class="required">*</span></p>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="has_work_rights" value="1" onchange="toggleWorkRightsDetails()" <?php echo e(old('has_work_rights') == '1' ? 'checked' : ''); ?> required>
                        <span>Yes</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="has_work_rights" value="0" onchange="toggleWorkRightsDetails()" <?php echo e(old('has_work_rights') == '0' ? 'checked' : ''); ?>>
                        <span>No / Visa Required</span>
                    </label>
                </div>
                <div class="work-rights-details <?php echo e(old('has_work_rights') == '0' ? 'show' : ''); ?>" id="workRightsDetails">
                    <input type="text" name="work_rights_details" class="form-input" placeholder="Please describe your visa status or work permit details..." value="<?php echo e(old('work_rights_details')); ?>">
                </div>
            </div>
            
            <!-- Desired Role (auto-filled) -->
            <div class="role-display">
                <div class="role-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="role-info">
                    <p class="role-label">Desired Role</p>
                    <p class="role-title"><?php echo e($job->title); ?></p>
                </div>
            </div>
            
            <!-- Cover Message -->
            <div class="form-group">
                <label class="form-label">Short Note / Cover Message</label>
                <textarea name="cover_message" class="form-input" placeholder="Tell us briefly why you're interested in this role and what makes you a great fit..."><?php echo e(old('cover_message')); ?></textarea>
            </div>
            
            <!-- GDPR Consent -->
            <div class="consent-section">
                <label class="consent-label">
                    <input type="checkbox" name="gdpr_consent" value="1" <?php echo e(old('gdpr_consent') ? 'checked' : ''); ?> required>
                    <span>
                        I consent to my personal data being stored and processed for recruitment purposes. 
                        I have read and agree to the <a href="<?php echo e(route('privacy-policy')); ?>" target="_blank">Privacy Policy</a> 
                        and <a href="<?php echo e(route('terms')); ?>" target="_blank">Terms of Service</a>. <span class="required">*</span>
                    </span>
                </label>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                Submit Application
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>
        
        <?php endif; ?>
    </div>
</main>

<script>
    // File upload handling
    function handleFileUpload(input, uploadId, fileNameId) {
        const uploadArea = document.getElementById(uploadId);
        const fileNameSpan = document.getElementById(fileNameId);
        
        if (input.files && input.files[0]) {
            uploadArea.classList.add('has-file');
            fileNameSpan.textContent = input.files[0].name;
        } else {
            uploadArea.classList.remove('has-file');
            fileNameSpan.textContent = 'File uploaded';
        }
    }
    
    // Work rights details toggle
    function toggleWorkRightsDetails() {
        const noOption = document.querySelector('input[name="has_work_rights"][value="0"]');
        const detailsDiv = document.getElementById('workRightsDetails');
        
        if (noOption && noOption.checked) {
            detailsDiv.classList.add('show');
        } else {
            detailsDiv.classList.remove('show');
        }
    }
    
    // Initialize work rights details visibility on page load
    document.addEventListener('DOMContentLoaded', toggleWorkRightsDetails);
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/apply_job.blade.php ENDPATH**/ ?>