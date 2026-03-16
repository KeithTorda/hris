<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Salary Schedule Maintenance</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Editable yearly salary schedule used by the Leave Credits Financial Liability report.</p>
    </div>
    <form action="<?= url('reports/salary-schedules') ?>" method="GET" class="flex items-end gap-2">
        <div>
            <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">Year</label>
            <input type="number" name="year" value="<?= (int)($schedule_year ?? date('Y')) ?>" min="2000" max="2100" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
        </div>
        <button type="submit" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Load Year</button>
    </form>
</div>

<form action="<?= url('reports/salary-schedules/save') ?>" method="POST" class="space-y-4">
    <input type="hidden" name="year" value="<?= (int)($schedule_year ?? date('Y')) ?>">
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left">SG</th>
                    <?php for ($step = 1; $step <= 8; $step++): ?>
                        <th class="border border-gray-300 px-3 py-2 text-center">Step <?= $step ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($sg = 1; $sg <= 33; $sg++): ?>
                    <tr class="odd:bg-white even:bg-gray-50 dark:odd:bg-gray-800 dark:even:bg-gray-900/30">
                        <td class="border border-gray-300 px-3 py-2 font-semibold text-gray-900 dark:text-white"><?= $sg ?></td>
                        <?php for ($step = 1; $step <= 8; $step++): ?>
                            <td class="border border-gray-300 px-2 py-1">
                                <input
                                    type="number"
                                    step="0.01"
                                    name="salary[<?= $sg ?>][<?= $step ?>]"
                                    value="<?= escape($salary_grid[$sg][$step] ?? '') ?>"
                                    class="w-28 rounded-md border border-gray-300 bg-white px-2 py-1 text-right font-mono text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500 dark:text-gray-400">This schedule is connected to the existing employee, position, and leave balance data used by the report.</p>
        <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-800">Save Salary Schedule</button>
    </div>
</form>

