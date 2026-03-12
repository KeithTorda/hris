<nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 shadow-sm">
  <?php
  $headerNotifications = [];
  $headerUnreadCount = 0;
  if (isset($_SESSION['user_id'])) {
      try {
          $notificationModel = new Notification();
          $headerNotifications = $notificationModel->recentByUser($_SESSION['user_id'], 6);
          $headerUnreadCount = $notificationModel->unreadCount($_SESSION['user_id']);
      } catch (Exception $e) {
          $headerNotifications = [];
          $headerUnreadCount = 0;
      }
  }
  ?>
  <div class="px-3 py-2 lg:px-5 lg:pl-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center justify-start rtl:justify-end">
        <button id="sidebar-toggle-btn" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600 transition-all">
            <span class="sr-only">Toggle sidebar</span>
            <i class="fa-solid fa-bars text-xl"></i>
         </button>
        <a href="<?= url('/') ?>" class="flex ms-2 md:me-24 items-center gap-2">
            <img src="<?= asset('images/farnorth.png') ?>" class="w-8 h-8 rounded shrink-0 object-contain" alt="HR Pro Logo">
          <span class="self-center text-xl font-bold sm:text-2xl whitespace-nowrap text-primary-600 dark:text-primary-400">
            HR Pro
          </span>
        </a>
      </div>
      <div class="flex items-center gap-3">
        <!-- Live Clock (UTC+8) -->
        <div class="hidden md:flex items-center px-3 py-1 rounded bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 transition-all">
            <i class="fa-regular fa-clock mr-2 text-primary-600 dark:text-primary-400"></i>
            <span id="pht-clock" class="font-mono tracking-tight">--:--:-- --</span>
            <span class="ml-2 text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500">PHT</span>
        </div>

        <!-- Dark mode toggle -->
        <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2 transition">
            <i id="theme-toggle-dark-icon" class="fa-solid fa-moon hidden text-lg"></i>
            <i id="theme-toggle-light-icon" class="fa-solid fa-sun hidden text-lg text-yellow-300"></i>
        </button>

        <!-- Notifications -->
        <button type="button" data-dropdown-toggle="notification-dropdown" class="p-2 mr-1 text-gray-500 rounded-lg hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600 transition">
          <span class="sr-only">View notifications</span>
          <i id="notification-bell" class="fa-solid fa-bell text-lg relative">
            <span id="notification-dot" class="absolute top-0 right-0 <?= ($headerUnreadCount > 0) ? '' : 'hidden' ?> inline-flex items-center justify-center w-2.5 h-2.5 bg-red-500 border-2 border-white dark:border-gray-800 rounded-full"></span>
          </i>
        </button>
        <!-- Notifications Dropdown menu -->
        <div class="hidden z-50 my-4 max-w-sm w-80 sm:w-96 text-base list-none bg-white/95 backdrop-blur-sm dark:bg-gray-800/95 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden" id="notification-dropdown">
            <div class="flex items-center justify-between py-3 px-4 bg-gray-50/50 dark:bg-gray-700/50">
                <span class="text-base font-bold text-gray-900 dark:text-white">Notifications</span>
                <?php if ($headerUnreadCount > 0): ?>
                    <span class="bg-primary-100 text-primary-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-primary-900 dark:text-primary-300"><?= $headerUnreadCount ?> New</span>
                <?php endif; ?>
            </div>
            
            <div id="notification-list-container" class="max-h-96 overflow-y-auto overscroll-contain custom-scrollbar">
                <?php if (count($headerNotifications) > 0): ?>
                    <?php foreach ($headerNotifications as $note): ?>
                        <?php 
                            $notifUrl = isset($note->reference_id) ? url('notifications/read/' . $note->id) : 'javascript:void(0)'; 
                        ?>
                        <a href="<?= $notifUrl ?>" <?= $notifUrl === 'javascript:void(0)' ? 'onclick="return false;"' : '' ?> class="group flex py-4 px-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200 <?= (isset($note->is_read) && !$note->is_read) ? 'bg-indigo-50/30 dark:bg-indigo-900/10' : '' ?>">
                            <div class="flex-shrink-0 mt-1">
                                <?php if (isset($note->type) && $note->type === 'leave'): ?>
                                    <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400">
                                        <i class="fa-solid fa-calendar-check text-sm"></i>
                                    </div>
                                <?php elseif (isset($note->type) && $note->type === 'pds'): ?>
                                    <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                        <i class="fa-solid fa-file-signature text-sm"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-600 dark:text-gray-300">
                                        <i class="fa-solid fa-bell text-sm"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="pl-3 w-full">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white <?= (isset($note->is_read) && !$note->is_read) ? '' : 'text-opacity-80' ?>">
                                        <?= escape($note->title ?? 'Notification') ?>
                                    </div>
                                    <?php if (isset($note->is_read) && !$note->is_read): ?>
                                        <span class="w-2 h-2 bg-primary-600 rounded-full mt-1.5 flex-shrink-0"></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-1.5 leading-relaxed">
                                    <?= escape($note->message ?? '') ?>
                                </div>
                                <div class="text-xs font-medium text-primary-600 dark:text-primary-400 flex items-center mt-1">
                                    <i class="fa-regular fa-clock mr-1.5"></i>
                                    <?= escape(date('M d, g:i A', strtotime($note->created_at))) ?>
                                </div>
                            </div>
                            
                            <!-- Quick Actions (Hover) -->
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity flex flex-col gap-1 pr-1 pl-2 border-l border-gray-100 dark:border-gray-700 ml-2" onclick="event.preventDefault(); event.stopPropagation();">
                                <?php if (isset($note->is_read) && !$note->is_read): ?>
                                    <button type="button" onclick="window.NotificationManager.markAsRead(<?= $note->id ?>, this)" class="p-1.5 text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-md hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-colors" title="Mark as Read">
                                        <i class="fa-regular fa-envelope-open text-xs"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button" onclick="window.NotificationManager.markAsUnread(<?= $note->id ?>, this)" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-white rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" title="Mark as Unread">
                                        <i class="fa-regular fa-envelope text-xs"></i>
                                    </button>
                                <?php endif; ?>
                                <button type="button" onclick="window.NotificationManager.deleteNote(<?= $note->id ?>, this)" class="p-1.5 text-gray-400 hover:text-red-600 dark:hover:text-red-400 rounded-md hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors" title="Delete">
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div id="no-notifications-msg" class="flex flex-col items-center justify-center py-8 px-4 text-center">
                        <div class="w-12 h-12 mb-3 mt-2 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-400 dark:text-gray-500">
                            <i class="fa-regular fa-bell-slash text-xl"></i>
                        </div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">All caught up!</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Check back later for new notifications.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (count($headerNotifications) > 0): ?>
            <div class="border-t border-gray-100 dark:border-gray-700 flex">
                <?php if ($headerUnreadCount > 0): ?>
                <form action="<?= url('notifications/read-all') ?>" method="POST" class="m-0 flex-1 border-r border-gray-100 dark:border-gray-700">
                    <button type="submit" class="block w-full text-center py-3 text-sm font-medium text-primary-600 dark:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors focus:outline-none" title="Mark all as read">
                        <i class="fa-solid fa-check-double mr-1.5"></i> Read All
                    </button>
                </form>
                <?php endif; ?>
                <form action="<?= url('notifications/clear-all') ?>" method="POST" class="m-0 flex-1" onsubmit="return confirm('Are you sure you want to clear all your notifications?');">
                    <button type="submit" class="block w-full text-center py-3 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors focus:outline-none" title="Clear all notifications">
                        <i class="fa-solid fa-trash-can mr-1.5"></i> Clear All
                    </button>
                </form>
            </div>
            <div class="border-t border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800 flex justify-center py-2">
                 <span class="text-xs text-gray-400 dark:text-gray-500 font-medium">Notification History (<?= count($headerNotifications) ?> items)</span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Profile -->
        <div class="flex items-center ms-3">
            <div>
              <button type="button" class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                <span class="sr-only">Open user menu</span>
                <img class="w-8 h-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name'] ?? 'User') ?>&background=0D8ABC&color=fff" alt="user photo">
              </button>
            </div>
            <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded shadow dark:bg-gray-700 dark:divide-gray-600" id="dropdown-user">
              <div class="px-4 py-3" role="none">
                <p class="text-sm text-gray-900 dark:text-white" role="none">
                  <?= isset($_SESSION['user_name']) ? escape($_SESSION['user_name']) : 'User' ?>
                </p>
                <p class="text-sm font-medium text-gray-900 truncate dark:text-gray-300" role="none">
                  <?= isset($_SESSION['user_email']) ? escape($_SESSION['user_email']) : 'user@hrpro.gov.ph' ?>
                </p>
              </div>
              <ul class="py-1" role="none">
                <li>
                  <a href="<?= url('profile') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">Profile Settings</a>
                </li>
                <li>
                  <a href="<?= url('logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:text-red-400 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">Sign out</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
    </div>
  </div>
</nav>

<script>
window.NotificationManager = {
    csrf: "<?= $_SESSION['csrf_token'] ?? '' ?>",
    
    // Quick action: Mark as read without routing (AJAX)
    // For when they just want to dismiss the highlight
    markAsRead: async function(id, btn) {
        // Technically the backend only has 'read-all' via standard form, 
        // to keep it simple we'll just remove the highlight visually in this snippet 
        // or route to the read endpoint from an iframe/fetch. 
        // Note: we can add a specific POST endpoint for single mark as read in controller if desired.
        const row = btn.closest('a');
        row.classList.remove('bg-indigo-50/30', 'dark:bg-indigo-900/10');
        row.classList.add('opacity-70');
        // Visual indicator hide
        const dot = row.querySelector('.bg-primary-600');
        if (dot) dot.style.display = 'none';
        
        // Let's pretend we had a mark-read endpoint, for now we will just hide the button
        btn.innerHTML = '<i class="fa-regular fa-envelope text-xs"></i>';
        btn.setAttribute('onclick', `window.NotificationManager.markAsUnread(${id}, this)`);
        btn.title = "Mark as Unread";
        btn.classList.remove('text-indigo-600', 'dark:text-indigo-400', 'hover:bg-indigo-50', 'dark:hover:bg-indigo-900/30');
        btn.classList.add('text-gray-400', 'hover:text-gray-600', 'dark:hover:text-white', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
    },

    markAsUnread: async function(id, btn) {
        try {
            const fd = new FormData();
            fd.append('csrf_token', this.csrf);
            const res = await fetch(`<?= url('notifications/mark-unread/') ?>${id}`, { method: 'POST', body: fd });
            if (res.ok) {
                const row = btn.closest('a');
                row.classList.add('bg-indigo-50/30', 'dark:bg-indigo-900/10');
                row.classList.remove('opacity-70');
                // We're converting back to "Mark as Read" behavior
                btn.innerHTML = '<i class="fa-regular fa-envelope-open text-xs"></i>';
                btn.setAttribute('onclick', `window.NotificationManager.markAsRead(${id}, this)`);
                btn.title = "Mark as Read";
                btn.classList.add('text-indigo-600', 'dark:text-indigo-400', 'hover:text-indigo-600', 'dark:hover:text-indigo-400', 'hover:bg-indigo-50', 'dark:hover:bg-indigo-900/30');
                btn.classList.remove('text-gray-400', 'hover:text-gray-600', 'dark:hover:text-white', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
            }
        } catch (e) { console.error(e); }
    },

    deleteNote: async function(id, btn) {
        try {
            const fd = new FormData();
            fd.append('csrf_token', this.csrf);
            const res = await fetch(`<?= url('notifications/delete/') ?>${id}`, { method: 'POST', body: fd });
            if (res.ok) {
                const row = btn.closest('a');
                row.style.height = row.offsetHeight + 'px';
                row.style.overflow = 'hidden';
                row.style.transition = 'all 0.3s ease';
                
                requestAnimationFrame(() => {
                    row.style.height = '0px';
                    row.style.opacity = '0';
                    row.style.padding = '0';
                    row.style.margin = '0';
                    setTimeout(() => row.remove(), 300);
                });
            }
        } catch (e) { console.error(e); }
    }
};
</script>
