<style>
    .ledger-sheet {
        font-family: Arial, sans-serif;
        max-width: 900px;
    }

    .ledger-sheet input {
        width: 100%;
        border: 0;
        background: transparent;
        padding: 2px 4px;
        font-size: 12px;
    }

    .ledger-sheet textarea {
        width: 100%;
        min-height: 32px;
        border: 0;
        background: transparent;
        padding: 4px;
        font-size: 12px;
        line-height: 1.2;
        resize: none;
        overflow: hidden;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .ledger-sheet input:focus,
    .ledger-sheet textarea:focus {
        outline: none;
        box-shadow: inset 0 0 0 1px #9ca3af;
        background: rgba(255, 255, 255, 0.7);
    }

    .ledger-sheet .balance-cell {
        background: #f5f5f5;
        font-weight: 700;
        text-align: center;
    }

    .ledger-sheet .vertical-text {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        margin: 0 auto;
        line-height: 1.15;
        text-align: center;
    }

    @media print {
        .ledger-sheet input {
            box-shadow: none;
        }
    }
</style>

<?php
$row0 = $ledgerGrid[0] ?? null;
$hiddenVlBalance = $row0 ? number_format((float) $row0->vl_balance, 3, '.', '') : '0.000';
$hiddenSlBalance = $row0 ? number_format((float) $row0->sl_balance, 3, '.', '') : '0.000';
$serviceDate = !empty($employee->first_day_of_service) ? date('j-M-y', strtotime($employee->first_day_of_service)) : '';
$divisionName = $employee->division ?? '';
?>

<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Monthly Leave Ledger Card</h1>
    </div>
    <div class="flex items-center space-x-3">
        <form action="<?= url('monthly-ledger/close-year/' . $employee->id) ?>" method="POST" class="inline">
            <input type="hidden" name="year" value="<?= $year ?>">
            <input type="hidden" name="iframe" value="<?= !empty($is_iframe) ? 'true' : 'false' ?>">
            <button type="submit" onclick="return confirm('Are you sure you want to close <?= $year ?>?');" class="text-green-900 bg-green-100 hover:bg-green-200 px-4 py-2 border border-green-200 rounded-lg text-sm">
                <i class="fa-solid fa-calendar-check mr-1"></i> Close <?= $year ?>
            </button>
        </form>
        <a href="<?= url('monthly-ledger/employee/' . $employee->id . '?year=' . ($year - 1)) ?>" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg text-sm">
            <i class="fa-solid fa-chevron-left mr-1"></i> Prev
        </a>
        <span class="font-bold text-lg dark:text-white"><?= $year ?></span>
        <a href="<?= url('monthly-ledger/employee/' . $employee->id . '?year=' . ($year + 1)) ?>" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 px-4 py-2 rounded-lg text-sm">
            Next <i class="fa-solid fa-chevron-right ml-1"></i>
        </a>
    </div>
</div>

<form action="<?= url('monthly-ledger/save/' . $employee->id) ?>" method="POST" class="ledger-sheet bg-white border text-black mx-auto overflow-x-auto print:border-none print:shadow-none">
    <input type="hidden" name="year" value="<?= $year ?>">
    <input type="hidden" name="iframe" value="<?= !empty($is_iframe) ? 'true' : 'false' ?>">
    <input type="hidden" name="months[0][vl_balance]" value="<?= $hiddenVlBalance ?>">
    <input type="hidden" name="months[0][sl_balance]" value="<?= $hiddenSlBalance ?>">

    <div class="text-center w-full pt-4 pb-3">
        <div class="text-xs">Republic of the Philippines</div>
        <div class="text-2xl font-bold uppercase tracking-tight">FAR NORTH LUZON GENERAL HOSPITAL TRAINING CENTER</div>
        <div class="text-base mt-1">Quirino, Luna, Apayao</div>
        <div class="text-xl font-bold underline mt-6">EMPLOYEES' LEAVE RECORD</div>
    </div>

    <table class="w-full text-sm border-collapse border border-black">
        <tbody>
            <tr>
                <td class="border border-black h-10"></td>
                <td class="border border-black h-10"></td>
                <td class="border border-black h-10"></td>
                <td class="border border-black h-10 text-right px-3 align-bottom font-bold"><?= escape($serviceDate) ?></td>
            </tr>
            <tr>
                <td class="border border-black px-2 py-1 align-bottom">
                    <div class="border-b border-black min-h-[22px]"><?= escape($employee->surname) ?></div>
                    <div class="text-[11px] mt-1">Last Name</div>
                </td>
                <td class="border border-black px-2 py-1 align-bottom">
                    <div class="border-b border-black min-h-[22px]"><?= escape($employee->first_name) ?></div>
                    <div class="text-[11px] mt-1">First Name</div>
                </td>
                <td class="border border-black px-2 py-1 align-bottom w-20">
                    <div class="border-b border-black min-h-[22px] text-center"><?= escape(substr($employee->middle_name ?? '', 0, 1)) ?><?= !empty($employee->middle_name) ? '.' : '' ?></div>
                    <div class="text-[11px] mt-1 text-center">M.I.</div>
                </td>
                <td class="border border-black px-2 py-1 align-bottom w-40">
                    <div class="border-b border-black min-h-[22px]"><?= escape($divisionName) ?></div>
                    <div class="text-[11px] mt-1">Division</div>
                </td>
            </tr>
            <tr>
                <td colspan="3" class="border border-black py-1"></td>
                <td class="border border-black px-2 py-1 text-center text-sm">
                    1<sup>st</sup> Day of Service
                </td>
            </tr>
        </tbody>
    </table>

    <table class="w-full text-sm border-collapse border-x border-b border-black">
        <thead>
            <tr>
                <th colspan="2" class="border border-black py-1 font-bold text-center">PERIOD COVERED</th>
                <th colspan="4" class="border border-black py-1 font-bold text-center">VACATION LEAVE</th>
                <th colspan="4" class="border border-black py-1 font-bold text-center">SICK LEAVE</th>
                <th rowspan="2" class="border border-black px-2 font-bold text-center w-40">REMARKS</th>
            </tr>
            <tr class="text-xs text-center">
                <th class="border border-black font-normal py-1 w-20">From</th>
                <th class="border border-black font-normal py-1 w-20">To</th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Earned</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Leave / Undertime w/ Pay</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Balance</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Leave / Undertime w/o Pay</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Earned</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Leave / Undertime w/ Pay</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Balance</div></th>
                <th class="border border-black px-1 h-20 align-bottom w-12"><div class="vertical-text">Leave / Undertime w/o Pay</div></th>
            </tr>
            <tr>
                <th colspan="2" class="border border-black py-1 text-center text-base font-bold"><?= $year ?></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
                <th class="border border-black"></th>
            </tr>
        </thead>
        <tbody>
            <?php for ($mNum = 1; $mNum <= 12; $mNum++): ?>
                <?php
                $row = $ledgerGrid[$mNum] ?? null;
                $periodFrom = $row ? $row->period_from : '';
                $periodTo = $row ? $row->period_to : '';
                $remarks = $row ? $row->remarks : '';

                $vlEarned = $row && (float) $row->vl_earned > 0 ? number_format((float) $row->vl_earned, 3, '.', '') : '';
                $vlUsedPay = $row && (float) $row->vl_used_pay > 0 ? number_format((float) $row->vl_used_pay, 3, '.', '') : '';
                $vlUsedNopay = $row && (float) $row->vl_used_nopay > 0 ? number_format((float) $row->vl_used_nopay, 3, '.', '') : '';
                $vlBalance = $row ? number_format((float) $row->vl_balance, 3) : '';

                $slEarned = $row && (float) $row->sl_earned > 0 ? number_format((float) $row->sl_earned, 3, '.', '') : '';
                $slUsedPay = $row && (float) $row->sl_used_pay > 0 ? number_format((float) $row->sl_used_pay, 3, '.', '') : '';
                $slUsedNopay = $row && (float) $row->sl_used_nopay > 0 ? number_format((float) $row->sl_used_nopay, 3, '.', '') : '';
                $slBalance = $row ? number_format((float) $row->sl_balance, 3) : '';
                $rowHasVisibleData = $row && (
                    trim((string) $periodFrom) !== '' ||
                    trim((string) $periodTo) !== '' ||
                    trim((string) $remarks) !== '' ||
                    (float) $row->vl_earned > 0 ||
                    (float) $row->vl_used_pay > 0 ||
                    (float) $row->vl_used_nopay > 0 ||
                    (float) $row->sl_used_pay > 0 ||
                    (float) $row->sl_used_nopay > 0
                );
                $visibleVlBalance = $rowHasVisibleData ? $vlBalance : '';
                $visibleSlEarned = $rowHasVisibleData ? ($slEarned !== '' ? $slEarned : $vlEarned) : '';
                $visibleSlBalance = $rowHasVisibleData ? $slBalance : '';

                ?>
                <tr>
                    <td class="border border-black p-0">
                        <input type="text" name="months[<?= $mNum ?>][period_from]" value="<?= escape($periodFrom) ?>" data-ledger-input="period-from" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black p-0">
                        <input type="text" name="months[<?= $mNum ?>][period_to]" value="<?= escape($periodTo) ?>" data-ledger-input="period-to" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black p-0 text-center">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_earned]" value="<?= $vlEarned ?>" data-ledger-input="vl-earned" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black p-0 text-center">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_used_pay]" value="<?= $vlUsedPay ?>" data-ledger-input="vl-used-pay" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black balance-cell" data-ledger-output="vl-balance" data-month="<?= $mNum ?>"><?= $visibleVlBalance ?></td>
                    <td class="border border-black p-0 text-center">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_used_nopay]" value="<?= $vlUsedNopay ?>" data-ledger-input="vl-used-nopay" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black balance-cell" data-ledger-output="sl-earned" data-month="<?= $mNum ?>">
                        <?= $visibleSlEarned ?>
                    </td>
                    <td class="border border-black p-0 text-center">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][sl_used_pay]" value="<?= $slUsedPay ?>" data-ledger-input="sl-used-pay" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black balance-cell" data-ledger-output="sl-balance" data-month="<?= $mNum ?>"><?= $visibleSlBalance ?></td>
                    <td class="border border-black p-0 text-center">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][sl_used_nopay]" value="<?= $slUsedNopay ?>" data-ledger-input="sl-used-nopay" data-month="<?= $mNum ?>">
                    </td>
                    <td class="border border-black p-0 align-top">
                        <textarea name="months[<?= $mNum ?>][remarks]" data-ledger-input="remarks" data-month="<?= $mNum ?>" rows="2"><?= escape($remarks) ?></textarea>
                    </td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <div class="mt-6 mb-2 flex justify-end px-4 print:hidden">
        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 font-medium rounded-lg text-sm px-8 py-3 dark:bg-blue-600 dark:hover:bg-blue-700">
            <i class="fa-solid fa-save mr-2"></i> Save Ledger Data
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.ledger-sheet');
    if (!form) {
        return;
    }

    const monthZeroVl = parseFloat(form.querySelector('input[name="months[0][vl_balance]"]')?.value || '0') || 0;
    const monthZeroSl = parseFloat(form.querySelector('input[name="months[0][sl_balance]"]')?.value || '0') || 0;

    function parseNumber(value) {
        const parsed = parseFloat(value);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function hasVisibleData(row) {
        return row.periodFrom.trim() !== '' ||
            row.periodTo.trim() !== '' ||
            row.remarks.trim() !== '' ||
            row.vlEarned > 0 ||
            row.vlUsedPay > 0 ||
            row.vlUsedNoPay > 0 ||
            row.slUsedPay > 0 ||
            row.slUsedNoPay > 0;
    }

    function formatNumber(value) {
        return value.toFixed(3);
    }

    function readRow(month) {
        const q = (role) => form.querySelector('[data-ledger-input="' + role + '"][data-month="' + month + '"]');
        return {
            periodFrom: q('period-from')?.value || '',
            periodTo: q('period-to')?.value || '',
            remarks: q('remarks')?.value || '',
            vlEarned: parseNumber(q('vl-earned')?.value || ''),
            vlUsedPay: parseNumber(q('vl-used-pay')?.value || ''),
            vlUsedNoPay: parseNumber(q('vl-used-nopay')?.value || ''),
            slUsedPay: parseNumber(q('sl-used-pay')?.value || ''),
            slUsedNoPay: parseNumber(q('sl-used-nopay')?.value || '')
        };
    }

    function writeOutput(month, role, value) {
        const cell = form.querySelector('[data-ledger-output="' + role + '"][data-month="' + month + '"]');
        if (cell) {
            cell.textContent = value;
        }
    }

    function resizeTextarea(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = textarea.scrollHeight + 'px';
    }

    function recalculatePreview() {
        let runningVl = monthZeroVl;
        let runningSl = monthZeroSl;

        for (let month = 1; month <= 12; month++) {
            const row = readRow(month);
            const showRow = hasVisibleData(row);
            const slEarned = row.vlEarned;

            runningVl += row.vlEarned - row.vlUsedPay;
            runningSl += slEarned - row.slUsedPay;

            writeOutput(month, 'vl-balance', showRow ? formatNumber(runningVl) : '');
            writeOutput(month, 'sl-earned', showRow ? formatNumber(slEarned) : '');
            writeOutput(month, 'sl-balance', showRow ? formatNumber(runningSl) : '');
        }
    }

    form.querySelectorAll('[data-ledger-input]').forEach(function (input) {
        input.addEventListener('input', recalculatePreview);
        input.addEventListener('change', recalculatePreview);
        if (input.tagName === 'TEXTAREA') {
            resizeTextarea(input);
            input.addEventListener('input', function () {
                resizeTextarea(input);
            });
        }
    });

    recalculatePreview();
});
</script>
