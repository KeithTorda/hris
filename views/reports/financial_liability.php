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
    <div class="mt-3 text-lg font-bold uppercase">Leave Credits as of December 31, <?= (int)$reportYear ?></div>
</div>

<?php if (!empty($reportRows)): ?>
    <table class="w-full border-collapse text-[10px]">
        <thead>
            <tr class="bg-yellow-100 text-center font-bold uppercase">
                <th class="border border-black px-1 py-2" rowspan="2">No.</th>
                <th class="border border-black px-2 py-2" rowspan="2">Name</th>
                <th class="border border-black px-1 py-2" rowspan="2">SG</th>
                <th class="border border-black px-2 py-2" rowspan="2">Position</th>
                <th class="border border-black px-2 py-2" rowspan="2">ID Number</th>
                <th class="border border-black px-2 py-2" rowspan="2">Basic Salary</th>
                <th class="border border-black px-1 py-2" colspan="2">Balance as of December <?= (int)$reportYear - 1 ?></th>
                <th class="border border-black px-1 py-2" colspan="2">Used</th>
                <th class="border border-black px-1 py-2" colspan="2">January to December <?= (int)$reportYear ?> Earned</th>
                <th class="border border-black px-1 py-2" colspan="2">Balance as of December 31, <?= (int)$reportYear ?></th>
                <th class="border border-black px-2 py-2" rowspan="2">Total Leave Credits</th>
                <th class="border border-black px-2 py-2" rowspan="2">Constant Factor</th>
                <th class="border border-black px-2 py-2" rowspan="2">Amount</th>
            </tr>
            <tr class="bg-yellow-100 text-center font-bold uppercase">
                <th class="border border-black px-1 py-1">VL</th>
                <th class="border border-black px-1 py-1">SL</th>
                <th class="border border-black px-1 py-1">VL</th>
                <th class="border border-black px-1 py-1">SL</th>
                <th class="border border-black px-1 py-1">VL</th>
                <th class="border border-black px-1 py-1">SL</th>
                <th class="border border-black px-1 py-1">VL</th>
                <th class="border border-black px-1 py-1">SL</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reportRows as $row): ?>
                <tr>
                    <td class="border border-black px-1 py-1 text-center"><?= (int)$row['no'] ?></td>
                    <td class="border border-black px-2 py-1"><?= escape($row['name']) ?></td>
                    <td class="border border-black px-1 py-1 text-center"><?= escape($row['sg'] ?? '-') ?></td>
                    <td class="border border-black px-2 py-1"><?= escape($row['position']) ?></td>
                    <td class="border border-black px-2 py-1 text-center"><?= escape($row['id_number'] ?? '') ?></td>
                    <td class="border border-black px-2 py-1 text-right <?= !empty($row['salary_missing']) ? 'text-red-600 font-semibold' : '' ?>"><?= $formatMoney($row['basic_salary']) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['balance_as_of_prior_vl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['balance_as_of_prior_sl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['used_vl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['used_sl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['earned_vl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['earned_sl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['balance_as_of_current_vl'] ?? 0) ?></td>
                    <td class="border border-black px-1 py-1 text-right"><?= $formatLeave($row['balance_as_of_current_sl'] ?? 0) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= $formatLeave($row['total_leave'] ?? 0) ?></td>
                    <td class="border border-black px-2 py-1 text-right"><?= number_format((float)$constantFactor, 6) ?></td>
                    <td class="border border-black px-2 py-1 text-right font-semibold"><?= number_format((float)$row['amount'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="bg-gray-100 font-bold">
                <td colspan="5" class="border border-black px-2 py-2 text-left">Sub-total</td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatMoney($reportSummary['total_basic_salary'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_prior_vl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_prior_sl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_used_vl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_used_sl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_earned_vl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_earned_sl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_current_vl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_current_sl'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= $formatLeave($reportSummary['total_leave'] ?? 0) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= number_format((float)$constantFactor, 6) ?></td>
                <td class="border border-black px-2 py-2 text-right"><?= number_format((float)($reportSummary['total_financial_liability'] ?? 0), 2) ?></td>
            </tr>
        </tfoot>
    </table>
<?php else: ?>
    <div class="mt-6 border-2 border-dashed border-gray-300 bg-gray-50 py-10 text-center text-gray-500">
        No records found matching the selected filters.
    </div>
<?php endif; ?>
