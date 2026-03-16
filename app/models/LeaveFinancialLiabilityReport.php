<?php

class LeaveFinancialLiabilityReport {
    private $db;
    private $salaryScheduleModel;
    private const CONSTANT_FACTOR = 0.048193;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->salaryScheduleModel = new SalarySchedule();
    }

    public function generate($year, $officeId = 'all', $divisionId = 'all', $search = '') {
        $year = (int)$year;
        $search = trim((string)$search);
        $this->salaryScheduleModel->seedDefaults();

        $sql = "
            SELECT
                e.id AS employee_id,
                e.employee_no,
                COALESCE(NULLIF(TRIM(pds.agency_employee_no), ''), e.employee_no, '') AS id_number,
                COALESCE(NULLIF(TRIM(CONCAT(
                    COALESCE(pds.surname, ''),
                    CASE WHEN COALESCE(pds.first_name, '') <> '' THEN ', ' ELSE '' END,
                    COALESCE(pds.first_name, ''),
                    CASE WHEN COALESCE(pds.middle_name, '') <> '' THEN CONCAT(' ', LEFT(pds.middle_name, 1), '.') ELSE '' END
                )), ''), e.employee_no, 'Unnamed Employee') AS employee_name,
                COALESCE(p.position_title, 'Unassigned') AS position_title,
                COALESCE(p.salary_grade, 0) AS salary_grade,
                COALESCE(e.salary_step, 1) AS salary_step,
                COALESCE(o.office_name, 'Unassigned') AS office_name,
                COALESCE(d.division_name, 'Unassigned') AS division_name,
                COALESCE(yb.vl_balance, 0) AS vl_balance,
                COALESCE(yb.sl_balance, 0) AS sl_balance,
                COALESCE(py.vl_balance, 0) AS prior_vl_balance,
                COALESCE(py.sl_balance, 0) AS prior_sl_balance,
                COALESCE(yr_usage.used_vl, 0) AS used_vl,
                COALESCE(yr_usage.used_sl, 0) AS used_sl,
                COALESCE(yr_earned.earned_vl, 0) AS earned_vl,
                COALESCE(yr_earned.earned_sl, 0) AS earned_sl
            FROM employees e
            LEFT JOIN personal_data_sheet pds ON pds.employee_id = e.id
            LEFT JOIN positions p ON p.id = e.position_id
            LEFT JOIN offices o ON o.id = e.office_id
            LEFT JOIN divisions d ON d.id = e.division_id
            LEFT JOIN (
                SELECT ll.employee_id, ll.vl_balance, ll.sl_balance
                FROM leave_ledgers ll
                INNER JOIN (
                    SELECT employee_id, MAX(month) AS max_month
                    FROM leave_ledgers
                    WHERE year = :year
                    GROUP BY employee_id
                ) latest ON latest.employee_id = ll.employee_id
                         AND latest.max_month = ll.month
                WHERE ll.year = :year
            ) yb ON yb.employee_id = e.id
            LEFT JOIN (
                SELECT ll.employee_id, ll.vl_balance, ll.sl_balance
                FROM leave_ledgers ll
                INNER JOIN (
                    SELECT employee_id, MAX(month) AS max_month
                    FROM leave_ledgers
                    WHERE year = :prior_year
                    GROUP BY employee_id
                ) latest ON latest.employee_id = ll.employee_id
                         AND latest.max_month = ll.month
                WHERE ll.year = :prior_year
            ) py ON py.employee_id = e.id
            LEFT JOIN (
                SELECT
                    employee_id,
                    SUM(vl_used_pay) AS used_vl,
                    SUM(sl_used_pay) AS used_sl
                FROM leave_ledgers
                WHERE year = :year
                GROUP BY employee_id
            ) yr_usage ON yr_usage.employee_id = e.id
            LEFT JOIN (
                SELECT
                    employee_id,
                    SUM(vl_earned) AS earned_vl,
                    SUM(sl_earned) AS earned_sl
                FROM leave_ledgers
                WHERE year = :year
                GROUP BY employee_id
            ) yr_earned ON yr_earned.employee_id = e.id
            WHERE e.employment_status = 'active'
        ";

        if ($officeId !== 'all') {
            $sql .= " AND e.office_id = :office_id";
        }
        if ($divisionId !== 'all') {
            $sql .= " AND e.division_id = :division_id";
        }
        if ($search !== '') {
            $sql .= "
                AND (
                    e.employee_no LIKE :search
                    OR COALESCE(pds.surname, '') LIKE :search
                    OR COALESCE(pds.first_name, '') LIKE :search
                    OR CONCAT(COALESCE(pds.surname, ''), ', ', COALESCE(pds.first_name, '')) LIKE :search
                    OR COALESCE(p.position_title, '') LIKE :search
                )
            ";
        }
        $sql .= " ORDER BY employee_name ASC";

        $this->db->query($sql);
        $this->db->bind(':year', $year);
        $this->db->bind(':prior_year', $year - 1);
        if ($officeId !== 'all') {
            $this->db->bind(':office_id', (int)$officeId);
        }
        if ($divisionId !== 'all') {
            $this->db->bind(':division_id', (int)$divisionId);
        }
        if ($search !== '') {
            $this->db->bind(':search', '%' . $search . '%');
        }

        $employees = $this->db->resultSet();
        $rows = [];
        $summary = [
            'total_basic_salary' => 0.00,
            'total_prior_vl' => 0.000,
            'total_prior_sl' => 0.000,
            'total_used_vl' => 0.000,
            'total_used_sl' => 0.000,
            'total_earned_vl' => 0.000,
            'total_earned_sl' => 0.000,
            'total_current_vl' => 0.000,
            'total_current_sl' => 0.000,
            'total_vl' => 0.000,
            'total_sl' => 0.000,
            'total_leave' => 0.000,
            'total_financial_liability' => 0.00,
        ];
        $missingSalaryCount = 0;

        foreach ($employees as $employee) {
            $vl = round((float)$employee->vl_balance, 3);
            $sl = round((float)$employee->sl_balance, 3);
            $priorVl = round((float)$employee->prior_vl_balance, 3);
            $priorSl = round((float)$employee->prior_sl_balance, 3);
            $usedVl = round((float)$employee->used_vl, 3);
            $usedSl = round((float)$employee->used_sl, 3);
            $earnedVl = round((float)$employee->earned_vl, 3);
            $earnedSl = round((float)$employee->earned_sl, 3);
            $totalLeave = round($vl + $sl, 3);
            $salaryGrade = max(0, (int)$employee->salary_grade);
            $step = (int)$employee->salary_step;
            if ($step < 1 || $step > 8) {
                $step = 1;
            }

            $basicSalary = $salaryGrade > 0
                ? $this->salaryScheduleModel->getSalary($year, $salaryGrade, $step)
                : null;
            $amount = $basicSalary !== null
                ? round($basicSalary * $totalLeave * self::CONSTANT_FACTOR, 2)
                : 0.00;

            if ($basicSalary === null) {
                $missingSalaryCount++;
            }

            $rows[] = [
                'employee_id' => (int)$employee->employee_id,
                'name' => $employee->employee_name,
                'id_number' => $employee->id_number,
                'position' => $employee->position_title,
                'sg' => $salaryGrade > 0 ? $salaryGrade : null,
                'step' => $step,
                'balance_as_of_prior_vl' => $priorVl,
                'balance_as_of_prior_sl' => $priorSl,
                'used_vl' => $usedVl,
                'used_sl' => $usedSl,
                'earned_vl' => $earnedVl,
                'earned_sl' => $earnedSl,
                'balance_as_of_current_vl' => $vl,
                'balance_as_of_current_sl' => $sl,
                'vl' => $vl,
                'sl' => $sl,
                'total_leave' => $totalLeave,
                'basic_salary' => $basicSalary,
                'constant_factor' => self::CONSTANT_FACTOR,
                'amount' => $amount,
                'office_name' => $employee->office_name,
                'division_name' => $employee->division_name,
                'employee_no' => $employee->employee_no,
                'salary_missing' => $basicSalary === null,
            ];

            $summary['total_vl'] += $vl;
            $summary['total_sl'] += $sl;
            $summary['total_basic_salary'] += (float)($basicSalary ?? 0);
            $summary['total_prior_vl'] += $priorVl;
            $summary['total_prior_sl'] += $priorSl;
            $summary['total_used_vl'] += $usedVl;
            $summary['total_used_sl'] += $usedSl;
            $summary['total_earned_vl'] += $earnedVl;
            $summary['total_earned_sl'] += $earnedSl;
            $summary['total_current_vl'] += $vl;
            $summary['total_current_sl'] += $sl;
            $summary['total_leave'] += $totalLeave;
            $summary['total_financial_liability'] += $amount;
        }

        usort($rows, static function ($a, $b) {
            if ($a['amount'] === $b['amount']) {
                return strcmp($a['name'], $b['name']);
            }
            return $b['amount'] <=> $a['amount'];
        });

        foreach ($rows as $index => &$row) {
            $row['no'] = $index + 1;
        }
        unset($row);

        return [
            'rows' => $rows,
            'summary' => [
                'total_basic_salary' => round($summary['total_basic_salary'], 2),
                'total_prior_vl' => round($summary['total_prior_vl'], 3),
                'total_prior_sl' => round($summary['total_prior_sl'], 3),
                'total_used_vl' => round($summary['total_used_vl'], 3),
                'total_used_sl' => round($summary['total_used_sl'], 3),
                'total_earned_vl' => round($summary['total_earned_vl'], 3),
                'total_earned_sl' => round($summary['total_earned_sl'], 3),
                'total_current_vl' => round($summary['total_current_vl'], 3),
                'total_current_sl' => round($summary['total_current_sl'], 3),
                'total_vl' => round($summary['total_vl'], 3),
                'total_sl' => round($summary['total_sl'], 3),
                'total_leave' => round($summary['total_leave'], 3),
                'total_financial_liability' => round($summary['total_financial_liability'], 2),
            ],
            'year' => $year,
            'constant_factor' => self::CONSTANT_FACTOR,
            'missing_salary_count' => $missingSalaryCount,
        ];
    }

    public function getEmployeeRow($employeeId, $year) {
        $report = $this->generate($year, 'all', 'all', '');
        foreach ($report['rows'] as $row) {
            if ((int)$row['employee_id'] === (int)$employeeId) {
                return $row;
            }
        }

        return null;
    }
}
