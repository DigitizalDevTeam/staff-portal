<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Contact Us - JobPortal</title>
    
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
            padding: 25px 50px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: gap 0.2s;
        }
        
        .back-link:hover {
            gap: 15px;
        }
        
        .back-link svg {
            width: 18px;
            height: 18px;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 700px;
            margin: 0 auto;
            padding: 20px 30px 80px;
        }
        
        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-badge {
            display: inline-block;
            background: #1e40af;
            padding: 12px 35px;
            border-radius: 50px;
            font-size: 22px;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
        }
        
        .page-subtitle {
            font-size: 18px;
            color: #666;
            line-height: 1.6;
        }
        
        /* Success Message */
        .success-message {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            color: #166534;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .success-message svg {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .form-label span {
            color: #999;
            font-weight: 400;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.1);
        }
        
        .form-input.error {
            border-color: #ef4444;
        }
        
        .form-input.error:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .form-input::placeholder {
            color: #aaa;
        }
        
        textarea.form-input {
            min-height: 150px;
            resize: vertical;
        }
        
        .submit-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #1e40af;
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .submit-btn svg {
            width: 20px;
            height: 20px;
        }
        
        /* Contact Info */
        .contact-info {
            margin-top: 50px;
            text-align: center;
        }
        
        .contact-info-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
        }
        
        .contact-methods {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        
        .contact-method {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1e40af;
            font-weight: 500;
            font-size: 15px;
        }
        
        .contact-method svg {
            width: 24px;
            height: 24px;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            padding: 60px 50px 40px;
            position: relative;
            margin-top: 60px;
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
        
        /* Responsive */
        @media (max-width: 1200px) {
            .header {
                padding: 20px 40px !important;
            }
            
            .main-content {
                padding: 20px 40px 70px;
            }
        }
        
        @media (max-width: 992px) {
            .header {
                padding: 20px 30px !important;
            }
            
            .main-content {
                padding: 20px 25px 60px;
            }
            
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
            
            .back-to-top {
                right: 30px;
            }
            
            /* Header Responsive */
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
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px !important;
            }
            
            .header-inner {
                padding: 0 15px !important;
            }
            
            .back-link {
                font-size: 14px;
            }
            
            .main-content {
                padding: 15px 20px 50px;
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
            
            .page-header {
                margin-bottom: 30px;
            }
            
            .page-badge {
                padding: 10px 28px;
                font-size: 18px;
                margin-bottom: 15px;
            }
            
            .page-subtitle {
                font-size: 16px;
            }
            
            .form-card {
                padding: 25px 20px;
                border-radius: 20px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-label {
                font-size: 13px;
                margin-bottom: 8px;
            }
            
            .form-input {
                padding: 14px 18px;
                font-size: 15px;
            }
            
            textarea.form-input {
                min-height: 120px;
            }
            
            .submit-btn {
                padding: 16px 35px;
                font-size: 15px;
            }
            
            .contact-info {
                margin-top: 40px;
            }
            
            .contact-info-title {
                font-size: 16px;
                margin-bottom: 20px;
            }
            
            .contact-methods {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .contact-method {
                font-size: 14px;
            }
            
            .footer {
                padding: 50px 25px 30px;
            }
            
            .back-to-top {
                top: 20px;
                right: 25px;
                width: 50px;
                height: 50px;
            }
            
            .back-to-top svg {
                width: 20px;
                height: 20px;
            }
            
            .footer-top {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .footer-buttons {
                flex-direction: column;
                gap: 12px;
            }
            
            .footer-btn-phone,
            .footer-btn-job {
                width: 100%;
                justify-content: center;
            }
            
            .social-links {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .header {
                padding: 12px 15px !important;
            }
            
            .header-inner {
                padding: 0 12px !important;
            }
            
            .back-link {
                font-size: 13px;
                gap: 8px;
            }
            
            .back-link svg {
                width: 16px;
                height: 16px;
            }
            
            .main-content {
                padding: 12px 15px 40px;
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
                padding: 10px 0 !important;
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
            
            .page-header {
                margin-bottom: 25px;
            }
            
            .page-badge {
                padding: 8px 24px;
                font-size: 16px;
                margin-bottom: 12px;
            }
            
            .page-subtitle {
                font-size: 14px;
            }
            
            .form-card {
                padding: 20px 15px;
                border-radius: 18px;
            }
            
            .form-group {
                margin-bottom: 18px;
            }
            
            .form-label {
                font-size: 12px;
                margin-bottom: 6px;
            }
            
            .form-input {
                padding: 12px 16px;
                font-size: 14px;
                border-radius: 10px;
            }
            
            textarea.form-input {
                min-height: 100px;
            }
            
            .submit-btn {
                padding: 14px 30px;
                font-size: 14px;
            }
            
            .submit-btn svg {
                width: 18px;
                height: 18px;
            }
            
            .success-message {
                padding: 16px;
                font-size: 14px;
            }
            
            .success-message svg {
                width: 20px;
                height: 20px;
            }
            
            .contact-info {
                margin-top: 35px;
            }
            
            .contact-info-title {
                font-size: 15px;
                margin-bottom: 18px;
            }
            
            .contact-method {
                font-size: 13px;
                gap: 10px;
            }
            
            .contact-method svg {
                width: 20px;
                height: 20px;
            }
            
            .footer {
                padding: 40px 20px 25px;
                margin-top: 50px;
            }
            
            .back-to-top {
                top: 15px;
                right: 20px;
                width: 45px;
                height: 45px;
            }
            
            .back-to-top svg {
                width: 18px;
                height: 18px;
            }
            
            .footer-logo-name {
                font-size: 22px;
            }
            
            .footer-col h4 {
                font-size: 15px;
                margin-bottom: 15px;
            }
            
            .footer-col a,
            .footer-col li {
                font-size: 13px;
            }
            
            .footer-bottom {
                font-size: 12px;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                padding: 8px 0 !important;
            }
            
            .header-inner {
                padding: 0 10px !important;
            }
            
            .page-badge {
                padding: 8px 20px;
                font-size: 15px;
            }
            
            .page-subtitle {
                font-size: 13px;
            }
            
            .form-card {
                padding: 18px 12px;
            }
            
            .form-input {
                padding: 11px 14px;
                font-size: 13px;
            }
            
            .submit-btn {
                padding: 12px 25px;
                font-size: 13px;
            }
            
            .footer {
                padding: 35px 15px 20px;
            }
            
            .back-to-top {
                width: 40px;
                height: 40px;
                top: 12px;
                right: 15px;
            }
            
            /* Header Responsive */
            .top-tab {
                padding: 8px 10px !important;
                font-size: 10px !important;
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
        }
        
        @media (max-width: 360px) {
            .page-badge {
                padding: 6px 16px;
                font-size: 14px;
            }
            
            .form-card {
                padding: 15px 10px;
            }
            
            .form-input {
                padding: 10px 12px;
                font-size: 12px;
            }
            
            .submit-btn {
                padding: 11px 20px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- Main Content -->
<main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-badge">Get in touch</div>
        <p class="page-subtitle">Have a question or need help? We'd love to hear from you.</p>
    </div>
    
    <!-- Success Message -->
    <?php if(session('success')): ?>
    <div class="success-message">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
        <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>
    
    <!-- Error Messages -->
    <?php if($errors->any()): ?>
    <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 15px; padding: 20px; margin-bottom: 30px; color: #991b1b;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px; flex-shrink: 0;">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul style="margin-left: 36px; list-style: disc;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        </div>
    <?php endif; ?>
    
    <!-- Contact Form -->
    <div class="form-card">
        <form action="<?php echo e(route('contact.store')); ?>" method="POST" id="contactForm">
        <?php echo csrf_field(); ?>

            <div class="form-group">
                <label class="form-label">Full Name <span style="color: #ef4444;">*</span></label>
                <input type="text" name="name" class="form-input <?php echo e($errors->has('name') ? 'error' : ''); ?>" placeholder="Enter your full name" value="<?php echo e(old('name')); ?>" required>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email Address <span style="color: #ef4444;">*</span></label>
                <input type="email" name="email" class="form-input <?php echo e($errors->has('email') ? 'error' : ''); ?>" placeholder="Enter your email" value="<?php echo e(old('email')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

            <div class="form-group">
                <label class="form-label">Phone Number <span>(Optional)</span></label>
                <input type="tel" name="phone" class="form-input" placeholder="Enter your phone number" value="<?php echo e(old('phone')); ?>">
        </div>

            <div class="form-group">
                <label class="form-label">Message <span style="color: #ef4444;">*</span></label>
                <textarea name="message" class="form-input" placeholder="How can we help you?" required><?php echo e(old('message')); ?></textarea>
                <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: #ef4444; font-size: 13px; margin-top: 5px; display: block;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

            <button type="submit" class="submit-btn">
            Send Message
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
        </button>
    </form>
    </div>
    
    <!-- Contact Info -->
    <div class="contact-info">
        <h3 class="contact-info-title">Or reach us directly</h3>
        <div class="contact-methods">
            <?php if($setting->contact_address ?? null): ?>
            <div class="contact-method">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <div>
                    <strong>Address:</strong><br>
                    <?php echo e($setting->contact_address); ?>

                </div>
            </div>
            <?php endif; ?>
            <?php if($setting->contact_phone ?? null): ?>
            <div class="contact-method">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                </svg>
                <a href="tel:<?php echo e($setting->contact_phone); ?>"><?php echo e($setting->contact_phone); ?></a>
            </div>
            <?php endif; ?>
            <?php if($setting->contact_email ?? null): ?>
            <div class="contact-method">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
                <a href="mailto:<?php echo e($setting->contact_email); ?>"><?php echo e($setting->contact_email); ?></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <a href="#" class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </a>
    
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="<?php echo e(route('candidates')); ?>" class="footer-logo">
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
                    <li><a href="#">Refer a Friend</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>About Us</h4>
                <ul>
                    <li><a href="#">About JobPortal</a></li>
                    <li><a href="#">Branch Locations</a></li>
                    <li><a href="#">In the Community</a></li>
                    <li><a href="#">Latest News</a></li>
                </ul>
</div>

            <div class="footer-col">
                <h4>Help & Support</h4>
                <ul>
                    <li><a href="<?php echo e(route('contact')); ?>">Get in touch</a></li>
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
</footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/contact_form.blade.php ENDPATH**/ ?>