<?php

class LeaveLedger {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get the ledger history for a specific employee and leave type
     */
    public function getHistory($employeeId, $leaveType) {
        $sql = "
            SELECT * FROM leave_ledger 
            WHERE employee_id = :employee_id AND leave_type = :leave_type
            ORDER BY transaction_date DESC, id DESC
        ";
        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':leave_type', $leaveType);
        return $this->db->resultSet();
    }

    /**
     * Fetch the current up-to-date balance for an employee's specific leave type
     */
    public function getCurrentBalance($employeeId, $leaveType) {
        if ($leaveType === 'vacation' || $leaveType === 'sick') {
            $sql = "
                SELECT vl_balance, sl_balance FROM leave_ledgers 
                WHERE employee_id = :employee_id 
                ORDER BY year DESC, month DESC LIMIT 1
            ";
            $this->db->query($sql);
            $this->db->bind(':employee_id', $employeeId);
            $row = $this->db->single();
            if ($row) {
                return $leaveType === 'vacation' ? $row->vl_balance : $row->sl_balance;
            }
            return 0.000;
        }

        $sql = "
            SELECT balance FROM leave_ledger 
            WHERE employee_id = :employee_id AND leave_type = :leave_type
            ORDER BY transaction_date DESC, id DESC LIMIT 1
        ";
        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':leave_type', $leaveType);
        $row = $this->db->single();
        return $row ? $row->balance : 0.000;
    }

    public function getLastTransactionDate($employeeId, $leaveType = null) {
        $sql = "SELECT transaction_date FROM leave_ledger WHERE employee_id = :employee_id";
        if ($leaveType !== null) {
            $sql .= " AND leave_type = :leave_type";
        }
        $sql .= " ORDER BY transaction_date DESC, id DESC LIMIT 1";

        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        if ($leaveType !== null) {
            $this->db->bind(':leave_type', $leaveType);
        }
        $row = $this->db->single();
        return $row ? $row->transaction_date : null;
    }

    /**
     * Log a new transaction (Accrual or Deduction)
     */
    public function recordTransaction($employeeId, $leaveType, $type, $amount, $referenceId = null, $remarks = '') {
        $currentBalance = $this->getCurrentBalance($employeeId, $leaveType);
        $earned = 0;
        $deducted = 0;

        if ($type === 'accrual' || $type === 'initial_balance' || $type === 'adjustment') {
            if ($amount >= 0) {
                $earned = $amount;
            } else {
                $deducted = abs($amount);
            }
            $newBalance = $currentBalance + $amount;
        } else {
            $deducted = $amount;
            $newBalance = $currentBalance - $amount;
        }

        // Government rule: never allow negative leave balances.
        if ($newBalance < 0) {
            return false;
        }

        $sql = "INSERT INTO leave_ledger 
                (employee_id, transaction_date, reference_type, reference_id, leave_type, earned, deducted, balance, remarks)
                VALUES 
                (:employee_id, CURDATE(), :ref_type, :ref_id, :leave_type, :earned, :deducted, :balance, :remarks)";

        $this->db->query($sql);
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':ref_type', $type);
        $this->db->bind(':ref_id', $referenceId);
        $this->db->bind(':leave_type', $leaveType);
        $this->db->bind(':earned', $earned);
        $this->db->bind(':deducted', $deducted);
        $this->db->bind(':balance', $newBalance);
        $this->db->bind(':remarks', $remarks);
        
        return $this->db->execute();
    }
}
