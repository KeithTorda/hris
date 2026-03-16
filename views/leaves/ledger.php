<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Leave Credits Ledger</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Search an employee first, then manage the ledger, manual accrual, and HR posting on the same page.</p>
    </div>

    <form action="<?= url('leave-credits') ?>" method="GET" class="flex w-full max-w-2xl flex-col gap-2 sm:flex-row">
        <input
            type="text"
            name="q"
            value="<?= escape($search_query ?? '') ?>"
            placeholder="Search employee name or employee no."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
        >
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-700">
                <i class="fa-solid fa-magnifying-glass mr-2"></i>Search
            </button>
            <?php if (!empty($search_query)): ?>
                <a href="<?= url('leave-credits') ?>" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                    Clear
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if (!empty($has_search) && !empty($ledgers)): ?>
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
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
<?php endif; ?>

<div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Employee Balances (Overview)</h3>
            <?php if (!empty($has_search)): ?>
                <p class="text-sm text-gray-500 dark:text-gray-400"><?= (int)($results_count ?? 0) ?> result(s) for "<?= escape($search_query ?? '') ?>"</p>
            <?php else: ?>
                <p class="text-sm text-gray-500 dark:text-gray-400">No employees are loaded until you search.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($has_search)): ?>
        <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center dark:border-gray-600 dark:bg-gray-900/30">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-300">
                <i class="fa-solid fa-user-magnifying-glass text-lg"></i>
            </div>
            <h4 class="text-base font-semibold text-gray-900 dark:text-white">Search before loading balances</h4>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Type an employee name or employee number above. The page stays empty until HR searches.</p>
        </div>
    <?php elseif (empty($ledgers)): ?>
        <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center dark:border-gray-600 dark:bg-gray-900/30">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                <i class="fa-solid fa-user-slash text-lg"></i>
            </div>
            <h4 class="text-base font-semibold text-gray-900 dark:text-white">No matching employees</h4>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Check the spelling or try the employee number instead.</p>
        </div>
    <?php else: ?>
        <?php
        $tableRows = [];
        foreach ($ledgers as $ledger) {
            $cardUrl = url('monthly-ledger/employee/' . (int)$ledger->employee_id . '?year=' . (int)($ledger_year ?? date('Y')) . '&iframe=true');
            $liabilityUrl = url('leave-credits/liability/' . (int)$ledger->employee_id . '?year=' . (int)($ledger_year ?? date('Y')) . '&iframe=true');
            $displayName = trim((string)($ledger->employee_name ?? ''));
            if ($displayName === '') {
                $displayName = 'Unnamed Employee';
            }

            $employeeNo = trim((string)($ledger->employee_no ?? ''));
            $nameHtml = '<div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">' . escape($displayName) . '</span>
                        ' . ($employeeNo !== '' ? '<span class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">#' . escape($employeeNo) . '</span>' : '') . '
                        <button type="button" class="js-open-ledger-card rounded-md bg-blue-100 px-2 py-1 text-[10px] text-blue-700 transition-colors hover:bg-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50" data-ledger-url="' . escape($cardUrl) . '" title="View Monthly Ledger Card">
                            <i class="fa-solid fa-table mr-1"></i>Card
                        </button>
                        <button type="button" class="js-open-liability-editor rounded-md bg-emerald-100 px-2 py-1 text-[10px] text-emerald-700 transition-colors hover:bg-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 dark:hover:bg-emerald-900/50" data-liability-url="' . escape($liabilityUrl) . '" title="Edit financial liability source">
                            <i class="fa-solid fa-pen-to-square mr-1"></i>Liability
                        </button>
                    </div>
                </div>';

            $vlHtml = '
                <div class="flex flex-col gap-2">
                    <div class="font-mono text-sm font-bold text-blue-600 dark:text-blue-400">' . number_format((float)$ledger->vl_balance, 3) . '</div>
                    <form action="' . url('leave-credits/accrue') . '" method="POST" class="flex flex-wrap items-center gap-1">
                        <input type="hidden" name="employee_id" value="' . (int)$ledger->employee_id . '">
                        <input type="hidden" name="search_q" value="' . escape($search_query ?? '') . '">
                        <input type="number" name="amount" step="0.001" min="0.001" value="1.250" class="w-20 rounded-lg border border-gray-300 bg-gray-50 px-2 py-1.5 text-[11px] font-mono text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" title="Manual accrual amount" required>
                        <button type="submit" class="rounded-lg bg-blue-600 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-blue-700">
                            <i class="fa-solid fa-plus mr-1"></i>Add
                        </button>
                    </form>
                    <form action="' . url('leave-credits/undo') . '" method="POST" class="inline-flex">
                        <input type="hidden" name="employee_id" value="' . (int)$ledger->employee_id . '">
                        <input type="hidden" name="search_q" value="' . escape($search_query ?? '') . '">
                        <button type="submit" class="rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1.5 text-[11px] font-semibold text-amber-700 hover:bg-amber-100 dark:border-amber-700/50 dark:bg-amber-900/20 dark:text-amber-300 dark:hover:bg-amber-900/30">
                            <i class="fa-solid fa-rotate-left mr-1"></i>Undo Last
                        </button>
                    </form>
                </div>
            ';

            $slHtml = '<div class="font-mono text-sm font-bold text-red-600 dark:text-red-400">' . number_format((float)$ledger->sl_balance, 3) . '</div>';
            $accrualHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . escape($ledger->last_accrual) . '</div>';

            $leaveTypeOptionsHtml = '';
            foreach (($override_leave_types ?? []) as $leaveTypeValue => $leaveTypeLabel) {
                $leaveTypeOptionsHtml .= '<option value="' . escape($leaveTypeValue) . '">' . escape($leaveTypeLabel) . '</option>';
            }

            $actionHtml = '
                <form action="' . url('leave-credits/override') . '" method="POST" class="js-override-form flex min-w-[300px] flex-col gap-2">
                    <input type="hidden" name="employee_id" value="' . (int)$ledger->employee_id . '">
                    <input type="hidden" name="ledger_year" value="' . (int)($ledger_year ?? date('Y')) . '">
                    <input type="hidden" name="search_q" value="' . escape($search_query ?? '') . '">

                    <div class="flex flex-wrap items-center gap-1">
                        <select name="leave_type" class="js-leave-type w-full rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" title="Leave Type" required>
                            <option value="" selected disabled>Select leave type</option>
                            ' . $leaveTypeOptionsHtml . '
                        </select>
                    </div>
                    <div class="js-override-help hidden text-[11px] font-medium text-gray-500 dark:text-gray-400">
                        Pick a leave type first to show the fields that can be filled up.
                    </div>

                    <div class="js-override-fields hidden flex flex-wrap items-center gap-1">
                        <select name="mode" class="js-override-mode flex-1 min-w-[90px] rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" title="Action">
                            <option value="deduct" selected>Deduct</option>
                            <option value="non_deduct">Non-Deduct</option>
                        </select>

                        <select name="pay_status" class="js-pay-status flex-1 min-w-[90px] rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" title="Pay Status" required>
                            <option value="w_pay" selected>w/ Pay</option>
                            <option value="wo_pay">w/o Pay</option>
                        </select>

                        <input type="number" name="amount" step="0.001" min="0.001" class="js-amount w-20 rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] font-mono text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="0.000" required title="Amount (Days)">
                    </div>

                    <div class="js-override-fields hidden flex flex-wrap items-center gap-1">
                        <input type="text" name="action_dates" class="js-action-dates flex-1 min-w-[110px] rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Dates / Period" disabled>
                        <input type="text" name="reason" class="flex-1 rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-[11px] text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Reason/Notes..." disabled>
                        <button type="submit" class="rounded-lg bg-primary-600 px-3 py-1.5 text-[11px] font-bold text-white shadow-sm transition-colors hover:bg-primary-700 whitespace-nowrap">
                            <i class="fa-solid fa-check mr-1"></i>Apply
                        </button>
                    </div>
                    <div class="js-effect-label hidden text-[11px] font-semibold text-primary-700 dark:text-primary-400"></div>
                    <div class="js-input-hint hidden text-[10px] text-gray-500 dark:text-gray-400">Use a month clue in Dates / Period, e.g. Feb 1-3 or Mar 15.</div>
                </form>
            ';

            $tableRows[] = [$nameHtml, $vlHtml, $slHtml, $accrualHtml, $actionHtml];
        }

        View::component('table', [
            'headers' => ['Employee Name', 'VL Balance', 'SL Balance', 'Last Accrual Date', 'Admin Override'],
            'rows' => $tableRows
        ]);
        ?>
    <?php endif; ?>
</div>

<div id="ledger-card-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60" data-ledger-close></div>
    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-7xl overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                <h3 class="text-lg font-semibold text-gray-900">Leave Ledger Card</h3>
                <button type="button" class="rounded-lg px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900" data-ledger-close>Close</button>
            </div>
            <iframe id="ledger-card-frame" src="about:blank" class="h-[85vh] w-full bg-white" loading="lazy"></iframe>
        </div>
    </div>
</div>

<div id="liability-editor-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60" data-liability-close></div>
    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-6xl overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                <h3 class="text-lg font-semibold text-gray-900">Financial Liability Editor</h3>
                <button type="button" class="rounded-lg px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900" data-liability-close>Close</button>
            </div>
            <iframe id="liability-editor-frame" src="about:blank" class="h-[80vh] w-full bg-white" loading="lazy"></iframe>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ledgerModal = document.getElementById('ledger-card-modal');
    const ledgerFrame = document.getElementById('ledger-card-frame');
    const liabilityModal = document.getElementById('liability-editor-modal');
    const liabilityFrame = document.getElementById('liability-editor-frame');
    const overrideTypeMap = {
        vacation: { deduct: 'VL Deduct', nonDeduct: 'Non-Deduct' },
        mandatory_forced: { deduct: 'VL Deduct', nonDeduct: 'Non-Deduct' },
        sick: { deduct: 'SL Deduct (uses VL fallback if needed)', nonDeduct: 'Non-Deduct' },
        undertime: { deduct: 'VL Deduct', nonDeduct: 'Non-Deduct' },
        special_privilege: { deduct: 'SPL Counter', nonDeduct: 'Non-Deduct' },
        maternity: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        paternity: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        solo_parent: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        study: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        vawc: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        rehabilitation: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        special_leave_benefits_for_women: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        special_emergency: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        adoption: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        terminal: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        monetization: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' },
        others: { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' }
    };

    function syncOverrideForm(form) {
        const leaveType = form.querySelector('.js-leave-type');
        const fieldRows = form.querySelectorAll('.js-override-fields');
        const help = form.querySelector('.js-override-help');
        const effect = form.querySelector('.js-effect-label');
        const hint = form.querySelector('.js-input-hint');
        const mode = form.querySelector('.js-override-mode');
        const payStatus = form.querySelector('.js-pay-status');
        const actionDates = form.querySelector('.js-action-dates');
        const amount = form.querySelector('.js-amount');
        const reason = form.querySelector('input[name="reason"]');

        const selectedType = leaveType ? leaveType.value : '';
        const hasSelection = selectedType !== '';
        const effectMap = overrideTypeMap[selectedType] || { deduct: 'Non-Deduct', nonDeduct: 'Non-Deduct' };
        const effectiveMode = mode && mode.value === 'non_deduct' ? effectMap.nonDeduct : effectMap.deduct;
        const nonDeductMode = mode && mode.value === 'non_deduct';
        const isSpecialPrivilege = selectedType === 'special_privilege';

        fieldRows.forEach(function (row) {
            row.classList.toggle('hidden', !hasSelection);
            row.querySelectorAll('input, select, button').forEach(function (field) {
                if (field === leaveType) {
                    return;
                }
                field.disabled = !hasSelection;
            });
        });

        if (help) {
            help.classList.toggle('hidden', hasSelection);
        }
        if (effect) {
            effect.classList.toggle('hidden', !hasSelection);
            effect.textContent = hasSelection ? 'Effect: ' + effectiveMode : '';
        }
        if (hint) {
            hint.classList.toggle('hidden', !hasSelection);
        }
        if (payStatus) {
            payStatus.classList.toggle('hidden', nonDeductMode || isSpecialPrivilege);
            payStatus.required = hasSelection && !nonDeductMode && !isSpecialPrivilege;
        }
        if (actionDates) {
            actionDates.required = hasSelection;
        }
        if (amount) {
            amount.required = hasSelection;
        }
        if (reason) {
            reason.disabled = !hasSelection;
        }
    }

    document.querySelectorAll('.js-override-form').forEach(function (form) {
        const leaveType = form.querySelector('.js-leave-type');
        const mode = form.querySelector('.js-override-mode');
        if (leaveType) {
            leaveType.addEventListener('change', function () {
                syncOverrideForm(form);
            });
        }
        if (mode) {
            mode.addEventListener('change', function () {
                syncOverrideForm(form);
            });
        }
        syncOverrideForm(form);
    });

    function closeModal(modal, frame, shouldReload) {
        if (!modal || !frame) {
            return;
        }
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        frame.src = 'about:blank';
        if (shouldReload) {
            window.location.reload();
        }
    }

    if (ledgerModal && ledgerFrame) {
        document.querySelectorAll('.js-open-ledger-card').forEach(function (button) {
            button.addEventListener('click', function () {
                const url = button.getAttribute('data-ledger-url');
                if (!url) {
                    return;
                }
                ledgerFrame.src = url;
                ledgerModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });
        });

        ledgerModal.querySelectorAll('[data-ledger-close]').forEach(function (element) {
            element.addEventListener('click', function () {
                closeModal(ledgerModal, ledgerFrame, false);
            });
        });
    }

    if (liabilityModal && liabilityFrame) {
        document.querySelectorAll('.js-open-liability-editor').forEach(function (button) {
            button.addEventListener('click', function () {
                const url = button.getAttribute('data-liability-url');
                if (!url) {
                    return;
                }
                liabilityFrame.src = url;
                liabilityModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });
        });

        liabilityModal.querySelectorAll('[data-liability-close]').forEach(function (element) {
            element.addEventListener('click', function () {
                closeModal(liabilityModal, liabilityFrame, false);
            });
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        if (ledgerModal && !ledgerModal.classList.contains('hidden')) {
            closeModal(ledgerModal, ledgerFrame, false);
        }
        if (liabilityModal && !liabilityModal.classList.contains('hidden')) {
            closeModal(liabilityModal, liabilityFrame, false);
        }
    });

    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin || !event.data || typeof event.data.type !== 'string') {
            return;
        }

        if (event.data.type === 'codex:iframe-success') {
            if (ledgerModal && !ledgerModal.classList.contains('hidden')) {
                closeModal(ledgerModal, ledgerFrame, true);
            }
            if (liabilityModal && !liabilityModal.classList.contains('hidden')) {
                closeModal(liabilityModal, liabilityFrame, true);
            }
        } else if (event.data.type === 'codex:iframe-error') {
            if (ledgerModal && !ledgerModal.classList.contains('hidden')) {
                ledgerModal.classList.remove('hidden');
            }
            if (liabilityModal && !liabilityModal.classList.contains('hidden')) {
                liabilityModal.classList.remove('hidden');
            }
        }
    });
});
</script>
