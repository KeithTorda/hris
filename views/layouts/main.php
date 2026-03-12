<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? escape($title) . ' - ' : '' ?><?= APP_NAME ?></title>
    
    <!-- Tailwind CSS (CDN for now, can be swapped for build later) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {"50":"#ecfdf5","100":"#d1fae5","200":"#a7f3d0","300":"#6ee7b7","400":"#34d399","500":"#10b981","600":"#059669","700":"#047857","800":"#065f46","900":"#064e3b","950":"#022c22"}
                    }
                },
                fontFamily: {
                    'body': ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'system-ui', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'Noto Sans', 'sans-serif', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'],
                    'sans': ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'system-ui', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'Noto Sans', 'sans-serif', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji']
                }
            }
        }
    </script>
    
    <!-- Flowbite CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        /* Custom tweaks */
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 antialiased overflow-x-hidden">

    <!-- Header Partial -->
    <?php View::partial('header'); ?>

    <!-- Sidebar Partial -->
    <?php View::partial('sidebar'); ?>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-20 right-5 z-50 flex flex-col gap-3"></div>

    <!-- Overlay for Mobile Sidebar -->
    <div id="mobile-sidebar-overlay" class="fixed inset-0 bg-gray-900/50 z-30 hidden lg:hidden transition-opacity opacity-0"></div>

    <!-- Main Content Wrapper -->
    <div id="main-content" class="p-4 sm:ml-64 pt-20 flex flex-col min-h-screen transition-all duration-300">
        
        <!-- Page Content -->
        <main class="flex-grow">
            <?php if (isset($content)) { echo $content; } ?>
        </main>

        <!-- Footer Partial -->
        <?php View::partial('footer'); ?>
    </div>

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Dark mode toggle functionality
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (themeToggleBtn) {
            // Change the icons inside the button based on previous settings
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                themeToggleLightIcon.classList.remove('hidden');
                document.documentElement.classList.add('dark');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
                document.documentElement.classList.remove('dark');
            }

            themeToggleBtn.addEventListener('click', function() {
                // toggle icons inside button
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');

                // if set via local storage previously
                if (localStorage.getItem('color-theme')) {
                    if (localStorage.getItem('color-theme') === 'light') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    }
                // if NOT set via local storage previously
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    }
                }
            });
        }

        // WebSockets Integration
        document.addEventListener('DOMContentLoaded', function() {
            // Connect to Ratchet Server
            const socketPort = <?= defined('SOCKET_PORT') ? SOCKET_PORT : 8080 ?>;
            const userId = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
            const ws = new WebSocket(`ws://${window.location.hostname}:${socketPort}`);
            
            ws.onopen = function(e) {
                console.log("WebSocket connected.");
                // Register user ID if logged in
                if (userId) {
                    ws.send(JSON.stringify({
                        type: 'register',
                        user_id: userId
                    }));
                }
            };

            ws.onmessage = function(e) {
                console.log("Received via WebSocket:", e.data);
                
                let title = "New Alert";
                let message = e.data;
                
                // Try to parse as JSON if it's an object-style string
                try {
                    const data = JSON.parse(e.data);
                    title = data.title || title;
                    message = data.message || message;
                    
                    // Optional: You could read type, reference_id, etc. from data
                    // and adjust the icon/hyperlink just like in PHP.
                } catch(err) {
                    // Fallback to simple string
                }

                showToast(message);
                
                // Update Notification List Dropdown
                const listContainer = document.getElementById('notification-list-container');
                const noMsg = document.getElementById('no-notifications-msg');
                if (listContainer) {
                    if (noMsg) noMsg.remove();
                    
                    const now = new Date();
                    const dateStr = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ' ' + 
                                  now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
                    
                    let iconHtml = '';
                    switch (data.type) {
                        case 'leave':
                            iconHtml = `<div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400"><i class="fa-solid fa-calendar-check text-sm"></i></div>`;
                            break;
                        case 'pds':
                            iconHtml = `<div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400"><i class="fa-solid fa-file-signature text-sm"></i></div>`;
                            break;
                        default:
                            iconHtml = `<div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400"><i class="fa-solid fa-bell text-sm"></i></div>`;
                    }
                    
                    const notifTargetUrl = data.notification_id 
                        ? `<?= url('notifications/read/') ?>${data.notification_id}` 
                        : '#';

                    const newNoteHtml = `
                        <a href="${notifTargetUrl}" class="flex py-4 px-4 bg-indigo-50/50 dark:bg-indigo-900/20 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200 animate-pulse">
                            <div class="flex-shrink-0 mt-1">
                                ${iconHtml}
                            </div>
                            <div class="pl-3 w-full">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                        ${title}
                                    </div>
                                    <span class="w-2 h-2 bg-primary-600 rounded-full mt-1.5 flex-shrink-0"></span>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-1.5 leading-relaxed">
                                    ${message}
                                </div>
                                <div class="text-xs font-medium text-primary-600 dark:text-primary-400 flex items-center">
                                    <i class="fa-regular fa-clock mr-1.5"></i>
                                    Just now
                                </div>
                            </div>
                        </a>
                    `;
                    listContainer.insertAdjacentHTML('afterbegin', newNoteHtml);
                }

                // Show red dot on notification bell
                const dot = document.getElementById('notification-dot');
                if (dot) {
                    dot.classList.remove('hidden');
                }

                // Add subtle ring animation
                const bell = document.getElementById('notification-bell');
                if (bell) {
                    bell.classList.add('animate-bounce');
                    setTimeout(() => bell.classList.remove('animate-bounce'), 2000);
                }
            };

            ws.onerror = function(e) {
                console.error("WebSocket error:", e);
            };

            function showToast(message) {
                const toastContainer = document.getElementById('toast-container');
                const toastId = 'toast-' + Date.now();
                
                const toastHtml = `
                <div id="${toastId}" class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800" role="alert">
                    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-blue-500 bg-blue-100 rounded-lg dark:bg-blue-800 dark:text-blue-200">
                        <i class="fa-solid fa-bell"></i>
                        <span class="sr-only">Notification icon</span>
                    </div>
                    <div class="ms-3 text-sm font-normal">${message}</div>
                    <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700" data-dismiss-target="#${toastId}" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>`;
                
                toastContainer.insertAdjacentHTML('beforeend', toastHtml);
                
                // Auto-dismiss after 5 seconds
                setTimeout(() => {
                    const el = document.getElementById(toastId);
                    if (el) { el.remove(); }
                }, 5000);
            }
        });

        // PHT Theme & Live Clock functionality
        document.addEventListener('DOMContentLoaded', function() {
            function updateClock() {
                const clockEl = document.getElementById('pht-clock');
                if(clockEl) {
                    const now = new Date();
                    const options = { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
                    clockEl.textContent = now.toLocaleTimeString('en-US', options);
                }
            }
            setInterval(updateClock, 1000);
            updateClock();
        });

        // Custom Desktop & Mobile Collapsible Sidebar Logic
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
            const sidebar = document.getElementById('logo-sidebar');
            const mainContent = document.getElementById('main-content');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            const mobileOverlay = document.getElementById('mobile-sidebar-overlay');
            
            let isDesktopCollapsed = false;
            let isMobileOpen = false;

            function toggleSidebar() {
                const isMobile = window.innerWidth < 640; // sm breakpoint in Tailwind

                if (isMobile) {
                    // Mobile Behavior: Slide in / out
                    isMobileOpen = !isMobileOpen;
                    
                    if (isMobileOpen) {
                        sidebar.classList.remove('-translate-x-full');
                        mobileOverlay.classList.remove('hidden');
                        // Slight delay for translation
                        setTimeout(() => mobileOverlay.classList.remove('opacity-0'), 10);
                        // Ensure text is visible in mobile
                        sidebarTexts.forEach(el => { el.classList.remove('hidden', 'opacity-0'); });
                        // Ensure width is full
                        sidebar.classList.add('w-64');
                        sidebar.classList.remove('w-16');
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        mobileOverlay.classList.add('opacity-0');
                        setTimeout(() => mobileOverlay.classList.add('hidden'), 300); // match transition duration
                    }
                } else {
                    // Desktop Behavior: Shrink / Expand width
                    isDesktopCollapsed = !isDesktopCollapsed;

                    if(isDesktopCollapsed) {
                        // Collapse State
                        sidebar.classList.remove('w-64');
                        sidebar.classList.add('w-16');
                        mainContent.classList.remove('sm:ml-64');
                        mainContent.classList.add('sm:ml-16');
                        
                        sidebarTexts.forEach(el => {
                            el.classList.add('opacity-0', 'hidden');
                        });
                    } else {
                        // Expand State
                        sidebar.classList.remove('w-16');
                        sidebar.classList.add('w-64');
                        mainContent.classList.remove('sm:ml-16');
                        mainContent.classList.add('sm:ml-64');
                        
                        sidebarTexts.forEach(el => {
                            el.classList.remove('hidden');
                            // slight delay for smooth fade in
                            setTimeout(() => {
                                el.classList.remove('opacity-0');
                            }, 50);
                        });
                    }
                }
            }

            if(sidebarToggleBtn && sidebar) {
                sidebarToggleBtn.addEventListener('click', toggleSidebar);
            }

            // Close mobile sidebar if clicking outside (on overlay)
            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', function() {
                    if (window.innerWidth < 640 && isMobileOpen) {
                        toggleSidebar();
                    }
                });
            }

            // Reset states safely on window resize to avoid weird glitches
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 640 && isMobileOpen) {
                    isMobileOpen = false;
                    sidebar.classList.remove('-translate-x-full');
                    mobileOverlay.classList.add('hidden', 'opacity-0');
                } else if (window.innerWidth < 640 && !isMobileOpen) {
                    sidebar.classList.add('-translate-x-full');
                    mobileOverlay.classList.add('hidden', 'opacity-0');
                    // Reset desktop state
                    isDesktopCollapsed = false;
                    sidebar.classList.add('w-64');
                    sidebar.classList.remove('w-16');
                    mainContent.classList.add('sm:ml-64');
                    mainContent.classList.remove('sm:ml-16');
                    sidebarTexts.forEach(el => el.classList.remove('hidden', 'opacity-0'));
                }
            });
        });
        // Global SweetAlert Form Confirmation Logic
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                // Ignore search forms or specific forms by adding a class like 'no-confirm' if needed
                if(!form.classList.contains('no-confirm') && form.method.toUpperCase() === 'POST') {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault(); // Stop default submission

                        // Determine action type based on buttons or form context
                        let actionText = 'save these changes';
                        let confirmBtnText = 'Yes, save it!';
                        let isDelete = false;
                        
                        // Check if it's a delete form (usually red button or delete action)
                        if(form.querySelector('button[type="submit"]')?.classList.contains('bg-red-600') || form.action.includes('delete')) {
                            actionText = 'permanently delete this record';
                            confirmBtnText = 'Yes, delete it!';
                            isDelete = true;
                        }

                        Swal.fire({
                            title: 'Are you sure?',
                            text: `Do you want to ${actionText}?`,
                            icon: isDelete ? 'warning' : 'question',
                            showCancelButton: true,
                            confirmButtonColor: isDelete ? '#d33' : '#059669', // Red for delete, Primary Green for save
                            cancelButtonColor: '#6b7280', // Gray
                            confirmButtonText: confirmBtnText,
                            cancelButtonText: 'Cancel',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Add loading state to button
                                const btn = form.querySelector('button[type="submit"]');
                                if(btn) {
                                    btn.disabled = true;
                                    const originalText = btn.innerHTML;
                                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Processing...';
                                }
                                // Submit the form programmatically
                                form.submit();
                            }
                        });
                    });
                }
            });
        });
    </script>

    <!-- Global SweetAlert Flash Messages -->
    <?php
    $swalMsg = '';
    $swalIcon = 'info';
    $swalTitle = '';

    if (isset($_SESSION['success'])) {
        $swalMsg = $_SESSION['success'];
        $swalIcon = 'success';
        $swalTitle = 'Success!';
        unset($_SESSION['success']);
    } elseif (isset($_SESSION['error'])) {
        $swalMsg = $_SESSION['error'];
        $swalIcon = 'error';
        $swalTitle = 'Error!';
        unset($_SESSION['error']);
    } elseif (isset($_SESSION['flash_message'])) {
        $swalMsg = $_SESSION['flash_message'];
        $swalIcon = $_SESSION['flash_type'] ?? 'info';
        $swalTitle = ucfirst($swalIcon);
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }

    if (!empty($swalMsg)):
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '<?= json_encode($swalTitle) ?>'.replace(/"/g, ''),
                text: <?= json_encode($swalMsg) ?>,
                icon: '<?= escape($swalIcon) ?>',
                confirmButtonColor: '#059669',
                confirmButtonText: 'OK'
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
