 <?php
  // Allow children to control layout parts
  $showSidebar = trim($__env->yieldContent('sidebar', '1')) !== '0';
  $showTopbar  = trim($__env->yieldContent('topbar',  '1')) !== '0';
?>
 <?php if($showSidebar): ?>
      <!-- Sidebar -->
      <aside class="hidden lg:block w-72 bg-white border-r border-gray-200 p-4">
        <?php $__env->startSection('sidebar-header'); ?>
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold">Admin Panel</h2>
            <span class="text-[11px] rounded-md bg-brand-50 text-brand-700 ring-1 ring-inset ring-brand-100 px-2 py-0.5">
              v1.0
            </span>
          </div>
        <?php echo $__env->yieldSection(); ?>

       
        <nav class="space-y-2 text-sm overflow-y-auto max-h-[calc(100vh-150px)] pr-2" style="scrollbar-width: thin; scrollbar-color: #d1d5db #f3f4f6;">
          <style>
            nav::-webkit-scrollbar { width: 6px; }
            nav::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 3px; }
            nav::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
            nav::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
          </style>
  <?php $__env->startSection('sidebar'); ?>

    
    <div class="px-3 pt-2 text-[11px] uppercase tracking-wider text-gray-500">Admin Navigation</div>

     
    <div class="">
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="block w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
        <!-- Icon: file-invoice -->
       <i class="fas fa-tachometer-alt fa-fw text-lg text-gray-800"></i>

        <span class="text-base text-gray-800">Dashboard</span>
      </a>

    
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-blog-categories">
        <span class="flex items-center gap-3">
          <!-- Icon: tags -->
          <i class="fas fa-tags fa-fw text-lg text-gray-800" aria-hidden="true"></i>
          <span class="text-base text-gray-800">Blog Categories</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-blog-categories" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-blog-categories" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.blog_categories.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Categories</a>
        <a href="<?php echo e(route('admin.blog_categories.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add New Category</a>
      </div>
    </div>

    
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-blogs">
        <span class="flex items-center gap-3">
          <!-- Icon: file-alt -->
          <i class="fas fa-file-alt fa-fw text-lg text-gray-800" aria-hidden="true"></i>
          <span class="text-base text-gray-800">Blogs</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-blogs" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-blogs" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.blogs.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Blogs</a>
        <a href="<?php echo e(route('admin.blogs.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add New Blog</a>
      </div>
    </div>

    
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-jobs">
        <span class="flex items-center gap-3">
          <!-- Icon: briefcase -->
          <i class="fas fa-briefcase fa-fw text-lg text-gray-800" aria-hidden="true"></i>
          <span class="text-base text-gray-800">Jobs</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-jobs" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-jobs" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.jobs.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Jobs</a>
        <a href="<?php echo e(route('admin.jobs.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add Job</a>
        <a href="<?php echo e(route('admin.job.job_applications')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Job Applications</a>
      </div>
    </div>
    
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-staff">
        <span class="flex items-center gap-3">
          <!-- Icon: users -->
          <i class="fas fa-users fa-fw text-lg text-gray-800" aria-hidden="true"></i>
          <span class="text-base text-gray-800">Staffs</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-staff" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-staff" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.staff.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Staffs</a>
        <a href="<?php echo e(route('admin.staff.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add Staff</a>
      </div>
    </div>
     
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-clients">
        <span class="flex items-center gap-3">
          <!-- Icon: users -->
          <i class="fas fa-users fa-fw text-lg text-gray-800" aria-hidden="true"></i>
          <span class="text-base text-gray-800">Clients</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-clients" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-clients" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.clients.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Clients</a>
        <a href="<?php echo e(route('admin.clients.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add Clients</a>
      </div>
    </div>

    
    <div class="">
      <a href="<?php echo e(route('admin.contact_enquiries')); ?>" class="block w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
        <!-- Icon: envelope -->
        <i class="fas fa-envelope fa-fw text-lg text-gray-800" aria-hidden="true"></i>
        <span class="text-base text-gray-800">Contact Enquiries</span>
      </a>
    </div>

    
    <div class="">
      <a href="<?php echo e(route('admin.timesheets.index')); ?>" class="block w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
        <!-- Icon: clock -->
        <i class="fas fa-clock fa-fw text-lg text-gray-800" aria-hidden="true"></i>
        <span class="text-base text-gray-800">Timesheets Management</span>
      </a>
    </div>

    
    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-payslips">
        <span class="flex items-center gap-3">
         <!-- Icon: file-invoice -->
         <i class="fas fa-file-invoice fa-fw text-lg text-gray-800" aria-hidden="true"></i>
        <span class="text-base text-gray-800">Payslips</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-payslips" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-payslips" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.payslips.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Payslips</a>
        <a href="<?php echo e(route('admin.payslips.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add Payslips</a>
      </div>
    </div>

   

    <div class="">
      <button type="button" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50" data-toggle="menu-certifications">
        <span class="flex items-center gap-3">
        <!-- Icon: certificate -->
        <i class="fas fa-certificate fa-fw text-lg text-gray-800" aria-hidden="true"></i>
        <span class="text-base text-gray-800">Certifications</span>
        </span>
        <svg class="w-4 h-4 text-gray-400 transform transition-transform" data-chevron-for="menu-certifications" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
        </svg>
      </button>
      <div id="menu-certifications" class="mt-2 ml-2 hidden flex-col text-sm space-y-1">
        <a href="<?php echo e(route('admin.certifications.index')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">All Certifications</a>
        <a href="<?php echo e(route('admin.certifications.create')); ?>" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Add Certification</a>
      </div>
    </div>

     
    <div class="">
      <a href="<?php echo e(route('admin.settings.index')); ?>" class="block w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50">
        <!-- Icon: file-invoice -->
     <i class="fas fa-cog fa-fw text-lg text-gray-800"></i>

        <span class="text-base text-gray-800">Settings</span>
      </a>
      </div>

  <?php echo $__env->yieldSection(); ?>
</nav>



        
      </aside>
    <?php endif; ?>

    <!-- Mobile Sidebar (drawer) -->
    <?php if($showSidebar): ?>
      <div id="mobileDrawer" class="fixed inset-0 z-50 hidden lg:hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-black/30" data-drawer-close data-overlay></div>
        <aside class="absolute left-0 top-0 h-full w-72 bg-white border-r border-gray-200 shadow-soft flex flex-col">
          <div class="flex items-center justify-between p-4 border-b border-gray-200 flex-shrink-0">
            <h2 class="text-lg font-bold">Admin Panel</h2>
            <button type="button" class="rounded-md border px-2 py-1 text-sm hover:bg-gray-50" data-drawer-close aria-label="Close menu">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <nav class="flex-1 overflow-y-auto p-4 space-y-2 text-sm" style="scrollbar-width: thin; scrollbar-color: #d1d5db #f3f4f6;">
            <style>
              nav::-webkit-scrollbar { width: 6px; }
              nav::-webkit-scrollbar-track { background: #f3f4f6; border-radius: 3px; }
              nav::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
              nav::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
            </style>
            <?php echo $__env->yieldContent('sidebar'); ?>
          </nav>
          <?php if (! empty(trim($__env->yieldContent('sidebar-footer')))): ?>
            <div class="p-4 border-t border-gray-200 flex-shrink-0">
              <?php echo $__env->yieldContent('sidebar-footer'); ?>
            </div>
          <?php endif; ?>
        </aside>
      </div>
    <?php endif; ?>

      <script>
        // Simple sidebar dropdown toggle for admin navigation
        // Works for both desktop sidebar and mobile drawer
        (function () {
          // Flag to ensure we only attach once
          if (window.sidebarDropdownInitialized) {
            return;
          }
          window.sidebarDropdownInitialized = true;
          
          function handleDropdownClick(e) {
            // Find the button that was clicked
            const toggleBtn = e.target.closest('[data-toggle]');
            
            // If not clicking on a dropdown button, ignore
            if (!toggleBtn) {
              return;
            }
            
            // Don't interfere with links inside dropdown panels
            if (e.target.tagName === 'A' && e.target.href) {
              const linkParent = e.target.closest('div[id^="menu-"]');
              if (linkParent) {
                return; // Allow link navigation
              }
            }
            
            // Prevent default and stop propagation
            e.preventDefault();
            e.stopPropagation();
            
            const menuId = toggleBtn.getAttribute('data-toggle');
            
            // Find the dropdown panel - it's a sibling of the button in the same parent div
            const buttonParent = toggleBtn.parentElement;
            let panel = null;
            
            if (buttonParent) {
              // Panel is a direct child of the same parent
              panel = buttonParent.querySelector('#' + menuId);
            }
            
            // If not found, search in navigation container (handles duplicate IDs in mobile drawer)
            if (!panel) {
              const navContainer = toggleBtn.closest('nav') || toggleBtn.closest('aside');
              if (navContainer) {
                panel = navContainer.querySelector('#' + menuId);
              }
            }
            
            // Last resort: use getElementById
            if (!panel) {
              panel = document.getElementById(menuId);
            }
            
            if (!panel) {
              console.error('Dropdown panel not found:', menuId);
              return;
            }
            
            // Find chevron icon inside the button
            const chevron = toggleBtn.querySelector('[data-chevron-for="' + menuId + '"]');
            
            // Toggle visibility
            const isHidden = panel.classList.contains('hidden');
            
            if (isHidden) {
              panel.classList.remove('hidden');
              if (chevron) {
                chevron.classList.add('rotate-180');
              }
            } else {
              panel.classList.add('hidden');
              if (chevron) {
                chevron.classList.remove('rotate-180');
              }
            }
          }
          
          // Initialize when DOM is ready
          function initDropdowns() {
            // Method 1: Event delegation on document
            document.addEventListener('click', handleDropdownClick, true);
            
            // Method 2: Direct attachment to buttons (fallback)
            setTimeout(function() {
              const buttons = document.querySelectorAll('[data-toggle]');
              buttons.forEach(function(btn) {
                // Remove any existing listeners by cloning
                const newBtn = btn.cloneNode(true);
                btn.parentNode.replaceChild(newBtn, btn);
                
                // Attach click handler
                newBtn.addEventListener('click', function(e) {
                  e.preventDefault();
                  e.stopPropagation();
                  
                  const menuId = newBtn.getAttribute('data-toggle');
                  const buttonParent = newBtn.parentElement;
                  let panel = null;
                  
                  if (buttonParent) {
                    panel = buttonParent.querySelector('#' + menuId);
                  }
                  
                  if (!panel) {
                    const navContainer = newBtn.closest('nav') || newBtn.closest('aside');
                    if (navContainer) {
                      panel = navContainer.querySelector('#' + menuId);
                    }
                  }
                  
                  if (!panel) {
                    panel = document.getElementById(menuId);
                  }
                  
                  if (panel) {
                    const chevron = newBtn.querySelector('[data-chevron-for="' + menuId + '"]');
                    const isHidden = panel.classList.contains('hidden');
                    
                    if (isHidden) {
                      panel.classList.remove('hidden');
                      if (chevron) chevron.classList.add('rotate-180');
                    } else {
                      panel.classList.add('hidden');
                      if (chevron) chevron.classList.remove('rotate-180');
                    }
                  }
                });
              });
            }, 200);
            
            console.log('Sidebar dropdown handler initialized');
          }
          
          // Wait for DOM to be fully ready
          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDropdowns);
          } else {
            // DOM already loaded, but wait a bit to ensure all scripts are loaded
            setTimeout(initDropdowns, 100);
          }
        })();
      </script><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/layouts/admin_navigation.blade.php ENDPATH**/ ?>