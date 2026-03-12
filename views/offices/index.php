<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Organigram Management</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage parent Offices and their nested Divisions.</p>
    </div>
    
    <div class="flex items-center space-x-3 text-sm">
        <button data-modal-target="addOfficeModal" data-modal-toggle="addOfficeModal" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg px-4 py-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 transition"><i class="fa-solid fa-building mr-2"></i> Add Office</button>
        <button data-modal-target="addDivisionModal" data-modal-toggle="addDivisionModal" class="text-white bg-primary-600 hover:bg-primary-700 font-medium rounded-lg px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 transition"><i class="fa-solid fa-network-wired mr-2"></i> Add Division</button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Overview: Offices -->
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Main Offices & Departments</h3>
        <?php 
        $officeRows = [];
        $officeModals = ''; // Collect modals to render at the bottom

        if (isset($offices) && count($offices) > 0) {
            foreach ($offices as $office) {
                $officeRows[] = [
                    '<div class="font-semibold">' . escape($office->office_name) . '</div>',
                    '<div class="font-mono text-gray-500 text-xs">' . escape($office->office_code) . '</div>',
                    '<div class="flex space-x-2">
                        <button data-modal-target="editOfficeModal-'.$office->id.'" data-modal-toggle="editOfficeModal-'.$office->id.'" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button data-modal-target="deleteOfficeModal-'.$office->id.'" data-modal-toggle="deleteOfficeModal-'.$office->id.'" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" title="Delete"><i class="fa-solid fa-trash"></i></button>
                    </div>'
                ];

                // Build Edit Modal
                ob_start();
                View::component('modal', [
                    'id' => 'editOfficeModal-' . $office->id,
                    'title' => 'Edit Office',
                    'body' => '
                        <form action="'.url('offices/update/'.$office->id).'" method="POST" class="space-y-4">
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Office Name</label>
                                <input type="text" name="office_name" value="'.escape($office->office_name).'" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Office Code</label>
                                <input type="text" name="office_code" value="'.escape($office->office_code).'" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            </div>
                            <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Update Office</button>
                        </form>
                    '
                ]);
                // Build Delete Modal
                View::component('modal', [
                    'id' => 'deleteOfficeModal-' . $office->id,
                    'title' => 'Confirm Deletion',
                    'body' => '
                        <div class="text-center">
                            <i class="fa-solid fa-circle-exclamation text-4xl text-red-600 mb-4"></i>
                            <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete <b>'.escape($office->office_name).'</b> and all linked divisions?</h3>
                            <form action="'.url('offices/delete/'.$office->id).'" method="POST" class="inline">
                                <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                    Yes, I\'m sure
                                </button>
                            </form>
                            <button data-modal-hide="deleteOfficeModal-'.$office->id.'" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">No, cancel</button>
                        </div>
                    '
                ]);
                $officeModals .= ob_get_clean();
            }
        } else {
            $officeRows[] = ['<div class="italic text-gray-500">No offices found.</div>', '', ''];
        }

        View::component('table', [
            'headers' => ['Office Name', 'Code', 'Actions'],
            'rows' => $officeRows
        ]); 
        ?>
    </div>

    <!-- Overview: Divisions -->
    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Sub-Divisions</h3>
        <?php 
        $divRows = [];
        $divModals = '';

        if (isset($divisions) && count($divisions) > 0) {
            foreach ($divisions as $div) {
                $divRows[] = [
                    '<div class="font-semibold">' . escape($div->division_name) . '</div>',
                    '<div class="text-sm text-gray-500">' . escape($div->office_name) . '</div>',
                    '<div class="font-mono text-gray-500 text-xs">' . escape($div->division_code) . '</div>',
                    '<div class="flex space-x-2">
                        <button data-modal-target="editDivisionModal-'.$div->id.'" data-modal-toggle="editDivisionModal-'.$div->id.'" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button data-modal-target="deleteDivisionModal-'.$div->id.'" data-modal-toggle="deleteDivisionModal-'.$div->id.'" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" title="Delete"><i class="fa-solid fa-trash"></i></button>
                    </div>'
                ];

                // Build Edit Modal
                ob_start();
                
                $editOfficeOptions = '';
                foreach ($offices as $optOffice) {
                    $selected = ($optOffice->id == $div->office_id) ? 'selected' : '';
                    $editOfficeOptions .= '<option value="'.escape($optOffice->id).'" '.$selected.'>'.escape($optOffice->office_name).'</option>';
                }

                View::component('modal', [
                    'id' => 'editDivisionModal-' . $div->id,
                    'title' => 'Edit Division',
                    'body' => '
                        <form action="'.url('divisions/update/'.$div->id).'" method="POST" class="space-y-4">
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Parent Office</label>
                                <select name="office_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                    '.$editOfficeOptions.'
                                </select>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Division Name</label>
                                <input type="text" name="division_name" value="'.escape($div->division_name).'" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Division Code</label>
                                <input type="text" name="division_code" value="'.escape($div->division_code).'" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                            </div>
                            <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Update Division</button>
                        </form>
                    '
                ]);
                // Build Delete Modal
                View::component('modal', [
                    'id' => 'deleteDivisionModal-' . $div->id,
                    'title' => 'Confirm Deletion',
                    'body' => '
                        <div class="text-center">
                            <i class="fa-solid fa-circle-exclamation text-4xl text-red-600 mb-4"></i>
                            <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete division <b>'.escape($div->division_name).'</b>?</h3>
                            <form action="'.url('divisions/delete/'.$div->id).'" method="POST" class="inline">
                                <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                    Yes, I\'m sure
                                </button>
                            </form>
                            <button data-modal-hide="deleteDivisionModal-'.$div->id.'" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">No, cancel</button>
                        </div>
                    '
                ]);
                $divModals .= ob_get_clean();
            }
        } else {
            $divRows[] = ['<div class="italic text-gray-500">No divisions found.</div>', '', '', ''];
        }

        View::component('table', [
            'headers' => ['Division Name', 'Parent Office', 'Code', 'Actions'],
            'rows' => $divRows
        ]); 
        ?>
    </div>

</div>

<!-- Modal: Add Office -->
<?php View::component('modal', [
    'id' => 'addOfficeModal',
    'title' => 'Create New Office',
    'body' => '
        <form action="'.url('offices/store').'" method="POST" class="space-y-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Office Name</label>
                <input type="text" name="office_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="e.g. Department of Environment" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Office Code</label>
                <input type="text" name="office_code" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="e.g. DENR" required>
            </div>
            <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Save Office</button>
        </form>
    '
]); ?>

<!-- Modal: Add Division -->
<?php 
$officeOptions = '';
if (isset($offices) && count($offices) > 0) {
    foreach ($offices as $office) {
        $officeOptions .= '<option value="'.escape($office->id).'">'.escape($office->office_name).'</option>';
    }
} else {
    $officeOptions = '<option disabled>Please create an Office first</option>';
}

View::component('modal', [
    'id' => 'addDivisionModal',
    'title' => 'Create New Division',
    'body' => '
        <form action="'.url('divisions/store').'" method="POST" class="space-y-4">
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Parent Office</label>
                <select name="office_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    '.$officeOptions.'
                </select>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Division Name</label>
                <input type="text" name="division_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="e.g. IT Division" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Division Code</label>
                <input type="text" name="division_code" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="e.g. ITD" required>
            </div>
            <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Save Division</button>
        </form>
    '
]); ?>

<!-- Render Generated Edit/Delete Action Modals -->
<?= $officeModals ?? '' ?>
<?= $divModals ?? '' ?>
