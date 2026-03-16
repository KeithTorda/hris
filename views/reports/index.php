<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Leave Reports</h1>
    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Generate the official leave outputs used by HR and accounting, then maintain the salary schedules that support liability computation.</p>
</div>

<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <a href="<?= url('reports/generate?type=leave_financial_liability_simple&office_id=all&division_id=all&report_year=' . (int)($default_report_year ?? date('Y'))) ?>" target="_blank" class="rounded-2xl border border-primary-200 bg-gradient-to-br from-white to-primary-50 p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:from-gray-800 dark:to-gray-800">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-300"><i class="fa-solid fa-money-check-dollar"></i></div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Financial Liability</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Open the short liability report with year-end VL, SL, salary basis, and monetary amount per employee.</p>
    </a>
    <a href="<?= url('reports/generate?type=leave_financial_liability_detailed&office_id=all&division_id=all&report_year=' . (int)($default_report_year ?? date('Y'))) ?>" target="_blank" class="rounded-2xl border border-blue-200 bg-gradient-to-br from-white to-blue-50 p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:from-gray-800 dark:to-gray-800">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300"><i class="fa-solid fa-table-list"></i></div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leave Movement</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Open the detailed report with prior balance, used, earned, and ending balance columns for the selected year.</p>
    </a>
    <a href="<?= url('reports/salary-schedules') ?>" class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-white to-emerald-50 p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:from-gray-800 dark:to-gray-800">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300"><i class="fa-solid fa-table-cells-large"></i></div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Salary Schedule Manager</h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Maintain the yearly SG and Step salary matrix used by both leave credit financial reports.</p>
    </a>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[2fr,1fr]">
    <?php ob_start(); ?>
    <form action="<?= url('reports/generate') ?>" method="GET" target="_blank" class="space-y-4 no-confirm">
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Report Type</label>
            <select name="type" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required>
                <option value="roster">Active Employee Roster</option>
                <option value="leave_balances">Leave Credits Ledger Summary</option>
                <option value="leave_financial_liability_simple">Leave Credits Financial Liability</option>
                <option value="leave_financial_liability_detailed">Leave Credits Movement Report</option>
                <option value="monthly_leave_summary">Monthly Leave Summary</option>
                <option value="leave_utilization">Leave Utilization Report</option>
                <option value="terminal_leave">Terminal Leave Computation</option>
                <option value="form6_summary">Printable CSC Form 6 Summary</option>
            </select>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Report Year</label>
                <input type="number" name="report_year" value="<?= (int)($default_report_year ?? date('Y')) ?>" min="2000" max="2100" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Employee Search</label>
                <input type="text" name="employee_search" placeholder="Optional name or employee no." class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Filter by Office</label>
                <select name="office_id" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="all">-- All Offices --</option>
                    <?php foreach (($offices ?? []) as $office): ?>
                        <option value="<?= (int)$office->id ?>"><?= escape($office->office_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Filter by Division</label>
                <select name="division_id" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="all">-- All Divisions --</option>
                    <?php foreach (($divisions ?? []) as $division): ?>
                        <option value="<?= (int)$division->id ?>"><?= escape($division->office_name . ' / ' . $division->division_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Date From (Optional)</label>
                <input type="date" name="date_from" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-600 focus:ring-primary-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Date To (Optional)</label>
                <input type="date" name="date_to" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-600 focus:ring-primary-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
        </div>

        <button type="submit" class="mt-4 w-full rounded-lg bg-primary-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Generate Report
        </button>
    </form>
    <?php
    $formBody = ob_get_clean();
    View::component('card', [
        'title' => 'Generate Other Reports',
        'subtitle' => 'Use the existing system data, PDS names, assigned positions, and leave balances to produce printable outputs.',
        'body' => $formBody
    ]);
    ?>

    <div class="space-y-4">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h5 class="mb-2 text-xl font-bold tracking-tight text-gray-900 dark:text-white">Salary Schedule Maintenance</h5>
            <p class="mb-4 text-sm text-gray-700 dark:text-gray-400">Manage the editable yearly SG/Step salary matrix used by both leave credit reports. The 2026 schedule is pre-seeded and can be adjusted later for future years.</p>
            <a href="<?= url('reports/salary-schedules') ?>" class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                <i class="fa-solid fa-table-cells-large mr-2"></i>Open Salary Schedule Manager
            </a>
        </div>

        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div>
                <h5 class="mb-1 text-xl font-bold tracking-tight text-gray-900 dark:text-white">Browser Print Engine</h5>
                <p class="text-sm text-gray-700 dark:text-gray-400">The financial liability report uses the same system print view, so HR can print directly or save as PDF from the browser.</p>
            </div>
            <i class="fa-solid fa-file-pdf ml-4 text-4xl text-primary-200 dark:text-gray-700"></i>
        </div>

        <div class="rounded border-l-4 border-yellow-400 bg-yellow-50 p-4 text-yellow-800 dark:border-yellow-600 dark:bg-gray-800 dark:text-yellow-300">
            <strong><i class="fa-solid fa-lightbulb"></i> Pro-Tip:</strong>
            <p class="mt-1 text-xs">For the cleanest printed output, turn on background graphics and turn off browser headers/footers before saving to PDF.</p>
        </div>
    </div>
</div>
