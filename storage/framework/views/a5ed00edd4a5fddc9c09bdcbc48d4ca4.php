<!-- Top Bar with Tabs -->
<div class="top-bar">
    <a href="<?php echo e(route('candidates')); ?>" class="top-tab <?php echo e(request()->is('/') ? 'active' : ''); ?>">For Candidates</a>
    <a href="<?php echo e(route('clients')); ?>" class="top-tab <?php echo e(request()->is('clients') ? 'active' : ''); ?>">For Clients</a>
</div>

<!-- Header -->
<header class="header">
    <div class="header-inner">
        <div class="header-left">
            <a href="<?php echo e(route('candidates')); ?>" class="logo">
                <div class="logo-icon">
                    <span>JP</span>
                </div>
                <div class="logo-text">
                    <span class="logo-name">JOB</span>
                    <span class="logo-tagline">PORTAL</span>
                </div>
            </a>
            
            <nav class="nav-links">
                <a href="<?php echo e(route('candidates')); ?>" class="nav-link">Browse Jobs</a>
                <!-- <a href="/candidates" class="nav-link">
                    Work in NZ
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a> -->
                <!-- <a href="/candidates#benefits" class="nav-link">
                    Candidate Hub
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a> -->
                <!-- <a href="#sectors" class="nav-link">
                    Our Sectors
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a>
                <a href="/contact" class="nav-link">
                    About Us
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a> -->
            </nav>
        </div>
        
        <div class="header-right">
            <a href="<?php echo e(route('timesheets')); ?>" class="nav-link">
                Timesheets
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard')); ?>" class="header-btn btn-signin">Dashboard</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="header-btn btn-signin">Sign In</a>
                <a href="<?php echo e(route('register')); ?>" class="header-btn btn-register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php /**PATH C:\xampp\htdocs\staff_portal\resources\views/partials/_header.blade.php ENDPATH**/ ?>