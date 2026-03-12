<?php

class OfficeController extends Controller {
    private $officeModel;
    private $divisionModel;
    private $auditLogModel;

    public function __construct() {
        $this->officeModel = $this->model('Office');
        $this->divisionModel = $this->model('Division');
        $this->auditLogModel = $this->model('AuditLog');
    }

    /**
     * Display the Offices & Divisions management page
     */
    public function index() {
        $offices = [];
        $divisions = [];
        
        try {
            $offices = $this->officeModel->findAll();
            $divisions = $this->divisionModel->findAllWithOffices();
        } catch (Exception $e) {
            // Error handling left out for skeleton brevity
        }

        $data = [
            'title' => 'Manage Offices & Divisions',
            'active_menu' => 'offices',
            'offices' => $offices,
            'divisions' => $divisions
        ];

        $this->view('offices/index', $data);
    }

    /**
     * Store a new main Office
     */
    public function store_office() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'office_name' => trim($_POST['office_name'] ?? ''),
                'office_code' => trim($_POST['office_code'] ?? '')
            ];
            
            if (!empty($data['office_name']) && !empty($data['office_code'])) {
                try {
                    $this->officeModel->create($data);
                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created office', 'offices', null, null, json_encode($data));
                } catch (Exception $e) {}
            }
        }
        $this->redirect('offices');
    }

    /**
     * Store a new Division tied to an Office
     */
    public function store_division() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'office_id' => $_POST['office_id'] ?? null,
                'division_name' => trim($_POST['division_name'] ?? ''),
                'division_code' => trim($_POST['division_code'] ?? '')
            ];
            
            if ($data['office_id'] && !empty($data['division_name']) && !empty($data['division_code'])) {
                try {
                    $this->divisionModel->create($data);
                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created division', 'divisions', null, null, json_encode($data));
                } catch (Exception $e) {}
            }
        }
        $this->redirect('offices');
    }

    /**
     * Update an Office
     */
    public function update_office($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'office_name' => trim($_POST['office_name'] ?? ''),
                'office_code' => trim($_POST['office_code'] ?? '')
            ];
            
            if (!empty($data['office_name']) && !empty($data['office_code'])) {
                $this->officeModel->update($id, $data);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Updated office', 'offices', $id, null, json_encode($data));
            }
        }
        $this->redirect('offices');
    }

    /**
     * Delete an Office
     */
    public function delete_office($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->officeModel->delete($id);
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deleted office', 'offices', $id, null, null);
        }
        $this->redirect('offices');
    }

    /**
     * Update a Division
     */
    public function update_division($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'office_id' => $_POST['office_id'] ?? null,
                'division_name' => trim($_POST['division_name'] ?? ''),
                'division_code' => trim($_POST['division_code'] ?? '')
            ];
            
            if ($data['office_id'] && !empty($data['division_name']) && !empty($data['division_code'])) {
                $this->divisionModel->update($id, $data);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Updated division', 'divisions', $id, null, json_encode($data));
            }
        }
        $this->redirect('offices');
    }

    /**
     * Delete a Division
     */
    public function delete_division($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->divisionModel->delete($id);
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deleted division', 'divisions', $id, null, null);
        }
        $this->redirect('offices');
    }
}
