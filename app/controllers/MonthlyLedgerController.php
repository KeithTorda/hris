<?php

class MonthlyLedgerController extends Controller {
    private $monthlyLedgerModel;
    private $employeeModel;

    public function __construct() {
        if (!isset($_SESSION['user_role'])) {
            $this->redirect('login');
        }
        $this->monthlyLedgerModel = $this->model('MonthlyLeaveLedger');
        $this->employeeModel = $this->model('Employee');
    }

    /**
     * Show the batch entry grid for a specific employee and year
     */
    public function employee($employeeId) {
        $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
        $isIframe = isset($_GET['iframe']) && $_GET['iframe'] === 'true';
        
        // Use basic query to get employee if getEmployeeById behaves differently
        $db = Database::getInstance();
        $db->query("SELECT e.*, u.email, p.surname, p.first_name, p.middle_name, p.agency_employee_no,
                           pos.position_title, off.office_name, divi.division_name as division
                    FROM employees e
                    LEFT JOIN users u ON e.user_id = u.id
                    LEFT JOIN personal_data_sheet p ON e.id = p.employee_id
                    LEFT JOIN positions pos ON e.position_id = pos.id
                    LEFT JOIN offices off ON e.office_id = off.id
                    LEFT JOIN divisions divi ON e.division_id = divi.id
                    WHERE e.id = :id");
        $db->bind(':id', $employeeId);
        $employee = $db->single();
        
        if ($employee) {
            $db->query("SELECT MIN(date_from) as first_day FROM pds_work_experience WHERE employee_id = :id AND gov_service = 'Yes'");
            $db->bind(':id', $employeeId);
            $service = $db->single();
            $employee->first_day_of_service = $service && $service->first_day ? $service->first_day : null;
        }

        if (!$employee) {
            $_SESSION['error'] = 'Employee not found.';
            $this->redirect('employees');
        }

        $ledgers = $this->monthlyLedgerModel->getLedgersByYear($employeeId, $year);
        $ledgerGrid = [];
        for ($m = 0; $m <= 12; $m++) {
            $found = null;
            foreach ($ledgers as $l) {
                if ((int)$l->month === $m) {
                    $found = $l;
                    break;
                }
            }
            $ledgerGrid[$m] = $found;
        }

        $data = [
            'title' => 'Monthly Leave Ledger',
            'active_menu' => 'leave-credits',
            'employee' => $employee,
            'year' => $year,
            'ledgerGrid' => $ledgerGrid,
            'is_iframe' => $isIframe
        ];

        $this->view('leaves/monthly_ledger_card', $data, $isIframe ? 'iframe' : 'main');
    }

    /**
     * Save the batch entry for standard accrual and usage
     */
    public function save($employeeId) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $year = (int)$_POST['year'];
            $isIframe = isset($_POST['iframe']) && $_POST['iframe'] === 'true';
            $months = $_POST['months'] ?? []; 

            if (!isset($months[0])) {
                $existingMonth0 = $this->monthlyLedgerModel->getLedger($employeeId, $year, 0);
                $months[0] = [
                    'vl_balance' => $existingMonth0 ? (string)$existingMonth0->vl_balance : '0.000',
                    'sl_balance' => $existingMonth0 ? (string)$existingMonth0->sl_balance : '0.000',
                ];
            }
            
            // Get employee's first day of service for expected calculation
            $db = Database::getInstance();
            $db->query("SELECT MIN(date_from) as first_day FROM pds_work_experience WHERE employee_id = :id AND gov_service = 'Yes'");
            $db->bind(':id', $employeeId);
            $service = $db->single();
            $firstDay = $service && $service->first_day ? $service->first_day : date('Y-m-d');
            $startYear = (int)date('Y', strtotime($firstDay));
            $startMonth = (int)date('n', strtotime($firstDay));
            $startDay = (int)date('j', strtotime($firstDay));
            
            $auditModel = $this->model('AuditLog');

            foreach ($months as $month => $data) {
                $m = (int)$month;
                $inputVlEarned = isset($data['vl_earned']) && $data['vl_earned'] !== '' ? (float)$data['vl_earned'] : 0.000;
                $inputSlEarned = isset($data['sl_earned']) && $data['sl_earned'] !== '' ? (float)$data['sl_earned'] : 0.000;
                
                $isOverride = 0;
                $overrideReason = null;
                
                if ($m > 0) {
                    $inputSlEarned = $inputVlEarned;
                    $expectedEarned = 0.000;
                    if ($year > $startYear || ($year === $startYear && $m > $startMonth)) {
                        $expectedEarned = 1.250;
                    } elseif ($year === $startYear && $m === $startMonth) {
                        $daysInMonth = (int)date('t', strtotime("$year-$m-01"));
                        $workingDays = max(0, $daysInMonth - $startDay + 1);
                        $expectedEarned = round(($workingDays / $daysInMonth) * 1.25, 3);
                    }
                    
                    if (abs($inputVlEarned - $expectedEarned) > 0.005 || abs($inputSlEarned - $expectedEarned) > 0.005) {
                        if ($inputVlEarned > 0 || $inputSlEarned > 0 || $expectedEarned > 0) {
                            $isOverride = 1;
                            $overrideReason = "Manual adjustment from expected $expectedEarned";
                            
                            $auditModel->log($_SESSION['user_id'] ?? null, "Manual override of earned leave for M:$m Y:$year", 'leave_ledgers', $employeeId, null, json_encode([
                                'expected' => $expectedEarned,
                                'input_vl' => $inputVlEarned,
                                'input_sl' => $inputSlEarned,
                                'user_remarks' => $data['remarks'] ?? ''
                            ]));
                        }
                    }
                } else {
                    // Month 0 (Beginning Balance row) has its values injected directly as balances
                    // We map them to earned temporarily so they can be saved, but we'll flag them in calculateContinuousBalances
                    $inputVlEarned = $data['vl_balance'] !== '' ? (float)$data['vl_balance'] : 0.000;
                    $inputSlEarned = $data['sl_balance'] !== '' ? (float)$data['sl_balance'] : 0.000;
                }

                $saveData = [
                    'employee_id' => $employeeId,
                    'year' => $year,
                    'month' => $m,
                    'vl_earned' => $inputVlEarned,
                    'vl_used_pay' => isset($data['vl_used_pay']) && $data['vl_used_pay'] !== '' ? (float)$data['vl_used_pay'] : 0.000,
                    'vl_used_nopay' => isset($data['vl_used_nopay']) && $data['vl_used_nopay'] !== '' ? (float)$data['vl_used_nopay'] : 0.000,
                    'sl_earned' => $inputSlEarned,
                    'sl_used_pay' => isset($data['sl_used_pay']) && $data['sl_used_pay'] !== '' ? (float)$data['sl_used_pay'] : 0.000,
                    'sl_used_nopay' => isset($data['sl_used_nopay']) && $data['sl_used_nopay'] !== '' ? (float)$data['sl_used_nopay'] : 0.000,
                    'period_from' => $data['period_from'] ?? null,
                    'period_to' => $data['period_to'] ?? null,
                    'remarks' => $data['remarks'] ?? null,
                    'is_manual_override' => $isOverride,
                    'override_reason' => $overrideReason
                ];
                
                // If it's month 0, we override the default saveLedger logic slightly because we want to save them explicitly to vl_balance, sl_balance. 
                // Wait, saveLedger only saves the input columns. We must save month 0 and then immediately update its calculated fields!
                $this->monthlyLedgerModel->saveLedger($saveData);
                if ($m === 0) {
                    $existing = $this->monthlyLedgerModel->getLedger($employeeId, $year, 0);
                    if ($existing) {
                        $this->monthlyLedgerModel->updateCalculatedFields($existing->id, 0, $inputVlEarned, $inputSlEarned);
                    }
                }
            }

            // Calculation engine for the running balances
            $this->calculateContinuousBalances($employeeId);

            $_SESSION['success'] = "Monthly ledger for $year updated successfully.";
            $query = '?year=' . $year . ($isIframe ? '&iframe=true' : '');
            $this->redirect('monthly-ledger/employee/' . $employeeId . $query);
        } else {
            $this->redirect('dashboard');
        }
    }

    /**
     * Year Close Process: Generates the next year's empty ledger items
     */
    public function closeYear($employeeId) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $year = (int)$_POST['year'];
            $isIframe = isset($_POST['iframe']) && $_POST['iframe'] === 'true';
            $nextYear = $year + 1;

            // Generate Month 0 (Beginning Balance) and 12 empty records for the next year
            for ($m = 0; $m <= 12; $m++) {
                $existing = $this->monthlyLedgerModel->getLedger($employeeId, $nextYear, $m);
                if (!$existing) {
                    $this->monthlyLedgerModel->saveLedger([
                        'employee_id' => $employeeId,
                        'year' => $nextYear,
                        'month' => $m,
                        'vl_earned' => 0.000,
                        'vl_used_pay' => 0.000,
                        'vl_used_nopay' => 0.000,
                        'sl_earned' => 0.000,
                        'sl_used_pay' => 0.000,
                        'sl_used_nopay' => 0.000,
                        'period_from' => null,
                        'period_to' => null,
                        'remarks' => null
                    ]);
                }
            }

            // Recalculate so that December's balance correctly flows into January of the new year
            $this->calculateContinuousBalances($employeeId);

            $_SESSION['success'] = "Year $year processed. $nextYear ledger is now ready.";
            $query = '?year=' . $nextYear . ($isIframe ? '&iframe=true' : '');
            $this->redirect('monthly-ledger/employee/' . $employeeId . $query);
        } else {
            $this->redirect('dashboard');
        }
    }

    private function calculateContinuousBalances($employeeId) {
        // Fetch ALL ledgers for this employee ordered chronologically
        $ledgers = $this->monthlyLedgerModel->getLedgersByEmployee($employeeId);
        
        $runningVlBalance = 0.000;
        $runningSlBalance = 0.000;
        $currentYear = 0;

        foreach ($ledgers as $ledger) {
            if ((int)$ledger->month === 0) {
                if ($currentYear !== 0 && (int)$ledger->year > $currentYear) {
                    // Carry over from previous year into Month 0
                    $this->monthlyLedgerModel->updateCalculatedFields(
                        $ledger->id,
                        0.000, 
                        $runningVlBalance,
                        $runningSlBalance
                    );
                } else {
                    // Seed balance reading
                    $runningVlBalance = (float)$ledger->vl_balance;
                    $runningSlBalance = (float)$ledger->sl_balance;
                }
                $currentYear = (int)$ledger->year;
                continue;
            }
            
            $currentYear = (int)$ledger->year;
            // Sick Leave Earned mirrors Vacation Leave Earned
            $sl_earned = (float)$ledger->vl_earned;

            // Compute current month balances (Previous Balance + Earned - Used w/ Pay)
            $runningVlBalance += (float)$ledger->vl_earned - (float)$ledger->vl_used_pay;
            $runningSlBalance += $sl_earned - (float)$ledger->sl_used_pay;

            // Save the synchronized SL earned and running balances back to the row
            $this->monthlyLedgerModel->updateCalculatedFields(
                $ledger->id,
                $sl_earned,
                $runningVlBalance,
                $runningSlBalance
            );
        }
    }
}
