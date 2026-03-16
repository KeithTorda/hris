<?php
$formatMoney = static function ($value) {
    return $value === null ? '-' : number_format((float)$value, 2);
};
$formatLeave = static function ($value) {
    return number_format((float)$value, 3);
};
?>

<div class="mb-6 border-b-2 border-black pb-3 text-center">
    <div class="text-xs uppercase">Republic of the Philippines</div>
    <div class="text-sm uppercase">Department of Health</div>
    <div class="text-lg font-bold uppercase">Far North Luzon General Hospital and Training Center</div>
    <div class="text-sm">Quirino, Luna, Apayao</div>
    <div class="mt-3 text-lg font-bold uppercase">Leave Credits Financial Liability as of December 31, <?= (int)$reportYear ?></div>
</div>

<?php if (!empty($reportRows)): ?>
    <table class="w-full border-collapse text-[10px]">
        <thead>
            <tr class="bg-yellow-100 text-center font-bold uppercase">
                <th class="border border-black px-1 py-2">No.</th>
                <th class="border border-black px-2 py-2">Name</th>
                <th class="border border-black px-2 py-2">Position</th>
                <th class="border border-black px-1 py-2">SG</th>
                <th class="border border-black px-1 py-2">Step</th>
                <th class="border border-black px-2 py-2">VL</th>
                <th class="border border-black px-2 py-2">SL</th>
                <th class="border border-black px-2 py-2">Total Leave</th>
                <th class="border border-black px-2 py-2">Basic Salary</th>
                <th class="border border-black px-2 py-2">Constant Factor</th>
                <th class="border border-black px-2 py-2">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reportRows as $row): ?>
                <tr>
                    <td class="border border-black px-1 py-1 text-center"><?= (int)$row['no'] ?></td>
                    <td class="border border-black px-2 py-1"><?= escape($row['name']) ?></td>
                    <td class="border border-black px-2 py-1"><?= escape($row['position']) ?></td>
                    <td class="border border-black px-1 py-1 text-center"><?= escape($row['sg'] ?? '-') ?></td>
                    <td class="border border-black px-1 py-1 text-center"><?= escape($row['step'] ?? 1) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= $formatLeave($row['vl'] ?? 0) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= $formatLeave($row['sl'] ?? 0) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= $formatLeave($row['total_leave'] ?? 0) ?></td>
                    <td class="border border-black px-2 py-1 text-right <?= !empty($row['salary_missing']) ? 'font-semibold text-red-600' : '' ?>"><?= $formatMoney($row['basic_salary']) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= number_format((float)$constantFactor, 6) ?></td>
                    <td class="border border-black px-2 py-1 text-right font-semibold"><?= number_format((float)($row['amount'] ?? 0), 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-gray-100 font-bold">
                <td colspan="5" class="border border-black px-2 py-2 text-right">Summary Totals</td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_vl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_sl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_leave'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right">-</td>
                <td class="border border-black px-2 py-2 text-right">-</td>
                <td class="border border-black px-2 py-2 text-right"><?= number_format((float)($reportSummary['total_financial_liability'] ?? 0), 2) ?></td>
            </tr>
        </tfoot>
    </table>
<?php else: ?>
    <div class="mt-6 border-2 border-dashed border-gray-300 bg-gray-50 py-10 text-center text-gray-500">
        No records found matching the selected filters.
    </div>
<?php endif; ?>
