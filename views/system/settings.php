<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">System Settings</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure global application behaviors and constants.</p>
</div>

<?php if (!empty($updated)): ?>
<div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700 dark:border-green-700 dark:bg-gray-800 dark:text-green-300">
    Settings saved successfully.
</div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Configuration Form -->
    <div class="xl:col-span-2">
        <form id="settings-form" action="<?= url('settings/update') ?>" method="POST">
            <div class="p-4 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-xl font-semibold dark:text-white">General Information</h3>
                <div class="grid grid-cols-6 gap-6">
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Agency Name</label>
                        <input type="text" name="agency" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" value="<?= escape($settings['agency'] ?? 'GovHR PH') ?>" required>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Agency Code / Acronym</label>
                        <input type="text" name="acronym" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" value="<?= escape($settings['acronym'] ?? 'GOVHR') ?>" required>
                    </div>
                    <div class="col-span-6">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Agency Head</label>
                        <input type="text" name="head" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" value="<?= escape($settings['head'] ?? ($_SESSION['user_name'] ?? '')) ?>" required>
                        <p class="text-xs text-gray-500 mt-1">This signature will appear on printed Form 6 defaults.</p>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Monthly VL/SL Accrual Rate</label>
                        <input type="number" step="0.001" name="accrual" class="font-mono bg-gray-100 border border-gray-300 text-gray-900 sm:text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400 cursor-not-allowed" value="1.250" readonly>
                        <p class="text-xs text-gray-500 mt-1">Legally fixed for Govt service.</p>
                    </div>
                </div>
            </div>

            <!-- SMTP Settings Form -->
            <div class="p-4 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-xl font-semibold dark:text-white">SMTP Email Settings</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Configure the email server used for sending Welcome, Approval, and Password Reset emails.</p>
                <div class="grid grid-cols-6 gap-6">
                    <div class="col-span-6 sm:col-span-4">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SMTP Host</label>
                        <input type="text" name="smtp_host" placeholder="smtp.gmail.com" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_host'] ?? '') ?>" required>
                    </div>
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SMTP Port</label>
                        <input type="number" name="smtp_port" placeholder="587" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_port'] ?? '') ?>" required>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SMTP Username</label>
                        <input type="text" name="smtp_username" placeholder="your_email@gmail.com" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_username'] ?? '') ?>" required>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SMTP Password</label>
                        <input type="password" name="smtp_password" placeholder="App Passkey or Password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_password'] ?? '') ?>">
                    </div>
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Encryption</label>
                        <select name="smtp_encryption" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                            <option value="tls" <?= ($settings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS (Recommended)</option>
                            <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                            <option value="" <?= ($settings['smtp_encryption'] ?? '') === '' ? 'selected' : '' ?>>None</option>
                        </select>
                    </div>
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">From Email</label>
                        <input type="email" name="smtp_from_email" placeholder="noreply@govhr.com" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_from_email'] ?? '') ?>" required>
                    </div>
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">From Name</label>
                        <input type="text" name="smtp_from_name" placeholder="GovHR Admin" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="<?= escape($settings['smtp_from_name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="col-span-6 sm:col-full">
                        <hr class="h-px my-4 bg-gray-200 border-0 dark:bg-gray-700">
                        <button class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" type="submit">Save all settings</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Features Toggle -->
    <div class="xl:col-span-1">
        <div class="p-4 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <h3 class="mb-4 text-xl font-semibold dark:text-white">System Features</h3>
            
            <label class="inline-flex items-center cursor-pointer mb-5">
                <input type="checkbox" name="feature_websocket" value="1" form="settings-form" class="sr-only peer" <?= !empty($settings['feature_websocket']) ? 'checked' : '' ?>>
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Enable WebSocket Notifications</span>
            </label>

            <label class="inline-flex items-center cursor-pointer mb-5">
                <input type="checkbox" name="feature_self_registration" value="1" form="settings-form" class="sr-only peer" <?= !empty($settings['feature_self_registration']) ? 'checked' : '' ?>>
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Allow Employee Self-Registration</span>
            </label>

            <label class="inline-flex items-center cursor-pointer mb-5">
                <input type="checkbox" name="maintenance_mode" value="1" form="settings-form" class="sr-only peer" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>>
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Maintenance Mode</span>
            </label>
        </div>
    </div>
</div>
