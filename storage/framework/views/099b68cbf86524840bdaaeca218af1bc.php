<!doctype html>
<html lang="en" class="h-full bg-gray-50">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo $__env->yieldContent('title','Admin Dashboard'); ?></title>
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
   <!-- Font Awesome (for sidebar icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/litepicker/dist/bundle.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { 50:'#eef4ff',100:'#d9e6ff',500:'#2f74ff',600:'#2563eb',700:'#1e4fc7' }
          },
          boxShadow: {
            soft: '0 2px 8px rgba(0,0,0,0.06)',
          }
        }
      }
    }
  </script>
<style>
/* DataTables Responsive Styles */
.dataTables_length{
    padding: 10px 15px;
}
.dataTables_filter{
    padding: 10px 15px;
}
.dataTables_info{
    padding: 10px 15px;
}
.dataTables_paginate{
    padding: 10px 15px;
}
.dataTables_wrapper .dataTables_filter input {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    width: 100%;
    max-width: 200px;
}
.dataTables_wrapper .dataTables_length select {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
}

/* Responsive Tables */
@media (max-width: 640px) {
    .dataTables_wrapper .dataTables_filter {
        float: none;
        text-align: left;
        margin-bottom: 10px;
    }
    .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        max-width: 100%;
    }
    .dataTables_wrapper .dataTables_length {
        float: none;
        text-align: left;
        margin-bottom: 10px;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        float: none;
        text-align: center;
        margin-top: 10px;
    }
}

/* Mobile-friendly table wrapper */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    width: 100%;
    display: block;
}
.table-responsive table {
    min-width: 500px;
    width: 100%;
    margin: 0;
}
@media (max-width: 640px) {
    .table-responsive table {
        min-width: 500px;
    }
}

/* Responsive Cards */
@media (max-width: 640px) {
    .card-grid {
        grid-template-columns: 1fr !important;
    }
}

/* Responsive Buttons */
@media (max-width: 640px) {
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    .btn-group > * {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    .btn-group > *:last-child {
        margin-bottom: 0;
    }
}

/* Responsive Forms */
@media (max-width: 640px) {
    .form-grid {
        grid-template-columns: 1fr !important;
    }
    .form-row {
        flex-direction: column;
    }
    .form-row > * {
        width: 100% !important;
        margin-bottom: 1rem;
    }
}
</style>

  <?php echo $__env->yieldPushContent('styles'); ?>
  <?php echo $__env->yieldContent('head'); ?>
</head>
<body class="h-full">
<?php
  // Allow children to control layout parts
  $showSidebar = trim($__env->yieldContent('sidebar', '1')) !== '0';
  $showTopbar  = trim($__env->yieldContent('topbar',  '1')) !== '0';
?>

  <div class="min-h-screen flex">

    <?php
      $userRole = strtolower((string) optional(auth()->user())->role);
    ?>

    <?php if(auth()->check() && str_contains($userRole, 'admin')): ?>
      <?php echo $__env->make('layouts.admin_navigation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php elseif(auth()->check() && str_contains($userRole, 'staff')): ?>
      <?php echo $__env->make('layouts.staff_navigation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php else: ?>
      
      <?php echo $__env->make('layouts.staff_navigation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>


    <!-- Main Content -->
    <main class="flex-1 min-w-0">
      <?php if($showTopbar): ?>
        <!-- Topbar -->
        <header class="border-b border-gray-200 bg-white p-3 sm:p-4">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-0">
            <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto">
              <?php if($showSidebar): ?>
                <button type="button" class="lg:hidden rounded-lg border border-gray-300 px-2.5 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:bg-gray-100 flex-shrink-0" id="btnOpenDrawer" aria-label="Open menu">
                  <svg class="w-4 h-4 sm:w-5 sm:h-5 inline-block sm:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                  </svg>
                  <span class="hidden sm:inline">Menu</span>
                </button>
              <?php endif; ?>
              <h1 class="text-lg sm:text-xl font-semibold truncate flex-1 min-w-0">
                <?php echo $__env->yieldContent('page-heading','Dashboard'); ?>
              </h1>
              <?php if (! empty(trim($__env->yieldContent('breadcrumbs')))): ?>
                <div class="hidden md:block text-xs text-gray-500 pl-2 flex-shrink-0">
                  <?php echo $__env->yieldContent('breadcrumbs'); ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto justify-between sm:justify-end">
              <?php echo $__env->yieldContent('topbar-right'); ?>
              
              <!-- Notifications + User dropdown -->
              <div class="flex items-center gap-2 sm:gap-3">
                <!-- Notification Bell -->
                <div class="relative">
                  <button id="notifBellBtn" type="button" class="relative p-1.5 sm:p-2 rounded-md hover:bg-gray-100 focus:outline-none" aria-expanded="false">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span id="notifBadge" class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-1.5 sm:px-2 py-0.5 text-[10px] sm:text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">0</span>
                  </button>

                  <!-- Notification dropdown (dynamic) -->
                  <div id="notifDropdown" class="hidden fixed sm:absolute right-2 sm:right-0 top-16 sm:top-auto sm:mt-2 w-[calc(100vw-1rem)] sm:w-80 md:w-96 max-w-[calc(100vw-1rem)] sm:max-w-sm rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-2.5 sm:py-3 px-3 sm:px-4 border-b border-gray-200">
                      <div class="flex items-center justify-between gap-2">
                        <p class="font-medium text-gray-900 text-xs sm:text-sm md:text-base">Notifications</p>
                        <button id="markAllReadBtn" class="text-[10px] sm:text-xs md:text-sm text-blue-600 hover:text-blue-700 hover:underline whitespace-nowrap flex-shrink-0">Mark all as read</button>
                      </div>
                    </div>
                    <div id="notifContainer" class="max-h-[60vh] sm:max-h-72 overflow-y-auto">
                      <div class="p-3 sm:p-4 text-center text-gray-500 text-xs sm:text-sm">Loading...</div>
                    </div>
                    <div class="py-2 sm:py-3 px-3 sm:px-4 border-t border-gray-200 text-center">
                      <a href="<?php echo e(route('notifications.index')); ?>" class="text-[10px] sm:text-xs md:text-sm text-blue-600 hover:text-blue-700 hover:underline">View all notifications</a>
                    </div>
                  </div>
                </div>

                <!-- User dropdown -->
                <div class="relative">
                  <button id="userDropdownBtn" type="button" class="flex items-center rounded-md focus:outline-none hover:opacity-80 transition-opacity" aria-expanded="false">
                    <img src="https://i.pravatar.cc/40" alt="Avatar" class="h-8 w-8 sm:h-9 sm:w-9 rounded-full border border-gray-200" />
                  </button>

                  <div id="userDropdown" class="hidden fixed sm:absolute right-2 sm:right-0 top-16 sm:top-auto sm:mt-2 w-[calc(100vw-1rem)] sm:w-48 md:w-56 max-w-[calc(100vw-1rem)] sm:max-w-none rounded-lg sm:rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-2.5 sm:py-3 px-3 sm:px-4 border-b border-gray-200">
                      <p class="font-medium text-gray-900 text-xs sm:text-sm md:text-base truncate"><?php echo e(Auth::user()->name); ?></p>
                      <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 truncate"><?php echo e(Auth::user()->role ?? 'Staff'); ?></p>
                    </div>
                    <div class="py-1">
                      <a href="<?php echo e(route('admin.settings.index')); ?>" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-50 transition-colors">Settings</a>
                      <a href="<?php echo e(route('my.profile')); ?>" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-50 transition-colors">Profile</a>
                      <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-3 sm:px-4 py-2 text-xs sm:text-sm text-red-600 hover:bg-gray-50 transition-colors">Log Out</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </header>
      <?php endif; ?>

    

      <!-- Main slot -->
      <div class="p-3 sm:p-4 md:p-6">
        <?php echo $__env->yieldContent('content'); ?>
      </div>

      <!-- Footer -->
      <footer class="p-3 sm:p-4 text-center text-xs sm:text-sm text-gray-500">
        <?php echo $__env->yieldContent('footer','© ' . now()->year . ' Admin. All rights reserved.'); ?>
      </footer>
    </main>
  </div>

  <?php echo $__env->yieldPushContent('scripts'); ?>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  
  <script>
    (function () {
      function initMobileDrawer() {
        const openBtn = document.getElementById('btnOpenDrawer');
        const drawer  = document.getElementById('mobileDrawer');
        
        if (!openBtn) {
          console.warn('Mobile menu button (btnOpenDrawer) not found');
          return;
        }
        
        if (!drawer) {
          console.warn('Mobile drawer (mobileDrawer) not found');
          return;
        }
        
        const closeEls = drawer.querySelectorAll('[data-drawer-close]');
        const overlay = drawer.querySelector('[data-overlay]');

        // Close drawer function
        function closeDrawer() {
          drawer.classList.add('hidden');
          drawer.setAttribute('aria-hidden', 'true');
          document.body.style.overflow = '';
        }

        // Open drawer
        openBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          drawer.classList.remove('hidden');
          drawer.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
        });

        // Close on close button clicks
        closeEls.forEach(el => {
          el.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeDrawer();
          });
        });

        // Close on overlay click
        if (overlay) {
          overlay.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            closeDrawer();
          });
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
          }
        });

        // Prevent drawer content clicks from closing
        const drawerContent = drawer.querySelector('aside');
        if (drawerContent) {
          drawerContent.addEventListener('click', function(e) {
            e.stopPropagation();
          });
        }
      }

      // Initialize when DOM is ready
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileDrawer);
      } else {
        // DOM already loaded
        initMobileDrawer();
      }
    })();
  </script>

  <script>
    // Dynamic Notifications System with AJAX
    (function () {
      const userBtn = document.getElementById('userDropdownBtn');
      const userMenu = document.getElementById('userDropdown');

      const notifBtn = document.getElementById('notifBellBtn');
      const notifMenu = document.getElementById('notifDropdown');
      const notifBadge = document.getElementById('notifBadge');
      const notifContainer = document.getElementById('notifContainer');
      const markAllReadBtn = document.getElementById('markAllReadBtn');

      const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const API_BASE_URL = "<?php echo e(url('/api')); ?>";

      // Utility: toggle menu visibility
      function toggleMenu(menu, btn, open) {
        if (!menu || !btn) return;
        if (open) {
          menu.classList.remove('hidden');
          btn.setAttribute('aria-expanded', 'true');
          // Lock body scroll on mobile when dropdown is open
          if (window.innerWidth < 640 && (menu.id === 'notifDropdown' || menu.id === 'userDropdown')) {
            document.body.style.overflow = 'hidden';
          }
        } else {
          menu.classList.add('hidden');
          btn.setAttribute('aria-expanded', 'false');
          // Restore body scroll
          if (menu.id === 'notifDropdown' || menu.id === 'userDropdown') {
            document.body.style.overflow = '';
          }
        }
      }

      // Fetch and render notifications
      async function loadNotifications() {
        if (!notifContainer) {
          console.error('Notification container not found');
          return;
        }
        
        try {
          const url = API_BASE_URL + '/notifications/recent';
          console.log('Fetching notifications from:', url);
          
          const response = await fetch(url, {
            method: 'GET',
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin'
          });
          
          console.log('Response status:', response.status);
          
          if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error:', response.status, errorText);
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          
          const notifications = await response.json();
          console.log('Notifications received:', notifications);

          if (!Array.isArray(notifications)) {
            console.warn('Notifications is not an array:', notifications);
            notifContainer.innerHTML = '<div class="p-3 sm:p-4 text-center text-gray-500 text-xs sm:text-sm">No notifications</div>';
            return;
          }

          if (notifications.length === 0) {
            notifContainer.innerHTML = '<div class="p-3 sm:p-4 text-center text-gray-500 text-xs sm:text-sm">No notifications</div>';
            return;
          }

          notifContainer.innerHTML = notifications.map(notif => `
            <div class="notif-item ${!notif.is_read ? 'unread' : 'read'} flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3 px-3 sm:px-4 py-2.5 sm:py-3 border-b border-gray-100 hover:bg-gray-50 transition-colors" data-id="${notif.id}">
              <div class="flex items-start gap-2 sm:gap-3 flex-1 min-w-0 w-full sm:w-auto">
               <span class="inline-flex items-center justify-center mt-0.5 sm:mt-1 flex-shrink-0">
                  <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 ${!notif.is_read ? 'text-blue-500' : 'text-gray-300'}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM8 17a2 2 0 104 0H8z" />
                  </svg>
                </span>
                <div class="flex-1 min-w-0">
                  <p class="font-medium text-[11px] sm:text-xs md:text-sm ${!notif.is_read ? 'text-gray-900' : 'text-gray-500'} break-words">${escapeHtml(notif.title)}</p>
                  <p class="text-[10px] sm:text-xs ${!notif.is_read ? 'text-gray-600' : 'text-gray-400'} mt-0.5 sm:mt-1 break-words line-clamp-2 sm:line-clamp-none">${escapeHtml(notif.message)}</p>
                </div>
              </div>
              <div class="flex-shrink-0 ml-0 sm:ml-4 w-full sm:w-auto flex justify-end sm:justify-start">
                <button class="mark-read text-[10px] sm:text-xs md:text-sm text-gray-500 hover:text-blue-600 whitespace-nowrap px-2 py-1 rounded transition-colors" data-notif-id="${notif.id}">
                  ${!notif.is_read ? 'Make as read' : 'Read'}
                </button>
              </div>
            </div>
          `).join('');

          // Attach mark-read handlers
          notifContainer.querySelectorAll('.mark-read').forEach(btn => {
            btn.addEventListener('click', (e) => {
              e.stopPropagation();
              const notifId = btn.getAttribute('data-notif-id');
              markNotificationAsRead(notifId);
            });
          });

          // Update badge count
          updateUnreadCount();
        } catch (error) {
          console.error('Error loading notifications:', error);
          notifContainer.innerHTML = '<div class="p-3 sm:p-4 text-center text-gray-500 text-xs sm:text-sm">Error loading notifications</div>';
        }
      }

      // Mark single notification as read
      async function markNotificationAsRead(notifId) {
        try {
          const response = await fetch(`${API_BASE_URL}/notifications/${notifId}/mark-read`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': CSRF_TOKEN,
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({})
          });

          if (response.ok) {
            // Reload notifications to refresh UI
            loadNotifications();
          }
        } catch (error) {
          console.error('Error marking as read:', error);
        }
      }

      // Mark all as read
      async function markAllAsRead() {
        try {
          const response = await fetch(API_BASE_URL + '/notifications/mark-all-read', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': CSRF_TOKEN,
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({})
          });

          if (response.ok) {
            loadNotifications();
          }
        } catch (error) {
          console.error('Error marking all as read:', error);
        }
      }

      // Update unread count badge
      async function updateUnreadCount() {
        if (!notifBadge) {
          return;
        }
        
        try {
          const url = API_BASE_URL + '/notifications/unread-count';
          const response = await fetch(url, {
            method: 'GET',
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin'
          });
          
          if (!response.ok) {
            console.warn('Failed to fetch unread count:', response.status);
            return;
          }
          
          const data = await response.json();
          const count = data.unread_count || 0;

          if (count > 0) {
            notifBadge.textContent = count;
            notifBadge.classList.remove('hidden');
          } else {
            notifBadge.classList.add('hidden');
            notifBadge.textContent = '0';
          }
        } catch (error) {
          // Silently fail for unread count - don't show error to user
          console.error('Error updating unread count:', error);
        }
      }

      // Utility: escape HTML
      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      // User dropdown
      if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          const willOpen = userMenu.classList.contains('hidden');
          if (notifMenu) toggleMenu(notifMenu, notifBtn, false);
          toggleMenu(userMenu, userBtn, willOpen);
        });
      }

      // Notification dropdown
      if (notifBtn && notifMenu) {
        notifBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          const willOpen = notifMenu.classList.contains('hidden');
          if (userMenu) toggleMenu(userMenu, userBtn, false);
          toggleMenu(notifMenu, notifBtn, willOpen);
          // Load notifications when opening
          if (willOpen) {
            loadNotifications();
          }
        });
      }

      // Mark all as read button
      if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          markAllAsRead();
        });
      }

      // Close on outside click
      document.addEventListener('click', function (e) {
        // Don't close if clicking inside the dropdown
        if (notifMenu && !notifMenu.contains(e.target) && !notifBtn.contains(e.target)) {
          toggleMenu(notifMenu, notifBtn, false);
        }
        if (userMenu && !userMenu.contains(e.target) && !userBtn.contains(e.target)) {
          toggleMenu(userMenu, userBtn, false);
        }
      });

      // Close on Escape
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          if (userMenu) toggleMenu(userMenu, userBtn, false);
          if (notifMenu) toggleMenu(notifMenu, notifBtn, false);
        }
      });

      // Initialize unread count on page load
      updateUnreadCount();
      // Refresh unread count every 30 seconds
      setInterval(updateUnreadCount, 30000);
    })();
  </script>
  <script>
(function() {
    const input = document.getElementById('searchInput');
    const form = document.getElementById('searchForm');
    if (input && form) {
        let typingTimer;
        input.addEventListener('keyup', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                form.submit();
            }, 400); // auto search after 0.4 seconds
        });
    }
})();
</script>
<script>
    // DataTables is disabled because we're using Laravel server-side pagination
    // If you need client-side DataTables, initialize it manually in specific views
    // and ensure the table doesn't have Laravel pagination
    $(document).ready(function () {
        // Prevent DataTables from auto-initializing on #search_table
        // All admin pages use Laravel pagination, so DataTables would conflict
        // If you need DataTables on a specific page, initialize it manually in that view
    });
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/layouts/app.blade.php ENDPATH**/ ?>