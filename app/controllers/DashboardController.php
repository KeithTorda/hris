<?php

class DashboardController extends Controller {
    private $userModel;
    private $employeeModel;
    private $leaveApplicationModel;
    private $leaveLedgerModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->employeeModel = $this->model('Employee');
        $this->leaveApplicationModel = $this->model('LeaveApplication');
        $this->leaveLedgerModel = $this->model('LeaveLedger');
    }

    public function index() {
        $totalUsers = 0;
        $totalEmployees = 0;
        $pendingLeaves = 0;
        $processedLeaves = 0;
        $recentLeaves = [];
        $clientBalances = null;
        
        $isSecretary = ($_SESSION['user_role'] ?? '') === 'secretary';
        $isClient = ($_SESSION['user_role'] ?? '') === 'client';
        $officeIds = [];
        
        if ($isSecretary) {
            $officeIds = $this->model('SecretaryOfficeAssignment')->getOfficeIdsByUser($_SESSION['user_id']);
        }

        try {
            if ($isClient) {
                $employee = $this->employeeModel->getProfileByUserId($_SESSION['user_id']);
                if ($employee) {
                    $clientBalances = [
                        'employee_name' => trim((string)(($employee->first_name ?? '') . ' ' . ($employee->surname ?? ''))),
                        'position_title' => $employee->position_title ?? 'Unassigned',
                        'vl' => $this->leaveLedgerModel->getCurrentBalance($employee->id, 'vacation'),
                        'sl' => $this->leaveLedgerModel->getCurrentBalance($employee->id, 'sick'),
                        'spl' => $this->leaveLedgerModel->getCurrentBalance($employee->id, 'special_privilege'),
                    ];
                }
            } elseif ($isSecretary) {
                // For secretary, count users related to active employees in their offices
                $employeesInOffice = $this->employeeModel->findAllActiveByOfficeIds($officeIds);
                $totalEmployees = count($employeesInOffice);
                // System users count for secretary could just match employee count, or distinct user IDs
                $totalUsers = $totalEmployees; 
                
                if (!empty($officeIds)) {
                    $pendingLeaves = $this->leaveApplicationModel->countByStatusAndOfficeIds('pending', $officeIds);
                    $processedLeaves = $this->leaveApplicationModel->countByStatusAndOfficeIds('approved', $officeIds);
                    $recentLeaves = $this->leaveApplicationModel->findRecentByOfficeIds(5, $officeIds);
                }
            } else {
                $totalUsers = $this->userModel->countAll();
                $totalEmployees = count($this->employeeModel->findAllActive());
                $pendingLeaves = $this->leaveApplicationModel->countByStatus('pending');
                $processedLeaves = $this->leaveApplicationModel->countByStatus('approved');
                $recentLeaves = $this->leaveApplicationModel->findRecent(5);
            }
        } catch (Exception $e) {}

        $recentRows = [];
        foreach ($recentLeaves as $leave) {
            $status = strtolower($leave->status ?? 'pending');
            $statusClass = 'text-gray-700 bg-gray-100';
            if ($status === 'pending') {
                $statusClass = 'text-yellow-700 bg-yellow-100';
            } elseif ($status === 'approved') {
                $statusClass = 'text-green-700 bg-green-100';
            } elseif ($status === 'reviewed') {
                $statusClass = 'text-blue-700 bg-blue-100';
            } elseif ($status === 'disapproved' || $status === 'rejected') {
                $statusClass = 'text-red-700 bg-red-100';
            }

            $recentRows[] = [
                trim(($leave->first_name ?? '') . ' ' . ($leave->surname ?? '')),
                ucwords(str_replace('_', ' ', $leave->leave_type ?? '')),
                date('M d', strtotime($leave->start_date)) . ' - ' . date('M d', strtotime($leave->end_date)),
                ucfirst($status),
                $statusClass
            ];
        }

        $data = [
            'title' => 'Dashboard',
            'active_menu' => 'dashboard',
            'is_client_dashboard' => $isClient,
            'client_leave_balances' => $clientBalances,
            'stats' => [
                'users' => $totalUsers,
                'active_employees' => $totalEmployees,
                'pending_leaves' => $pendingLeaves,
                'leave_credits_processed' => $processedLeaves
            ],
            'recent_leaves' => $recentRows
        ];

        $this->view('dashboard/index', $data);
    }
}
