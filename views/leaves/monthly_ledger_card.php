<style>
    .auto-expand {
        field-sizing: content;
        min-width: 60px;
    }
</style>

<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Monthly Leave Ledger Card</h1>
    </div>
    <div class="flex items-center space-x-3">
        <form action="<?= url('monthly-ledger/close-year/' . $employee->id) ?>" method="POST" class="inline">
            <input type="hidden" name="year" value="<?= $year ?>">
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

<form action="<?= url('monthly-ledger/save/' . $employee->id) ?>" method="POST" class="bg-white border text-black mx-auto overflow-x-auto print:border-none print:shadow-none" style="font-family: Arial, sans-serif; max-width: 1200px;">
    <input type="hidden" name="year" value="<?= $year ?>">
    
    <!-- Header Section matching Excel -->
    <div class="text-center w-full pt-6 pb-4">
        <div class="text-xs">Republic of the Philippines</div>
        <div class="text-sm font-bold uppercase">FAR NORTH LUZON GENERAL HOSPITAL & TRAINING CENTER</div>
        <div class="text-xs">Quirino, Luna, Apayao</div>
        <div class="text-base font-bold underline mt-4 tracking-wider">EMPLOYEES' LEAVE RECORD</div>
    </div>

    <!-- Employee Info Bar -->
    <div class="px-4 mb-2 flex flex-col gap-2 text-sm border-b-2 border-black pb-2">
        <div class="flex justify-between items-end gap-2">
            <div class="w-32 flex flex-col border-r border-black px-2">
                <span class="border-b border-black font-semibold min-h-[20px] pb-0.5"><?= escape($employee->agency_employee_no ?: $employee->employee_no) ?></span>
                <span class="text-xs mt-0.5">Employee ID / No.</span>
            </div>
            <div class="flex-1 flex flex-col border-r border-black px-2">
                <span class="border-b border-black font-semibold min-h-[20px] pb-0.5"><?= escape($employee->surname) ?></span>
                <span class="text-xs mt-0.5">Last Name</span>
            </div>
            <div class="flex-1 flex flex-col border-r border-black px-2">
                <span class="border-b border-black font-semibold min-h-[20px] pb-0.5"><?= escape($employee->first_name) ?></span>
                <span class="text-xs mt-0.5">First Name</span>
            </div>
            <div class="w-16 flex flex-col px-2">
                <span class="border-b border-black font-semibold min-h-[20px] text-center pb-0.5"><?= escape(substr($employee->middle_name ?? '', 0, 1)) ?>.</span>
                <span class="text-xs text-center mt-0.5">M.I.</span>
            </div>
        </div>
        <div class="flex justify-between items-end gap-2 mt-1">
            <div class="flex-1 flex flex-col border-r border-black px-2">
                <span class="border-b border-black font-semibold min-h-[20px] pb-0.5"><?= escape($employee->position_title ?? 'N/A') ?></span>
                <span class="text-xs mt-0.5">Position / Designation</span>
            </div>
            <div class="flex-1 flex flex-col border-r border-black px-2">
                <span class="border-b border-black font-semibold min-h-[20px] pb-0.5"><?= escape(($employee->office_name ?? '') . ($employee->division && $employee->office_name ? ' - ' : '') . ($employee->division ?? '')) ?></span>
                <span class="text-xs mt-0.5">Office / Unit / Department</span>
            </div>
            <div class="w-48 flex flex-col px-2 text-center">
                <span class="border-b border-black font-bold text-sm min-h-[20px] pb-0.5"><?= date('j-M-y', strtotime($employee->first_day_of_service ?? date('Y-m-d'))) ?></span>
                <span class="text-[10px] mt-0.5">1st Day of Service</span>
            </div>
        </div>
    </div>

    <!-- The Ledger Table -->
    <table class="w-full text-sm border-collapse border-2 border-black">
        <thead>
            <tr>
                <th colspan="2" class="border-2 border-black py-1 font-bold bg-white text-center">PERIOD COVERED</th>
                <th colspan="4" class="border-2 border-black py-1 font-bold bg-white text-center">VACATION LEAVE</th>
                <th colspan="4" class="border-2 border-black py-1 font-bold bg-white text-center">SICK LEAVE</th>
                <th rowspan="2" class="border-2 border-black px-2 font-bold bg-white text-center w-24">REMARKS</th>
            </tr>
            <tr class="text-xs text-center">
                <!-- Period -->
                <td class="border border-black font-normal py-1 w-16">From</td>
                <td class="border-2 border-l border-black font-normal py-1 w-16 border-r-2">To</td>
                
                <!-- Vacation Leave -->
                <td class="border border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2">Earned</div></td>
                <td class="border border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2 text-[11px] leading-tight">Leave/Undertime w/ Pay</div></td>
                <td class="border-2 border-black px-1 h-32 align-bottom bg-gray-50 w-16 sm:w-24"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="font-bold mx-auto pb-2">Balance</div></td>
                <td class="border-2 border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2 text-[11px] leading-tight">Leave/Undertime w/o Pay</div></td>
                
                <!-- Sick Leave -->
                <td class="border border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2">Earned</div></td>
                <td class="border border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2 text-[11px] leading-tight">Leave/Undertime w/ Pay</div></td>
                <td class="border-2 border-black px-1 h-32 align-bottom bg-gray-50 w-16 sm:w-24"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="font-bold mx-auto pb-2">Balance</div></td>
                <td class="border-2 border-black px-1 h-32 align-bottom w-12 sm:w-16"><div style="writing-mode: vertical-rl; transform: rotate(180deg);" class="mx-auto pb-2 text-[11px] leading-tight">Leave/Undertime w/o Pay</div></td>
            </tr>
            <!-- Year Header Row -->
            <tr>
                <td colspan="2" class="border-2 border-black font-bold text-center py-1 bg-gray-50 text-base"><?= $year ?></td>
                <td colspan="4" class="border-2 border-black"></td>
                <td colspan="4" class="border-2 border-black"></td>
                <td class="border-2 border-black"></td>
            </tr>
        </thead>
        <tbody class="text-sm">
            <!-- Beginning Balance Row -->
            <?php 
                $row0 = $ledgerGrid[0] ?? null;
                $vlBal0 = $row0 ? number_format($row0->vl_balance, 3) : '';
                $slBal0 = $row0 ? number_format($row0->sl_balance, 3) : '';
            ?>
            <tr class="bg-gray-100 font-bold">
                <td colspan="2" class="border-2 border-black text-right pr-2 py-1">Forwarded Balance:</td>
                <td class="border border-black p-0 bg-gray-200"></td>
                <td class="border border-black p-0 bg-gray-200"></td>
                <td class="border-2 border-black p-1 text-center bg-yellow-100/50">
                    <input type="number" step="0.001" name="months[0][vl_balance]" value="<?= $vlBal0 ?>" class="w-full text-xs font-bold p-0 border-none focus:ring-0 text-center bg-transparent" placeholder="0.000">
                </td>
                <td class="border-2 border-black p-0 bg-gray-200"></td>
                
                <td class="border border-black p-0 bg-gray-200"></td>
                <td class="border border-black p-0 bg-gray-200"></td>
                <td class="border-2 border-black p-1 text-center bg-yellow-100/50">
                    <input type="number" step="0.001" name="months[0][sl_balance]" value="<?= $slBal0 ?>" class="w-full text-xs font-bold p-0 border-none focus:ring-0 text-center bg-transparent" placeholder="0.000">
                </td>
                <td class="border-2 border-black p-0 bg-gray-200"></td>
                <td class="border-2 border-black p-0 bg-gray-200 text-center text-xs font-normal">Month 0</td>
            </tr>

            <!-- 1-12 Iteration -->
            <?php for ($mNum = 1; $mNum <= 12; $mNum++): ?>
                <?php 
                $row = $ledgerGrid[$mNum] ?? null;
                $periodFrom = $row ? $row->period_from : '';
                $periodTo = $row ? $row->period_to : '';
                $remarks = $row ? $row->remarks : '';
                
                $vlEarned = $row && $row->vl_earned > 0 ? number_format($row->vl_earned, 3) : '';
                $vlUsedPay = $row && $row->vl_used_pay > 0 ? number_format($row->vl_used_pay, 3) : '';
                $vlUsedNopay = $row && $row->vl_used_nopay > 0 ? number_format($row->vl_used_nopay, 3) : '';
                $vlBalance = $row ? number_format($row->vl_balance, 3) : '';
                
                $slEarned = $row && $row->sl_earned > 0 ? number_format($row->sl_earned, 3) : '';
                $slUsedPay = $row && $row->sl_used_pay > 0 ? number_format($row->sl_used_pay, 3) : '';
                $slUsedNopay = $row && $row->sl_used_nopay > 0 ? number_format($row->sl_used_nopay, 3) : '';
                $slBalance = $row ? number_format($row->sl_balance, 3) : '';
                
                $isOverride = $row && $row->is_manual_override ? 'bg-orange-100/80 rounded' : 'bg-transparent';
                $overrideTitle = $row && $row->is_manual_override ? 'title="Manual Override: ' . escape($row->override_reason) . '"' : '';
                ?>
                <tr class="hover:bg-blue-50/20 group">
                    <!-- Period input -->
                    <?php 
                        $monthNames = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];
                        $mLabel = $monthNames[$mNum];
                    ?>
                    <td class="border border-black p-0 relative">
                        <div class="absolute left-1 top-1.5 text-[10px] font-bold text-gray-400 select-none"><?= $mLabel ?></div>
                        <input type="text" name="months[<?= $mNum ?>][period_from]" value="<?= escape($periodFrom) ?>" class="auto-expand min-w-[70px] text-[11px] p-1 pl-7 border-none focus:ring-0 text-left bg-transparent" placeholder="e.g. 1-15">
                    </td>
                    <td class="border-2 border-l border-black border-r-2 p-0">
                        <input type="text" name="months[<?= $mNum ?>][period_to]" value="<?= escape($periodTo) ?>" class="auto-expand min-w-[40px] text-[11px] p-1 border-none focus:ring-0 text-left bg-transparent" placeholder="">
                    </td>
                    
                    <!-- VL output/input -->
                    <td class="border border-black p-0 <?= $isOverride ?>" <?= $overrideTitle ?>>
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_earned]" value="<?= $vlEarned ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent">
                    </td>
                    <td class="border border-black p-0">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_used_pay]" value="<?= $vlUsedPay ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent">
                    </td>
                    <td class="border-2 border-black p-1 text-center font-bold bg-gray-50/50">
                        <?= $vlBalance ?>
                    </td>
                    <td class="border-2 border-black p-0">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][vl_used_nopay]" value="<?= $vlUsedNopay ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent text-gray-500">
                    </td>

                    <!-- SL output/input -->
                    <td class="border border-black p-0 <?= $isOverride ?>" <?= $overrideTitle ?>>
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][sl_earned]" value="<?= $slEarned ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent">
                    </td>
                    <td class="border border-black p-0">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][sl_used_pay]" value="<?= $slUsedPay ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent">
                    </td>
                    <td class="border-2 border-black p-1 text-center font-bold bg-gray-50/50">
                        <?= $slBalance ?>
                    </td>
                    <td class="border-2 border-black p-0">
                        <input type="number" step="0.001" name="months[<?= $mNum ?>][sl_used_nopay]" value="<?= $slUsedNopay ?>" class="w-full text-xs p-1 border-none focus:ring-0 text-center bg-transparent text-gray-500">
                    </td>
                    
                    <!-- Remarks text input with datalist -->
                    <td class="border-2 border-black p-0 align-top">
                        <input type="text" name="months[<?= $mNum ?>][remarks]" value="<?= escape($remarks) ?>" list="remarks_list_<?= $mNum ?>" class="auto-expand min-w-[80px] w-full text-[11px] p-1 border-none focus:ring-0 text-left bg-transparent" placeholder="Remarks...">
                        <datalist id="remarks_list_<?= $mNum ?>">
                            <option value="Monetization">
                            <option value="Forced Leave">
                            <option value="Terminal Leave">
                            <option value="LWOP Penalty">
                            <option value="Correction">
                            <option value="Carry-Forward Adjust">
                        </datalist>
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
document.addEventListener('DOMContentLoaded', () => {
    // Check if browser natively supports field-sizing, if not fallback to generic JS width auto-expansion
    if (!CSS.supports('field-sizing', 'content')) {
        const span = document.createElement('span');
        span.style.visibility = 'hidden';
        span.style.position = 'absolute';
        span.style.whiteSpace = 'pre';
        document.body.appendChild(span);

        function resizeInput(el) {
            const styles = window.getComputedStyle(el);
            span.style.fontFamily = styles.fontFamily;
            span.style.fontSize = styles.fontSize;
            span.style.fontWeight = styles.fontWeight;
            
            span.textContent = el.value || el.placeholder || '';
            const newWidth = span.getBoundingClientRect().width + 20; // 20px dynamic visual buffer
            el.style.width = newWidth + 'px';
        }

        const inputs = document.querySelectorAll('.auto-expand');
        inputs.forEach(input => {
            resizeInput(input);
            input.addEventListener('input', function() {
                resizeInput(this);
            });
        });
    }
});
</script>
