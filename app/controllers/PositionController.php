<?php

class PositionController extends Controller {
    private $positionModel;
    private $auditLogModel;

    public function __construct() {
        $this->positionModel = $this->model('Position');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index() {
        $positions = $this->positionModel->findAll();
        $this->view('positions/index', [
            'title' => 'Positions',
            'active_menu' => 'positions',
            'positions' => $positions
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'position_title' => trim($_POST['position_title'] ?? ''),
                'item_number' => trim($_POST['item_number'] ?? ''),
                'salary_grade' => (int)($_POST['salary_grade'] ?? 0),
                'employment_type' => $_POST['employment_type'] ?? 'permanent'
            ];

            if ($data['position_title'] !== '' && $data['salary_grade'] > 0) {
                $this->positionModel->create($data);
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created position', 'positions', null, null, json_encode($data));
            }
        }
        $this->redirect('positions');
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $existing = $this->positionModel->findById($id);
            $data = [
                'position_title' => trim($_POST['position_title'] ?? ''),
                'item_number' => trim($_POST['item_number'] ?? ''),
                'salary_grade' => (int)($_POST['salary_grade'] ?? 0),
                'employment_type' => $_POST['employment_type'] ?? 'permanent'
            ];
            if ($data['position_title'] !== '' && $data['salary_grade'] > 0) {
                $this->positionModel->update($id, $data);
                $this->auditLogModel->log(
                    $_SESSION['user_id'] ?? null,
                    'Updated position',
                    'positions',
                    $id,
                    $existing ? json_encode($existing) : null,
                    json_encode($data)
                );
            }
        }
        $this->redirect('positions');
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $existing = $this->positionModel->findById($id);
            $this->positionModel->delete($id);
            $this->auditLogModel->log(
                $_SESSION['user_id'] ?? null,
                'Deleted position',
                'positions',
                $id,
                $existing ? json_encode($existing) : null,
                null
            );
        }
        $this->redirect('positions');
    }
}

