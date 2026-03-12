<?php

class ReportController extends Controller {

    public function index() {
        $offices = [];
        try {
            $offices = $this->model('Office')->findAll();
        } catch (Exception $e) {}

        $this->view('reports/index', [
            'active_menu' => 'reports',
            'title' => 'System Reports & Analytics',
            'offices' => $offices
        ]);
    }

    public function generate() {
        $reportType = $_GET['type'] ?? 'roster';
        $officeId = $_GET['office_id'] ?? 'all';
        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;

        $reportData = [];
        $reportTitle = "System Report";
        
        $db = Database::getInstance();

        if ($reportType === 'roster') {
            $reportTitle = "Active Employee Roster";
            
            // Build Query
            $sql = "SELECT e.employee_no as id, CONCAT(pds.first_name, ' ', pds.surname) as name, 
                           COALESCE(p.position_title, 'Unassigned') as position, COALESCE(o.office_name, 'Unassigned') as office, e.employment_status as status
                    FROM employees e
                    JOIN personal_data_sheet pds ON e.id = pds.employee_id
                    LEFT JOIN positions p ON e.position_id = p.id
                    LEFT JOIN offices o ON e.office_id = o.id
                    WHERE e.employment_status = 'active'";
            
            if ($officeId !== 'all') {
                $sql .= " AND e.office_id = :office_id";
            }
            $sql .= " ORDER BY o.office_name, pds.surname";
            
            $db->query($sql);
            if ($officeId !== 'all') {
                $db->bind(':office_id', $officeId);
            }
            
            $results = $db->resultSet();
            // Convert objects to associative arrays for the view template
            foreach ($results as $row) {
                $reportData[] = (array)$row;
            }

        } else if ($reportType === 'leave_balances') {
            $reportTitle = "Leave Credits Balance Report";
            
            $sql = "SELECT CONCAT(pds.first_name, ' ', pds.surname) as name,
                           (SELECT balance FROM leave_ledger WHERE employee_id = e.id AND leave_type = 'vacation' ORDER BY id DESC LIMIT 1) as vl_balance,
                           (SELECT balance FROM leave_ledger WHERE employee_id = e.id AND leave_type = 'sick' ORDER BY id DESC LIMIT 1) as sl_balance,
                           (SELECT transaction_date FROM leave_ledger WHERE employee_id = e.id ORDER BY id DESC LIMIT 1) as last_updated
                    FROM employees e
                    JOIN personal_data_sheet pds ON e.id = pds.employee_id
                    WHERE e.employment_status = 'active'";
            
            $db->query($sql);
            $results = $db->resultSet();
            
            foreach ($results as $row) {
                $reportData[] = [
                    'name' => $row->name,
                    'vl_balance' => number_format($row->vl_balance ?? 0, 3),
                    'sl_balance' => number_format($row->sl_balance ?? 0, 3),
                    'last_updated' => $row->last_updated ?? 'Never'
                ];
            }
        } else if ($reportType === 'monthly_leave_summary') {
            $reportTitle = "Monthly Leave Summary";
            $sql = "SELECT DATE_FORMAT(la.created_at, '%Y-%m') as month,
                           COUNT(*) as total_applications,
                           SUM(CASE WHEN la.status = 'approved' THEN 1 ELSE 0 END) as approved,
                           SUM(CASE WHEN la.status = 'disapproved' THEN 1 ELSE 0 END) as disapproved,
                           SUM(CASE WHEN la.status = 'pending' THEN 1 ELSE 0 END) as pending
                    FROM leave_applications la
                    WHERE 1=1";
            if ($dateFrom) {
                $sql .= " AND la.created_at >= :date_from";
            }
            if ($dateTo) {
                $sql .= " AND la.created_at <= :date_to";
            }
            $sql .= " GROUP BY DATE_FORMAT(la.created_at, '%Y-%m') ORDER BY month DESC";
            $db->query($sql);
            if ($dateFrom) $db->bind(':date_from', $dateFrom . ' 00:00:00');
            if ($dateTo) $db->bind(':date_to', $dateTo . ' 23:59:59');
            $results = $db->resultSet();
            foreach ($results as $row) {
                $reportData[] = [
                    'month' => $row->month,
                    'total_applications' => $row->total_applications,
                    'approved' => $row->approved,
                    'disapproved' => $row->disapproved,
                    'pending' => $row->pending
                ];
            }
        } else if ($reportType === 'leave_utilization') {
            $reportTitle = "Leave Utilization Report";
            $sql = "SELECT CONCAT(pds.first_name, ' ', pds.surname) as employee,
                           SUM(CASE WHEN ll.leave_type = 'vacation' THEN ll.deducted ELSE 0 END) as used_vl,
                           SUM(CASE WHEN ll.leave_type = 'sick' THEN ll.deducted ELSE 0 END) as used_sl
                    FROM employees e
                    JOIN personal_data_sheet pds ON pds.employee_id = e.id
                    LEFT JOIN leave_ledger ll ON ll.employee_id = e.id
                    WHERE e.employment_status = 'active'
                    GROUP BY e.id
                    ORDER BY employee ASC";
            $db->query($sql);
            $results = $db->resultSet();
            foreach ($results as $row) {
                $reportData[] = [
                    'employee' => $row->employee,
                    'used_vl' => number_format($row->used_vl ?? 0, 3),
                    'used_sl' => number_format($row->used_sl ?? 0, 3),
                ];
            }
        } else if ($reportType === 'terminal_leave') {
            $reportTitle = "Terminal Leave Computation";
            $sql = "SELECT CONCAT(pds.first_name, ' ', pds.surname) as employee,
                           (SELECT balance FROM leave_ledger WHERE employee_id = e.id AND leave_type = 'vacation' ORDER BY id DESC LIMIT 1) as vl_balance,
                           (SELECT balance FROM leave_ledger WHERE employee_id = e.id AND leave_type = 'sick' ORDER BY id DESC LIMIT 1) as sl_balance
                    FROM employees e
                    JOIN personal_data_sheet pds ON pds.employee_id = e.id
                    WHERE e.employment_status IN ('active', 'resigned', 'retired')
                    ORDER BY employee ASC";
            $db->query($sql);
            $results = $db->resultSet();
            foreach ($results as $row) {
                $vl = (float)($row->vl_balance ?? 0);
                $sl = (float)($row->sl_balance ?? 0);
                $reportData[] = [
                    'employee' => $row->employee,
                    'vl_balance' => number_format($vl, 3),
                    'sl_balance' => number_format($sl, 3),
                    'total_leave_days' => number_format($vl + $sl, 3)
                ];
            }
        } else if ($reportType === 'form6_summary') {
            $reportTitle = "Printable CSC Form 6 Summary";
            $sql = "SELECT CONCAT(pds.first_name, ' ', pds.surname) as employee,
                           la.leave_type,
                           la.start_date,
                           la.end_date,
                           la.working_days_applied as days,
                           la.status
                    FROM leave_applications la
                    JOIN employees e ON e.id = la.employee_id
                    JOIN personal_data_sheet pds ON pds.employee_id = e.id
                    ORDER BY la.created_at DESC";
            $db->query($sql);
            $results = $db->resultSet();
            foreach ($results as $row) {
                $reportData[] = [
                    'employee' => $row->employee,
                    'leave_type' => ucwords(str_replace('_', ' ', $row->leave_type)),
                    'start_date' => $row->start_date,
                    'end_date' => $row->end_date,
                    'days' => $row->days,
                    'status' => ucfirst($row->status)
                ];
            }
        }

        $this->view('reports/viewer', [
            'title' => $reportTitle,
            'reportType' => $reportType,
            'reportData' => $reportData,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'officeId' => $officeId
        ], 'print'); // Note: utilizing a 'print' layout if we create one, or just standard view
    }
}
