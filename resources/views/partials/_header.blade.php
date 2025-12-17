<!-- Top Bar with Tabs -->
<div class="top-bar">
    <a href="{{ route('candidates') }}" class="top-tab {{ request()->is('/') ? 'active' : '' }}">For Candidates</a>
    <a href="{{ route('clients') }}" class="top-tab {{ request()->is('clients') ? 'active' : '' }}">For Clients</a>
</div>

<!-- Header -->
<header class="header">
    <div class="header-inner">
        <div class="header-left">
            <a href="{{ route('candidates') }}" class="logo">
                <div class="logo-icon">
                    <span>JP</span>
                </div>
                <div class="logo-text">
                    <span class="logo-name">JOB</span>
                    <span class="logo-tagline">PORTAL</span>
                </div>
            </a>
            
            <nav class="nav-links">
                <a href="{{ route('candidates') }}" class="nav-link">Browse Jobs</a>
                <a href="{{ route('blog') }}" class="nav-link">Blog</a>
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
            <a href="{{ route('timesheets') }}" class="nav-link">
                Timesheets
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </a>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}" class="header-btn btn-signin">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="header-btn btn-signin">Sign In</a>
                @php
                    $currentPath = request()->path();
                    $hideRegister = in_array($currentPath, ['timesheets', 'contact', 'clients']) || 
                                    str_starts_with($currentPath, 'timesheets') ||
                                    str_starts_with($currentPath, 'contact') ||
                                    str_starts_with($currentPath, 'clients');
                @endphp
                @if(!$hideRegister)
                    <a href="{{ route('register') }}" class="header-btn btn-register">Register</a>
                @endif
            @endauth
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()" aria-label="Menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;">
                    <path d="M3 12h18M3 6h18M3 18h18"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu" onclick="closeMobileMenuOnBackdrop(event)">
    <div class="mobile-menu-content">
        <div class="mobile-menu-header">
            <div class="logo">
                <div class="logo-icon">
                    <span>JP</span>
                </div>
                <div class="logo-text">
                    <span class="logo-name">JOB</span>
                    <span class="logo-tagline">PORTAL</span>
                </div>
            </div>
            <button class="mobile-menu-close" onclick="closeMobileMenu()" aria-label="Close">×</button>
        </div>
        
        <nav class="mobile-nav-links">
            <a href="{{ route('candidates') }}" class="mobile-nav-link" onclick="closeMobileMenu()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                Browse Jobs
            </a>
            <a href="{{ route('blog') }}" class="mobile-nav-link" onclick="closeMobileMenu()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                Blog
            </a>
            <a href="{{ route('timesheets') }}" class="mobile-nav-link" onclick="closeMobileMenu()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                Timesheets
            </a>
        </nav>
        
        <div class="mobile-header-btns">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}" class="mobile-header-btn btn-signin" onclick="closeMobileMenu()">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="mobile-header-btn btn-signin" onclick="closeMobileMenu()">Sign In</a>
                @php
                    $currentPath = request()->path();
                    $hideRegister = in_array($currentPath, ['timesheets', 'contact', 'clients']) || 
                                    str_starts_with($currentPath, 'timesheets') ||
                                    str_starts_with($currentPath, 'contact') ||
                                    str_starts_with($currentPath, 'clients');
                @endphp
                @if(!$hideRegister)
                    <a href="{{ route('register') }}" class="mobile-header-btn btn-register" onclick="closeMobileMenu()">Register</a>
                @endif
            @endauth
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        if (!menu) return;
        
        menu.classList.toggle('active');
        document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
    }
    
    function closeMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        if (!menu) return;
        
        menu.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    function closeMobileMenuOnBackdrop(e) {
        if (e.target && e.target.id === 'mobileMenu') {
            closeMobileMenu();
        }
    }
    
    // Make functions globally available
    window.toggleMobileMenu = toggleMobileMenu;
    window.closeMobileMenu = closeMobileMenu;
    window.closeMobileMenuOnBackdrop = closeMobileMenuOnBackdrop;
    
    // Close menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileMenu();
        }
    });
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            // Menu is ready
        });
    }
})();
</script>

