<?php

class LeaveController extends Controller {
    private $leaveApplicationModel;
    private $leaveLedgerModel;
    private $employeeModel;
    private $notificationModel;
    private $auditLogModel;
    private $secretaryOfficeAssignmentModel;
    private $monthlyLedgerModel;

    public function __construct() {
        $this->leaveApplicationModel = $this->model('LeaveApplication');
        $this->leaveLedgerModel = $this->model('LeaveLedger');
        $this->employeeModel = $this->model('Employee');
        $this->notificationModel = $this->model('Notification');
        $this->auditLogModel = $this->model('AuditLog');
        $this->secretaryOfficeAssignmentModel = $this->model('SecretaryOfficeAssignment');
        $this->monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
    }

    private function getLeaveTypeLabel($leaveType) {
        $labels = [
            'vacation' => 'Vacation Leave',
            'mandatory_forced' => 'Mandatory/Forced Leave',
            'sick' => 'Sick Leave',
            'special_privilege' => 'Special Privilege Leave',
            'maternity' => 'Maternity Leave',
            'paternity' => 'Paternity Leave',
            'solo_parent' => 'Solo Parent Leave',
            'study' => 'Study Leave',
            'vawc' => '10-Day VAWC Leave',
            'rehabilitation' => 'Rehabilitation Privilege',
            'special_leave_benefits_for_women' => 'Special Leave Benefits for Women',
            'special_emergency' => 'Special Emergency Leave',
            'adoption' => 'Adoption Leave',
            'monetization' => 'Monetization of Leave Credits',
            'terminal' => 'Terminal Leave',
        ];

        return $labels[$leaveType] ?? ucwords(str_replace('_', ' ', $leaveType));
    }

    private function ensureMonthlyLedgerRow($employeeId, $year, $month) {
        $existing = $this->monthlyLedgerModel->getLedger($employeeId, $year, $month);
        if ($existing) {
            return $existing;
        }

        $this->monthlyLedgerModel->saveLedger([
            'employee_id' => $employeeId,
            'year' => $year,
            'month' => $month,
            'vl_earned' => 0.000,
            'vl_used_pay' => 0.000,
            'vl_used_nopay' => 0.000,
            'sl_earned' => 0.000,
            'sl_used_pay' => 0.000,
            'sl_used_nopay' => 0.000,
            'period_from' => null,
            'period_to' => null,
            'remarks' => null,
        ]);

        return $this->monthlyLedgerModel->getLedger($employeeId, $year, $month);
    }

    private function recalculateMonthlyBalances($employeeId) {
        $ledgers = $this->monthlyLedgerModel->getLedgersByEmployee($employeeId);
        $runningVlBalance = 0.000;
        $runningSlBalance = 0.000;
        $currentYear = 0;

        foreach ($ledgers as $ledger) {
            if ((int)$ledger->month === 0) {
                if ($currentYear !== 0 && (int)$ledger->year > $currentYear) {
                    $this->monthlyLedgerModel->updateCalculatedFields(
                        $ledger->id,
                        0.000,
                        $runningVlBalance,
                        $runningSlBalance
                    );
                } else {
                    $runningVlBalance = (float)$ledger->vl_balance;
                    $runningSlBalance = (float)$ledger->sl_balance;
                }
                $currentYear = (int)$ledger->year;
                continue;
            }

            $currentYear = (int)$ledger->year;
            $slEarned = (float)$ledger->vl_earned;
            $runningVlBalance += (float)$ledger->vl_earned - (float)$ledger->vl_used_pay;
            $runningSlBalance += $slEarned - (float)$ledger->sl_used_pay;

            $this->monthlyLedgerModel->updateCalculatedFields(
                $ledger->id,
                $slEarned,
                $runningVlBalance,
                $runningSlBalance
            );
        }
    }

    /**
     * Dashboard/Kanban view of all leave applications
     */
    public function index() {
        $applications = [];
        try {
            $employeeId = null;
            if (($_SESSION['user_role'] ?? '') === 'client') {
                $employee = $this->employeeModel->findByUserId($_SESSION['user_id']);
                $employeeId = $employee ? (int)$employee->id : -1;
            }
            $applications = $this->leaveApplicationModel->findAll($employeeId);

            if (($_SESSION['user_role'] ?? '') === 'secretary') {
                $allowedOffices = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
                $applications = array_values(array_filter($applications, function ($app) use ($allowedOffices) {
                    return in_array((int)($app->office_id ?? 0), $allowedOffices, true);
                }));
            }
        } catch (Exception $e) {}

        $data = [
            'title' => 'Leave Applications',
            'active_menu' => 'leave-applications',
            'applications' => $applications
        ];

        $this->view('leaves/applications', $data);
    }

    /**
     * View the Form 6 submission page
     */
    public function create() {
        if (($_SESSION['user_role'] ?? '') === 'client') {
            $_SESSION['error'] = 'Leave filing is handled manually by HR. This portal currently shows your balances only.';
            $this->redirect('dashboard');
        }

        $employee = $this->employeeModel->findByUserId($_SESSION['user_id']);
        $vlBalance = 0.000;
        $slBalance = 0.000;
        $splBalance = 0.000;

        if ($employee) {
            $vlBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'vacation');
            $slBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'sick');
            $splBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'special_privilege');
        }

        $data = [
            'title' => 'File Application for Leave',
            'active_menu' => 'leave-applications',
            'vl_balance' => number_format($vlBalance, 3),
            'sl_balance' => number_format($slBalance, 3),
            'spl_balance' => number_format($splBalance, 3),
            'has_employee_profile' => (bool)$employee
        ];

        $this->view('leaves/form6', $data);
    }

    /**
     * Submit a leave application
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('leave-applications/create');
        }

        if (($_SESSION['user_role'] ?? '') === 'client') {
            $_SESSION['error'] = 'Leave filing is handled manually by HR. Please submit your documents directly to HR.';
            $this->redirect('dashboard');
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $employee = $this->employeeModel->findByUserId($_SESSION['user_id']);
        if (!$employee) {
            $_SESSION['error'] = "You must complete your Personal Data Sheet before filing a leave.";
            $this->redirect('my-pds?step=1');
        }

        $leaveType = $_POST['leave_type'] ?? '';
        $specificDetails = trim($_POST['specific_details'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $workingDays = (float)($_POST['working_days_applied'] ?? 0);
        $commutation = $_POST['commutation'] ?? 'not_requested';

        if ($leaveType === '' || $specificDetails === '' || $startDate === '' || $endDate === '' || $workingDays <= 0) {
            $_SESSION['error'] = "Please fill in all required fields and ensure working days are greater than 0.";
            $this->redirect('leave-applications/create');
        }

        if (strtotime($endDate) < strtotime($startDate)) {
            $_SESSION['error'] = "The end date cannot be earlier than the start date.";
            $this->redirect('leave-applications/create');
        }

        $allowedLeaveTypes = [
            'vacation', 'mandatory_forced', 'sick', 'maternity', 'paternity', 'special_privilege',
            'solo_parent', 'study', 'vawc', 'rehabilitation',
            'special_leave_benefits_for_women', 'special_emergency',
            'adoption', 'monetization', 'terminal'
        ];
        if (!in_array($leaveType, $allowedLeaveTypes, true)) {
            $_SESSION['error'] = "Invalid leave type selected.";
            $this->redirect('leave-applications/create');
        }

        // Validate tracked balance before final submit for tracked leave types.
        if (in_array($leaveType, ['vacation', 'mandatory_forced'], true)) {
            $currentBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'vacation');
            if ($currentBalance < $workingDays) {
                $_SESSION['error'] = "Insufficient Vacation Leave balance. You requested $workingDays day(s) but only have $currentBalance day(s).";
                $this->redirect('leave-applications/create');
            }
        } elseif ($leaveType === 'sick') {
            $slBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'sick');
            $vlBalance = $this->leaveLedgerModel->getCurrentBalance($employee->id, 'vacation');
            if (($slBalance + $vlBalance) < $workingDays) {
                $_SESSION['error'] = "Insufficient Sick Leave plus Vacation Leave fallback balance. You requested $workingDays day(s) but only have " . ($slBalance + $vlBalance) . " day(s).";
                $this->redirect('leave-applications/create');
            }
        } elseif ($leaveType === 'special_privilege') {
            $currentBalance = $this->leaveLedgerModel->getSpecialPrivilegeRemaining($employee->id, (int)date('Y', strtotime($startDate)));
            if ($currentBalance < $workingDays) {
                $_SESSION['error'] = "Insufficient Special Privilege Leave balance for " . date('Y', strtotime($startDate)) . ". You requested $workingDays day(s) but only have $currentBalance day(s).";
                $this->redirect('leave-applications/create');
            }
        }

        $insertId = $this->leaveApplicationModel->submit([
            'employee_id' => $employee->id,
            'leave_type' => $leaveType,
            'specific_details' => $specificDetails,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'working_days_applied' => $workingDays,
            'commutation' => $commutation === 'requested' ? 'requested' : 'not_requested',
        ]);

        if ($insertId) {
            $_SESSION['success'] = "Leave application submitted successfully! It is now pending review.";
            $this->notificationModel->create(
                $_SESSION['user_id'],
                'Leave application submitted',
                'Your leave request is now pending review.',
                'leave_submitted',
                null
            );
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Submitted leave application', 'leave_applications', $insertId, null, json_encode([
                'employee_id' => $employee->id,
                'leave_type' => $leaveType,
                'days' => $workingDays
            ]));
        } else {
            $_SESSION['error'] = "An error occurred while saving your application. Please try again.";
            $this->redirect('leave-applications/create');
        }

        $this->redirect('leave-applications');
    }

    public function review($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $app = $this->leaveApplicationModel->findById($id);
            if ($app && $app->status === 'pending') {
                if (($_SESSION['user_role'] ?? '') === 'secretary') {
                    $allowedOffices = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
                    if (!in_array((int)($app->office_id ?? 0), $allowedOffices, true)) {
                        $this->redirect('leave-applications');
                    }
                }
                $remarks = trim($_POST['remarks'] ?? '');
                $this->leaveApplicationModel->updateStatus($id, 'recommended', $remarks);
                $this->notifyEmployeeByEmployeeId($app->employee_id, 'Leave application reviewed', 'Your leave request was reviewed by HR.', $id);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Reviewed leave application', 'leave_applications', $id, null, json_encode(['status' => 'recommended', 'remarks' => $remarks]));
            }
        }
        $this->redirect('leave-applications');
    }

    /**
     * Approve a pending leave application
     */
    public function approve($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // 1. Find Application
            $app = $this->leaveApplicationModel->findById($id);

            if ($app && in_array($app->status, ['recommended', 'pending'], true)) {
                // 2. Update status
                $this->leaveApplicationModel->updateStatus($id, 'approved', $_POST['remarks'] ?? '');

                // 3. Deduct from ledger
                $startYear = (int)date('Y', strtotime($app->start_date));
                $startMonth = (int)date('n', strtotime($app->start_date));
                $row = $this->ensureMonthlyLedgerRow($app->employee_id, $startYear, $startMonth);
                $remarks = trim((string)($row->remarks ?? ''));
                $leaveLabel = $this->getLeaveTypeLabel($app->leave_type);
                $applicationRemark = $leaveLabel . ' | ' . $app->start_date . ' to ' . $app->end_date . ' | Approved Form 6';

                if (in_array($app->leave_type, ['vacation', 'mandatory_forced', 'sick'], true)) {
                    $vlUsed = (float)$row->vl_used_pay;
                    $slUsed = (float)$row->sl_used_pay;
                    $days = (float)$app->working_days_applied;

                    if (in_array($app->leave_type, ['vacation', 'mandatory_forced'], true)) {
                        $currentVl = $this->leaveLedgerModel->getCurrentBalance($app->employee_id, 'vacation');
                        if ($currentVl < $days) {
                            $this->redirect('leave-applications');
                        }
                        $vlUsed += $days;
                    } else {
                        $currentSl = $this->leaveLedgerModel->getCurrentBalance($app->employee_id, 'sick');
                        $currentVl = $this->leaveLedgerModel->getCurrentBalance($app->employee_id, 'vacation');
                        if (($currentSl + $currentVl) < $days) {
                            $this->redirect('leave-applications');
                        }

                        $slDeduct = min($currentSl, $days);
                        $vlFallbackDeduct = max(0.000, $days - $slDeduct);
                        $slUsed += $slDeduct;
                        $vlUsed += $vlFallbackDeduct;
                        if ($vlFallbackDeduct > 0) {
                            $applicationRemark .= ' | VL fallback: ' . number_format($vlFallbackDeduct, 3, '.', '');
                        }
                    }

                    $this->monthlyLedgerModel->saveLedger([
                        'employee_id' => $app->employee_id,
                        'year' => $startYear,
                        'month' => $startMonth,
                        'vl_earned' => $row->vl_earned,
                        'vl_used_pay' => $vlUsed,
                        'vl_used_nopay' => $row->vl_used_nopay,
                        'sl_earned' => $row->sl_earned,
                        'sl_used_pay' => $slUsed,
                        'sl_used_nopay' => $row->sl_used_nopay,
                        'period_from' => $row->period_from,
                        'period_to' => $row->period_to,
                        'remarks' => $remarks !== '' ? $remarks . ' | ' . $applicationRemark : $applicationRemark
                    ]);

                    $this->recalculateMonthlyBalances($app->employee_id);
                } else if ($app->leave_type === 'special_privilege') {
                    $splBalance = $this->leaveLedgerModel->getSpecialPrivilegeRemaining($app->employee_id, $startYear);
                    if ($splBalance < (float)$app->working_days_applied) {
                        $this->redirect('leave-applications');
                    }

                    $this->leaveLedgerModel->recordTransaction(
                        $app->employee_id,
                        'special_privilege',
                        'application_deduction',
                        (float)$app->working_days_applied,
                        $app->id,
                        $applicationRemark,
                        $app->start_date
                    );

                    $this->monthlyLedgerModel->saveLedger([
                        'employee_id' => $app->employee_id,
                        'year' => $startYear,
                        'month' => $startMonth,
                        'vl_earned' => $row->vl_earned,
                        'vl_used_pay' => $row->vl_used_pay,
                        'vl_used_nopay' => $row->vl_used_nopay,
                        'sl_earned' => $row->sl_earned,
                        'sl_used_pay' => $row->sl_used_pay,
                        'sl_used_nopay' => $row->sl_used_nopay,
                        'period_from' => $row->period_from,
                        'period_to' => $row->period_to,
                        'remarks' => $remarks !== '' ? $remarks . ' | ' . $applicationRemark : $applicationRemark
                    ]);
                }

                $this->notifyEmployeeByEmployeeId($app->employee_id, 'Leave approved', 'Your leave request was approved.', $id);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Approved leave application', 'leave_applications', $id, null, json_encode(['status' => 'approved']));
            }
        }
        $this->redirect('leave-applications');
    }

    /**
     * Disapprove a reviewed/pending leave application
     */
    public function disapprove($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $app = $this->leaveApplicationModel->findById($id);
            if ($app && in_array($app->status, ['recommended', 'pending'], true)) {
                $remarks = trim($_POST['remarks'] ?? '');
                $this->leaveApplicationModel->updateStatus($id, 'rejected', $remarks);
                $this->notifyEmployeeByEmployeeId($app->employee_id, 'Leave disapproved', 'Your leave request was disapproved. Please check remarks.', $id);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Disapproved leave application', 'leave_applications', $id, null, json_encode(['status' => 'rejected', 'remarks' => $remarks]));
            }
        }
        $this->redirect('leave-applications');
    }

    private function notifyEmployeeByEmployeeId($employeeId, $title, $message, $referenceId = null) {
        $db = Database::getInstance();
        $db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
        $db->bind(':id', $employeeId);
        $row = $db->single();
        if ($row && isset($row->user_id)) {
            $ref = $referenceId ? $referenceId : $employeeId;
            $this->notificationModel->create($row->user_id, $title, $message, 'leave', $ref);
        }
    }
}
