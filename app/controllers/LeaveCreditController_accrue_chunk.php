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

                // Recalculate everything to update the continuous running balance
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

        foreach ($ledgers as $ledger) {
            $sl_earned = $ledger->vl_earned;
            $runningVlBalance += (float)$ledger->vl_earned - (float)$ledger->vl_used_pay;
            $runningSlBalance += (float)$sl_earned - (float)$ledger->sl_used_pay;

            $monthlyLedgerModel->updateCalculatedFields(
                $ledger->id,
                $sl_earned,
                $runningVlBalance,
                $runningSlBalance
            );
        }
    }
