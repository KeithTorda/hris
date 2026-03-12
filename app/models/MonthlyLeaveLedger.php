<?php

class MonthlyLeaveLedger {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all monthly ledgers for an employee across all years
     */
    public function getLedgersByEmployee($employeeId) {
        $this->db->query("SELECT * FROM leave_ledgers WHERE employee_id = :employee_id ORDER BY year ASC, month ASC");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->resultSet();
    }

    /**
     * Get ledgers for an employee for a specific year
     */
    public function getLedgersByYear($employeeId, $year) {
        $this->db->query("SELECT * FROM leave_ledgers WHERE employee_id = :employee_id AND year = :year ORDER BY month ASC");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':year', $year);
        return $this->db->resultSet();
    }

    /**
     * Get a specific month's ledger
     */
    public function getLedger($employeeId, $year, $month) {
        $this->db->query("SELECT * FROM leave_ledgers WHERE employee_id = :employee_id AND year = :year AND month = :month");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->bind(':year', $year);
        $this->db->bind(':month', $month);
        return $this->db->single();
    }

    /**
     * Save or update a monthly ledger entry from HR batch entry
     */
    public function saveLedger($data) {
        $existing = $this->getLedger($data['employee_id'], $data['year'], $data['month']);

        if ($existing) {
            $this->db->query("
                UPDATE leave_ledgers SET
                    period_from = :period_from,
                    period_to = :period_to,
                    vl_earned = :vl_earned,
                    vl_used_pay = :vl_used_pay,
                    vl_used_nopay = :vl_used_nopay,
                    sl_earned = :sl_earned,
                    sl_used_pay = :sl_used_pay,
                    sl_used_nopay = :sl_used_nopay,
                    remarks = :remarks,
                    is_manual_override = :is_manual_override,
                    override_reason = :override_reason
                WHERE id = :id
            ");
            $this->db->bind(':id', $existing->id);
        } else {
            $this->db->query("
                INSERT INTO leave_ledgers 
                (employee_id, year, month, period_from, period_to, vl_earned, vl_used_pay, vl_used_nopay, sl_earned, sl_used_pay, sl_used_nopay, remarks, is_manual_override, override_reason)
                VALUES 
                (:employee_id, :year, :month, :period_from, :period_to, :vl_earned, :vl_used_pay, :vl_used_nopay, :sl_earned, :sl_used_pay, :sl_used_nopay, :remarks, :is_manual_override, :override_reason)
            ");
            $this->db->bind(':employee_id', $data['employee_id']);
            $this->db->bind(':year', $data['year']);
            $this->db->bind(':month', $data['month']);
        }

        $this->db->bind(':vl_earned', $data['vl_earned'] !== '' ? $data['vl_earned'] : 0.000);
        $this->db->bind(':vl_used_pay', $data['vl_used_pay'] !== '' ? $data['vl_used_pay'] : 0.000);
        $this->db->bind(':vl_used_nopay', $data['vl_used_nopay'] !== '' ? $data['vl_used_nopay'] : 0.000);
        $this->db->bind(':sl_earned', $data['sl_earned'] !== '' ? $data['sl_earned'] : 0.000);
        $this->db->bind(':sl_used_pay', $data['sl_used_pay'] !== '' ? $data['sl_used_pay'] : 0.000);
        $this->db->bind(':sl_used_nopay', $data['sl_used_nopay'] !== '' ? $data['sl_used_nopay'] : 0.000);
        
        $this->db->bind(':period_from', $data['period_from'] ?? null);
        $this->db->bind(':period_to', $data['period_to'] ?? null);
        $this->db->bind(':remarks', $data['remarks'] ?? null);
        $this->db->bind(':is_manual_override', isset($data['is_manual_override']) ? (int)$data['is_manual_override'] : 0);
        $this->db->bind(':override_reason', $data['override_reason'] ?? null);

        return $this->db->execute();
    }
    
    /**
     * Update calculated fields directly
     */
    public function updateCalculatedFields($id, $sl_earned, $vl_balance, $sl_balance) {
        $this->db->query("UPDATE leave_ledgers SET sl_earned = :sl_earned, vl_balance = :vl_balance, sl_balance = :sl_balance WHERE id = :id");
        $this->db->bind(':sl_earned', $sl_earned);
        $this->db->bind(':vl_balance', $vl_balance);
        $this->db->bind(':sl_balance', $sl_balance);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
