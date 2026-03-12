<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Reports & Analytics</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Generate rosters, leave ledgers, and export data.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    
    <!-- Report Generator Card -->
    <?php ob_start(); ?>
    <form action="<?= url('reports/generate') ?>" method="GET" target="_blank" class="space-y-4 no-confirm">
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Report Type</label>
            <select name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                <option value="roster">Active Employee Roster</option>
                <option value="leave_balances">Leave Credits Ledger Summary</option>
                <option value="monthly_leave_summary">Monthly Leave Summary</option>
                <option value="leave_utilization">Leave Utilization Report</option>
                <option value="terminal_leave">Terminal Leave Computation</option>
                <option value="form6_summary">Printable CSC Form 6 Summary</option>
            </select>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Filter by Office</label>
                <select name="office_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    <option value="all">-- All Offices --</option>
                    <?php foreach (($offices ?? []) as $office): ?>
                        <option value="<?= (int)$office->id ?>"><?= escape($office->office_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                 <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Format</label>
                 <select name="format" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" disabled>
                    <option value="pdf">Web PDF Viewer</option>
                 </select>
                 <p class="text-[10px] text-gray-400 mt-1">*Opens in new tab for printing</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date From (Optional)</label>
                <input type="date" name="date_from" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Date To (Optional)</label>
                <input type="date" name="date_to" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
        </div>

        <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mt-4 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Generate Report
        </button>
    </form>
    <?php
    $formBody = ob_get_clean();
    View::component('card', [
        'title' => 'Generate Data Extraction',
        'subtitle' => 'Select parameters to pull specific data into a printable format.',
        'body' => $formBody
    ]);
    ?>

    <!-- Stats or Info Side Panel -->
    <div class="space-y-4">
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between">
            <div>
                <h5 class="mb-1 text-xl font-bold tracking-tight text-gray-900 dark:text-white">Browser Print Engine</h5>
                <p class="text-sm font-normal text-gray-700 dark:text-gray-400">Since DOMPDF composer package isn't globally available here, this module uses native HTML-to-Print conversion. Press <kbd class="px-2 py-1 bg-gray-100 rounded text-xs dark:bg-gray-700 border border-gray-300 border-b-2 dark:border-gray-600 text-gray-800 dark:text-gray-200 shadow-sm mx-1">Ctrl</kbd> + <kbd class="px-2 py-1 bg-gray-100 rounded text-xs dark:bg-gray-700 border border-gray-300 border-b-2 dark:border-gray-600 text-gray-800 dark:text-gray-200 shadow-sm mx-1">P</kbd> in the generated viewer to save perfectly formatted PDFs.</p>
            </div>
            <i class="fa-solid fa-file-pdf text-4xl text-primary-200 dark:text-gray-700 ml-4"></i>
        </div>
        
        <div class="p-4 bg-yellow-50 text-yellow-800 border-l-4 border-yellow-400 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-600 rounded">
            <strong><i class="fa-solid fa-lightbulb"></i> Pro-Tip:</strong>
            <p class="text-xs mt-1">When the print dialog opens, ensure "Background graphics" is enabled and "Headers and footers" are disabled for the best visual output on the official forms.</p>
        </div>
    </div>
</div>
