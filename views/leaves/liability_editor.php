<?php
$employeeName = trim(($employee->first_name ?? '') . ' ' . ($employee->surname ?? ''));
if ($employeeName === '') {
    $employeeName = $employee->employee_no ?? 'Unnamed Employee';
}
$reportRow = $report_row ?? null;
$currentPositionId = (int)($employee->position_id ?? 0);
$currentSalaryStep = (int)($employee->salary_step ?? 1);
if ($currentSalaryStep < 1 || $currentSalaryStep > 8) {
    $currentSalaryStep = 1;
}
?>

<div class="mx-auto max-w-5xl p-4">
    <div class="mb-6 border-b border-gray-200 pb-4">
        <h1 class="text-2xl font-semibold text-gray-900">Financial Liability Editor</h1>
        <p class="mt-1 text-sm text-gray-500">Edit the source fields used by the financial liability report for this employee.</p>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs uppercase text-gray-500">Employee</div>
            <div class="mt-1 font-semibold text-gray-900"><?= escape($employeeName) ?></div>
            <div class="text-sm text-gray-500"><?= escape($employee->employee_no ?? '') ?></div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs uppercase text-gray-500">VL</div>
            <div class="mt-1 font-mono text-lg font-semibold text-blue-600"><?= number_format((float)($reportRow['vl'] ?? 0), 3) ?></div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs uppercase text-gray-500">SL</div>
            <div class="mt-1 font-mono text-lg font-semibold text-red-600"><?= number_format((float)($reportRow['sl'] ?? 0), 3) ?></div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <div class="text-xs uppercase text-gray-500">Computed Amount</div>
            <div class="mt-1 font-mono text-lg font-semibold text-emerald-700"><?= number_format((float)($reportRow['amount'] ?? 0), 2) ?></div>
        </div>
    </div>

    <form action="<?= url('leave-credits/liability/' . (int)$employee->id) ?>" method="POST" class="space-y-6">
        <input type="hidden" name="year" value="<?= (int)$year ?>">
        <input type="hidden" name="iframe" value="<?= !empty($is_iframe) ? 'true' : 'false' ?>">

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Editable Report Sources</h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900">Report Year</label>
                        <input type="number" value="<?= (int)$year ?>" class="block w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900" readonly>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900">Position</label>
                        <select name="position_id" id="liability-position" class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500">
                            <option value="0">Unassigned</option>
                            <?php foreach ($positions as $position): ?>
                                <option value="<?= (int)$position->id ?>" data-salary-grade="<?= (int)$position->salary_grade ?>" <?= (int)$position->id === $currentPositionId ? 'selected' : '' ?>>
                                    <?= escape($position->position_title) ?> (SG <?= escape($position->salary_grade) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900">Salary Grade</label>
                        <input type="text" id="liability-salary-grade" value="<?= escape($reportRow['sg'] ?? '-') ?>" class="block w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900" readonly>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900">Salary Step</label>
                        <input type="number" name="salary_step" min="1" max="8" value="<?= $currentSalaryStep ?>" class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500" required>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900">Basic Salary for <?= (int)$year ?></label>
                        <input type="number" name="basic_salary" step="0.01" min="0" value="<?= escape($reportRow['basic_salary'] ?? '') ?>" class="block w-full rounded-lg border border-gray-300 bg-white p-2.5 text-sm font-mono text-gray-900 focus:border-primary-500 focus:ring-primary-500">
                        <p class="mt-1 text-xs text-gray-500">Saving this updates the year-based salary schedule entry for the selected SG and step.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Report Preview Basis</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Name</span>
                        <span class="font-medium text-gray-900"><?= escape($reportRow['name'] ?? $employeeName) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Position</span>
                        <span class="font-medium text-gray-900"><?= escape($reportRow['position'] ?? 'Unassigned') ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">VL</span>
                        <span class="font-mono text-blue-600"><?= number_format((float)($reportRow['vl'] ?? 0), 3) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">SL</span>
                        <span class="font-mono text-red-600"><?= number_format((float)($reportRow['sl'] ?? 0), 3) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Total Leave</span>
                        <span class="font-mono text-gray-900"><?= number_format((float)($reportRow['total_leave'] ?? 0), 3) ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Constant Factor</span>
                        <span class="font-mono text-gray-900"><?= number_format((float)($reportRow['constant_factor'] ?? 0.048193), 6) ?></span>
                    </div>
                    <div class="flex items-center justify-between border-t border-gray-200 pt-3">
                        <span class="font-semibold text-gray-700">Amount</span>
                        <span class="font-mono text-lg font-bold text-emerald-700"><?= number_format((float)($reportRow['amount'] ?? 0), 2) ?></span>
                    </div>
                </div>

                <div class="mt-6 rounded-lg bg-blue-50 p-4 text-xs text-blue-800">
                    Leave balances remain editable through the Leave Ledger Card. This editor is for the report source fields only.
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-800">Save Financial Liability Source</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const positionSelect = document.getElementById('liability-position');
    const salaryGradeField = document.getElementById('liability-salary-grade');

    function syncSalaryGrade() {
        if (!positionSelect || !salaryGradeField) {
            return;
        }
        const selected = positionSelect.options[positionSelect.selectedIndex];
        const salaryGrade = selected ? selected.getAttribute('data-salary-grade') : '';
        salaryGradeField.value = salaryGrade && salaryGrade !== '0' ? salaryGrade : '-';
    }

    if (positionSelect) {
        positionSelect.addEventListener('change', syncSalaryGrade);
        syncSalaryGrade();
    }
});
</script>
