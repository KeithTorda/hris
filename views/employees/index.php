<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Employee Roster</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage personnel records, service histories, and assign offices.</p>
    </div>
    
    <div class="flex items-center space-x-3">
        <a href="<?= url('employees/create') ?>" class="text-white bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 transition-colors shadow-sm inline-flex items-center">
            <i class="fa-solid fa-user-plus mr-2"></i> Register New Employee
        </a>
        <a href="<?= url('employees/export') ?>" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 transition flex items-center">
            <i class="fa-solid fa-download mr-2"></i> Export Data
        </a>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
        <i class="fa-solid fa-circle-check mr-2"></i><?= escape($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
    <!-- Table Controls -->
    <div class="items-center justify-between block sm:flex md:divide-x md:divide-gray-100 dark:divide-gray-700 mb-4">
        <div class="flex items-center mb-4 sm:mb-0">
            <form class="sm:pr-3" onsubmit="return false;">
                <label for="employees-search" class="sr-only">Search</label>
                <div class="relative w-48 mt-1 sm:w-64 xl:w-96">
                    <input type="text" name="email" id="employees-search" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search by name or ID">
                </div>
            </form>
            <div class="flex items-center w-full sm:justify-end">
                <div class="flex pl-2 space-x-1">
                    <button id="employees-reset-search" type="button" class="inline-flex justify-center p-1 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white" title="Reset search">
                        <i class="fa-solid fa-gear text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Wrapping component usage for advanced tables -->
    <?php 
    $employeeModals = ''; // Collect modals to render at the bottom

    // --- PENDING USERS TABLE (ADMIN ONLY) ---
    if (isset($pending_users) && count($pending_users) > 0) {
        $pendingRows = [];
        foreach ($pending_users as $pUser) {
            $emailHtml = '<div class="text-sm font-semibold text-gray-900 dark:text-white">' . escape($pUser->email) . '</div>';
            $dateHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . escape(date('M d, Y', strtotime($pUser->created_at))) . '</div>';
            $statusHtml = '<span class="px-2.5 py-0.5 text-xs font-medium rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Pending</span>';
            
            $actionHtml = '
                <form action="'.url('employees/approve-pending/'.$pUser->user_id).'" method="POST">
                    <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-green-600 hover:bg-green-700 text-white shadow-sm flex items-center font-medium transition-colors">
                        <i class="fa-solid fa-check mr-1.5"></i> Approve
                    </button>
                </form>
            ';

            $pendingRows[] = [$emailHtml, $dateHtml, $statusHtml, $actionHtml];
        }

        echo '<div class="mb-8 border border-yellow-200 bg-yellow-50 rounded-lg dark:bg-gray-800 dark:border-yellow-900 overflow-hidden">';
        echo '<div class="p-4 border-b border-yellow-200 dark:border-yellow-900 bg-yellow-100/50 dark:bg-yellow-900/20"><h2 class="text-lg font-semibold text-yellow-800 dark:text-yellow-400"><i class="fa-solid fa-user-clock mr-2"></i>Pending Registrations</h2><p class="text-sm text-yellow-700 dark:text-yellow-500 mt-1">These users have registered and are waiting for admin approval before they can log in.</p></div>';
        echo getTableComponent(
            ['Email Address', 'Registration Date', 'Account Status', 'Action'],
            $pendingRows
        );
        echo '</div>';
    }
    // --- END PENDING USERS ---

    $tableRows = [];

    if (isset($employees) && count($employees) > 0) {
        foreach ($employees as $emp) {
            $nameHtml = '
                <div class="flex items-center space-x-3">
                    <img class="w-8 h-8 rounded-full" src="https://ui-avatars.com/api/?name=' . urlencode($emp->first_name . '+' . $emp->surname) . '&background=random" alt="Avatar">
                    <div>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">' . escape($emp->first_name . ' ' . $emp->surname) . '</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">' . escape($emp->employee_no ?? 'Pending') . '</div>
                    </div>
                </div>
            ';

            $officeHtml = '<div class="text-sm font-medium text-gray-900 dark:text-white">' . escape($emp->office_name ?? 'Unassigned') . '</div>';
            $positionHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . escape($emp->position_title ?? 'Unassigned') . '</div>';
            
            $typeClass = $emp->employment_type === 'permanent' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
            $typeHtml = '<span class="px-2.5 py-0.5 text-xs font-medium rounded ' . $typeClass . '">' . escape(ucfirst($emp->employment_type ?? 'N/A')) . '</span>';

            $pdsStatus = strtolower((string)($emp->pds_status ?? 'draft'));
            $pdsStatusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
            if ($pdsStatus === 'submitted') $pdsStatusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300';
            if ($pdsStatus === 'verified') $pdsStatusClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300';
            if ($pdsStatus === 'approved') $pdsStatusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300';
            if ($pdsStatus === 'locked') $pdsStatusClass = 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300';
            $pdsStatusHtml = '<span class="px-2.5 py-0.5 text-xs font-medium rounded '.$pdsStatusClass.'">'.escape(ucfirst($pdsStatus)).'</span>';

            $pdsWorkflowHtml = '<div class="flex gap-1">';
            if (hasRole(['admin', 'secretary']) && $pdsStatus === 'submitted') {
                $pdsWorkflowHtml .= '<form action="'.url('employees/pds/verify/'.$emp->id).'" method="POST"><button type="submit" class="text-xs px-2 py-1 rounded bg-blue-600 text-white">Verify</button></form>';
            }
            if (hasRole('admin') && $pdsStatus === 'verified') {
                $pdsWorkflowHtml .= '<form action="'.url('employees/pds/approve/'.$emp->id).'" method="POST"><button type="submit" class="text-xs px-2 py-1 rounded bg-green-600 text-white">Approve</button></form>';
            }
            if (hasRole('admin') && $pdsStatus === 'approved') {
                $pdsWorkflowHtml .= '<form action="'.url('employees/pds/lock/'.$emp->id).'" method="POST"><button type="submit" class="text-xs px-2 py-1 rounded bg-purple-600 text-white">Lock</button></form>';
            }
            if ($pdsWorkflowHtml === '<div class="flex gap-1">') {
                $pdsWorkflowHtml .= '<span class="text-xs text-gray-500">No action</span>';
            }
            $pdsWorkflowHtml .= '</div>';
            
            $actionHtml = '
                <div class="flex space-x-2">
                    <button data-modal-target="viewPdsModal-'.$emp->id.'" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="View PDS Summary"><i class="fa-solid fa-eye"></i></button>
                    <a href="'.url('employees/edit/'.(int)$emp->id).'" class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-400 dark:hover:text-emerald-300" title="Edit Employee PDS">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a href="'.url('employees/print-pds/'.(int)$emp->id).'" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="Print Official CSC Form 212">
                        <i class="fa-solid fa-print"></i>
                    </a>
                    <button data-modal-target="assignEmployeeModal-'.$emp->id.'" data-modal-toggle="assignEmployeeModal-'.$emp->id.'" class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300" title="Assign Structure"><i class="fa-solid fa-sitemap"></i></button>
                    <a href="'.url('service-records?employee_id='.(int)$emp->id).'" class="text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 dark:hover:text-yellow-300" title="Service Record">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </a>
                    <button data-modal-target="deleteEmployeeModal-'.$emp->id.'" data-modal-toggle="deleteEmployeeModal-'.$emp->id.'" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" title="Deactivate"><i class="fa-solid fa-ban"></i></button>
                </div>
            ';

            $tableRows[] = [$nameHtml, $officeHtml, $positionHtml, $typeHtml, $pdsStatusHtml, $pdsWorkflowHtml, $actionHtml];

            // Build Assign Modal (Keeping this per-employee for now as it contains specific select options)
            ob_start();
            $officeOptions = '';
            foreach (($offices ?? []) as $office) {
                $selected = ((int)$office->id === (int)($emp->office_id ?? 0)) ? 'selected' : '';
                $officeOptions .= '<option value="'.(int)$office->id.'" '.$selected.'>'.escape($office->office_name).'</option>';
            }

            $divisionOptions = '';
            foreach (($divisions ?? []) as $division) {
                $selected = ((int)$division->id === (int)($emp->division_id ?? 0)) ? 'selected' : '';
                $divisionOptions .= '<option value="'.(int)$division->id.'" '.$selected.'>'.escape($division->division_name.' - '.$division->office_name).'</option>';
            }

            $positionOptions = '';
            foreach (($positions ?? []) as $position) {
                $selected = ((int)$position->id === (int)($emp->position_id ?? 0)) ? 'selected' : '';
                $positionOptions .= '<option value="'.(int)$position->id.'" '.$selected.'>'.escape($position->position_title.' (SG '.$position->salary_grade.')').'</option>';
            }

            View::component('modal', [
                'id' => 'assignEmployeeModal-' . $emp->id,
                'title' => 'Assign Office / Division / Position',
                'body' => '
                    <form action="'.url('employees/assign/'.$emp->id).'" method="POST" class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Office</label>
                            <select name="office_id" class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>'.$officeOptions.'</select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Division</label>
                            <select name="division_id" class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>'.$divisionOptions.'</select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Position</label>
                            <select name="position_id" class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>'.$positionOptions.'</select>
                        </div>
                        <button type="submit" class="w-full text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-5 py-2.5">Save Assignment</button>
                    </form>
                '
            ]);
            
            // Build Deactivation Modal
            View::component('modal', [
                'id' => 'deleteEmployeeModal-' . $emp->id,
                'title' => 'Confirm Deactivation',
                'body' => '
                    <div class="text-center">
                        <i class="fa-solid fa-user-slash text-4xl text-red-600 mb-4"></i>
                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to deactivate <b>'.escape($emp->first_name . ' ' . $emp->surname).'</b>?</h3>
                        <p class="text-sm text-orange-600 dark:text-orange-400 font-medium mb-4"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Their account will be disabled and they will appear under Deactivated Accounts. You can reactivate them later.</p>
                        <form action="'.url('employees/deactivate/'.$emp->id).'" method="POST" class="inline">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                <i class="fa-solid fa-user-slash mr-2"></i> Deactivate Employee
                            </button>
                        </form>
                        <button data-modal-hide="deleteEmployeeModal-'.$emp->id.'" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Cancel</button>
                    </div>
                '
            ]);
            
            $employeeModals .= ob_get_clean();
        }
    }

    View::component('table', [
        'headers' => ['Employee', 'Office / Department', 'Position', 'Employment', 'PDS Status', 'PDS Workflow', 'Actions'],
        'rows' => $tableRows
    ]); 
    ?>
</div>

<!-- Global PDS Summary Modal -->
<div id="pdsSummaryModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-[60] hidden w-full p-4 overflow-x-hidden overflow-y-auto h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-4xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-xl shadow dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                    Personal Data Sheet Summary
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="pdsSummaryModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-6 space-y-6" id="pdsSummaryContent">
                <div class="flex justify-center py-10">
                    <div class="flex items-center space-x-2 text-gray-500 dark:text-gray-400">
                        <i class="fa-solid fa-spinner fa-spin text-2xl"></i>
                        <span>Loading information...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Render Generated Modals -->
<?= $employeeModals ?? '' ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Global PDS Summary Modal Logic ---
    const pdsModal = document.getElementById('pdsSummaryModal');
    const pdsContent = document.getElementById('pdsSummaryContent');
    let flowbiteModal = null;

    if (pdsModal && pdsContent) {
        // Initialize Flowbite Modal instance once if available
        if (window.Modal) {
            flowbiteModal = new Modal(pdsModal, {
                backdrop: 'dynamic',
                closable: true,
                onHide: () => {
                    // Optional: clear content on hide to ensure fresh load next time
                    // pdsContent.innerHTML = '...'; 
                }
            });
        }

        // We use event delegation for the eye buttons
        document.body.addEventListener('click', async function(e) {
            const btn = e.target.closest('[data-modal-target^="viewPdsModal-"]');
            if (btn) {
                e.preventDefault();
                const empId = btn.getAttribute('data-modal-target').replace('viewPdsModal-', '');
                
                // Show loading state
                pdsContent.innerHTML = `
                    <div class="flex justify-center py-20">
                        <div class="flex flex-col items-center space-y-4">
                            <i class="fa-solid fa-spinner fa-spin text-4xl text-primary-600"></i>
                            <span class="text-gray-500 dark:text-gray-400 font-medium tracking-wide">Fetching detailed records...</span>
                        </div>
                    </div>
                `;
                
                // Toggle Modal
                if (flowbiteModal) {
                    flowbiteModal.show();
                } else {
                    pdsModal.classList.remove('hidden');
                    pdsModal.classList.add('flex');
                }

                try {
                    const res = await fetch(`<?= url('employees/pds-summary/') ?>${empId}`);
                    if (!res.ok) throw new Error('Failed to fetch');
                    const html = await res.text();
                    pdsContent.innerHTML = html;
                    
                    // Re-initialize any custom scripts in the loaded HTML (like tabs)
                    const scripts = pdsContent.querySelectorAll('script');
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                } catch (err) {
                    pdsContent.innerHTML = `<div class="p-4 text-red-600 text-center">Error loading summary. Please try again.</div>`;
                    console.error(err);
                }
            }
        });

        // Close logic
        const closeBtns = pdsModal.querySelectorAll('[data-modal-hide="pdsSummaryModal"]');
        closeBtns.forEach(btn => {
            btn.onclick = (e) => {
                e.preventDefault();
                if (flowbiteModal) {
                    flowbiteModal.hide();
                } else {
                    pdsModal.classList.add('hidden');
                    pdsModal.classList.remove('flex');
                }
            };
        });
    }

    // --- Search Logic ---
    const searchInput = document.getElementById('employees-search');
    const resetBtn = document.getElementById('employees-reset-search');
    const table = document.querySelector('table');
    if (!searchInput || !table) return;

    const rows = Array.from(table.querySelectorAll('tbody tr'));
    const filterRows = function () {
        const q = searchInput.value.trim().toLowerCase();
        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    };

    searchInput.addEventListener('input', filterRows);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterRows();
            searchInput.focus();
        });
    }
});

async function startPdsEdit(empId) {
    const pdsContent = document.getElementById('pdsSummaryContent');
    if (!pdsContent) return;
    
    pdsContent.innerHTML = `
        <div class="flex justify-center py-20">
            <div class="flex flex-col items-center space-y-4">
                <i class="fa-solid fa-spinner fa-spin text-4xl text-primary-600"></i>
                <span class="text-gray-500 dark:text-gray-400 font-medium tracking-wide">Loading Edit Form...</span>
            </div>
        </div>
    `;
    
    try {
        const res = await fetch(`<?= url('employees/edit/') ?>${empId}?ajax=true`);
        if (!res.ok) throw new Error('Failed to load edit form');
        const html = await res.text();
        pdsContent.innerHTML = html;
        
        const scripts = pdsContent.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
            newScript.appendChild(document.createTextNode(oldScript.innerHTML));
            if (oldScript.parentNode) oldScript.parentNode.replaceChild(newScript, oldScript);
        });
    } catch (err) {
        pdsContent.innerHTML = `<div class="p-4 text-red-600 text-center">Error loading form. Please try again.</div>`;
        console.error(err);
    }
}
</script>
