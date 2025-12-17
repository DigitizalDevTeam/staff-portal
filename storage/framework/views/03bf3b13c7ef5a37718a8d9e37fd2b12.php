<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Privacy Policy - JobPortal</title>
    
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
        
        .top-bar {
            background: #1e40af !important;
            display: flex !important;
        }
        
        .main-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 50px 80px;
        }
        
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .content-card h1 {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        
        .content-card .last-updated {
            color: #666;
            font-size: 14px;
            margin-bottom: 40px;
        }
        
        .content-card h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1a1a1a;
            margin-top: 40px;
            margin-bottom: 16px;
        }
        
        .content-card p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 16px;
            font-size: 15px;
        }
        
        .content-card ul {
            margin-left: 24px;
            margin-bottom: 20px;
        }
        
        .content-card li {
            color: #555;
            line-height: 1.8;
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        @media (max-width: 768px) {
            .main-container {
                padding: 40px 20px 60px;
            }
            
            .content-card {
                padding: 30px 20px;
            }
            
            .content-card h1 {
                font-size: 28px;
            }
            
            .content-card h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <?php echo $__env->make('partials._header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <div class="main-container">
        <div class="content-card">
            <h1>Privacy Policy</h1>
            <p class="last-updated">Last updated: <?php echo e(date('F d, Y')); ?></p>
            
            <section>
                <h2>1. Introduction</h2>
                <p>
                    We are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our job portal and recruitment services.
                </p>
            </section>
            
            <section>
                <h2>2. Information We Collect</h2>
                <p>
                    We collect information that you provide directly to us, including:
                </p>
                <ul>
                    <li>Personal identification information (name, email address, phone number)</li>
                    <li>Resume and CV documents</li>
                    <li>Cover letters and application messages</li>
                    <li>Employment history and qualifications</li>
                    <li>Any other information you choose to provide</li>
                </ul>
            </section>
            
            <section>
                <h2>3. How We Use Your Information</h2>
                <p>
                    We use the information we collect to:
                </p>
                <ul>
                    <li>Process and evaluate your job applications</li>
                    <li>Match you with suitable job opportunities</li>
                    <li>Communicate with you about job opportunities and application status</li>
                    <li>Improve our services and user experience</li>
                    <li>Comply with legal obligations</li>
                </ul>
            </section>
            
            <section>
                <h2>4. Data Storage and Security</h2>
                <p>
                    We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction. Your data is stored securely and retained only for as long as necessary for recruitment purposes.
                </p>
            </section>
            
            <section>
                <h2>5. Data Sharing</h2>
                <p>
                    We may share your information with:
                </p>
                <ul>
                    <li>Potential employers for job applications you submit</li>
                    <li>Service providers who assist us in operating our platform</li>
                    <li>Legal authorities when required by law</li>
                </ul>
            </section>
            
            <section>
                <h2>6. Your Rights</h2>
                <p>
                    You have the right to:
                </p>
                <ul>
                    <li>Access your personal data</li>
                    <li>Correct inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Object to processing of your data</li>
                    <li>Withdraw consent at any time</li>
                </ul>
            </section>
            
            <section>
                <h2>7. Contact Us</h2>
                <p>
                    If you have any questions about this Privacy Policy or wish to exercise your rights, please contact us at:
                </p>
                <p>
                    <strong>Email:</strong> privacy@jobportal.com<br>
                    <strong>Address:</strong> [Your Company Address]
                </p>
            </section>
        </div>
    </div>
    
    <?php echo $__env->make('partials._footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/privacy-policy.blade.php ENDPATH**/ ?>