<?php

class EmployeeController extends Controller {
    private $employeeModel;
    private $auditLogModel;
    private $secretaryOfficeAssignmentModel;
    private $notificationModel;

    public function __construct() {
        // Load the model
        $this->employeeModel = $this->model('Employee');
        $this->auditLogModel = $this->model('AuditLog');
        $this->secretaryOfficeAssignmentModel = $this->model('SecretaryOfficeAssignment');
        $this->notificationModel = $this->model('Notification');
    }

    /**
     * Show the employees list
     */
    public function index() {
        $employees = [];
        try {
            if (($_SESSION['user_role'] ?? '') === 'secretary') {
                $officeIds = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
                $employees = $this->employeeModel->findAllActiveByOfficeIds($officeIds);
            } else {
                $employees = $this->employeeModel->findAllActive();
            }
        } catch (Exception $e) {
            // Failsafe for skeleton without DB
        }

        // Fetch pending users if user is admin
        $pendingUsers = [];
        if (($_SESSION['user_role'] ?? '') === 'admin') {
            $pendingUsers = $this->employeeModel->getPendingUsers();
        }

        // Fetch divisions and offices
        $officesList = [];
        $divisionsList = [];
        $isSecretary = ($_SESSION['user_role'] ?? '') === 'secretary';

        if ($isSecretary && isset($officeIds) && !empty($officeIds)) {
            $officesList = $this->model('Office')->findByIds($officeIds);
            $divisionsList = $this->model('Division')->findAllWithOfficesByIds($officeIds);
        } else if (!$isSecretary) {
            $officesList = $this->model('Office')->findAll();
            $divisionsList = $this->model('Division')->findAllWithOffices();
        }

        // Prepare data for the view
        $data = [
            'title' => 'Employees Roster',
            'active_menu' => 'employees',
            // Pass strictly real database records
            'employees' => $employees,
            'pending_users' => $pendingUsers,
            'offices' => $officesList,
            'divisions' => $divisionsList,
            'positions' => $this->model('Position')->findAll()
        ];

        $this->view('employees/index', $data);
    }

    /**
     * Show the creation form (PDS)
     */
    public function create() {
        $step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
        if ($step < 1 || $step > 6) {
            $step = 1;
        }

        $data = [
            'title' => 'Register PDS',
            'active_menu' => 'employees',
            'step' => $step,
            'pds' => null,
            'true_sections' => [],
            'civil_services' => [],
            'work_experiences' => [],
            'voluntary_works' => [],
            'learning_developments' => []
        ];
        
        $this->view('employees/pds_form', $data);
    }

    /**
     * Store new Employee and PDS data
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $db = Database::getInstance();
            
            try {
                $db->query("START TRANSACTION");

                // 1. Create User Account (Default format: firstname.surname@hrpro.gov.ph)
                $email = strtolower(str_replace(' ', '.', $_POST['first_name']) . '.' . str_replace(' ', '', $_POST['surname']) . '@hrpro.gov.ph');
                
                $this->model('User')->create([
                    'role' => 'client',
                    'email' => $email,
                    'password' => 'password123',
                    'status' => 'active'
                ]);
                $db->query("SELECT LAST_INSERT_ID() as id");
                $userId = $db->single()->id;

                // 2. Create Employee Record (No office/division yet, just active status)
                $empNo = 'EMP-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $db->query("INSERT INTO employees (user_id, employee_no, employment_status) VALUES (:user_id, :emp_no, 'active')");
                $db->bind(':user_id', $userId);
                $db->bind(':emp_no', $empNo);
                $db->execute();
                
                $db->query("SELECT LAST_INSERT_ID() as id");
                $employeeId = $db->single()->id;

                // 3. Save PDS Data
                $_POST['employee_id'] = $employeeId;
                $pdsModel = $this->model('PersonalDataSheet');
                $pdsModel->savePersonalInformation($_POST);
                $pdsModel->saveTrueSchemaFromPost((int)$employeeId, $_POST);

                $db->query("COMMIT");
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created employee record', 'employees', $employeeId, null, json_encode(['user_id' => $userId, 'employee_no' => $empNo]));
                
            } catch (Exception $e) {
                $db->query("ROLLBACK");
                // In production, log the error and return with message
                echo "Error: " . $e->getMessage();
                die();
            }
        }
        
        $this->redirect('employees');
    }

    /**
     * Delete an employee (hard delete, kept for backward compat)
     */
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->employeeModel->delete($id);
            $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deleted employee record', 'employees', $id, null, null);
        }
        $this->redirect('employees');
    }

    /**
     * Show separated (resigned/retired/terminated) employees
     */
    public function separated() {
        $employees = [];
        try {
            if (($_SESSION['user_role'] ?? '') === 'secretary') {
                $officeIds = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
                $employees = $this->employeeModel->findAllSeparatedByOfficeIds($officeIds);
            } else {
                $employees = $this->employeeModel->findAllSeparated();
            }
        } catch (Exception $e) {}

        $data = [
            'title' => 'Deactivated Accounts',
            'active_menu' => 'separated-employees',
            'employees' => $employees
        ];

        $this->view('employees/separated', $data);
    }

    /**
     * Deactivate an employee (mark as resigned)
     */
    public function deactivate($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
                $this->redirect('employees');
            }

            $employee = $this->employeeModel->findById($id);
            if ($employee && $employee->employment_status === 'active') {
                $this->employeeModel->deactivate($id);
                $this->auditLogModel->log(
                    $_SESSION['user_id'] ?? null,
                    'Deactivated employee (resigned)',
                    'employees',
                    $id,
                    json_encode(['status' => 'active']),
                    json_encode(['status' => 'resigned', 'date_separated' => date('Y-m-d')])
                );
                $this->notifyEmployeeByEmployeeId($id, 'Account deactivated', 'Your employee account has been deactivated. Please contact HR for any concerns.');
                $_SESSION['success'] = 'Employee has been deactivated and moved to Deactivated Accounts.';
            }
        }
        $this->redirect('employees');
    }

    /**
     * Reactivate a separated employee
     */
    public function reactivate($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
                $this->redirect('employees/separated');
            }

            $employee = $this->employeeModel->findById($id);
            if ($employee && $employee->employment_status !== 'active') {
                $this->employeeModel->reactivate($id);
                $this->auditLogModel->log(
                    $_SESSION['user_id'] ?? null,
                    'Reactivated employee',
                    'employees',
                    $id,
                    json_encode(['status' => $employee->employment_status]),
                    json_encode(['status' => 'active'])
                );
                $this->notifyEmployeeByEmployeeId($id, 'Account reactivated', 'Your employee account has been reactivated. You may now log in again.');
                $_SESSION['success'] = 'Employee has been reactivated and moved back to the active roster.';
            }
        }
        $this->redirect('employees/separated');
    }

    public function export() {
        $employees = [];
        try {
            if (($_SESSION['user_role'] ?? '') === 'secretary') {
                $officeIds = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
                $employees = $this->employeeModel->findAllActiveByOfficeIds($officeIds);
            } else {
                $employees = $this->employeeModel->findAllActive();
            }
        } catch (Exception $e) {
            $employees = [];
        }

        $filename = 'employees_export_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Employee No', 'Name', 'Email', 'Office', 'Division', 'Position', 'Employment Type', 'Status']);

        foreach ($employees as $emp) {
            $name = trim(($emp->first_name ?? '') . ' ' . ($emp->surname ?? ''));
            if ($name === '') {
                $name = $emp->employee_no ?? 'Unknown';
            }

            fputcsv($output, [
                $emp->employee_no ?? '',
                $name,
                $emp->email ?? '',
                $emp->office_name ?? '',
                $emp->division_name ?? '',
                $emp->position_title ?? '',
                $emp->employment_type ?? '',
                $emp->employment_status ?? ''
            ]);
        }

        fclose($output);
        exit();
    }

    public function assign($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $officeId = (int)($_POST['office_id'] ?? 0);
            $divisionId = (int)($_POST['division_id'] ?? 0);
            $positionId = (int)($_POST['position_id'] ?? 0);
            $salaryStep = (int)($_POST['salary_step'] ?? 1);
            if ($salaryStep < 1 || $salaryStep > 8) {
                $salaryStep = 1;
            }

            if ($officeId > 0 && $divisionId > 0 && $positionId > 0) {
                if (($this->isSecretary() && !$this->secretaryCanAccessOffice($officeId))) {
                    $this->redirect('employees');
                }
                $db = Database::getInstance();
                $db->query("UPDATE employees SET office_id = :office_id, division_id = :division_id, position_id = :position_id, salary_step = :salary_step WHERE id = :id");
                $db->bind(':office_id', $officeId);
                $db->bind(':division_id', $divisionId);
                $db->bind(':position_id', $positionId);
                $db->bind(':salary_step', $salaryStep);
                $db->bind(':id', $id);
                $db->execute();
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Assigned employee to office/division/position', 'employees', $id, null, json_encode([
                    'office_id' => $officeId,
                    'division_id' => $divisionId,
                    'position_id' => $positionId,
                    'salary_step' => $salaryStep
                ]));
            }
        }
        $this->redirect('employees');
    }
    
    public function edit($id) {
        if (!hasRole(['admin', 'secretary'])) {
            $this->redirect('dashboard');
        }

        if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
            $this->redirect('employees');
        }

        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            $this->redirect('employees');
        }

        $pdsModel = $this->model('PersonalDataSheet');
        $pds = $pdsModel->findByEmployeeId($id);
        $trueSections = $pdsModel->getTrueSchemaSections((int)$id);
        
        $civil_services = [];
        $work_experiences = [];
        $voluntary_works = [];
        $learning_developments = [];
        
        if ($pds) {
            $civil_services = $pdsModel->getCivilService($id);
            $work_experiences = $pdsModel->getWorkExperience($id);
            $voluntary_works = $pdsModel->getVoluntaryWork($id);
            $learning_developments = $pdsModel->getLearningDevelopment($id);
        }

        if (!$pds) {
            $pds = (object)[];
        }

        $locationModel = $this->model('Location');
        $this->hydrateAddressIdsFromTrueSections($pds, $trueSections, $locationModel);

        $step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
        $isIframe = isset($_GET['iframe']) && $_GET['iframe'] == 'true';
        $isAjax = isset($_GET['ajax']) && $_GET['ajax'] == 'true';

        $data = [
            'title' => 'Edit Personal Data Sheet',
            'active_menu' => 'employees',
            'employee' => $employee,
            'pds' => $pds,
            'true_sections' => $trueSections,
            'civil_services' => $civil_services,
            'work_experiences' => $work_experiences,
            'voluntary_works' => $voluntary_works,
            'learning_developments' => $learning_developments,
            'step' => $step,
            'edit_admin_view' => true,
            'is_iframe' => $isIframe,
            'is_ajax' => $isAjax
        ];
        
        $layout = $isIframe ? 'iframe' : ($isAjax ? '' : 'main');
        $this->view('employees/pds_form', $data, $layout);
    }

    public function update_pds($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && hasRole(['admin', 'secretary'])) {
            if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
                $this->redirect('employees');
            }

            $employeeId = $id;
            $db = Database::getInstance();
            
            try {
                $db->query("START TRANSACTION");

                $pdsModel = $this->model('PersonalDataSheet');
                $isIframeQS = (isset($_GET['iframe']) && $_GET['iframe'] == 'true') ? '&iframe=true' : '';
                $isAjaxQS = (isset($_GET['ajax']) && $_GET['ajax'] == 'true') ? '&ajax=true' : '';
                $isAjax = isset($_GET['ajax']) && $_GET['ajax'] == 'true';

                // Save PDS Data
                $_POST['employee_id'] = $employeeId;
                $pdsModel->savePersonalInformation($_POST);
                $pdsModel->saveTrueSchemaFromPost($employeeId, $_POST);

                if (isset($_POST['career_service'])) {
                    $pdsModel->saveDynamicRows($employeeId, 'pds_civil_service', 
                        ['career_service', 'rating', 'date_of_examination', 'place_of_examination', 'license_number', 'license_date'], 
                        [   
                            'career_service' => $_POST['career_service'] ?? [],
                            'civil_rating' => $_POST['civil_rating'] ?? [],
                            'civil_date' => $_POST['civil_date'] ?? [],
                            'civil_place' => $_POST['civil_place'] ?? [],
                            'civil_license_no' => $_POST['civil_license_no'] ?? [],
                            'civil_license_date' => $_POST['civil_license_date'] ?? []
                        ]
                    );
                }

                if (isset($_POST['work_from'])) {
                    [$normalizedWorkToDates, $normalizedWorkToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['work_to'] ?? [],
                        $_POST['work_to_text'] ?? [],
                        $_POST['work_to_mode'] ?? []
                    );
                    $_POST['work_to'] = $normalizedWorkToDates;
                    $_POST['work_to_text'] = $normalizedWorkToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_work_experience', 
                        ['date_from', 'date_to', 'position_title', 'department_agency', 'monthly_salary', 'salary_grade', 'appointment_status', 'gov_service'], 
                        [   
                            'work_from' => $_POST['work_from'] ?? [],
                            'work_to' => $_POST['work_to'] ?? [],
                            'work_position' => $_POST['work_position'] ?? [],
                            'work_agency' => $_POST['work_agency'] ?? [],
                            'work_salary' => $_POST['work_salary'] ?? [],
                            'work_grade' => $_POST['work_grade'] ?? [],
                            'work_status' => $_POST['work_status'] ?? [],
                            'work_gov' => $_POST['work_gov'] ?? []
                        ]
                    );
                }

                if (isset($_POST['vol_org'])) {
                    [$normalizedVolToDates, $normalizedVolToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['vol_to'] ?? [],
                        $_POST['vol_to_text'] ?? [],
                        $_POST['vol_to_mode'] ?? []
                    );
                    $_POST['vol_to'] = $normalizedVolToDates;
                    $_POST['vol_to_text'] = $normalizedVolToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_voluntary_work', 
                        ['organization_name', 'organization_address', 'date_from', 'date_to', 'hours', 'position'], 
                        [   
                            'vol_org' => $_POST['vol_org'] ?? [],
                            'vol_address' => $_POST['vol_address'] ?? [],
                            'vol_from' => $_POST['vol_from'] ?? [],
                            'vol_to' => $_POST['vol_to'] ?? [],
                            'vol_hours' => $_POST['vol_hours'] ?? [],
                            'vol_position' => $_POST['vol_position'] ?? []
                        ]
                    );
                }

                if (isset($_POST['ld_title'])) {
                    [$normalizedLdToDates, $normalizedLdToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['ld_to'] ?? [],
                        $_POST['ld_to_text'] ?? [],
                        $_POST['ld_to_mode'] ?? []
                    );
                    $_POST['ld_to'] = $normalizedLdToDates;
                    $_POST['ld_to_text'] = $normalizedLdToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_learning_development', 
                        ['title', 'date_from', 'date_to', 'hours', 'type_of_ld', 'conducted_by'], 
                        [   
                            'ld_title' => $_POST['ld_title'] ?? [],
                            'ld_from' => $_POST['ld_from'] ?? [],
                            'ld_to' => $_POST['ld_to'] ?? [],
                            'ld_hours' => $_POST['ld_hours'] ?? [],
                            'ld_type' => $_POST['ld_type'] ?? [],
                            'ld_sponsor' => $_POST['ld_sponsor'] ?? []
                        ]
                    );
                }

                if (!$pdsModel->saveTrueSchemaFromPost((int)$employeeId, $_POST)) {
                    throw new Exception("Unable to save complete PDS sections.");
                }

                $db->query("COMMIT");
                
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Admin/Sec updated PDS', 'personal_data_sheet', $employeeId, null, null);

                // If submitting or just saving
                if (isset($_POST['status']) && $_POST['status'] === 'submitted') {
                    $pdsModel->updateStatus($employeeId, 'submitted');
                    $_SESSION['success'] = 'Employee PDS has been updated and submitted for review.';
                    if ($isAjax) {
                        $this->json(['success' => true]);
                        return;
                    }
                    $this->redirect('employees' . ($isIframeQS ? '?success=1' : ''));
                    return;
                }
                
                $nextStep = isset($_POST['next_step']) ? (int)$_POST['next_step'] : 1;
                if ($isAjax) {
                    $this->json(['success' => true, 'next_url' => url('employees/edit/' . $employeeId . '?step=' . $nextStep . $isAjaxQS)]);
                    return;
                }
                $this->redirect('employees/edit/' . $employeeId . '?step=' . $nextStep . $isIframeQS);
                return;
                
            } catch (Exception $e) {
                $db->query("ROLLBACK");
                $_SESSION['error'] = 'Error: ' . $e->getMessage();
                if (isset($_GET['ajax']) && $_GET['ajax'] == 'true') {
                    $this->json(['success' => false, 'error' => $e->getMessage()], 400);
                    return;
                }
                $this->redirect('employees/edit/' . $employeeId . '?step=' . (isset($_POST['step']) ? $_POST['step'] : 1) . $isIframeQS);
                return;
            }
        }
        
        $this->redirect('employees');
    }

    /**
     * Show the logged-in Client's PDS
     */
    public function my_pds() {
        $userId = $_SESSION['user_id'];
        
        // Find if this user already has an employee record
        $employee = $this->employeeModel->findByUserId($userId);
        $pds = null;
        $civil_services = [];
        $work_experiences = [];
        $voluntary_works = [];
        $learning_developments = [];
        $trueSections = [];

        if ($employee) {
            $pdsModel = $this->model('PersonalDataSheet');
            $pds = $pdsModel->findByEmployeeId($employee->id);
            $trueSections = $pdsModel->getTrueSchemaSections((int)$employee->id);
            if ($pds) {
                $civil_services = $pdsModel->getCivilService($employee->id);
                $work_experiences = $pdsModel->getWorkExperience($employee->id);
                $voluntary_works = $pdsModel->getVoluntaryWork($employee->id);
                $learning_developments = $pdsModel->getLearningDevelopment($employee->id);
            }
        }

        if (!$pds) {
            $pds = (object)[];
        }

        $locationModel = $this->model('Location');
        $this->hydrateAddressIdsFromTrueSections($pds, $trueSections, $locationModel);

        $step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

        $data = [
            'title' => 'My Personal Data Sheet',
            'active_menu' => 'my-pds',
            'pds' => $pds,
            'true_sections' => $trueSections,
            'civil_services' => $civil_services,
            'work_experiences' => $work_experiences,
            'voluntary_works' => $voluntary_works,
            'learning_developments' => $learning_developments,
            'step' => $step,
            'is_client_view' => true // Flag to tell the view where to POST
        ];
        
        $this->view('employees/pds_form', $data);
    }

    /**
     * Store/Update the logged-in Client's PDS
     */
    public function store_my_pds() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_SESSION['user_id'];
            $db = Database::getInstance();
            
            try {
                $db->query("START TRANSACTION");

                // 1. Check if employee backbone exists for this user_id
                $employee = $this->employeeModel->findByUserId($userId);
                $employeeId = null;

                if (!$employee) {
                    // Create backbone Employee Record
                    // Ensure that the user ID exists in the users table first. If the DB was wiped, their session might be stale.
                    $db->query("SELECT id FROM users WHERE id = :user_id");
                    $db->bind(':user_id', $userId);
                    $checkUser = $db->single();
                    
                    if(!$checkUser) {
                        throw new Exception("Your user session is invalid. Please log out and register again.");
                    }

                    $empNo = 'EMP-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                    // Explicitly set structural IDs to NULL for a new client
                    $db->query("INSERT INTO employees (user_id, employee_no, office_id, division_id, position_id, employment_status) VALUES (:user_id, :emp_no, NULL, NULL, NULL, 'active')");
                    $db->bind(':user_id', $userId);
                    $db->bind(':emp_no', $empNo);
                    $db->execute();
                    
                    $db->query("SELECT LAST_INSERT_ID() as id");
                    $employeeId = $db->single()->id;
                } else {
                    $employeeId = $employee->id;
                }

                $pdsModel = $this->model('PersonalDataSheet');
                $existingPds = $pdsModel->findByEmployeeId($employeeId);
                if ($existingPds && ($existingPds->status ?? '') === 'locked') {
                    throw new Exception("Your PDS is locked and can no longer be modified.");
                }

                // 2. Save PDS Data
                $_POST['employee_id'] = $employeeId;
                $pdsModel->savePersonalInformation($_POST);
                $pdsModel->saveTrueSchemaFromPost($employeeId, $_POST);

                // Process dynamic arrays (Step 4 & 5) if they exist
                if (isset($_POST['career_service'])) {
                    $pdsModel->saveDynamicRows($employeeId, 'pds_civil_service', 
                        ['career_service', 'rating', 'date_of_examination', 'place_of_examination', 'license_number', 'license_date'], 
                        [   
                            'career_service' => $_POST['career_service'] ?? [],
                            'civil_rating' => $_POST['civil_rating'] ?? [],
                            'civil_date' => $_POST['civil_date'] ?? [],
                            'civil_place' => $_POST['civil_place'] ?? [],
                            'civil_license_no' => $_POST['civil_license_no'] ?? [],
                            'civil_license_date' => $_POST['civil_license_date'] ?? []
                        ]
                    );
                }

                if (isset($_POST['work_from'])) {
                    [$normalizedWorkToDates, $normalizedWorkToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['work_to'] ?? [],
                        $_POST['work_to_text'] ?? [],
                        $_POST['work_to_mode'] ?? []
                    );
                    $_POST['work_to'] = $normalizedWorkToDates;
                    $_POST['work_to_text'] = $normalizedWorkToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_work_experience', 
                        ['date_from', 'date_to', 'position_title', 'department_agency', 'monthly_salary', 'salary_grade', 'appointment_status', 'gov_service'], 
                        [   
                            'work_from' => $_POST['work_from'] ?? [],
                            'work_to' => $_POST['work_to'] ?? [],
                            'work_position' => $_POST['work_position'] ?? [],
                            'work_agency' => $_POST['work_agency'] ?? [],
                            'work_salary' => $_POST['work_salary'] ?? [],
                            'work_grade' => $_POST['work_grade'] ?? [],
                            'work_status' => $_POST['work_status'] ?? [],
                            'work_gov' => $_POST['work_gov'] ?? []
                        ]
                    );
                }

                if (isset($_POST['vol_org'])) {
                    [$normalizedVolToDates, $normalizedVolToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['vol_to'] ?? [],
                        $_POST['vol_to_text'] ?? [],
                        $_POST['vol_to_mode'] ?? []
                    );
                    $_POST['vol_to'] = $normalizedVolToDates;
                    $_POST['vol_to_text'] = $normalizedVolToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_voluntary_work', 
                        ['organization_name', 'organization_address', 'date_from', 'date_to', 'hours', 'position'], 
                        [   
                            'vol_org' => $_POST['vol_org'] ?? [],
                            'vol_address' => $_POST['vol_address'] ?? [],
                            'vol_from' => $_POST['vol_from'] ?? [],
                            'vol_to' => $_POST['vol_to'] ?? [],
                            'vol_hours' => $_POST['vol_hours'] ?? [],
                            'vol_position' => $_POST['vol_position'] ?? []
                        ]
                    );
                }

                if (isset($_POST['ld_title'])) {
                    [$normalizedLdToDates, $normalizedLdToTexts] = $this->normalizeDateOrTextArrays(
                        $_POST['ld_to'] ?? [],
                        $_POST['ld_to_text'] ?? [],
                        $_POST['ld_to_mode'] ?? []
                    );
                    $_POST['ld_to'] = $normalizedLdToDates;
                    $_POST['ld_to_text'] = $normalizedLdToTexts;

                    $pdsModel->saveDynamicRows($employeeId, 'pds_learning_development', 
                        ['title', 'date_from', 'date_to', 'hours', 'type_of_ld', 'conducted_by'], 
                        [   
                            'ld_title' => $_POST['ld_title'] ?? [],
                            'ld_from' => $_POST['ld_from'] ?? [],
                            'ld_to' => $_POST['ld_to'] ?? [],
                            'ld_hours' => $_POST['ld_hours'] ?? [],
                            'ld_type' => $_POST['ld_type'] ?? [],
                            'ld_sponsor' => $_POST['ld_sponsor'] ?? []
                        ]
                    );
                }

                if (!$pdsModel->saveTrueSchemaFromPost((int)$employeeId, $_POST)) {
                    throw new Exception("Unable to save complete PDS sections.");
                }

                // Update session name if they provided a first name
                if (!empty($_POST['first_name'])) {
                    $_SESSION['user_name'] = $_POST['first_name'];
                }

                $db->query("COMMIT");
                
                // If it was submitted for completion, redirect to dashboard
                if (isset($_POST['status']) && $_POST['status'] === 'submitted') {
                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Submitted PDS', 'personal_data_sheet', $employeeId, null, json_encode(['status' => 'submitted']));

                    $db->query("SELECT id FROM users WHERE role IN ('admin', 'secretary') AND status = 'active'");
                    $reviewers = $db->resultSet();
                    $notificationModel = $this->model('Notification');
                    foreach ($reviewers as $reviewer) {
                        $notificationModel->create(
                            $reviewer->id,
                            'New PDS submitted',
                            ($_SESSION['user_name'] ?? 'Employee') . ' submitted a Personal Data Sheet for review.',
                            'pds_submitted',
                            $employeeId
                        );
                    }
                    $_SESSION['success'] = 'Your Personal Data Sheet has been submitted successfully for review.';
                    $this->redirect('dashboard');
                    return;
                }
                
                // Determine next step from form submission
                $nextStep = isset($_POST['next_step']) ? (int)$_POST['next_step'] : 1;
                $this->redirect('my-pds?step=' . $nextStep);
                return;
                
            } catch (Exception $e) {
                $db->query("ROLLBACK");
                $_SESSION['error'] = 'Gomen! May error pong nangyari: ' . $e->getMessage();
                $this->redirect('my-pds?step=' . (isset($_POST['step']) ? $_POST['step'] : 1));
                return;
            }
        }
        
        // Redirect back to their PDS with success state
        $this->redirect('my-pds');
    }

    public function verify_pds($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasRole(['admin', 'secretary'])) {
            if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
                $this->redirect('employees');
            }

            $pdsModel = $this->model('PersonalDataSheet');
            $pds = $pdsModel->findByEmployeeId($id);
            if ($pds && in_array($pds->status, ['submitted', 'verified'], true)) {
                $pdsModel->updateStatus($id, 'verified');
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Verified PDS', 'personal_data_sheet', $id, null, json_encode(['status' => 'verified']));
                $this->notifyEmployeeByEmployeeId($id, 'PDS verified', 'Your Personal Data Sheet was verified.');
            }
        }
        $this->redirect('employees');
    }

    public function approve_pds($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasRole('admin')) {
            $pdsModel = $this->model('PersonalDataSheet');
            $pds = $pdsModel->findByEmployeeId($id);
            if ($pds && in_array($pds->status, ['verified', 'approved'], true)) {
                $pdsModel->updateStatus($id, 'approved');
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Approved PDS', 'personal_data_sheet', $id, null, json_encode(['status' => 'approved']));
                $this->notifyEmployeeByEmployeeId($id, 'PDS approved', 'Your Personal Data Sheet was approved.');
            }
        }
        $this->redirect('employees');
    }

    public function lock_pds($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasRole('admin')) {
            $pdsModel = $this->model('PersonalDataSheet');
            $pds = $pdsModel->findByEmployeeId($id);
            if ($pds && in_array($pds->status, ['approved', 'locked'], true)) {
                $pdsModel->updateStatus($id, 'locked');
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Locked PDS', 'personal_data_sheet', $id, null, json_encode(['status' => 'locked']));
                $this->notifyEmployeeByEmployeeId($id, 'PDS locked', 'Your Personal Data Sheet is now locked.');
            }
        }
        $this->redirect('employees');
    }

    /**
     * Fetch PDS Summary for AJAX Modal
     */
    public function pds_summary($id) {
        if (!hasRole(['admin', 'secretary'])) {
            header('HTTP/1.1 403 Forbidden');
            echo "Access Denied";
            return;
        }

        if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
            header('HTTP/1.1 403 Forbidden');
            echo "Access Denied";
            return;
        }

        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            header('HTTP/1.1 404 Not Found');
            echo "Employee not found";
            return;
        }

        $pdsModel = $this->model('PersonalDataSheet');
        $pds = $pdsModel->findByEmployeeId($id);
        
        if (!$pds) {
            // If no PDS record, we still want to show the basic employee details
            $pds = (object)[];
        }

        $civil_services = $pdsModel->getCivilService($id);
        $work_experiences = $pdsModel->getWorkExperience($id);
        $voluntary_works = $pdsModel->getVoluntaryWork($id);
        $learning_developments = $pdsModel->getLearningDevelopment($id);
        $locationModel = $this->model('Location');
        
        // Resolve residential address names
        if (isset($pds->res_region_id)) $pds->res_region = $locationModel->getRegionName($pds->res_region_id);
        if (isset($pds->res_province_id)) $pds->res_province = $locationModel->getProvinceName($pds->res_province_id);
        if (isset($pds->res_municipality_id)) $pds->res_municipality = $locationModel->getMunicipalityName($pds->res_municipality_id);
        if (isset($pds->res_barangay_id)) $pds->res_barangay = $locationModel->getBarangayName($pds->res_barangay_id);

        // Resolve permanent address names
        if (isset($pds->perm_region_id)) $pds->perm_region = $locationModel->getRegionName($pds->perm_region_id);
        if (isset($pds->perm_province_id)) $pds->perm_province = $locationModel->getProvinceName($pds->perm_province_id);
        if (isset($pds->perm_municipality_id)) $pds->perm_municipality = $locationModel->getMunicipalityName($pds->perm_municipality_id);
        if (isset($pds->perm_barangay_id)) $pds->perm_barangay = $locationModel->getBarangayName($pds->perm_barangay_id);

        $trueSections = $pdsModel->getTrueSchemaSections((int)$id);

        $data = [
            'employee' => $employee,
            'pds' => $pds,
            'true_sections' => $trueSections,
            'civil_services' => $civil_services,
            'work_experiences' => $work_experiences,
            'voluntary_works' => $voluntary_works,
            'learning_developments' => $learning_developments
        ];

        // Return a partial view
        $this->view('employees/pds_summary_partial', $data, null);
    }

    /**
     * Print the Official CSC Form 212 PDS
     */
    public function print_pds($id) {
        if (!hasRole(['admin', 'secretary'])) {
            $this->redirect('dashboard');
        }

        if ($this->isSecretary() && !$this->secretaryCanAccessEmployee($id)) {
            $this->redirect('employees');
        }

        $employee = $this->employeeModel->findById($id);
        if (!$employee) {
            $this->redirect('employees');
        }

        $pdsModel = $this->model('PersonalDataSheet');
        $pds = $pdsModel->findByEmployeeId($id);
        if (!$pds) {
            $pds = (object)[];
        }
        $trueSections = $pdsModel->getTrueSchemaSections((int)$id);
        $civil_services = $pdsModel->getCivilService($id);
        $work_experiences = $pdsModel->getWorkExperience($id);
        $voluntary_works = $pdsModel->getVoluntaryWork($id);
        $learning_developments = $pdsModel->getLearningDevelopment($id);
        $locationModel = $this->model('Location');
        
        // Resolve residential address names
        $pds->res_region = $locationModel->getRegionName($pds->res_region_id ?? null);
        $pds->res_province = $locationModel->getProvinceName($pds->res_province_id ?? null);
        $pds->res_municipality = $locationModel->getMunicipalityName($pds->res_municipality_id ?? null);
        $pds->res_barangay = $locationModel->getBarangayName($pds->res_barangay_id ?? null);

        // Resolve permanent address names
        $pds->perm_region = $locationModel->getRegionName($pds->perm_region_id ?? null);
        $pds->perm_province = $locationModel->getProvinceName($pds->perm_province_id ?? null);
        $pds->perm_municipality = $locationModel->getMunicipalityName($pds->perm_municipality_id ?? null);
        $pds->perm_barangay = $locationModel->getBarangayName($pds->perm_barangay_id ?? null);

        $data = [
            'title' => 'Print Personal Data Sheet',
            'employee' => $employee,
            'pds' => $pds,
            'true_sections' => $trueSections,
            'civil_services' => $civil_services,
            'work_experiences' => $work_experiences,
            'voluntary_works' => $voluntary_works,
            'learning_developments' => $learning_developments
        ];

        // Use null layout because print_pds.php contains its own standalone high-fidelity HTML/CSS
        $this->view('employees/print_pds', $data, null);
    }

    private function normalizeDateOrTextArrays(array $dateValues, array $textValues, array $modes): array {
        $count = max(count($dateValues), count($textValues), count($modes));
        $normalizedDates = [];
        $normalizedTexts = [];

        for ($i = 0; $i < $count; $i++) {
            $mode = strtolower(trim((string)($modes[$i] ?? 'date')));
            $dateValue = trim((string)($dateValues[$i] ?? ''));
            $textValue = trim((string)($textValues[$i] ?? ''));

            if ($mode === 'text') {
                $normalizedDates[$i] = null;
                $normalizedTexts[$i] = $textValue !== '' ? $textValue : null;
            } else {
                $normalizedDates[$i] = $dateValue !== '' ? $dateValue : null;
                $normalizedTexts[$i] = null;
            }
        }

        return [$normalizedDates, $normalizedTexts];
    }

    private function hydrateAddressIdsFromTrueSections(object $pds, array $trueSections, $locationModel): void {
        $addresses = $trueSections['addresses'] ?? ['Residential' => null, 'Permanent' => null];

        foreach ([
            'res' => $addresses['Residential'] ?? null,
            'perm' => $addresses['Permanent'] ?? null,
        ] as $prefix => $address) {
            $provinceIdProp = $prefix . '_province_id';
            $regionIdProp = $prefix . '_region_id';
            $municipalityIdProp = $prefix . '_municipality_id';
            $barangayIdProp = $prefix . '_barangay_id';
            $legacyTextProp = $prefix === 'res' ? 'residential_address' : 'permanent_address';

            if (!$address) {
                $this->hydrateAddressIdsFromLegacyText($pds, $prefix, (string)($pds->{$legacyTextProp} ?? ''), $locationModel);
                continue;
            }

            if (empty($pds->{$provinceIdProp}) && !empty($address->province)) {
                $province = $locationModel->getProvinceRecordByName($address->province);
                if ($province) {
                    $pds->{$provinceIdProp} = $province->province_id ?? null;
                    if (empty($pds->{$regionIdProp})) {
                        $pds->{$regionIdProp} = $province->region_id ?? null;
                    }
                }
            }

            if (empty($pds->{$municipalityIdProp}) && !empty($address->city_municipality)) {
                $municipality = $locationModel->getMunicipalityRecordByName($address->city_municipality, $pds->{$provinceIdProp} ?? null);
                if ($municipality) {
                    $pds->{$municipalityIdProp} = $municipality->municipality_id ?? null;
                    if (empty($pds->{$provinceIdProp})) {
                        $pds->{$provinceIdProp} = $municipality->province_id ?? null;
                    }
                }
            }

            if (empty($pds->{$barangayIdProp}) && !empty($address->barangay)) {
                $barangay = $locationModel->getBarangayRecordByName($address->barangay, $pds->{$municipalityIdProp} ?? null);
                if ($barangay) {
                    $pds->{$barangayIdProp} = $barangay->barangay_id ?? null;
                    if (empty($pds->{$municipalityIdProp})) {
                        $pds->{$municipalityIdProp} = $barangay->municipality_id ?? null;
                    }
                }
            }

            if (empty($pds->{$regionIdProp}) && !empty($pds->{$provinceIdProp})) {
                $province = $locationModel->getProvinceRecordByName($address->province ?? '');
                if ($province) {
                    $pds->{$regionIdProp} = $province->region_id ?? null;
                }
            }

            if (
                empty($pds->{$provinceIdProp}) &&
                empty($pds->{$municipalityIdProp}) &&
                empty($pds->{$barangayIdProp})
            ) {
                $this->hydrateAddressIdsFromLegacyText($pds, $prefix, (string)($pds->{$legacyTextProp} ?? ''), $locationModel);
            }
        }
    }

    private function hydrateAddressIdsFromLegacyText(object $pds, string $prefix, string $legacyText, $locationModel): void {
        $legacyText = strtoupper(trim($legacyText));
        if ($legacyText === '') {
            return;
        }

        $provinceIdProp = $prefix . '_province_id';
        $regionIdProp = $prefix . '_region_id';
        $municipalityIdProp = $prefix . '_municipality_id';
        $barangayIdProp = $prefix . '_barangay_id';

        $parts = preg_split('/[\s,]+/', $legacyText, -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts || count($parts) < 2) {
            return;
        }

        $provinceCandidate = ucwords(strtolower($parts[count($parts) - 1]));
        $province = $locationModel->getProvinceRecordByName($provinceCandidate);
        if (!$province) {
            return;
        }

        $pds->{$provinceIdProp} = $province->province_id ?? null;
        $pds->{$regionIdProp} = $province->region_id ?? null;

        $remaining = array_slice($parts, 0, -1);
        if (empty($remaining)) {
            return;
        }

        $municipalityCandidate = ucwords(strtolower($remaining[count($remaining) - 1]));
        $municipality = $locationModel->getMunicipalityRecordByName($municipalityCandidate, $pds->{$provinceIdProp} ?? null);
        if ($municipality) {
            $pds->{$municipalityIdProp} = $municipality->municipality_id ?? null;
        }

        $barangayParts = array_slice($remaining, 0, -1);
        if (!empty($barangayParts) && !empty($pds->{$municipalityIdProp})) {
            $barangayCandidate = ucwords(strtolower(implode(' ', $barangayParts)));
            $barangay = $locationModel->getBarangayRecordByName($barangayCandidate, $pds->{$municipalityIdProp});
            if ($barangay) {
                $pds->{$barangayIdProp} = $barangay->barangay_id ?? null;
            }
        }
    }

    private function notifyEmployeeByEmployeeId($employeeId, $title, $message) {
        try {
            $db = Database::getInstance();
            $db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
            $db->bind(':id', $employeeId);
            $row = $db->single();
            if ($row && isset($row->user_id)) {
                $this->notificationModel->create($row->user_id, $title, $message, 'pds', $employeeId);
            }
        } catch (Exception $e) {
            // Silent fail for notification path.
        }
    }

    private function isSecretary() {
        return (($_SESSION['user_role'] ?? '') === 'secretary');
    }

    private function secretaryCanAccessOffice($officeId) {
        if (!$this->isSecretary()) {
            return true;
        }
        $allowedOfficeIds = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($_SESSION['user_id']);
        return in_array((int)$officeId, $allowedOfficeIds, true);
    }

    private function secretaryCanAccessEmployee($employeeId) {
        if (!$this->isSecretary()) {
            return true;
        }
        $employee = $this->employeeModel->findById($employeeId);
        if (!$employee || !$employee->office_id) {
            return false;
        }
        return $this->secretaryCanAccessOffice((int)$employee->office_id);
    }

    /**
     * Approve a pending user account
     */
    public function approve_pending($id) {
        $id = (int)$id;

        // Ensure user is admin
        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect('employees');
        }

        $db = Database::getInstance();
        $db->query("SELECT * FROM users WHERE id = :id AND status = 'pending'");
        $db->bind(':id', $id);
        $user = $db->single();

        if ($user) {
            if ($this->employeeModel->approvePendingUser($id)) {
                
                // Audit log
                $this->auditLogModel->log(
                    $_SESSION['user_id'] ?? null,
                    "Approved pending user account ({$user->email})",
                    'users',
                    $id
                );

                // Try to send approval email
                require_once __DIR__ . '/../helpers/MailService.php';
                $mailService = new MailService();
                $mailService->sendApprovalEmail($user->email, explode('@', $user->email)[0]);

                $_SESSION['flash_message'] = 'User account approved successfully. An email notification has been sent.';
                $_SESSION['flash_type'] = 'success';
            } else {
                $_SESSION['flash_message'] = 'Failed to approve user.';
                $_SESSION['flash_type'] = 'error';
            }
        }
        
        $this->redirect('employees');
    }
}
