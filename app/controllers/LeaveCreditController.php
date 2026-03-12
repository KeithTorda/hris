<?php

class LeaveCreditController extends Controller {
    private $leaveLedgerModel;
    private $notificationModel;
    private $auditLogModel;

    public function __construct() {
        $this->leaveLedgerModel = $this->model('LeaveLedger');
        $this->notificationModel = $this->model('Notification');
        $this->auditLogModel = $this->model('AuditLog');
    }

    /**
     * Overview of Employee Leave Balances
     */
    public function index() {
        $employeeModel = $this->model('Employee');
        $activeEmployees = $employeeModel->findAllActive();
        $ledgers = [];

        foreach ($activeEmployees as $emp) {
            $vlBalance = $this->leaveLedgerModel->getCurrentBalance($emp->id, 'vacation');
            $slBalance = $this->leaveLedgerModel->getCurrentBalance($emp->id, 'sick');
            $lastAccrual = $this->leaveLedgerModel->getLastTransactionDate($emp->id);
            
            $ledgers[] = (object)[
                'employee_id' => $emp->id,
                'employee_name' => $emp->first_name . ' ' . $emp->surname,
                'vl_balance' => number_format($vlBalance, 3),
                'sl_balance' => number_format($slBalance, 3),
                'last_accrual' => $lastAccrual ?: 'Never'
            ];
        }

        $avgVl = 0.000;
        $avgSl = 0.000;
        if (count($ledgers) > 0) {
            $sumVl = 0.0;
            $sumSl = 0.0;
            foreach ($ledgers as $row) {
                $sumVl += (float)$row->vl_balance;
                $sumSl += (float)$row->sl_balance;
            }
            $avgVl = $sumVl / count($ledgers);
            $avgSl = $sumSl / count($ledgers);
        }
        
        $data = [
            'title' => 'Leave Credits Ledger',
            'active_menu' => 'leave-credits',
            'ledgers' => $ledgers,
            'avg_vl' => number_format($avgVl, 3),
            'avg_sl' => number_format($avgSl, 3)
        ];

        $this->view('leaves/ledger', $data);
    }

    /**
     * Simulates the monthly cron job that credits 1.25 VL and 1.25 SL
     */
    public function accrue() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $employeeModel = $this->model('Employee');
            $monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
            $activeEmployees = $employeeModel->findAllActive();
            
            $year = (int)date('Y');
            $month = (int)date('n');

            foreach ($activeEmployees as $emp) {
                // Fetch the ledger for the current month
                $existing = $monthlyLedgerModel->getLedger($emp->id, $year, $month);
                
                if ($existing) {
                    $monthlyLedgerModel->saveLedger([
                        'employee_id' => $emp->id,
                        'year' => $year,
                        'month' => $month,
                        'vl_earned' => $existing->vl_earned + 1.250,
                        'vl_used_pay' => $existing->vl_used_pay,
                        'vl_used_nopay' => $existing->vl_used_nopay,
                        'sl_earned' => $existing->sl_earned + 1.250,
                        'sl_used_pay' => $existing->sl_used_pay,
                        'sl_used_nopay' => $existing->sl_used_nopay
                    ]);
                } else {
                    $monthlyLedgerModel->saveLedger([
                        'employee_id' => $emp->id,
                        'year' => $year,
                        'month' => $month,
                        'vl_earned' => 1.250,
                        'vl_used_pay' => 0.000,
                        'vl_used_nopay' => 0.000,
                        'sl_earned' => 1.250,
                        'sl_used_pay' => 0.000,
                        'sl_used_nopay' => 0.000
                    ]);
                }

                $this->recalculateBalances($monthlyLedgerModel, $emp->id);

                $this->notificationModel->create($emp->user_id, 'Leave credits updated', 'Monthly VL/SL accrual has been posted.', 'leave_credit', $emp->id);
            }
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Ran monthly leave accrual', 'leave_ledgers', null, null, json_encode(['count' => count($activeEmployees)]));
            
            $_SESSION['success'] = "Monthly leave accrual (1.25 VL/SL) successfully processed for " . count($activeEmployees) . " active employees.";
        }
        
        $this->redirect('leave-credits');
    }

    private function recalculateBalances($monthlyLedgerModel, $employeeId) {
        $ledgers = $monthlyLedgerModel->getLedgersByEmployee($employeeId);
        $runningVlBalance = 0.000;
        $runningSlBalance = 0.000;
        $currentYear = 0;

        foreach ($ledgers as $ledger) {
            if ((int)$ledger->month === 0) {
                if ($currentYear !== 0 && (int)$ledger->year > $currentYear) {
                    $monthlyLedgerModel->updateCalculatedFields(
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
            $sl_earned = (float)$ledger->vl_earned;

            $runningVlBalance += (float)$ledger->vl_earned - (float)$ledger->vl_used_pay;
            $runningSlBalance += $sl_earned - (float)$ledger->sl_used_pay;

            $monthlyLedgerModel->updateCalculatedFields(
                $ledger->id,
                $sl_earned,
                $runningVlBalance,
                $runningSlBalance
            );
        }
    }

    /**
     * Admin override with reason (immutable ledger adjustment entry)
     */
    public function override() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $employeeId = (int)($_POST['employee_id'] ?? 0);
            $leaveType = $_POST['leave_type'] ?? '';
            $amount = (float)($_POST['amount'] ?? 0);
            $mode = $_POST['mode'] ?? 'add';
            $actionMonth = (int)($_POST['action_month'] ?? 0);
            $payStatus = $_POST['pay_status'] ?? 'w_pay';
            $actionDates = trim($_POST['action_dates'] ?? '');
            $reason = trim($_POST['reason'] ?? '');

            if ($employeeId > 0 && in_array($leaveType, ['vacation', 'sick', 'special_privilege', 'undertime'], true) && $amount > 0 && $reason !== '' && $actionMonth > 0 && $actionMonth <= 12) {
                
                $monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
                $year = (int)date('Y');
                
                $existing = $monthlyLedgerModel->getLedger($employeeId, $year, $actionMonth);
                if (!$existing) {
                    $monthlyLedgerModel->saveLedger([
                        'employee_id' => $employeeId,
                        'year' => $year,
                        'month' => $actionMonth,
                        'vl_earned' => 0.000,
                        'vl_used_pay' => 0.000,
                        'vl_used_nopay' => 0.000,
                        'sl_earned' => 0.000,
                        'sl_used_pay' => 0.000,
                        'sl_used_nopay' => 0.000,
                        'remarks' => ''
                    ]);
                    $existing = $monthlyLedgerModel->getLedger($employeeId, $year, $actionMonth);
                }

                $updateData = [
                    'employee_id' => $employeeId,
                    'year' => $year,
                    'month' => $actionMonth,
                    'vl_earned' => $existing->vl_earned,
                    'vl_used_pay' => $existing->vl_used_pay,
                    'vl_used_nopay' => $existing->vl_used_nopay,
                    'sl_earned' => $existing->sl_earned,
                    'sl_used_pay' => $existing->sl_used_pay,
                    'sl_used_nopay' => $existing->sl_used_nopay,
                    'period_from' => $actionDates !== '' ? ($existing->period_from ? $existing->period_from . ', ' . $actionDates : $actionDates) : $existing->period_from,
                    'period_to' => $existing->period_to,
                    'remarks' => $existing->remarks ? $existing->remarks . ' | ' . $reason : $reason
                ];

                if ($mode === 'deduct') {
                    if ($leaveType === 'vacation' || ($leaveType === 'undertime' && $payStatus === 'w_pay')) {
                        if ($payStatus === 'w_pay') $updateData['vl_used_pay'] += $amount;
                        else $updateData['vl_used_nopay'] += $amount;
                    } elseif ($leaveType === 'sick' || ($leaveType === 'undertime' && $payStatus === 'wo_pay')) {
                        if ($payStatus === 'w_pay') $updateData['sl_used_pay'] += $amount;
                        else $updateData['sl_used_nopay'] += $amount;
                    }
                } elseif ($mode === 'add') {
                    // Manual explicit addition to earned
                    if ($leaveType === 'vacation') {
                        $updateData['vl_earned'] += $amount;
                    } elseif ($leaveType === 'sick') {
                        $updateData['sl_earned'] += $amount;
                    }
                }

                $monthlyLedgerModel->saveLedger($updateData);

                // Re-rip the running balances
                // Need an instance of MonthlyLedgerController to call calculateContinuousBalances easily, or just duplicate the engine.
                // Pull it from MonthlyLedgerController via a static-like move, or instantiate it.
                require_once '../app/controllers/MonthlyLedgerController.php';
                $ledgerCtrl = new MonthlyLedgerController();
                // Override the private calculateContinuousBalances to public in MonthlyLedgerController if we want to call it directly,
                // or just call save which calls it. Actually, wait. We can't easily call a private method.
                // Let's copy the engine or use recalculateBalances which is right here in LeaveCreditController!
                $this->recalculateBalances($monthlyLedgerModel, $employeeId);

                $signedAmount = $mode === 'deduct' ? -$amount : $amount;
                // Still log to the old system just for historical parity if needed, but not required if MonthlyLedger is the truth.
                $this->leaveLedgerModel->recordTransaction(
                    $employeeId,
                    $leaveType,
                    'adjustment',
                    $signedAmount,
                    null,
                    'Admin override: ' . $reason
                );

                    $db = Database::getInstance();
                    $db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
                    $db->bind(':id', $employeeId);
                    $row = $db->single();
                    if ($row) {
                        $this->notificationModel->create($row->user_id, 'Leave credits adjusted', 'An admin adjustment was posted to your leave ledger.', 'leave_credit_adjustment', $employeeId);
                    }

                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Admin leave override', 'leave_ledger', null, null, json_encode([
                        'employee_id' => $employeeId,
                        'leave_type' => $leaveType,
                        'amount' => $signedAmount,
                        'reason' => $reason
                    ]));
            }
        }
        $this->redirect('leave-credits');
    }
}
