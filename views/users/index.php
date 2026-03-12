<div class="mb-4 flex justify-between items-center w-full">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">User Management</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage system access, roles, and reset passwords.</p>
    </div>
</div>

<?php if (!empty($message)): ?>
<div class="mb-4 rounded-lg border p-3 text-sm <?= (($status ?? '') === 'success') ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-700 dark:bg-gray-800 dark:text-green-300' : 'border-red-200 bg-red-50 text-red-700 dark:border-red-700 dark:bg-gray-800 dark:text-red-300' ?>">
    <?= escape($message) ?>
</div>
<?php endif; ?>

<div class="p-4 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5 dark:bg-gray-800 dark:border-gray-700">
    <div class="w-full mb-1">
        <div class="items-center justify-between block sm:flex md:divide-x md:divide-gray-100 dark:divide-gray-700">
            <div class="flex items-center mb-4 sm:mb-0">
                <form class="sm:pr-3" onsubmit="return false;">
                    <label for="users-search" class="sr-only">Search</label>
                    <div class="relative w-48 mt-1 sm:w-64 xl:w-96">
                        <input type="text" name="email" id="users-search" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search for users by email">
                    </div>
                </form>
            </div>
            <button type="button" data-modal-target="add-user-modal" data-modal-toggle="add-user-modal" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                <i class="fa-solid fa-plus mr-2"></i> Add New User
            </button>
        </div>
    </div>
</div>

<script>




document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('users-search');
    const tbody = document.querySelector('table tbody');
    if (!searchInput || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));
    const filterRows = function () {
        const q = searchInput.value.trim().toLowerCase();
        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    };

    searchInput.addEventListener('input', filterRows);
});
</script>

<!-- Add User Modal -->
<div class="fixed left-0 right-0 z-50 items-center justify-center hidden overflow-x-hidden overflow-y-auto top-4 md:inset-0 h-modal sm:h-full" id="add-user-modal" tabindex="-1" aria-hidden="true">
    <div class="relative w-full h-full max-w-2xl px-4 md:h-auto">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                <h3 class="text-xl font-semibold dark:text-white">
                    Add New User
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-hide="add-user-modal">
                    <i class="fa-solid fa-xmark w-5 h-5 text-lg"></i>  
                </button>
            </div>
            <div class="p-6 space-y-6">
                <form action="<?= url('users/store') ?>" method="POST">
                    <div class="grid grid-cols-6 gap-6">
                        <div class="col-span-6">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email Address</label>
                            <input type="email" name="email" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="user@hrpro.gov.ph" required>
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Default Password</label>
                            <input type="text" name="password" value="password123" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400" readonly>
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">System Role</label>
                            <select name="role" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                <option value="admin">Admin</option>
                                <option value="secretary">Secretary</option>
                                <option value="client" selected>Client / Employee</option>
                            </select>
                        </div>
                        <div class="col-span-6 sm:col-span-6">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Account Status</label>
                            <select name="status" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="items-center p-6 border-t border-gray-200 rounded-b dark:border-gray-700 mt-5 -mx-6 -mb-6">
                        <button class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" type="submit">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="flex flex-col">
    <div class="overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <div class="overflow-hidden shadow">
                <table class="min-w-full divide-y divide-gray-200 table-fixed dark:divide-gray-600">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">User Email</th>
                            <th scope="col" class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">Created At</th>
                            <th scope="col" class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">Role</th>
                            <th scope="col" class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">Status</th>
                            <th scope="col" class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        <?php if(!empty($users)): ?>
                            <?php foreach($users as $user): ?>
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                        <div class="text-base font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($user->email) ?></div>
                                    </td>
                                    <td class="p-4 text-base font-medium text-gray-900 whitespace-nowrap dark:text-white"><?= date('M d, Y', strtotime($user->created_at)) ?></td>
                                    <td class="p-4 text-base font-medium text-gray-900 whitespace-nowrap dark:text-white uppercase"><?= htmlspecialchars($user->role) ?></td>
                                    <td class="p-4 text-base font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <?php if($user->status == 'active'): ?>
                                            <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md dark:bg-green-900 dark:text-green-300">Active</span>
                                        <?php else: ?>
                                            <span class="bg-red-100 text-red-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md dark:bg-red-900 dark:text-red-300">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 space-x-2 whitespace-nowrap">
                                        <button type="button" data-modal-target="edit-user-modal-<?= $user->id ?>" data-modal-toggle="edit-user-modal-<?= $user->id ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
                                        </button>
                                        <button type="button" data-modal-target="reset-user-modal-<?= $user->id ?>" data-modal-toggle="reset-user-modal-<?= $user->id ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-amber-600 hover:bg-amber-700 focus:ring-4 focus:ring-amber-300 dark:bg-amber-600 dark:hover:bg-amber-700 dark:focus:ring-amber-800">
                                            <i class="fa-solid fa-key mr-2"></i> Reset
                                        </button>
                                        <button type="button" data-modal-target="delete-user-modal-<?= $user->id ?>" data-modal-toggle="delete-user-modal-<?= $user->id ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
                                            <i class="fa-solid fa-trash mr-2"></i> Delete
                                        </button>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="fixed left-0 right-0 z-50 items-center justify-center hidden overflow-x-hidden overflow-y-auto top-4 md:inset-0 h-modal sm:h-full" id="edit-user-modal-<?= $user->id ?>" tabindex="-1" aria-hidden="true">
                                    <div class="relative w-full h-full max-w-2xl px-4 md:h-auto">
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                            <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                                                <h3 class="text-xl font-semibold dark:text-white">
                                                    Edit User Profile
                                                </h3>
                                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-hide="edit-user-modal-<?= $user->id ?>">
                                                    <i class="fa-solid fa-xmark w-5 h-5 text-lg"></i>  
                                                </button>
                                            </div>
                                            <div class="p-6 space-y-6">
                                                <form action="<?= url('users/update/'.$user->id) ?>" method="POST">
                                                    <div class="grid grid-cols-6 gap-6">
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Account Email</label>
                                                            <input type="text" value="<?= htmlspecialchars($user->email) ?>" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" disabled>
                                                        </div>
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">System Role</label>
                                                            <select name="role" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                                                <option value="admin" <?= $user->role == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                                <option value="secretary" <?= $user->role == 'secretary' ? 'selected' : '' ?>>Secretary</option>
                                                                <option value="client" <?= $user->role == 'client' ? 'selected' : '' ?>>Client / Employee</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Account Status</label>
                                                            <select name="status" class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                                                <option value="active" <?= $user->status == 'active' ? 'selected' : '' ?>>Active</option>
                                                                <option value="inactive" <?= $user->status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="items-center p-6 border-t border-gray-200 rounded-b dark:border-gray-700 mt-5">
                                                        <button class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800" type="submit">Save Updates</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reset Password Modal -->
                                <div class="fixed left-0 right-0 z-50 items-center justify-center hidden overflow-x-hidden overflow-y-auto top-4 md:inset-0 h-modal sm:h-full" id="reset-user-modal-<?= $user->id ?>" tabindex="-1" aria-hidden="true">
                                    <div class="relative w-full h-full max-w-md px-4 md:h-auto">
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                            <div class="flex justify-end p-2">
                                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white" data-modal-hide="reset-user-modal-<?= $user->id ?>">
                                                    <i class="fa-solid fa-xmark w-5 h-5 text-lg"></i>
                                                </button>
                                            </div>
                                            <div class="p-6 pt-0 text-center">
                                                <i class="fa-solid fa-key text-5xl text-gray-400 dark:text-gray-500 mb-4 block"></i>
                                                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to reset the password for <b><?= htmlspecialchars($user->email) ?></b>?</h3>
                                                <p class="mb-5 text-sm text-gray-500 dark:text-gray-400">The password will be reset to the default system password.</p>
                                                
                                                <form action="<?= url('users/reset-password/'.$user->id) ?>" method="POST" class="inline">
                                                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2 dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                        Yes, reset it
                                                    </button>
                                                </form>
                                                <button data-modal-hide="reset-user-modal-<?= $user->id ?>" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-gray-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600">No, cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete User Modal -->
                                <div class="fixed left-0 right-0 z-50 items-center justify-center hidden overflow-x-hidden overflow-y-auto top-4 md:inset-0 h-modal sm:h-full" id="delete-user-modal-<?= $user->id ?>" tabindex="-1" aria-hidden="true">
                                    <div class="relative w-full h-full max-w-md px-4 md:h-auto">
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                            <div class="flex justify-end p-2">
                                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white" data-modal-hide="delete-user-modal-<?= $user->id ?>">
                                                    <i class="fa-solid fa-xmark w-5 h-5 text-lg"></i>
                                                </button>
                                            </div>
                                            <div class="p-6 pt-0 text-center">
                                                <i class="fa-solid fa-circle-exclamation text-5xl text-red-500 dark:text-red-400 mb-4 block"></i>
                                                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to permanently delete <b><?= htmlspecialchars($user->email) ?></b>?</h3>
                                                <p class="mb-5 text-sm text-red-500">Warning: Attempting to delete this user might fail if they have tied Employee data in other tables. It is recommended to simply change their Status to Inactive instead.</p>
                                                
                                                <form action="<?= url('users/delete/'.$user->id) ?>" method="POST" class="inline">
                                                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2 dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                        Yes, delete user
                                                    </button>
                                                </form>
                                                <button data-modal-hide="delete-user-modal-<?= $user->id ?>" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-gray-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600">No, cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">No users found in the system.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
