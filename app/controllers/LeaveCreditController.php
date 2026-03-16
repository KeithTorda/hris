<?php

class LeaveCreditController extends Controller {
    private $leaveLedgerModel;
    private $notificationModel;
    private $auditLogModel;
    private const SEARCH_RESULT_LIMIT = 25;

    public function __construct() {
        $this->leaveLedgerModel = $this->model('LeaveLedger');
        $this->notificationModel = $this->model('Notification');
        $this->auditLogModel = $this->model('AuditLog');
    }

    private function getOverrideLeaveTypes() {
        return [
            'vacation' => 'Vacation Leave',
            'mandatory_forced' => 'Mandatory/Forced Leave',
            'sick' => 'Sick Leave',
            'undertime' => 'Undertime',
            'maternity' => 'Maternity Leave',
            'paternity' => 'Paternity Leave',
            'special_privilege' => 'Special Privilege Leave',
            'solo_parent' => 'Solo Parent Leave',
            'study' => 'Study Leave',
            'vawc' => '10-Day VAWC Leave',
            'rehabilitation' => 'Rehabilitation Privilege',
            'special_leave_benefits_for_women' => 'Special Leave Benefits for Women',
            'special_emergency' => 'Special Emergency Leave',
            'adoption' => 'Adoption Leave',
            'terminal' => 'Terminal Leave',
            'monetization' => 'Monetization of Leave Credits',
            'others' => 'Others',
        ];
    }

    private function classifyLeaveType($leaveType) {
        if (in_array($leaveType, ['vacation', 'mandatory_forced'], true)) {
            return 'vl';
        }

        if ($leaveType === 'sick') {
            return 'sl';
        }

        if ($leaveType === 'undertime') {
            return 'vl';
        }

        if ($leaveType === 'special_privilege') {
            return 'spl';
        }

        return 'non_deductible';
    }

    private function getSearchTerm() {
        return trim((string)($_GET['q'] ?? $_POST['search_q'] ?? ''));
    }

    private function buildLeaveCreditsUrl($params = []) {
        $query = array_filter($params, static function ($value) {
            return $value !== null && $value !== '';
        });

        if (empty($query)) {
            return 'leave-credits';
        }

        return 'leave-credits?' . http_build_query($query);
    }

    private function redirectToIndex($params = []) {
        $this->redirect($this->buildLeaveCreditsUrl($params));
    }

    private function getEmployeeSearchResults() {
        $employeeModel = $this->model('Employee');
        $search = $this->getSearchTerm();
        if ($search === '') {
            return [$search, []];
        }

        return [$search, $employeeModel->searchActive($search, self::SEARCH_RESULT_LIMIT)];
    }

    private function findEmployeeUserId($employeeId) {
        $db = Database::getInstance();
        $db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
        $db->bind(':id', $employeeId);
        $row = $db->single();
        return $row ? (int)$row->user_id : 0;
    }

    private function snapshotLedgerRow($row) {
        if (!$row) {
            return null;
        }

        return [
            'period_from' => $row->period_from,
            'period_to' => $row->period_to,
            'vl_earned' => (float)$row->vl_earned,
            'vl_used_pay' => (float)$row->vl_used_pay,
            'vl_used_nopay' => (float)$row->vl_used_nopay,
            'sl_earned' => (float)$row->sl_earned,
            'sl_used_pay' => (float)$row->sl_used_pay,
            'sl_used_nopay' => (float)$row->sl_used_nopay,
            'remarks' => $row->remarks,
            'is_manual_override' => isset($row->is_manual_override) ? (int)$row->is_manual_override : 0,
            'override_reason' => $row->override_reason ?? null,
        ];
    }

    private function restoreLedgerRowSnapshot($monthlyLedgerModel, $employeeId, $year, $month, $snapshot) {
        $restored = $snapshot ?: [
            'period_from' => null,
            'period_to' => null,
            'vl_earned' => 0.000,
            'vl_used_pay' => 0.000,
            'vl_used_nopay' => 0.000,
            'sl_earned' => 0.000,
            'sl_used_pay' => 0.000,
            'sl_used_nopay' => 0.000,
            'remarks' => null,
            'is_manual_override' => 0,
            'override_reason' => null,
        ];

        $monthlyLedgerModel->saveLedger([
            'employee_id' => $employeeId,
            'year' => $year,
            'month' => $month,
            'period_from' => $restored['period_from'],
            'period_to' => $restored['period_to'],
            'vl_earned' => $restored['vl_earned'],
            'vl_used_pay' => $restored['vl_used_pay'],
            'vl_used_nopay' => $restored['vl_used_nopay'],
            'sl_earned' => $restored['sl_earned'],
            'sl_used_pay' => $restored['sl_used_pay'],
            'sl_used_nopay' => $restored['sl_used_nopay'],
            'remarks' => $restored['remarks'],
            'is_manual_override' => $restored['is_manual_override'],
            'override_reason' => $restored['override_reason'],
        ]);
    }

    private function logUndoableAction($action, $employeeId, $payload) {
        $payload['undoable'] = true;
        $payload['undone_at'] = null;
        $payload['employee_id'] = $employeeId;
        return $this->auditLogModel->log(
            $_SESSION['user_id'] ?? null,
            $action,
            'leave_ledger',
            $employeeId,
            null,
            json_encode($payload)
        );
    }

    private function findLastUndoableAction($employeeId) {
        $db = Database::getInstance();
        $db->query("
            SELECT *
            FROM audit_log
            WHERE table_name = 'leave_ledger'
              AND record_id = :employee_id
              AND action IN ('Admin leave override', 'Manual leave accrual')
            ORDER BY created_at DESC, id DESC
            LIMIT 50
        ");
        $db->bind(':employee_id', $employeeId);
        $rows = $db->resultSet();

        foreach ($rows as $row) {
            $payload = json_decode($row->new_value ?? '', true);
            if (!is_array($payload)) {
                continue;
            }
            if (empty($payload['undoable']) || !empty($payload['undone_at'])) {
                continue;
            }

            return [$row, $payload];
        }

        return [null, null];
    }

    private function markActionUndone($auditId, array $payload) {
        $payload['undone_at'] = date('Y-m-d H:i:s');
        $db = Database::getInstance();
        $db->query("UPDATE audit_log SET new_value = :new_value WHERE id = :id");
        $db->bind(':new_value', json_encode($payload));
        $db->bind(':id', $auditId);
        return $db->execute();
    }

    private function saveEmployeeSalaryAssignment($employeeId, $positionId, $salaryStep) {
        $db = Database::getInstance();
        $db->query("UPDATE employees SET position_id = :position_id, salary_step = :salary_step WHERE id = :id");
        $db->bind(':position_id', $positionId > 0 ? $positionId : null);
        $db->bind(':salary_step', $salaryStep);
        $db->bind(':id', $employeeId);
        return $db->execute();
    }

    /**
     * Overview of Employee Leave Balances
     */
    public function index() {
        [$search, $activeEmployees] = $this->getEmployeeSearchResults();
        $ledgers = [];
        $ledgerYear = (int)date('Y');

        foreach ($activeEmployees as $emp) {
            $vlBalance = $this->leaveLedgerModel->getCurrentBalance($emp->id, 'vacation');
            $slBalance = $this->leaveLedgerModel->getCurrentBalance($emp->id, 'sick');
            $lastAccrual = $this->leaveLedgerModel->getLastTransactionDate($emp->id);
            
            $ledgers[] = (object)[
                'employee_id' => $emp->id,
                'employee_name' => trim(($emp->first_name ?? '') . ' ' . ($emp->surname ?? '')),
                'employee_no' => $emp->employee_no ?? null,
                'vl_balance' => number_format($vlBalance, 3),
                'sl_balance' => number_format($slBalance, 3),
                'last_accrual' => $lastAccrual ?: 'Never',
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
            'ledger_year' => $ledgerYear,
            'override_leave_types' => $this->getOverrideLeaveTypes(),
            'avg_vl' => number_format($avgVl, 3),
            'avg_sl' => number_format($avgSl, 3),
            'search_query' => $search,
            'has_search' => $search !== '',
            'results_count' => count($ledgers),
        ];

        $this->view('leaves/ledger', $data);
    }

    private function parseActionDatesMonthHint($actionDates) {
        $clean = trim((string)$actionDates);
        if ($clean === '') {
            return [0, '', ''];
        }

        if (!preg_match('/\b([a-zA-Z]{3,9})\b/i', $clean, $matches, PREG_OFFSET_CAPTURE)) {
            return [0, $clean, ''];
        }

        $monthToken = strtolower($matches[1][0]);
        $tokenOffset = (int)$matches[1][1];
        $monthMap = [
            'jan' => 1, 'january' => 1,
            'feb' => 2, 'february' => 2,
            'mar' => 3, 'march' => 3,
            'apr' => 4, 'april' => 4,
            'may' => 5,
            'jun' => 6, 'june' => 6,
            'jul' => 7, 'july' => 7,
            'aug' => 8, 'august' => 8,
            'sep' => 9, 'sept' => 9, 'september' => 9,
            'oct' => 10, 'october' => 10,
            'nov' => 11, 'november' => 11,
            'dec' => 12, 'december' => 12,
        ];

        if (!isset($monthMap[$monthToken])) {
            return [0, $clean, ''];
        }

        $before = trim(substr($clean, 0, $tokenOffset), " ,.-");
        $after = trim(substr($clean, $tokenOffset + strlen($matches[1][0])), " ,.-");
        $normalized = trim(($before !== '' ? $before . ' ' : '') . ($after !== '' ? $after : ''));

        return [$monthMap[$monthToken], $normalized, $monthToken];
    }

    private function resolveOverrideMonth($monthlyLedgerModel, $employeeId, $year, $monthHint, $monthToken) {
        if ($monthHint < 1 || $monthHint > 12) {
            return 0;
        }

        $rows = $monthlyLedgerModel->getLedgersByYear($employeeId, $year);
        foreach ($rows as $row) {
            $periodFrom = strtolower(trim((string)($row->period_from ?? '')));
            $periodTo = strtolower(trim((string)($row->period_to ?? '')));
            if ($periodFrom !== '' && strpos($periodFrom, $monthToken) !== false) {
                return (int)$row->month;
            }
            if ($periodTo !== '' && strpos($periodTo, $monthToken) !== false) {
                return (int)$row->month;
            }
        }

        return $monthHint;
    }

    private function buildPeriodFields($actionDates, $monthToken, $normalizedDates, $existingFrom = null, $existingTo = null) {
        $periodFrom = $existingFrom;
        $periodTo = $existingTo;

        if (trim($actionDates) === '') {
            return [$periodFrom, $periodTo];
        }

        $monthLabel = strtoupper(substr($monthToken !== '' ? $monthToken : $actionDates, 0, 3));
        $range = trim($normalizedDates !== '' ? $normalizedDates : $actionDates);

        if ($range === '') {
            return [$monthLabel, $periodTo];
        }

        if (preg_match('/^(\d{1,2})\s*-\s*(\d{1,2})$/', $range, $matches)) {
            return [$monthLabel . ' ' . $matches[1], $matches[2]];
        }

        if (preg_match('/^(\d{1,2})\s+to\s+(\d{1,2})$/i', $range, $matches)) {
            return [$monthLabel . ' ' . $matches[1], $matches[2]];
        }

        if (preg_match('/^(\d{1,2})$/', $range, $matches)) {
            return [$monthLabel . ' ' . $matches[1], $periodTo];
        }

        if (preg_match('/^(\d{1,2})(.*)$/', $range, $matches)) {
            return [$monthLabel . ' ' . $matches[1], trim($matches[2], " ,.-")];
        }

        return [$monthLabel . ' ' . $range, $periodTo];
    }

    private function getRunningBalancesBeforeMonth($monthlyLedgerModel, $employeeId, $year, $targetMonth) {
        $ledgers = $monthlyLedgerModel->getLedgersByEmployee($employeeId);
        $runningVlBalance = 0.000;
        $runningSlBalance = 0.000;
        $currentYear = 0;

        foreach ($ledgers as $ledger) {
            $ledgerYear = (int)$ledger->year;
            $ledgerMonth = (int)$ledger->month;

            if ($ledgerYear > $year || ($ledgerYear === $year && $ledgerMonth >= $targetMonth && $ledgerMonth !== 0)) {
                break;
            }

            if ($ledgerMonth === 0) {
                if ($currentYear !== 0 && $ledgerYear > $currentYear) {
                    // Carry the last computed ending balances into the new year.
                } else {
                    $runningVlBalance = (float)$ledger->vl_balance;
                    $runningSlBalance = (float)$ledger->sl_balance;
                }
                $currentYear = $ledgerYear;
                continue;
            }

            $currentYear = $ledgerYear;
            $runningVlBalance += (float)$ledger->vl_earned - (float)$ledger->vl_used_pay;
            $runningSlBalance += (float)$ledger->vl_earned - (float)$ledger->sl_used_pay;
        }

        return [$runningVlBalance, $runningSlBalance];
    }

    /**
     * Simulates the monthly cron job that credits 1.25 VL and 1.25 SL
     */
    public function accrue() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
            $employeeId = (int)($_POST['employee_id'] ?? 0);
            $amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0.000;
            $search = trim((string)($_POST['search_q'] ?? ''));
            $year = (int)date('Y');
            $month = (int)date('n');
            if ($employeeId <= 0) {
                $_SESSION['error'] = 'Select a valid employee first.';
                $this->redirectToIndex(['q' => $search]);
            }
            if ($amount <= 0) {
                $_SESSION['error'] = 'Enter a valid accrual amount greater than zero.';
                $this->redirectToIndex(['q' => $search]);
            }

            $existing = $monthlyLedgerModel->getLedger($employeeId, $year, $month);
            $beforeSnapshot = $this->snapshotLedgerRow($existing);

            if ($existing) {
                $monthlyLedgerModel->saveLedger([
                    'employee_id' => $employeeId,
                    'year' => $year,
                    'month' => $month,
                    'vl_earned' => (float)$existing->vl_earned + $amount,
                    'vl_used_pay' => $existing->vl_used_pay,
                    'vl_used_nopay' => $existing->vl_used_nopay,
                    'sl_earned' => (float)$existing->sl_earned + $amount,
                    'sl_used_pay' => $existing->sl_used_pay,
                    'sl_used_nopay' => $existing->sl_used_nopay,
                    'period_from' => $existing->period_from,
                    'period_to' => $existing->period_to,
                    'remarks' => $existing->remarks,
                    'is_manual_override' => 1,
                    'override_reason' => 'Manual accrual from overview',
                ]);
            } else {
                $monthlyLedgerModel->saveLedger([
                    'employee_id' => $employeeId,
                    'year' => $year,
                    'month' => $month,
                    'vl_earned' => $amount,
                    'vl_used_pay' => 0.000,
                    'vl_used_nopay' => 0.000,
                    'sl_earned' => $amount,
                    'sl_used_pay' => 0.000,
                    'sl_used_nopay' => 0.000,
                    'period_from' => null,
                    'period_to' => null,
                    'remarks' => null,
                    'is_manual_override' => 1,
                    'override_reason' => 'Manual accrual from overview',
                ]);
            }

            $this->recalculateBalances($monthlyLedgerModel, $employeeId);
            $this->leaveLedgerModel->recordTransaction($employeeId, 'vacation', 'accrual', $amount, null, 'Manual accrual from overview');
            $this->leaveLedgerModel->recordTransaction($employeeId, 'sick', 'accrual', $amount, null, 'Manual accrual from overview');
            $userId = $this->findEmployeeUserId($employeeId);
            if ($userId > 0) {
                $this->notificationModel->create($userId, 'Leave credits updated', 'A manual monthly accrual was posted to your leave ledger.', 'leave_credit', $employeeId);
            }
            $this->logUndoableAction('Manual leave accrual', $employeeId, [
                'kind' => 'manual_accrual',
                'year' => $year,
                'month' => $month,
                'amount' => $amount,
                'search_q' => $search,
                'before_snapshot' => $beforeSnapshot,
                'reverse_transactions' => [
                    ['leave_type' => 'vacation', 'amount' => -$amount, 'remarks' => 'Undo manual accrual'],
                    ['leave_type' => 'sick', 'amount' => -$amount, 'remarks' => 'Undo manual accrual'],
                ],
            ]);

            $_SESSION['success'] = 'Manual accrual posted for the selected employee.';
        }

        $this->redirectToIndex(['q' => $search ?? '']);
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
            $mode = $_POST['mode'] ?? 'deduct';
            $actionMonth = (int)($_POST['action_month'] ?? 0);
            $year = (int)($_POST['ledger_year'] ?? date('Y'));
            $payStatus = $_POST['pay_status'] ?? 'w_pay';
            $actionDates = trim($_POST['action_dates'] ?? '');
            $reason = trim($_POST['reason'] ?? '');
            $search = trim((string)($_POST['search_q'] ?? ''));
            $monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
            [$monthHint, $normalizedDates, $monthToken] = $this->parseActionDatesMonthHint($actionDates);

            $leaveTypes = $this->getOverrideLeaveTypes();
            if ($employeeId <= 0) {
                $_SESSION['error'] = 'Employee not found for leave posting.';
                $this->redirectToIndex(['q' => $search]);
            }
            if (!isset($leaveTypes[$leaveType])) {
                $_SESSION['error'] = 'Select a valid leave type first.';
                $this->redirectToIndex(['q' => $search]);
            }
            if ($amount <= 0) {
                $_SESSION['error'] = 'Enter a valid number of days greater than zero.';
                $this->redirectToIndex(['q' => $search]);
            }
            if ($actionDates === '') {
                $_SESSION['error'] = 'Enter Dates / Period with a month clue such as "Feb 1-3".';
                $this->redirectToIndex(['q' => $search]);
            }
            if ($monthHint <= 0) {
                $_SESSION['error'] = 'Unable to detect the month from Dates / Period. Use a value like "Feb 1-3".';
                $this->redirectToIndex(['q' => $search]);
            }

            if ($actionMonth <= 0 && $monthHint > 0) {
                $actionMonth = $this->resolveOverrideMonth($monthlyLedgerModel, $employeeId, $year, $monthHint, $monthToken);
            }

            if ($actionMonth <= 0 || $actionMonth > 12) {
                $_SESSION['error'] = 'Could not map the entered Dates / Period to a valid ledger month row.';
                $this->redirectToIndex(['q' => $search]);
            }

            {
                $existing = $monthlyLedgerModel->getLedger($employeeId, $year, $actionMonth);
                $beforeSnapshot = $this->snapshotLedgerRow($existing);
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

                $leaveLabel = $leaveTypes[$leaveType];
                $postingClass = $this->classifyLeaveType($leaveType);
                $reverseTransactions = [];
                [$periodFrom, $periodTo] = $this->buildPeriodFields(
                    $actionDates,
                    $monthToken,
                    $normalizedDates,
                    $existing->period_from,
                    $existing->period_to
                );
                $remarkParts = [$leaveLabel];
                if ($actionDates !== '') {
                    $remarkParts[] = $actionDates;
                }
                if ($reason !== '') {
                    $remarkParts[] = $reason;
                }
                $remarkText = implode(' | ', $remarkParts);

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
                    'period_from' => $periodFrom,
                    'period_to' => $periodTo,
                    'remarks' => $remarkText !== ''
                        ? ($existing->remarks ? $existing->remarks . ' | ' . $remarkText : $remarkText)
                        : $existing->remarks
                ];
                [$availableVlBeforeMonth, $availableSlBeforeMonth] = $this->getRunningBalancesBeforeMonth(
                    $monthlyLedgerModel,
                    $employeeId,
                    $year,
                    $actionMonth
                );

                if ($postingClass === 'vl' && $mode === 'deduct') {
                    if ($payStatus === 'w_pay' && $availableVlBeforeMonth < $amount) {
                        $_SESSION['error'] = 'Insufficient Vacation Leave balance for this deduction.';
                        $this->redirectToIndex(['q' => $search]);
                    }
                    if ($payStatus === 'w_pay') {
                        $updateData['vl_used_pay'] += $amount;
                        $reverseTransactions[] = ['leave_type' => 'vacation', 'amount' => $amount, 'remarks' => 'Undo admin override'];
                    } else {
                        $updateData['vl_used_nopay'] += $amount;
                    }
                } elseif ($postingClass === 'sl' && $mode === 'deduct') {
                    if ($payStatus === 'w_pay') {
                        $slDeduct = min($availableSlBeforeMonth, $amount);
                        $vlFallbackDeduct = max(0.000, $amount - $slDeduct);

                        if (($slDeduct + $vlFallbackDeduct) < $amount || $vlFallbackDeduct > $availableVlBeforeMonth) {
                            $_SESSION['error'] = 'Insufficient Sick Leave and Vacation Leave fallback balance for this deduction.';
                            $this->redirectToIndex(['q' => $search]);
                        }

                        $updateData['sl_used_pay'] += $slDeduct;
                        $updateData['vl_used_pay'] += $vlFallbackDeduct;
                        if ($slDeduct > 0) {
                            $reverseTransactions[] = ['leave_type' => 'sick', 'amount' => $slDeduct, 'remarks' => 'Undo admin override'];
                        }
                        if ($vlFallbackDeduct > 0) {
                            $reverseTransactions[] = ['leave_type' => 'vacation', 'amount' => $vlFallbackDeduct, 'remarks' => 'Undo sick leave VL fallback'];
                        }
                        if ($vlFallbackDeduct > 0) {
                            $updateData['remarks'] = $updateData['remarks']
                                ? $updateData['remarks'] . ' | Sick Leave VL fallback: ' . number_format($vlFallbackDeduct, 3, '.', '')
                                : 'Sick Leave VL fallback: ' . number_format($vlFallbackDeduct, 3, '.', '');
                        }
                    } else {
                        $updateData['sl_used_nopay'] += $amount;
                    }
                } elseif ($postingClass === 'spl' && $mode === 'deduct') {
                    $splRecorded = $this->leaveLedgerModel->recordTransaction(
                        $employeeId,
                        'special_privilege',
                        'adjustment',
                        $amount,
                        null,
                        $remarkText !== '' ? $remarkText : $leaveLabel,
                        sprintf('%04d-%02d-01', $year, $actionMonth)
                    );

                    if (!$splRecorded) {
                        $_SESSION['error'] = 'Unable to post Special Privilege Leave. Check the yearly balance.';
                        $this->redirectToIndex(['q' => $search]);
                    }
                    $reverseTransactions[] = ['leave_type' => 'special_privilege', 'amount' => $amount, 'remarks' => 'Undo admin override'];
                }

                $monthlyLedgerModel->saveLedger($updateData);

                $this->recalculateBalances($monthlyLedgerModel, $employeeId);

                if ($postingClass === 'vl' && $mode === 'deduct' && $payStatus === 'w_pay') {
                    $this->leaveLedgerModel->recordTransaction(
                        $employeeId,
                        'vacation',
                        'adjustment',
                        -$amount,
                        null,
                        $remarkText !== '' ? 'Admin override: ' . $remarkText : 'Admin override'
                    );
                }
                if ($postingClass === 'sl' && $mode === 'deduct' && $payStatus === 'w_pay') {
                    foreach ($reverseTransactions as $transaction) {
                        if ($transaction['leave_type'] === 'special_privilege') {
                            continue;
                        }
                        $this->leaveLedgerModel->recordTransaction(
                            $employeeId,
                            $transaction['leave_type'],
                            'adjustment',
                            -$transaction['amount'],
                            null,
                            $remarkText !== '' ? 'Admin override: ' . $remarkText : 'Admin override'
                        );
                    }
                }

                $userId = $this->findEmployeeUserId($employeeId);
                if ($userId > 0) {
                    $this->notificationModel->create($userId, 'Leave credits adjusted', 'An admin adjustment was posted to your leave ledger.', 'leave_credit_adjustment', $employeeId);
                }

                $this->logUndoableAction('Admin leave override', $employeeId, [
                    'kind' => 'override',
                    'year' => $year,
                    'month' => $actionMonth,
                    'leave_type' => $leaveType,
                    'amount' => $amount,
                    'mode' => $mode,
                    'pay_status' => $payStatus,
                    'action_dates' => $actionDates,
                    'reason' => $reason,
                    'search_q' => $search,
                    'before_snapshot' => $beforeSnapshot,
                    'reverse_transactions' => $reverseTransactions,
                ]);
            }
        }
        $this->redirectToIndex(['q' => $search ?? '']);
    }

    public function undo() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectToIndex();
        }

        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $search = trim((string)($_POST['search_q'] ?? ''));
        if ($employeeId <= 0) {
            $_SESSION['error'] = 'Select a valid employee first.';
            $this->redirectToIndex(['q' => $search]);
        }

        [$auditRow, $payload] = $this->findLastUndoableAction($employeeId);
        if (!$auditRow || !$payload) {
            $_SESSION['error'] = 'No recent HR action is available to undo for this employee.';
            $this->redirectToIndex(['q' => $search]);
        }

        $monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
        $year = (int)($payload['year'] ?? date('Y'));
        $month = (int)($payload['month'] ?? 0);
        if ($month < 1 || $month > 12) {
            $_SESSION['error'] = 'Undo failed because the saved month target is invalid.';
            $this->redirectToIndex(['q' => $search]);
        }

        foreach (($payload['reverse_transactions'] ?? []) as $transaction) {
            $leaveType = $transaction['leave_type'] ?? '';
            $amount = (float)($transaction['amount'] ?? 0);
            if ($leaveType === '' || abs($amount) < 0.0005) {
                continue;
            }

            $recorded = $this->leaveLedgerModel->recordTransaction(
                $employeeId,
                $leaveType,
                'adjustment',
                $amount,
                null,
                $transaction['remarks'] ?? 'Undo HR action'
            );

            if (!$recorded) {
                $_SESSION['error'] = 'Undo failed because the reversal transaction could not be posted safely.';
                $this->redirectToIndex(['q' => $search]);
            }
        }

        $this->restoreLedgerRowSnapshot(
            $monthlyLedgerModel,
            $employeeId,
            $year,
            $month,
            $payload['before_snapshot'] ?? null
        );
        $this->recalculateBalances($monthlyLedgerModel, $employeeId);

        $this->markActionUndone((int)$auditRow->id, $payload);
        $_SESSION['success'] = 'Last HR action was undone for the selected employee.';
        $this->redirectToIndex(['q' => $search]);
    }

    public function liability_editor($employeeId) {
        $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
        $isIframe = isset($_GET['iframe']) && $_GET['iframe'] === 'true';
        $employee = $this->model('Employee')->findById((int)$employeeId);

        if (!$employee) {
            $_SESSION['error'] = 'Employee not found.';
            $this->redirect('leave-credits');
        }

        $salaryScheduleModel = $this->model('SalarySchedule');
        $salaryScheduleModel->seedDefaults();
        $reportModel = $this->model('LeaveFinancialLiabilityReport');
        $reportRow = $reportModel->getEmployeeRow((int)$employeeId, $year);
        $positions = $this->model('Position')->findAll();

        $data = [
            'title' => 'Financial Liability Editor',
            'employee' => $employee,
            'year' => $year,
            'positions' => $positions,
            'report_row' => $reportRow,
            'is_iframe' => $isIframe,
        ];

        $this->view('leaves/liability_editor', $data, $isIframe ? 'iframe' : 'main');
    }

    public function save_liability_editor($employeeId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('leave-credits');
        }

        $employeeId = (int)$employeeId;
        $year = (int)($_POST['year'] ?? date('Y'));
        $isIframe = isset($_POST['iframe']) && $_POST['iframe'] === 'true';
        $positionId = (int)($_POST['position_id'] ?? 0);
        $salaryStep = (int)($_POST['salary_step'] ?? 1);
        $basicSalary = isset($_POST['basic_salary']) && $_POST['basic_salary'] !== '' ? (float)$_POST['basic_salary'] : null;

        if ($salaryStep < 1 || $salaryStep > 8) {
            $salaryStep = 1;
        }

        $employeeModel = $this->model('Employee');
        $positionModel = $this->model('Position');
        $salaryScheduleModel = $this->model('SalarySchedule');
        $employee = $employeeModel->findById($employeeId);
        if (!$employee) {
            $_SESSION['error'] = 'Employee not found.';
            $this->redirect('leave-credits');
        }

        $this->saveEmployeeSalaryAssignment($employeeId, $positionId, $salaryStep);

        $position = $positionId > 0 ? $positionModel->findById($positionId) : null;
        if ($position && (int)$position->salary_grade > 0 && $basicSalary !== null) {
            $grid = $salaryScheduleModel->getEditableGrid($year);
            $grid[(int)$position->salary_grade][$salaryStep] = $basicSalary;
            $salaryScheduleModel->saveYear($year, $grid);
        }

        $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Updated financial liability source', 'employees', $employeeId, null, json_encode([
            'year' => $year,
            'position_id' => $positionId,
            'salary_step' => $salaryStep,
            'basic_salary' => $basicSalary,
        ]));

        $_SESSION['success'] = 'Financial liability source updated successfully.';
        $query = '?year=' . $year . ($isIframe ? '&iframe=true' : '');
        $this->redirect('leave-credits/liability/' . $employeeId . $query);
    }
}
