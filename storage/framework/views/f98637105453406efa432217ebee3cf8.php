<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Terms of Service - JobPortal</title>
    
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
            <h1>Terms of Service</h1>
            <p class="last-updated">Last updated: <?php echo e(date('F d, Y')); ?></p>
            
            <section>
                <h2>1. Acceptance of Terms</h2>
                <p>
                    By accessing and using this job portal, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.
                </p>
            </section>
            
            <section>
                <h2>2. Use License</h2>
                <p>
                    Permission is granted to temporarily use this job portal for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:
                </p>
                <ul>
                    <li>Modify or copy the materials</li>
                    <li>Use the materials for any commercial purpose or for any public display</li>
                    <li>Attempt to decompile or reverse engineer any software</li>
                    <li>Remove any copyright or other proprietary notations</li>
                </ul>
            </section>
            
            <section>
                <h2>3. User Accounts</h2>
                <p>
                    When you create an account with us, you must provide information that is accurate, complete, and current at all times. You are responsible for safeguarding the password and for all activities that occur under your account.
                </p>
            </section>
            
            <section>
                <h2>4. Job Applications</h2>
                <p>
                    By submitting a job application through our portal, you:
                </p>
                <ul>
                    <li>Confirm that all information provided is accurate and truthful</li>
                    <li>Grant permission for your application to be shared with potential employers</li>
                    <li>Understand that we do not guarantee job placement</li>
                    <li>Agree to be contacted by employers regarding your application</li>
                </ul>
            </section>
            
            <section>
                <h2>5. Prohibited Uses</h2>
                <p>
                    You may not use our service:
                </p>
                <ul>
                    <li>In any way that violates any applicable law or regulation</li>
                    <li>To transmit any malicious code or viruses</li>
                    <li>To impersonate or attempt to impersonate another user</li>
                    <li>To engage in any automated use of the system</li>
                </ul>
            </section>
            
            <section>
                <h2>6. Disclaimer</h2>
                <p>
                    The materials on this job portal are provided on an 'as is' basis. We make no warranties, expressed or implied, and hereby disclaim and negate all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.
                </p>
            </section>
            
            <section>
                <h2>7. Limitations</h2>
                <p>
                    In no event shall we or our suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on this job portal.
                </p>
            </section>
            
            <section>
                <h2>8. Contact Information</h2>
                <p>
                    If you have any questions about these Terms of Service, please contact us at:
                </p>
                <p>
                    <strong>Email:</strong> support@jobportal.com<br>
                    <strong>Address:</strong> [Your Company Address]
                </p>
            </section>
        </div>
    </div>
    
    <?php echo $__env->make('partials._footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/terms.blade.php ENDPATH**/ ?>