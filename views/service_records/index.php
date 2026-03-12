<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Service Records</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Encode monthly service to compute earned leave credits.</p>
    </div>
    <?php if (hasRole('admin')): ?>
    <button data-modal-target="addServiceRecordModal" data-modal-toggle="addServiceRecordModal" class="text-white bg-primary-600 hover:bg-primary-700 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
        <i class="fa-solid fa-plus mr-2"></i> Add Service Record
    </button>
    <?php endif; ?>
</div>

<?php
$rows = [];
$rowModals = '';
foreach (($records ?? []) as $row) {
    $employeeName = trim(($row->first_name ?? '') . ' ' . ($row->surname ?? ''));
    if ($employeeName === '') {
        $employeeName = $row->employee_no;
    }
    $actions = '<div class="flex gap-2">';
    if (hasRole('admin')) {
        $actions .= '<button data-modal-target="editServiceRecordModal-'.(int)$row->id.'" data-modal-toggle="editServiceRecordModal-'.(int)$row->id.'" class="text-blue-600 hover:text-blue-800"><i class="fa-solid fa-pen"></i></button>';
        $actions .= '<form action="' . url('service-records/delete/' . (int)$row->id) . '" method="POST"><button type="submit" class="text-red-600 hover:text-red-800"><i class="fa-solid fa-trash"></i></button></form>';
    } else {
        $actions .= '<span class="text-xs text-gray-500 italic">View Only</span>';
    }
    $actions .= '</div>';

    $rows[] = [
        escape($employeeName),
        escape($row->month . '/' . $row->year),
        escape($row->days_present),
        escape($row->leave_without_pay),
        escape(number_format($row->computed_leave_earned, 3)),
        $actions
    ];

    $employeeOptionsForEdit = '';
    foreach (($employees ?? []) as $emp) {
        $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->surname ?? ''));
        if ($empName === '') {
            $empName = $emp->employee_no;
        }
        $selected = ((int)$emp->id === (int)$row->employee_id) ? 'selected' : '';
        $employeeOptionsForEdit .= '<option value="' . (int)$emp->id . '" ' . $selected . '>' . escape($empName) . ' (' . escape($emp->employee_no) . ')</option>';
    }

    ob_start();
    View::component('modal', [
        'id' => 'editServiceRecordModal-' . (int)$row->id,
        'title' => 'Edit Service Record',
        'body' => '
            <form action="' . url('service-records/update/' . (int)$row->id) . '" method="POST" class="space-y-4">
                <select name="employee_id" class="w-full p-2.5 border rounded-lg" required>' . $employeeOptionsForEdit . '</select>
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" name="month" min="1" max="12" class="w-full p-2.5 border rounded-lg" value="' . escape($row->month) . '" required>
                    <input type="number" name="year" min="2000" class="w-full p-2.5 border rounded-lg" value="' . escape($row->year) . '" required>
                </div>
                <input type="number" step="0.01" name="days_present" class="w-full p-2.5 border rounded-lg" value="' . escape($row->days_present) . '" required>
                <input type="number" step="0.01" name="leave_without_pay" class="w-full p-2.5 border rounded-lg" value="' . escape($row->leave_without_pay) . '">
                <button type="submit" class="w-full px-4 py-2.5 bg-primary-600 text-white rounded-lg">Update Record</button>
            </form>
        '
    ]);
    $rowModals .= ob_get_clean();
}
?>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <?php View::component('table', [
        'headers' => ['Employee', 'Month/Year', 'Days Present', 'LWOP', 'Leave Earned', 'Actions'],
        'rows' => $rows
    ]); ?>
</div>

<?php if (hasRole('admin')): ?>
<?php
$employeeOptions = '';
foreach (($employees ?? []) as $emp) {
    $name = trim(($emp->first_name ?? '') . ' ' . ($emp->surname ?? ''));
    if ($name === '') {
        $name = $emp->employee_no;
    }
    $selected = ((int)$emp->id === (int)($selected_employee_id ?? 0)) ? 'selected' : '';
    $employeeOptions .= '<option value="' . (int)$emp->id . '" ' . $selected . '>' . escape($name) . ' (' . escape($emp->employee_no) . ')</option>';
}

View::component('modal', [
    'id' => 'addServiceRecordModal',
    'title' => 'Add Service Record',
    'body' => '
        <form action="' . url('service-records/store') . '" method="POST" class="space-y-4">
            <select name="employee_id" class="w-full p-2.5 border rounded-lg" required>' . $employeeOptions . '</select>
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="month" min="1" max="12" class="w-full p-2.5 border rounded-lg" placeholder="Month" required>
                <input type="number" name="year" min="2000" class="w-full p-2.5 border rounded-lg" placeholder="Year" required>
            </div>
            <input type="number" step="0.01" name="days_present" class="w-full p-2.5 border rounded-lg" placeholder="Days Present" required>
            <input type="number" step="0.01" name="leave_without_pay" class="w-full p-2.5 border rounded-lg" placeholder="Leave Without Pay" value="0">
            <button type="submit" class="w-full px-4 py-2.5 bg-primary-600 text-white rounded-lg">Save and Compute</button>
        </form>
    '
]);
?>

<?= $rowModals ?>
<?php endif; ?>
