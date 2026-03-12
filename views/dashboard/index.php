<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Dashboard Overview</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Welcome back to HR Pro. Here is what's happening today.</p>
</div>

<!-- Stats Grid -->
<?php $statsCols = hasRole(['admin', 'secretary']) ? 4 : 2; ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-<?= $statsCols ?> gap-4 mb-4">
    <?php if (hasRole(['admin', 'secretary'])): ?>
    <?php View::component('stat-card', [
        'title' => 'System Users',
        'value' => number_format($stats['users']),
        'icon'  => 'fa-users',
        'color' => 'blue'
    ]); ?>
    
    <?php View::component('stat-card', [
        'title' => 'Active Employees',
        'value' => number_format($stats['active_employees']),
        'icon'  => 'fa-id-card',
        'color' => 'green'
    ]); ?>
    <?php endif; ?>
    
    <?php View::component('stat-card', [
        'title' => 'Pending Leaves',
        'value' => number_format($stats['pending_leaves']),
        'icon'  => 'fa-clock',
        'color' => 'yellow'
    ]); ?>
    
    <?php View::component('stat-card', [
        'title' => 'Leaves Processed',
        'value' => number_format($stats['leave_credits_processed']),
        'icon'  => 'fa-check-circle',
        'color' => 'purple'
    ]); ?>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-4">
    
    <!-- Left Column: Recent Leaves Table -->
    <div class="xl:col-span-2">
        <?php ob_start(); // Buffer the inner HTML for the card body ?>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Leave Applications</h3>
                <a href="<?= url('leave-applications') ?>" class="text-sm font-medium text-primary-600 hover:text-primary-800 dark:text-primary-500 dark:hover:text-primary-400">View all</a>
            </div>
            
            <?php
            // Prepare rows for the table component
            $tableRows = [];
            if (!empty($recent_leaves)) {
                foreach ($recent_leaves as $leave) {
                    $statusHtml = '<span class="px-2.5 py-0.5 rounded-full text-xs font-medium ' . $leave[4] . '">' . escape($leave[3]) . '</span>';
                    $tableRows[] = [
                        escape($leave[0]),
                        escape($leave[1]),
                        escape($leave[2]),
                        $statusHtml
                    ];
                }
            }
            
            View::component('table', [
                'headers' => ['Employee Name', 'Leave Type', 'Date Requested', 'Status'],
                'rows' => $tableRows
            ]);
            ?>
        <?php $cardBody1 = ob_get_clean(); ?>
        
        <?php View::component('card', ['body' => $cardBody1]); ?>
    </div>

    <!-- Right Column: Quick Actions / Infos -->
    <div>
        <?php ob_start(); ?>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
            
            <div class="space-y-3">
                <?php if (hasRole(['admin'])): ?>
                <button data-modal-target="generate-report-modal" data-modal-toggle="generate-report-modal" class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300 rounded-lg mr-3">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Generate Monthly Report</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Export CSC compliant metrics</div>
                    </div>
                </button>
                
                <a href="<?= url('employees/create') ?>" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300 rounded-lg mr-3">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Register Employee PDS</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Add new staff record</div>
                    </div>
                </a>
                <?php endif; ?>
                
                <?php if (hasRole(['admin'])): ?>
                <a href="<?= url('leave-credits') ?>" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300 rounded-lg mr-3">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Batch Compute Credits</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Process end-of-month VL/SL</div>
                    </div>
                </a>
                <?php endif; ?>
                
                <a href="<?= url('leave-applications/create') ?>" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-yellow-100 text-yellow-600 dark:bg-yellow-900 dark:text-yellow-300 rounded-lg mr-3">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">File Leave Application</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Submit a new leave request</div>
                    </div>
                </a>
            </div>
        <?php $cardBody2 = ob_get_clean(); ?>

        <?php View::component('card', ['body' => $cardBody2]); ?>
    </div>
</div>

<!-- Example usage of Modal Component -->
<?php 
$modalBody = '
<form action="' . url('reports/generate') . '" method="GET" target="_blank" class="space-y-4 no-confirm">
    <input type="hidden" name="type" value="monthly_leave_summary">
    <input type="hidden" name="office_id" value="all">
    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
        Generate the Monthly Leave Summary report and open it in a printable tab.
    </p>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date From</label>
            <input type="date" name="date_from" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" value="' . date('Y-m-01') . '" required>
        </div>
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date To</label>
            <input type="date" name="date_to" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" value="' . date('Y-m-t') . '" required>
        </div>
    </div>
    <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
        <i class="fa-solid fa-file-pdf mr-2"></i>Generate Report
    </button>
</form>
';

View::component('modal', [
    'id' => 'generate-report-modal',
    'title' => 'Generate Leave Report',
    'body' => $modalBody
]); 
?>
