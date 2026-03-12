<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Profile</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage your account credentials.</p>
</div>

<?php if (!empty($updated)): ?>
<div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700 dark:border-green-700 dark:bg-gray-800 dark:text-green-300">
    Password updated successfully.
</div>
<?php endif; ?>
<?php if (!empty($error)): ?>
<div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-700 dark:bg-gray-800 dark:text-red-300">
    <?php
    $messages = [
        'missing_fields' => 'Please fill in all password fields.',
        'password_mismatch' => 'New password and confirmation do not match.',
        'password_too_short' => 'New password must be at least 8 characters.',
        'invalid_current_password' => 'Current password is incorrect.'
    ];
    echo escape($messages[$error] ?? 'Unable to update password.');
    ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-1 space-y-4">
        <!-- Basic User Info Card -->
        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800 text-center">
            <div class="relative inline-block w-24 h-24 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600 mb-4 shadow-md">
                <svg class="absolute w-26 h-26 text-gray-400 -left-1 -bottom-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <h3 class="mb-1 text-xl font-bold text-gray-900 dark:text-white"><?= escape(isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'User') ?></h3>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <span class="bg-primary-100 text-primary-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800 mt-2 inline-block shadow-sm">
                    <?= escape(isset($_SESSION['user_role']) ? strtoupper($_SESSION['user_role']) : 'ROLE') ?>
                </span>
            </div>
        </div>

        <!-- Role-Specific Data Cards -->
        <?php if (($_SESSION['user_role'] ?? '') === 'client' && isset($profile_data) && $profile_data): ?>
            <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white border-b pb-2 dark:border-gray-700">Employment Details</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 font-medium text-xs uppercase">Full Name</span>
                        <span class="text-gray-900 dark:text-white font-semibold">
                            <?= escape(trim(($profile_data->first_name ?? '') . ' ' . ($profile_data->middle_name ? substr($profile_data->middle_name, 0, 1) . '. ' : '') . ($profile_data->surname ?? ''))) ?: '<span class="text-red-500 italic">Name matching PDS not found</span>' ?>
                        </span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 font-medium text-xs uppercase">Position</span>
                        <span class="text-gray-900 dark:text-white"><?= escape($profile_data->position_title ?? 'Unassigned') ?> <?= $profile_data->salary_grade ? '(SG ' . escape($profile_data->salary_grade) . ')' : '' ?></span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 font-medium text-xs uppercase">Department / Division</span>
                        <span class="text-gray-900 dark:text-white"><?= escape($profile_data->office_name ?? 'Unassigned') ?> <br> <span class="text-xs text-gray-500"><?= escape($profile_data->division_name ?? 'Unassigned') ?></span></span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 font-medium text-xs uppercase">Employment Type</span>
                        <span class="text-gray-900 dark:text-white"><?= escape(ucwords(str_replace('_', ' ', $profile_data->employment_type ?? 'Unknown'))) ?></span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 font-medium text-xs uppercase mt-4">PDS Status</span>
                        <?php 
                            $pdsStatus = strtolower((string)($profile_data->pds_status ?? 'missing'));
                            $statusClasses = [
                                'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                'submitted' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                'verified' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                'approved' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                'missing' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'
                            ];
                            $class = $statusClasses[$pdsStatus] ?? $statusClasses['missing'];
                        ?>
                        <span class="text-xs font-medium px-2.5 py-0.5 rounded <?= $class ?>"><?= escape(ucfirst($pdsStatus)) ?></span>
                    </div>
                </div>
            </div>
        <?php elseif (($_SESSION['user_role'] ?? '') === 'secretary' && isset($assigned_offices)): ?>
            <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white border-b pb-2 dark:border-gray-700">Assigned Offices</h3>
                <?php if (empty($assigned_offices)): ?>
                    <p class="text-sm text-gray-500 dark:text-gray-400 italic">No offices currently assigned to you for management.</p>
                <?php else: ?>
                    <ul class="space-y-2">
                        <?php foreach ($assigned_offices as $office): ?>
                            <li class="flex items-center text-sm text-gray-900 dark:text-white">
                                <i class="fa-solid fa-building text-primary-600 mr-2"></i>
                                <?= escape($office->office_name) ?>
                                <?php if ($office->office_code): ?>
                                    <span class="text-xs text-gray-500 ml-1">(<?= escape($office->office_code) ?>)</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Password Form -->
    <div class="xl:col-span-2">
        <div class="p-4 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <h3 class="mb-4 text-xl font-semibold dark:text-white">Change Password</h3>
            <form action="<?= url('profile/password') ?>" method="POST">
                <div class="grid grid-cols-6 gap-6">
                    <div class="col-span-6 sm:col-span-6">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Current password</label>
                        <input type="password" name="current_password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">New password</label>
                        <input type="password" name="new_password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm new password</label>
                        <input type="password" name="confirm_password" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                    </div>
                    
                    <div class="col-span-6 sm:col-full">
                        <hr class="h-px my-4 bg-gray-200 border-0 dark:bg-gray-700">
                        <button class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" type="submit">Update Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
