<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Deactivated Accounts</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Employees who have been deactivated. You may reactivate them if needed.</p>
    </div>
    <div class="flex items-center space-x-3">
        <a href="<?= url('employees') ?>" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 transition flex items-center">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Active Roster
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
    <!-- Search -->
    <div class="items-center justify-between block sm:flex md:divide-x md:divide-gray-100 dark:divide-gray-700 mb-4">
        <div class="flex items-center mb-4 sm:mb-0">
            <form class="sm:pr-3" onsubmit="return false;">
                <label for="separated-search" class="sr-only">Search</label>
                <div class="relative w-48 mt-1 sm:w-64 xl:w-96">
                    <input type="text" id="separated-search" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search by name, ID, or office">
                </div>
            </form>
        </div>
        <div class="flex items-center">
            <span class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fa-solid fa-user-slash mr-1"></i> <?= count($employees ?? []) ?> deactivated account(s)
            </span>
        </div>
    </div>

    <?php
    $tableRows = [];
    $reactivateModals = '';

    if (isset($employees) && count($employees) > 0) {
        foreach ($employees as $emp) {
            $nameHtml = '
                <div class="flex items-center space-x-3">
                    <img class="w-8 h-8 rounded-full opacity-60" src="https://ui-avatars.com/api/?name=' . urlencode(($emp->first_name ?? '') . '+' . ($emp->surname ?? '')) . '&background=6b7280&color=fff" alt="Avatar">
                    <div>
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">' . escape(($emp->first_name ?? '') . ' ' . ($emp->surname ?? '')) . '</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">' . escape($emp->employee_no ?? 'N/A') . '</div>
                    </div>
                </div>
            ';

            $officeHtml = '<div class="text-sm font-medium text-gray-900 dark:text-white">' . escape($emp->office_name ?? 'Unassigned') . '</div>';
            $positionHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . escape($emp->position_title ?? 'Unassigned') . '</div>';

            $dateHired = $emp->created_at ?? null;
            $dateHiredHtml = '<div class="text-sm text-gray-500 dark:text-gray-400">' . ($dateHired ? date('M d, Y', strtotime($dateHired)) : 'N/A') . '</div>';

            $dateSeparated = $emp->date_separated ?? null;
            $dateSeparatedHtml = '<div class="text-sm font-medium text-red-600 dark:text-red-400">' . ($dateSeparated ? date('M d, Y', strtotime($dateSeparated)) : 'N/A') . '</div>';

            $status = strtolower($emp->employment_status ?? 'resigned');
            $statusColors = [
                'resigned' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                'retired' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300',
                'terminated' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300',
            ];
            $statusClass = $statusColors[$status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
            $statusHtml = '<span class="px-2.5 py-0.5 text-xs font-medium rounded ' . $statusClass . '">' . escape(ucfirst($status)) . '</span>';

            $actionHtml = '
                <div class="flex space-x-2">
                    <button data-modal-target="reactivateModal-'.$emp->id.'" data-modal-toggle="reactivateModal-'.$emp->id.'" class="text-xs px-3 py-1.5 rounded-lg bg-green-600 hover:bg-green-700 text-white shadow-sm flex items-center font-medium transition-colors" title="Reactivate">
                        <i class="fa-solid fa-rotate-left mr-1.5"></i> Reactivate
                    </button>
                </div>
            ';

            $tableRows[] = [$nameHtml, $officeHtml, $positionHtml, $dateHiredHtml, $dateSeparatedHtml, $statusHtml, $actionHtml];

            // Build Reactivate Confirmation Modal
            ob_start();
            View::component('modal', [
                'id' => 'reactivateModal-' . $emp->id,
                'title' => 'Confirm Reactivation',
                'body' => '
                    <div class="text-center">
                        <i class="fa-solid fa-user-check text-4xl text-green-600 mb-4"></i>
                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to reactivate <b>'.escape(($emp->first_name ?? '') . ' ' . ($emp->surname ?? '')).'</b>?</h3>
                        <p class="text-sm text-blue-600 dark:text-blue-400 font-medium mb-4"><i class="fa-solid fa-info-circle mr-1"></i> This will restore their employee status to active and re-enable their login access.</p>
                        <form action="'.url('employees/reactivate/'.$emp->id).'" method="POST" class="inline">
                            <button type="submit" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center me-2">
                                <i class="fa-solid fa-rotate-left mr-2"></i> Reactivate Employee
                            </button>
                        </form>
                        <button data-modal-hide="reactivateModal-'.$emp->id.'" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Cancel</button>
                    </div>
                '
            ]);
            $reactivateModals .= ob_get_clean();
        }
    }

    View::component('table', [
        'headers' => ['Employee', 'Office', 'Position', 'Date Hired', 'Date Separated', 'Status', 'Actions'],
        'rows' => $tableRows
    ]);
    ?>
</div>

<!-- Render Reactivation Modals -->
<?= $reactivateModals ?? '' ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('separated-search');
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
});
</script>
