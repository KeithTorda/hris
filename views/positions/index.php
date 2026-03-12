<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Positions</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage plantilla and employment classifications.</p>
    </div>
    <button data-modal-target="addPositionModal" data-modal-toggle="addPositionModal" class="text-white bg-primary-600 hover:bg-primary-700 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
        <i class="fa-solid fa-plus mr-2"></i> Add Position
    </button>
</div>

<?php
$rows = [];
$modals = '';
foreach (($positions ?? []) as $pos) {
    $rows[] = [
        escape($pos->position_title),
        escape($pos->item_number ?? '-'),
        escape($pos->salary_grade),
        escape(ucfirst($pos->employment_type)),
        '<div class="flex gap-2">
            <button data-modal-target="editPositionModal-' . (int)$pos->id . '" data-modal-toggle="editPositionModal-' . (int)$pos->id . '" class="text-blue-600 hover:text-blue-800"><i class="fa-solid fa-pen"></i></button>
            <button data-modal-target="deletePositionModal-' . (int)$pos->id . '" data-modal-toggle="deletePositionModal-' . (int)$pos->id . '" class="text-red-600 hover:text-red-800"><i class="fa-solid fa-trash"></i></button>
        </div>'
    ];

    ob_start();
    View::component('modal', [
        'id' => 'editPositionModal-' . (int)$pos->id,
        'title' => 'Edit Position',
        'body' => '
            <form action="' . url('positions/update/' . (int)$pos->id) . '" method="POST" class="space-y-4">
                <input type="text" name="position_title" value="' . escape($pos->position_title) . '" class="w-full p-2.5 border rounded-lg" required>
                <input type="text" name="item_number" value="' . escape($pos->item_number ?? '') . '" class="w-full p-2.5 border rounded-lg" placeholder="Item Number">
                <input type="number" name="salary_grade" value="' . escape($pos->salary_grade) . '" class="w-full p-2.5 border rounded-lg" required>
                <select name="employment_type" class="w-full p-2.5 border rounded-lg">
                    <option value="permanent" ' . ($pos->employment_type === 'permanent' ? 'selected' : '') . '>Permanent</option>
                    <option value="contractual" ' . ($pos->employment_type === 'contractual' ? 'selected' : '') . '>Contractual</option>
                    <option value="casual" ' . ($pos->employment_type === 'casual' ? 'selected' : '') . '>Casual</option>
                    <option value="job_order" ' . ($pos->employment_type === 'job_order' ? 'selected' : '') . '>Job Order</option>
                </select>
                <button type="submit" class="w-full px-4 py-2.5 bg-primary-600 text-white rounded-lg">Update</button>
            </form>
        '
    ]);
    View::component('modal', [
        'id' => 'deletePositionModal-' . (int)$pos->id,
        'title' => 'Delete Position',
        'body' => '
            <form action="' . url('positions/delete/' . (int)$pos->id) . '" method="POST" class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-300">Delete this position record?</p>
                <button type="submit" class="w-full px-4 py-2.5 bg-red-600 text-white rounded-lg">Delete</button>
            </form>
        '
    ]);
    $modals .= ob_get_clean();
}
?>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <?php View::component('table', [
        'headers' => ['Position', 'Item No.', 'Salary Grade', 'Employment Type', 'Actions'],
        'rows' => $rows
    ]); ?>
</div>

<?php
View::component('modal', [
    'id' => 'addPositionModal',
    'title' => 'Add Position',
    'body' => '
        <form action="' . url('positions/store') . '" method="POST" class="space-y-4">
            <input type="text" name="position_title" class="w-full p-2.5 border rounded-lg" placeholder="Position Title" required>
            <input type="text" name="item_number" class="w-full p-2.5 border rounded-lg" placeholder="Item Number">
            <input type="number" name="salary_grade" class="w-full p-2.5 border rounded-lg" placeholder="Salary Grade" required>
            <select name="employment_type" class="w-full p-2.5 border rounded-lg">
                <option value="permanent">Permanent</option>
                <option value="contractual">Contractual</option>
                <option value="casual">Casual</option>
                <option value="job_order">Job Order</option>
            </select>
            <button type="submit" class="w-full px-4 py-2.5 bg-primary-600 text-white rounded-lg">Save Position</button>
        </form>
    '
]);
?>

<?= $modals ?>

