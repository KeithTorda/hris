<?php if (!empty($is_client_dashboard)): ?>
    <?php
    $clientEmployeeName = trim((string)($client_leave_balances['employee_name'] ?? ''));
    if ($clientEmployeeName === '') {
        $clientEmployeeName = 'Employee';
    }
    ?>
    <div class="mb-6">
        <div class="rounded-2xl border border-primary-100 bg-gradient-to-r from-white via-primary-50 to-emerald-50 p-6 shadow-sm dark:border-gray-700 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="mb-2 inline-flex items-center rounded-full bg-primary-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-primary-700 dark:bg-primary-900/30 dark:text-primary-300">Employee Portal</div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Current Leave Balances</h1>
                    <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-400">Your leave requests are handled manually by HR. This dashboard shows your latest available balances based on the HR leave ledger.</p>
                </div>
                <div class="rounded-2xl border border-white/70 bg-white/80 px-5 py-4 text-right shadow-sm dark:border-gray-700 dark:bg-gray-800/80">
                    <div class="text-sm font-semibold text-gray-900 dark:text-white"><?= escape($clientEmployeeName) ?></div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400"><?= escape($client_leave_balances['position_title'] ?? 'Unassigned') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 mb-6">
        <?php View::component('stat-card', [
            'title' => 'Vacation Leave (VL)',
            'value' => number_format((float)($client_leave_balances['vl'] ?? 0), 3),
            'icon'  => 'fa-plane-departure',
            'color' => 'blue'
        ]); ?>
        <?php View::component('stat-card', [
            'title' => 'Sick Leave (SL)',
            'value' => number_format((float)($client_leave_balances['sl'] ?? 0), 3),
            'icon'  => 'fa-kit-medical',
            'color' => 'red'
        ]); ?>
        <?php View::component('stat-card', [
            'title' => 'Special Privilege (SPL)',
            'value' => number_format((float)($client_leave_balances['spl'] ?? 0), 3),
            'icon'  => 'fa-briefcase',
            'color' => 'indigo'
        ]); ?>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-[1.4fr,1fr]">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How to Use This Page</h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">These balances are read-only and come from the same HR leave ledger used for official reports. If you need to file leave, submit your documents directly to HR for encoding and processing.</p>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900/40">
                    <div class="text-sm font-semibold text-gray-900 dark:text-white">Source of Truth</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">HR updates your leave balances in the official ledger. What you see here mirrors that live balance.</div>
                </div>
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900/40">
                    <div class="text-sm font-semibold text-gray-900 dark:text-white">Need Corrections?</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Coordinate with HR if your VL, SL, or SPL looks incorrect so they can review your leave ledger card.</div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Employee Self-Service</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Keep your personal records updated while HR manages leave posting.</p>
            <div class="mt-4 space-y-3">
                <a href="<?= url('my-pds') ?>" class="flex items-start gap-3 rounded-xl border border-primary-200 bg-primary-50 px-4 py-4 transition hover:border-primary-300 hover:bg-primary-100/70 dark:border-primary-900/50 dark:bg-primary-900/20 dark:hover:bg-primary-900/30">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-primary-700 shadow-sm dark:bg-gray-800 dark:text-primary-300"><i class="fa-regular fa-id-card"></i></span>
                    <div>
                        <div class="font-semibold text-gray-900 dark:text-white">My PDS</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">Review and update your personal data sheet information.</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
<div class="mb-6">
    <div class="rounded-2xl border border-primary-100 bg-gradient-to-r from-white via-primary-50 to-emerald-50 p-6 shadow-sm dark:border-gray-700 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center rounded-full bg-primary-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-primary-700 dark:bg-primary-900/30 dark:text-primary-300">Admin Operations</div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">HR Operations Dashboard</h1>
                <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-400">Prioritize leave actions, keep employee records current, and jump straight into the financial liability reports that matter for HR and accounting.</p>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <a href="<?= url('leave-credits') ?>" class="rounded-xl border border-primary-200 bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm transition hover:-translate-y-0.5 hover:border-primary-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-300"><i class="fa-solid fa-coins"></i></span>
                        <span>Manage Leave Credits</span>
                    </div>
                </a>
                <a href="<?= url('reports') ?>" class="rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                        <span>Generate Leave Reports</span>
                    </div>
                </a>
                <a href="<?= url('employees') ?>" class="rounded-xl border border-emerald-200 bg-white px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300"><i class="fa-solid fa-users"></i></span>
                        <span>Manage Employees</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<?php $statsCols = hasRole(['admin', 'secretary']) ? 4 : 2; ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-<?= $statsCols ?> gap-4 mb-4">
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

    <?php if (hasRole(['admin', 'secretary'])): ?>
    <?php View::component('stat-card', [
        'title' => 'Active Employees',
        'value' => number_format($stats['active_employees']),
        'icon'  => 'fa-id-card',
        'color' => 'green'
    ]); ?>

    <?php View::component('stat-card', [
        'title' => 'System Users',
        'value' => number_format($stats['users']),
        'icon'  => 'fa-users',
        'color' => 'blue'
    ]); ?>
    <?php endif; ?>
</div>

<div class="mb-4 grid grid-cols-1 gap-4 xl:grid-cols-[1.4fr,1fr]">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Priority Actions</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Use the current leave-credit and reporting workflow without jumping across unrelated pages.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <a href="<?= url('leave-credits') ?>" class="rounded-xl border border-primary-200 bg-primary-50 px-4 py-4 transition hover:border-primary-300 hover:bg-primary-100/70 dark:border-primary-900/50 dark:bg-primary-900/20 dark:hover:bg-primary-900/30">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-primary-700 shadow-sm dark:bg-gray-800 dark:text-primary-300"><i class="fa-solid fa-coins"></i></span>
                    <div>
                        <div class="font-semibold text-gray-900 dark:text-white">Leave Credits</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">Search employees, edit the ledger card, run HR adjustments, and update liability source data.</div>
                    </div>
                </div>
            </a>
            <a href="<?= url('reports') ?>" class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-4 transition hover:border-blue-300 hover:bg-blue-100/70 dark:border-blue-900/50 dark:bg-blue-900/20 dark:hover:bg-blue-900/30">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm dark:bg-gray-800 dark:text-blue-300"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                    <div>
                        <div class="font-semibold text-gray-900 dark:text-white">Leave Reports</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">Generate financial liability and movement reports, then print or save them for HR and accounting.</div>
                    </div>
                </div>
            </a>
            <a href="<?= url('employees') ?>" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-4 transition hover:border-emerald-300 hover:bg-emerald-100/70 dark:border-emerald-900/50 dark:bg-emerald-900/20 dark:hover:bg-emerald-900/30">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-emerald-700 shadow-sm dark:bg-gray-800 dark:text-emerald-300"><i class="fa-solid fa-user-plus"></i></span>
                    <div>
                        <div class="font-semibold text-gray-900 dark:text-white">Employees</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">Review PDS entries, assign structure, and keep the employee master data ready for leave computation.</div>
                    </div>
                </div>
            </a>
            <a href="<?= url('leave-applications') ?>" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 transition hover:border-amber-300 hover:bg-amber-100/70 dark:border-amber-900/50 dark:bg-amber-900/20 dark:hover:bg-amber-900/30">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-amber-700 shadow-sm dark:bg-gray-800 dark:text-amber-300"><i class="fa-solid fa-calendar-check"></i></span>
                    <div>
                        <div class="font-semibold text-gray-900 dark:text-white">Leave Applications</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-400">Check pending approvals, review supporting details, and monitor request flow from the operations side.</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Report Access</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Go directly to the official outputs used by HR and accounting.</p>
            </div>
            <i class="fa-solid fa-file-shield text-2xl text-primary-200 dark:text-gray-700"></i>
        </div>
        <div class="space-y-3">
            <a href="<?= url('reports') ?>" class="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-4 transition hover:border-primary-200 hover:bg-white dark:border-gray-700 dark:bg-gray-900/40 dark:hover:border-primary-900/50">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-300"><i class="fa-solid fa-money-check-dollar"></i></span>
                <div>
                    <div class="font-semibold text-gray-900 dark:text-white">Financial Liability Report</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Generate the short liability view based on year-end leave balances and SG/Step salary schedules.</div>
                </div>
            </a>
            <a href="<?= url('reports') ?>" class="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-4 transition hover:border-primary-200 hover:bg-white dark:border-gray-700 dark:bg-gray-900/40 dark:hover:border-primary-900/50">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300"><i class="fa-solid fa-table-list"></i></span>
                <div>
                    <div class="font-semibold text-gray-900 dark:text-white">Leave Credits Movement</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Open the detailed year-over-year report with prior balance, used, earned, and ending balances.</div>
                </div>
            </a>
            <a href="<?= url('reports/salary-schedules') ?>" class="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-4 transition hover:border-primary-200 hover:bg-white dark:border-gray-700 dark:bg-gray-900/40 dark:hover:border-primary-900/50">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300"><i class="fa-solid fa-table-cells-large"></i></span>
                <div>
                    <div class="font-semibold text-gray-900 dark:text-white">Salary Schedule Manager</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maintain the yearly SG and Step salary values used by both financial reports.</div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-4">
    <div class="xl:col-span-2">
        <?php ob_start(); // Buffer the inner HTML for the card body ?>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Leave Activity</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Track the latest employee leave requests before moving into credits and reporting.</p>
                </div>
                <a href="<?= url('leave-applications') ?>" class="text-sm font-medium text-primary-600 hover:text-primary-800 dark:text-primary-500 dark:hover:text-primary-400">Open applications</a>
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
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Operational Focus</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Keep the daily admin routine aligned to leave work instead of legacy batch steps.</p>
            </div>
            
            <div class="space-y-3">
                <?php if (hasRole(['admin'])): ?>
                <button data-modal-target="generate-report-modal" data-modal-toggle="generate-report-modal" class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300 rounded-lg mr-3">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Generate Leave Reports</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Open the report generator for liability, movement, and printable leave outputs.</div>
                    </div>
                </button>
                
                <a href="<?= url('leave-credits') ?>" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300 rounded-lg mr-3">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Manage Leave Credits</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Open the employee search flow for leave ledgers, overrides, accruals, and liability source editing.</div>
                    </div>
                </a>
                
                <a href="<?= url('employees') ?>" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg flex items-center transition">
                    <div class="p-2 bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300 rounded-lg mr-3">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 dark:text-white">Manage Employees</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Review PDS records, assign structure, and maintain employee data used by leave and report modules.</div>
                    </div>
                </a>
                <?php endif; ?>
            </div>
        <?php $cardBody2 = ob_get_clean(); ?>

        <?php View::component('card', ['body' => $cardBody2]); ?>
    </div>
</div>

<!-- Example usage of Modal Component -->
<?php 
$modalBody = '
<form action="' . url('reports/generate') . '" method="GET" target="_blank" class="space-y-4 no-confirm">
    <input type="hidden" name="type" value="leave_financial_liability_simple">
    <input type="hidden" name="office_id" value="all">
    <input type="hidden" name="division_id" value="all">
    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
        Generate the current leave financial liability report and open it in a printable tab.
    </p>
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Report Year</label>
        <input type="number" name="report_year" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" value="' . date('Y') . '" required>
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
<?php endif; ?>
