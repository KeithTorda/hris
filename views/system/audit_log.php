<div class="mb-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Audit Log</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Immutable chronological timeline of all system activities.</p>
    </div>
    
    <div class="flex flex-col gap-2 w-full md:w-auto">
        <!-- Quick Filters -->
        <div class="flex flex-wrap items-center justify-start md:justify-end gap-2 text-sm">
            <span class="text-gray-500 dark:text-gray-400 font-medium mr-1">Quick Picks:</span>
            <button type="button" onclick="setQuickDate('today')" class="px-3 py-1 bg-white border border-gray-200 text-gray-700 rounded-full hover:bg-gray-50 hover:text-primary-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white transition">Today</button>
            <button type="button" onclick="setQuickDate('week')" class="px-3 py-1 bg-white border border-gray-200 text-gray-700 rounded-full hover:bg-gray-50 hover:text-primary-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white transition">This Week</button>
            <button type="button" onclick="setQuickDate('month')" class="px-3 py-1 bg-white border border-gray-200 text-gray-700 rounded-full hover:bg-gray-50 hover:text-primary-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white transition">This Month</button>
        </div>
        
        <!-- Custom Date Range Form -->
        <form method="GET" action="<?= url('audit-log') ?>" id="audit-filter-form" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <input type="date" id="start_date" name="start_date" value="<?= escape($start_date ?? date('Y-m-d')) ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" title="Start Date">
            </div>
            <span class="text-gray-500 dark:text-gray-400">to</span>
            <div class="relative">
                <input type="date" id="end_date" name="end_date" value="<?= escape($end_date ?? date('Y-m-d')) ?>" required class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" title="End Date">
            </div>
            <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Search
            </button>
            <?php if(!empty($start_date)): ?>
                <a href="<?= url('audit-log') ?>" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
    
    <ol class="relative border-s border-gray-200 dark:border-gray-700 ml-3">
        <?php if (isset($logs) && is_array($logs) && count($logs) > 0): ?>
            <?php foreach ($logs as $log): ?>
                <li class="mb-10 ms-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-primary-100 rounded-full -start-3 ring-8 ring-white dark:ring-gray-800 dark:bg-primary-900">
                        <i class="fa-solid fa-clock-rotate-left text-xs text-primary-800 dark:text-primary-300"></i>
                    </span>
                    <h3 class="flex items-center mb-1 text-lg font-semibold text-gray-900 dark:text-white">
                        <?= escape($log->action) ?>
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300 ms-3"><?= escape($log->module ?? $log->table_name ?? 'System') ?></span>
                    </h3>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">Performed by: <span class="font-medium text-gray-600 dark:text-gray-300"><?= escape($log->user ?? $log->email ?? 'System') ?></span> on <span class="font-mono"><?= date('F j, Y - h:i A', strtotime($log->created_at)) ?></span></time>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="ms-6">
                <span class="absolute flex items-center justify-center w-6 h-6 bg-gray-100 rounded-full -start-3 ring-8 ring-white dark:ring-gray-800 dark:bg-gray-700">
                    <i class="fa-solid fa-ban text-xs text-gray-500 tracking-wide"></i>
                </span>
                <?php if(empty($start_date)): ?>
                    <h3 class="flex items-center mb-1 text-lg font-semibold text-gray-500 dark:text-gray-400">Please select a date range to view audit logs</h3>
                    <p class="text-sm text-gray-400 dark:text-gray-500">Pick a Start and End date above and click Search.</p>
                <?php else: ?>
                    <h3 class="flex items-center mb-1 text-lg font-semibold text-gray-500 dark:text-gray-400">No logs found</h3>
                    <p class="text-sm text-gray-400 dark:text-gray-500">There were no system activities recorded in the selected date range.</p>
                <?php endif; ?>
            </li>
        <?php endif; ?>
    </ol>
    
</div>

<script>
function setQuickDate(range) {
    const today = new Date();
    let startStr = '';
    
    // PHP/MySQL expects YYYY-MM-DD
    function formatDate(date) {
        return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
    }
    
    let endStr = formatDate(today);
    
    if (range === 'today') {
        startStr = endStr;
    } else if (range === 'week') {
        // Find Monday of the current week
        const day = today.getDay();
        const diff = today.getDate() - day + (day == 0 ? -6 : 1); // Adjust for Sunday (0)
        const monday = new Date(today.setDate(diff));
        startStr = formatDate(monday);
        // Reset today for endStr because it got mutated
        endStr = formatDate(new Date());
    } else if (range === 'month') {
        startStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-01';
    }

    document.getElementById('start_date').value = startStr;
    document.getElementById('end_date').value = endStr;
    document.getElementById('audit-filter-form').submit();
}
</script>
