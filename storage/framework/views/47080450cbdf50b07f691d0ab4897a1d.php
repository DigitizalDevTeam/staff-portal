<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Job Portal'); ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --ta-navy: #1a2b4a;
            --ta-dark: #0f1a2e;
            --ta-teal: #00b8a9;
            --ta-teal-dark: #00a399;
        }
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .nav-link {
            color: white;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-btn-primary {
            background: var(--ta-teal);
            color: white;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .nav-btn-primary:hover {
            background: var(--ta-teal-dark);
        }
        
        .footer-link {
            color: #94a3b8;
            font-size: 14px;
            transition: color 0.2s;
        }
        
        .footer-link:hover {
            color: white;
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen flex flex-col" style="background: #f5f7fa;">
    
    <!-- Top Bar -->
    <div style="background: var(--ta-dark);" class="py-2 px-4 hidden md:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center text-sm">
            <div class="flex items-center gap-4 text-gray-400">
                <span>📞 0800 999 599</span>
            </div>
            <div class="flex items-center gap-4">
                <?php if(auth()->guard()->check()): ?>
                    <span class="text-gray-400">Welcome, <?php echo e(auth()->user()->name); ?></span>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-gray-400 hover:text-white transition">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="text-gray-400 hover:text-white transition">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav style="background: var(--ta-navy);" class="sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg flex items-center justify-center" style="background: var(--ta-teal);">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white">JobPortal</span>
                </a>
                
                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-2">
                    <a href="/" class="nav-link">Home</a>
                    <a href="/contact" class="nav-link">Contact</a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard')); ?>" class="nav-link">
                            Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('all_jobs')); ?>" class="nav-btn-primary ml-2">
                        Search jobs →
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white p-2" onclick="toggleMobileMenu()">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4">
                <div class="flex flex-col gap-2">
                    <a href="/" class="nav-link">Home</a>
                    <a href="<?php echo e(route('all_jobs')); ?>" class="nav-link">Find Jobs</a>
                    <a href="/contact" class="nav-link">Contact</a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard')); ?>" class="nav-link">
                            Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="nav-link">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="nav-link">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    <!-- Footer -->
    <footer style="background: var(--ta-dark);">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-10 w-10 rounded-lg flex items-center justify-center" style="background: var(--ta-teal);">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">JobPortal</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Find your dream job with us. We connect talented professionals with top employers.
                    </p>
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="footer-link">Home</a></li>
                        <li><a href="<?php echo e(route('all_jobs')); ?>" class="footer-link">Browse Jobs</a></li>
                        <li><a href="/contact" class="footer-link">Contact Us</a></li>
                    </ul>
                </div>
                
                <!-- About -->
                <div>
                    <h4 class="text-white font-semibold mb-4">About Us</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="footer-link">Our Vision</a></li>
                        <li><a href="#" class="footer-link">Our Team</a></li>
                        <li><a href="#" class="footer-link">Careers</a></li>
                    </ul>
                </div>
                
                <!-- Help -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Help & Support</h4>
                    <ul class="space-y-2">
                        <li><a href="/contact" class="footer-link">Get in Touch</a></li>
                        <li><a href="#" class="footer-link">FAQs</a></li>
                        <li><a href="#" class="footer-link">Terms & Conditions</a></li>
                        <li><a href="#" class="footer-link">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500 text-sm">
                © <?php echo e(date('Y')); ?> JobPortal. All rights reserved.
            </div>
        </div>
    </footer>
    
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/layouts/public.blade.php ENDPATH**/ ?>