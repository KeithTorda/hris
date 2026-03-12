<?php

class ServiceRecordController extends Controller {
    private $serviceRecordModel;
    private $employeeModel;
    private $leaveLedgerModel;
    private $auditLogModel;
    private $secretaryOfficeAssignmentModel;

    public function __construct() {
        $this->serviceRecordModel = $this->model('ServiceRecord');
        $this->employeeModel = $this->model('Employee');
        $this->leaveLedgerModel = $this->model('LeaveLedger');
        $this->auditLogModel = $this->model('AuditLog');
        $this->secretaryOfficeAssignmentModel = $this->model('SecretaryOfficeAssignment');
    }

    public function index() {
        $records = $this->serviceRecordModel->findAll();
        $employees = $this->employeeModel->findAllActive();
        $selectedEmployeeId = (int)($_GET['employee_id'] ?? 0);

        if (($_SESSION['user_role'] ?? '') === 'secretary') {
            $allowedOffices = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
            $employees = array_values(array_filter($employees, function ($emp) use ($allowedOffices) {
                return in_array((int)($emp->office_id ?? 0), $allowedOffices, true);
            }));
            $allowedEmployeeIds = array_map(function ($emp) { return (int)$emp->id; }, $employees);
            $records = array_values(array_filter($records, function ($row) use ($allowedEmployeeIds) {
                return in_array((int)($row->employee_id ?? 0), $allowedEmployeeIds, true);
            }));
        }

        if ($selectedEmployeeId > 0) {
            if ($this->canAccessEmployee($selectedEmployeeId)) {
                $records = array_values(array_filter($records, function ($row) use ($selectedEmployeeId) {
                    return (int)($row->employee_id ?? 0) === $selectedEmployeeId;
                }));
            } else {
                $selectedEmployeeId = 0;
            }
        }

        $this->view('service_records/index', [
            'title' => 'Service Records',
            'active_menu' => 'service-records',
            'records' => $records,
            'employees' => $employees,
            'selected_employee_id' => $selectedEmployeeId
        ]);
    }

    public function store() {
        if (($_SESSION['user_role'] ?? '') === 'secretary') {
            $this->redirect('service-records');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'employee_id' => (int)($_POST['employee_id'] ?? 0),
                'month' => (int)($_POST['month'] ?? 0),
                'year' => (int)($_POST['year'] ?? 0),
                'days_present' => (float)($_POST['days_present'] ?? 0),
                'leave_without_pay' => (float)($_POST['leave_without_pay'] ?? 0),
            ];

            if ($data['employee_id'] > 0 && $data['month'] >= 1 && $data['month'] <= 12 && $data['year'] > 2000) {
                if (!$this->canAccessEmployee($data['employee_id'])) {
                    $this->redirect('service-records');
                }
                $this->serviceRecordModel->create($data);

                $earned = max(0, ($data['days_present'] - $data['leave_without_pay']) / 24);
                $earned = number_format($earned, 3, '.', '');
                if ($earned > 0) {
                    $this->leaveLedgerModel->recordTransaction($data['employee_id'], 'vacation', 'accrual', (float)$earned, null, 'Service record accrual');
                    $this->leaveLedgerModel->recordTransaction($data['employee_id'], 'sick', 'accrual', (float)$earned, null, 'Service record accrual');
                }

                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created service record', 'service_record', null, null, json_encode($data));
            }
        }
        $this->redirect('service-records');
    }

    public function update($id) {
        if (($_SESSION['user_role'] ?? '') === 'secretary') {
            $this->redirect('service-records');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $existing = $this->serviceRecordModel->findById($id);
            $data = [
                'employee_id' => (int)($_POST['employee_id'] ?? 0),
                'month' => (int)($_POST['month'] ?? 0),
                'year' => (int)($_POST['year'] ?? 0),
                'days_present' => (float)($_POST['days_present'] ?? 0),
                'leave_without_pay' => (float)($_POST['leave_without_pay'] ?? 0),
            ];

            if ($data['employee_id'] > 0 && $data['month'] >= 1 && $data['month'] <= 12 && $data['year'] > 2000) {
                if (!$this->canAccessEmployee($data['employee_id'])) {
                    $this->redirect('service-records');
                }
                $this->serviceRecordModel->update($id, $data);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Updated service record', 'service_record', $id, $existing ? json_encode($existing) : null, json_encode($data));
            }
        }
        $this->redirect('service-records');
    }

    public function delete($id) {
        if (($_SESSION['user_role'] ?? '') === 'secretary') {
            $this->redirect('service-records');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $existing = $this->serviceRecordModel->findById($id);
            if ($existing && !$this->canAccessEmployee((int)$existing->employee_id)) {
                $this->redirect('service-records');
            }
            $this->serviceRecordModel->delete($id);
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deleted service record', 'service_record', $id, null, null);
        }
        $this->redirect('service-records');
    }

    private function canAccessEmployee($employeeId) {
        if (($_SESSION['user_role'] ?? '') !== 'secretary') {
            return true;
        }

        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee || !$employee->office_id) {
            return false;
        }
        $allowedOffices = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
        return in_array((int)$employee->office_id, $allowedOffices, true);
    }
}
