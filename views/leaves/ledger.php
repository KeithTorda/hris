<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Leave Credits Ledger</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Immutable transaction history for employee VL and SL accruals or deductions.</p>
    </div>
    
    <div class="flex items-center space-x-3">
        <!-- Monthly Accrue Simulation Button -->
        <form action="<?= url('leave-credits/accrue') ?>" method="POST" class="inline">
            <button type="submit" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 transition flex items-center">
                <i class="fa-solid fa-calendar-plus mr-2 text-primary-600 dark:text-primary-400"></i> Run Monthly Accrual (1.25)
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <?php View::component('stat-card', [
        'title' => 'Average VL Balance',
        'value' => $avg_vl ?? '0.000',
        'icon' => 'fa-plane',
        'colorClass' => 'text-blue-600 dark:text-blue-500'
    ]); ?>
    <?php View::component('stat-card', [
        'title' => 'Average SL Balance',
        'value' => $avg_sl ?? '0.000',
        'icon' => 'fa-heart-pulse',
        'colorClass' => 'text-red-600 dark:text-red-500'
    ]); ?>
</div>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
    <div class="items-center justify-between block sm:flex md:divide-x md:divide-gray-100 dark:divide-gray-700 mb-4">
        <div class="flex items-center mb-4 sm:mb-0">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Employee Balances (Overview)</h3>
        </div>
    </div>

    <!-- Wrapping component usage for Ledger table -->
    <?php 
    $tableRows = [];
    if (isset($ledgers) && count($ledgers) > 0) {
        foreach ($ledgers as $ledger) {
            $nameHtml = '<div class="flex items-center gap-2">
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">' . escape($ledger->employee_name) . '</span>
                            <a href="' . url('monthly-ledger/employee/' . (int)$ledger->employee_id) . '" class="text-[10px] px-2 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded-md transition-colors dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50" title="View Monthly Ledger Card">
                                <i class="fa-solid fa-table list-icon"></i> Card
                            </a>
                        </div>';
            
            $vlHtml = '<div class="font-mono text-sm font-bold text-blue-600 dark:text-blue-400">' . number_format($ledger->vl_balance, 3) . '</div>';
            $slHtml = '<div class="font-mono text-sm font-bold text-red-600 dark:text-red-400">' . number_format($ledger->sl_balance, 3) . '</div>';
            
            $accrualHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . escape($ledger->last_accrual) . '</div>';
            
            $actionHtml = '
                <form action="'.url('leave-credits/override').'" method="POST" class="flex flex-col gap-2 min-w-[280px]">
                    <input type="hidden" name="employee_id" value="'.(int)$ledger->employee_id.'">
                    
                    <div class="flex flex-wrap items-center gap-1">
                        <select name="leave_type" class="flex-1 min-w-[70px] text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" title="Leave Type" required>
                            <option value="vacation">VL</option>
                            <option value="sick">SL</option>
                            <option value="undertime">Undertime</option>
                            <option value="special_privilege">SPL</option>
                        </select>
                        
                        <select name="action_month" class="flex-1 min-w-[70px] text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" title="Target Month" required>
                            <option value="" disabled selected>Month</option>
                            <option value="1">Jan</option>
                            <option value="2">Feb</option>
                            <option value="3">Mar</option>
                            <option value="4">Apr</option>
                            <option value="5">May</option>
                            <option value="6">Jun</option>
                            <option value="7">Jul</option>
                            <option value="8">Aug</option>
                            <option value="9">Sep</option>
                            <option value="10">Oct</option>
                            <option value="11">Nov</option>
                            <option value="12">Dec</option>
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-1">
                        <select name="mode" class="flex-1 min-w-[70px] text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" title="Action">
                            <option value="deduct" selected>Deduct</option>
                            <option value="add">Add</option>
                        </select>

                        <select name="pay_status" class="flex-1 min-w-[80px] text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" title="Pay Status" required>
                            <option value="w_pay" selected>w/ Pay</option>
                            <option value="wo_pay">w/o Pay</option>
                        </select>

                        <input type="number" name="amount" step="0.001" min="0.001" class="w-20 text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white font-mono" placeholder="0.000" required title="Amount (Days)">
                    </div>

                    <div class="flex flex-wrap items-center gap-1">
                        <input type="text" name="action_dates" class="flex-[0.8] min-w-[60px] text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Dates (e.g. 2,3,4)">
                        <input type="text" name="reason" class="flex-1 text-[11px] p-1.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Reason/Notes..." required>
                        <button type="submit" class="px-3 py-1.5 text-[11px] font-bold text-white bg-primary-600 hover:bg-primary-700 rounded-lg shadow-sm transition-colors whitespace-nowrap">
                            <i class="fa-solid fa-check mr-1"></i> Apply
                        </button>
                    </div>
                </form>
            ';

            $tableRows[] = [$nameHtml, $vlHtml, $slHtml, $accrualHtml, $actionHtml];
        }
    }

    View::component('table', [
        'headers' => ['Employee Name', 'VL Balance', 'SL Balance', 'Last Accrual Date', 'Admin Override'],
        'rows' => $tableRows
    ]); 
    ?>
</div>
