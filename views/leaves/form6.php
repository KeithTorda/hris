<div class="mb-4">
    <a href="<?= url('leave-applications') ?>" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-500 mb-2 inline-block"><i class="fa-solid fa-arrow-left mr-1"></i> Back to Applications</a>
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Application for Leave</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">CS Form No. 6 (Revised 2020).</p>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
        <span class="font-medium">Error!</span> <?= escape($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
        <span class="font-medium">Success!</span> <?= escape($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-3 xl:gap-6">
    <!-- Left Column: Guidelines/Credits Summary -->
    <div class="col-span-1 mb-6 xl:mb-0">
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Your Leave Credits</h3>
                <div class="p-4 rounded border border-gray-100 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Vacation Leave (VL)</div>
                        <div class="text-2xl font-black text-gray-900 dark:text-white mt-1"><?= escape($vl_balance ?? '0.000') ?></div>
                    </div>
                    <div class="text-primary-500 text-3xl opacity-50"><i class="fa-solid fa-plane-departure"></i></div>
                </div>
                
                <div class="p-4 rounded border border-gray-100 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sick Leave (SL)</div>
                        <div class="text-2xl font-black text-gray-900 dark:text-white mt-1"><?= escape($sl_balance ?? '0.000') ?></div>
                    </div>
                    <div class="text-red-400 text-3xl opacity-50"><i class="fa-solid fa-kit-medical"></i></div>
                </div>

                <div class="p-4 rounded border border-gray-100 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                    <div>
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Special Privilege Leave (SPL)</div>
                        <div class="text-2xl font-black text-gray-900 dark:text-white mt-1"><?= escape($spl_balance ?? '0.000') ?></div>
                    </div>
                    <div class="text-indigo-400 text-3xl opacity-50"><i class="fa-solid fa-briefcase"></i></div>
                </div>
            </div>

            <hr class="h-px my-6 bg-gray-200 border-0 dark:bg-gray-700">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-2 uppercase">Guidelines</h3>
            <ul class="text-xs text-gray-600 dark:text-gray-400 list-disc pl-4 space-y-2">
                <li>Application for Vacation Leave must be filed at least five (5) days in advance.</li>
                <li>Application for Sick Leave exceeding 5 days requires a Medical Certificate.</li>
            </ul>
        </div>
    </div>

    <!-- Right Column: Form -->
    <div class="col-span-2">
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <?php if (isset($has_employee_profile) && !$has_employee_profile): ?>
                <div class="mb-4 p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-700 dark:text-yellow-300 border border-yellow-200 dark:border-gray-600">
                    Complete your PDS first before filing leave.
                    <a href="<?= url('my-pds?step=1') ?>" class="font-semibold underline ml-1">Go to My PDS</a>
                </div>
            <?php endif; ?>

            <form action="<?= url('leave-applications/store') ?>" method="POST" class="space-y-6">
                <!-- 6.A Type of Leave -->
                <div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">6.A Type of Leave to be Availed Of</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start">
                            <input id="vl" type="radio" value="vacation" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" required>
                            <label for="vl" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Vacation Leave (Sec. 51, Rule XVI)</label>
                        </div>
                        <div class="flex items-start">
                            <input id="sl" type="radio" value="sick" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="sl" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Sick Leave (Sec. 43, Rule XVI)</label>
                        </div>
                        <div class="flex items-start">
                            <input id="spl" type="radio" value="special_privilege" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="spl" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Special Privilege Leave</label>
                        </div>
                        <div class="flex items-start">
                            <input id="mfl" type="radio" value="mandatory_forced" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="mfl" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Mandatory/Forced Leave</label>
                        </div>
                        <div class="flex items-start">
                            <input id="ml" type="radio" value="maternity" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="ml" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Maternity Leave</label>
                        </div>
                        <div class="flex items-start">
                            <input id="pl" type="radio" value="paternity" name="leave_type" class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="pl" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Paternity Leave</label>
                        </div>
                    </div>
                </div>

                <!-- 6.B Details of Leave -->
                <div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">6.B Details of Leave</h4>
                    
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Specify condition/location (e.g. Within Philippines, Out Patient)</label>
                    <input type="text" name="specific_details" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white mb-4" required>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Start Date</label>
                            <input type="date" name="start_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End Date</label>
                            <input type="date" name="end_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                    </div>
                </div>

                <!-- 6.C Number of Working Days -->
                <div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">6.C Working Days & Commutation</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Working Days Applied For</label>
                            <input type="number" step="0.5" name="working_days_applied" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="e.g. 5" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Commutation</label>
                            <select name="commutation" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="not_requested" selected>Not Requested</option>
                                <option value="requested">Requested</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 inline-flex items-center">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
