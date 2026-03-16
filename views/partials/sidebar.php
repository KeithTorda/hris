<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 h-screen pt-20 bg-primary-900 border-r border-primary-800 dark:bg-gray-900 dark:border-gray-800 transition-all duration-300 shadow-lg w-64 -translate-x-full sm:translate-x-0" aria-label="Sidebar">
   <div class="h-full px-3 pb-4 overflow-y-auto bg-primary-900 dark:bg-gray-900">
      <ul class="space-y-2 font-medium">
         <li>
            <a href="<?= url('dashboard') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'dashboard' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Dashboard">
               <i class="fa-solid fa-chart-pie flex-shrink-0 w-5 h-5 text-primary-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'dashboard' ? 'text-white dark:text-primary-400' : '' ?>"></i>
               <span class="ms-3 transition-opacity duration-300 sidebar-text">Dashboard</span>
            </a>
         </li>

         <?php if(hasRole(['client'])): ?>
         <li class="pt-4 mt-4 space-y-2 border-t border-primary-800 dark:border-gray-800">
            <span class="px-3 text-xs font-bold text-primary-300 uppercase tracking-wider dark:text-gray-500 sidebar-text block transition-opacity duration-300">Self-Service</span>
         </li>
         <li>
            <a href="<?= url('my-pds') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'my-pds' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="My PDS">
               <i class="fa-regular fa-id-card flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'my-pds' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">My PDS</span>
            </a>
         </li>
         <?php endif; ?>

         <?php if(hasRole(['admin', 'secretary'])): ?>
         <li class="pt-4 mt-4 space-y-2 border-t border-primary-800 dark:border-gray-800">
            <span class="px-3 text-xs font-bold text-primary-300 uppercase tracking-wider dark:text-gray-500 sidebar-text block transition-opacity duration-300">People</span>
         </li>
         <li>
            <a href="<?= url('employees') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'employees' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Employees">
               <i class="fa-solid fa-users flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'employees' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Employees</span>
            </a>
         </li>
         <li>
            <a href="<?= url('employees/separated') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'separated-employees' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Deactivated Accounts">
               <i class="fa-solid fa-user-slash flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'separated-employees' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Deactivated Accounts</span>
            </a>
         </li>
         <?php endif; ?>

         <?php if(hasRole('admin')): ?>
         <li class="pt-4 mt-4 space-y-2 border-t border-primary-800 dark:border-gray-800">
            <span class="px-3 text-xs font-bold text-primary-300 uppercase tracking-wider dark:text-gray-500 sidebar-text block transition-opacity duration-300">Operations</span>
         </li>
         <?php endif; ?>

         <?php if(hasRole(['admin', 'secretary'])): ?>
         <li>
            <a href="<?= url('leave-applications') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'leave-applications' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Leave Applications">
               <i class="fa-solid fa-calendar-check flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'leave-applications' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Leave Applications</span>
            </a>
         </li>
         <?php endif; ?>

         <?php if(hasRole('admin')): ?>
         <li>
            <a href="<?= url('leave-credits') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'leave-credits' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Leave Credits">
               <i class="fa-solid fa-coins flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'leave-credits' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Leave Credits</span>
            </a>
         </li>
         <li class="pt-4 mt-4 space-y-2 border-t border-primary-800 dark:border-gray-800">
            <span class="px-3 text-xs font-bold text-gray-300 uppercase tracking-wider dark:text-gray-500 sidebar-text block transition-opacity duration-300">Reports</span>
         </li>
         <li>
            <a href="<?= url('reports') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'reports' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Leave Reports">
               <i class="fa-solid fa-file-invoice flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'reports' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Leave Reports</span>
            </a>
         </li>
         <li>
            <a href="<?= url('reports/salary-schedules') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'salary-schedules' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Salary Schedule">
               <i class="fa-solid fa-table-cells-large flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'salary-schedules' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Salary Schedule</span>
            </a>
         </li>
         <li class="pt-4 mt-4 space-y-2 border-t border-primary-800 dark:border-gray-800">
            <span class="px-3 text-xs font-bold text-gray-300 uppercase tracking-wider dark:text-gray-500 sidebar-text block transition-opacity duration-300">Settings</span>
         </li>
         <li>
            <a href="<?= url('offices') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'offices' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Offices & Divisions">
               <i class="fa-solid fa-building flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'offices' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Offices & Divisions</span>
            </a>
         </li>
         <li>
            <a href="<?= url('positions') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'positions' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Positions">
               <i class="fa-solid fa-briefcase flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'positions' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Positions</span>
            </a>
         </li>

         <?php if(hasRole('admin')): ?>
         <li>
            <a href="<?= url('users') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'users' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="User Management">
               <i class="fa-solid fa-user-lock flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'users' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">User Management</span>
            </a>
         </li>
         <li>
            <a href="<?= url('audit-log') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'audit-log' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Audit Log">
               <i class="fa-solid fa-shield-halved flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'audit-log' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Audit Log</span>
            </a>
         </li>
         <li>
            <a href="<?= url('settings') ?>" class="flex items-center p-2 text-white rounded-lg dark:text-gray-300 hover:bg-primary-800 dark:hover:bg-gray-800 group <?= isset($active_menu) && $active_menu == 'settings' ? 'bg-primary-800 dark:bg-gray-800 border-l-4 border-white' : '' ?>" title="Settings">
               <i class="fa-solid fa-gear flex-shrink-0 w-5 h-5 text-gray-200 transition duration-75 dark:text-gray-400 group-hover:text-white dark:group-hover:text-white <?= isset($active_menu) && $active_menu == 'settings' ? 'text-white' : '' ?>"></i>
               <span class="flex-1 ms-3 whitespace-nowrap transition-opacity duration-300 sidebar-text">Settings</span>
            </a>
         </li>
         <?php endif; ?>
         
         <?php endif; ?>
      </ul>
   </div>
</aside>
