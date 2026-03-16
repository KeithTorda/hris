<div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">Leave Applications</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= hasRole('client') ? 'Your leave requests are submitted manually to HR. This page is for viewing status only.' : 'Review and process submitted leave requests.' ?></p>
    </div>

    <?php if (!hasRole('client')): ?>
        <div class="flex items-center space-x-3">
            <a href="<?= url('leave-applications/create') ?>" class="text-white bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 transition-colors shadow-sm inline-flex items-center">
                <i class="fa-solid fa-file-export mr-2"></i> File Form 6 (Leave)
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if (hasRole('client')): ?>
    <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800 dark:border-blue-900/50 dark:bg-blue-900/20 dark:text-blue-300">
        Leave filing is handled manually by HR. Use this page only to check the status of leave records already encoded by HR.
    </div>
<?php endif; ?>

<?php
$statusBadge = function ($status) {
    $status = strtolower((string)$status);
    $map = [
        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300 dark:bg-yellow-900 dark:text-yellow-300 dark:border-yellow-800',
        'reviewed' => 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-900 dark:text-blue-300 dark:border-blue-800',
        'approved' => 'bg-green-100 text-green-800 border-green-300 dark:bg-green-900 dark:text-green-300 dark:border-green-800',
        'disapproved' => 'bg-red-100 text-red-800 border-red-300 dark:bg-red-900 dark:text-red-300 dark:border-red-800',
        'rejected' => 'bg-red-100 text-red-800 border-red-300 dark:bg-red-900 dark:text-red-300 dark:border-red-800',
        'cancelled' => 'bg-gray-100 text-gray-800 border-gray-300 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700',
    ];
    $class = $map[$status] ?? $map['cancelled'];
    return '<span class="text-xs font-medium px-2.5 py-0.5 rounded border ' . $class . '">' . escape(ucfirst($status)) . '</span>';
};

$tableRows = [];
$leaveModals = '';
foreach (($applications ?? []) as $app) {
    $employeeName = trim(($app->first_name ?? '') . ' ' . ($app->surname ?? ''));
    if ($employeeName === '') {
        $employeeName = $app->employee_no ?? 'Unknown Employee';
    }

    $status = strtolower((string)($app->status ?? ''));
    $canReview = hasRole(['admin', 'secretary']) && $status === 'pending';
    $canApprove = hasRole('admin') && in_array($status, ['reviewed', 'pending'], true);
    $canDisapprove = hasRole('admin') && in_array($status, ['reviewed', 'pending'], true);
    $actionHtml = '<div class="flex space-x-2">';
    $actionLabel = hasRole('client') ? 'View' : 'Review';
    $actionHtml .= '<button data-modal-target="reviewFormModal-' . (int)$app->id . '" data-modal-toggle="reviewFormModal-' . (int)$app->id . '" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-3 py-1.5 transition"><i class="fa-solid fa-magnifying-glass mr-1"></i> ' . $actionLabel . '</button>';
    if ($canReview) {
        $actionHtml .= '<button data-modal-target="reviewSubmitModal-' . (int)$app->id . '" data-modal-toggle="reviewSubmitModal-' . (int)$app->id . '" class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-lg text-sm px-3 py-1.5 transition" title="Mark as Reviewed"><i class="fa-solid fa-user-check"></i></button>';
    }
    if ($canApprove) {
        $actionHtml .= '<button data-modal-target="approveFormModal-' . (int)$app->id . '" data-modal-toggle="approveFormModal-' . (int)$app->id . '" class="text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-3 py-1.5 transition" title="Approve"><i class="fa-solid fa-check"></i></button>';
    }
    if ($canDisapprove) {
        $actionHtml .= '<button data-modal-target="disapproveFormModal-' . (int)$app->id . '" data-modal-toggle="disapproveFormModal-' . (int)$app->id . '" class="text-gray-900 border border-red-500 hover:bg-red-50 hover:text-red-700 font-medium rounded-lg text-sm px-3 py-1.5 transition dark:text-red-400 dark:border-red-400 dark:hover:bg-gray-700" title="Disapprove"><i class="fa-solid fa-xmark"></i></button>';
    }
    $actionHtml .= '</div>';

    $tableRows[] = [
        '<div class="text-sm font-semibold text-gray-900 dark:text-white">' . escape($employeeName) . '</div><div class="text-xs text-gray-500">' . escape($app->position_title ?? 'Unassigned') . '</div>',
        '<div class="text-sm font-medium text-gray-800 dark:text-gray-300">' . escape(ucwords(str_replace('_', ' ', $app->leave_type ?? ''))) . '</div>',
        '<div class="text-sm text-gray-600 dark:text-gray-400">' . escape(date('M d, Y', strtotime($app->start_date))) . ' - ' . escape(date('M d, Y', strtotime($app->end_date))) . '<br><span class="text-xs">(' . escape($app->working_days_applied) . ' days)</span></div>',
        $statusBadge($app->status ?? ''),
        $actionHtml
    ];

    ob_start();
    View::component('modal', [
        'id' => 'reviewFormModal-' . (int)$app->id,
        'title' => 'Leave Application Details',
        'body' => '
            <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                <div><strong>Employee:</strong> ' . escape($employeeName) . '</div>
                <div><strong>Employee No:</strong> ' . escape($app->employee_no ?? '-') . '</div>
                <div><strong>Type:</strong> ' . escape(ucwords(str_replace('_', ' ', $app->leave_type ?? ''))) . '</div>
                <div><strong>Date Range:</strong> ' . escape(date('M d, Y', strtotime($app->start_date))) . ' to ' . escape(date('M d, Y', strtotime($app->end_date))) . '</div>
                <div><strong>Working Days:</strong> ' . escape($app->working_days_applied) . '</div>
                <div><strong>Commutation:</strong> ' . escape(ucwords(str_replace('_', ' ', $app->commutation ?? 'not_requested'))) . '</div>
                <div><strong>Specific Details:</strong> ' . escape($app->specific_details ?? '-') . '</div>
                <div><strong>HR Remarks:</strong> ' . escape($app->hr_remarks ?? '-') . '</div>
            </div>
        '
    ]);

    if ($canReview) {
        View::component('modal', [
            'id' => 'reviewSubmitModal-' . (int)$app->id,
            'title' => 'Submit Review',
            'body' => '
                <form action="' . url('leave-applications/review/' . (int)$app->id) . '" method="POST" class="space-y-4">
                    <textarea name="remarks" rows="3" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Secretary review remarks..."></textarea>
                    <button type="submit" class="w-full text-white bg-indigo-600 hover:bg-indigo-800 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-medium rounded-lg text-sm inline-flex items-center justify-center px-5 py-2.5 text-center">
                        Mark as Reviewed
                    </button>
                </form>
            '
        ]);
    }

    if ($canApprove) {
        View::component('modal', [
            'id' => 'approveFormModal-' . (int)$app->id,
            'title' => 'Approve Leave Application',
            'body' => '
                <form action="' . url('leave-applications/approve/' . (int)$app->id) . '" method="POST" class="space-y-4">
                    <textarea name="remarks" rows="3" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Optional approval remarks..."></textarea>
                    <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm inline-flex items-center justify-center px-5 py-2.5 text-center">
                        Confirm Approval
                    </button>
                </form>
            '
        ]);
    }

    if ($canDisapprove) {
        View::component('modal', [
            'id' => 'disapproveFormModal-' . (int)$app->id,
            'title' => 'Disapprove Application',
            'body' => '
                <form action="' . url('leave-applications/disapprove/' . (int)$app->id) . '" method="POST" class="space-y-4">
                    <textarea name="remarks" rows="3" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required placeholder="Reason for disapproval..."></textarea>
                    <button type="submit" class="w-full text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center justify-center px-5 py-2.5 text-center">
                        Submit Disapproval
                    </button>
                </form>
            '
        ]);
    }
    $leaveModals .= ob_get_clean();
}
?>

<div class="p-4 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
    <?php View::component('table', [
        'headers' => ['Employee', 'Type of Leave', 'Date Range', 'Status', 'Actions'],
        'rows' => $tableRows
    ]); ?>
</div>

<?= $leaveModals ?>
