<?php

class PersonalDataSheet {
    private $db;
    private $trueSchemaAvailable = null;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find the completely populated Form 212 data for a given employee ID
     */
    public function findByEmployeeId($employeeId) {
        $this->db->query("SELECT * FROM personal_data_sheet WHERE employee_id = :employee_id LIMIT 1");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->single();
    }

    /**
     * Insert or update the core Personal Information section
     */
    public function savePersonalInformation($data) {
        // Checking if record exists
        $existing = $this->findByEmployeeId($data['employee_id']);

        if ($existing) {
            // Merge the existing DB row with the new incoming data. This is crucial for multi-step forms
            // so we don't accidentally blank out Step 1 data when saving Step 2.
            $data = array_merge((array)$existing, $data);

            // Update
            $sql = "UPDATE personal_data_sheet SET 
                    surname = :surname, first_name = :first_name, middle_name = :middle_name, name_extension = :name_extension,
                    date_of_birth = :date_of_birth, place_of_birth = :place_of_birth, sex = :sex, civil_status = :civil_status,
                    citizenship = :citizenship, height = :height, weight = :weight, blood_type = :blood_type,
                    gsis = :gsis, pagibig = :pagibig, philsys = :philsys, philhealth = :philhealth, sss = :sss, tin = :tin, agency_employee_no = :agency_employee_no,
                    residential_address = :residential_address,
                    res_region_id = :res_region_id,
                    res_province_id = :res_province_id,
                    res_municipality_id = :res_municipality_id,
                    res_barangay_id = :res_barangay_id,
                    permanent_address = :permanent_address,
                    perm_region_id = :perm_region_id,
                    perm_province_id = :perm_province_id,
                    perm_municipality_id = :perm_municipality_id,
                    perm_barangay_id = :perm_barangay_id,
                    telephone_no = :telephone_no, mobile_no = :mobile_no, email_address = :email_address,
                    spouse_surname = :spouse_surname, spouse_first_name = :spouse_first_name, spouse_middle_name = :spouse_middle_name,
                    father_surname = :father_surname, father_first_name = :father_first_name, father_middle_name = :father_middle_name,
                    mother_maiden_name = :mother_maiden_name, mother_first_name = :mother_first_name, mother_middle_name = :mother_middle_name,
                    elem_school_name = :elem_school_name, elem_degree_course = :elem_degree_course, elem_year_graduated = :elem_year_graduated,
                    sec_school_name = :sec_school_name, sec_degree_course = :sec_degree_course, sec_year_graduated = :sec_year_graduated,
                    coll_school_name = :coll_school_name, coll_degree_course = :coll_degree_course, coll_year_graduated = :coll_year_graduated,
                    q34_a = :q34_a, q34_b = :q34_b, q34_b_details = :q34_b_details,
                    q35_a = :q35_a, q35_a_details = :q35_a_details, q35_b = :q35_b, q35_b_details = :q35_b_details,
                    q36 = :q36, q36_details = :q36_details,
                    q37 = :q37, q37_details = :q37_details,
                    q38_a = :q38_a, q38_a_details = :q38_a_details, q38_b = :q38_b, q38_b_details = :q38_b_details,
                    q39 = :q39, q39_details = :q39_details,
                    q40_a = :q40_a, q40_a_details = :q40_a_details, q40_b = :q40_b, q40_b_details = :q40_b_details, q40_c = :q40_c, q40_c_details = :q40_c_details,
                    gov_id_type = :gov_id_type, gov_id_no = :gov_id_no, gov_id_issuance = :gov_id_issuance,
                    status = :status
                    WHERE employee_id = :employee_id";
        } else {
            // Insert
            $sql = "INSERT INTO personal_data_sheet 
                    (employee_id, surname, first_name, middle_name, name_extension, date_of_birth, place_of_birth,
                    sex, civil_status, citizenship, height, weight, blood_type, 
                    gsis, pagibig, philsys, philhealth, sss, tin, agency_employee_no,
                    residential_address, res_region_id, res_province_id, res_municipality_id, res_barangay_id,
                    permanent_address, perm_region_id, perm_province_id, perm_municipality_id, perm_barangay_id, telephone_no, mobile_no, email_address,
                    spouse_surname, spouse_first_name, spouse_middle_name,
                    father_surname, father_first_name, father_middle_name,
                    mother_maiden_name, mother_first_name, mother_middle_name,
                    elem_school_name, elem_degree_course, elem_year_graduated,
                    sec_school_name, sec_degree_course, sec_year_graduated,
                    coll_school_name, coll_degree_course, coll_year_graduated, 
                    q34_a, q34_b, q34_b_details,
                    q35_a, q35_a_details, q35_b, q35_b_details,
                    q36, q36_details,
                    q37, q37_details,
                    q38_a, q38_a_details, q38_b, q38_b_details,
                    q39, q39_details,
                    q40_a, q40_a_details, q40_b, q40_b_details, q40_c, q40_c_details,
                    gov_id_type, gov_id_no, gov_id_issuance,
                    status) 
                    VALUES 
                    (:employee_id, :surname, :first_name, :middle_name, :name_extension, :date_of_birth, :place_of_birth,
                    :sex, :civil_status, :citizenship, :height, :weight, :blood_type, 
                    :gsis, :pagibig, :philsys, :philhealth, :sss, :tin, :agency_employee_no,
                    :residential_address, :res_region_id, :res_province_id, :res_municipality_id, :res_barangay_id,
                    :permanent_address, :perm_region_id, :perm_province_id, :perm_municipality_id, :perm_barangay_id, :telephone_no, :mobile_no, :email_address,
                    :spouse_surname, :spouse_first_name, :spouse_middle_name,
                    :father_surname, :father_first_name, :father_middle_name,
                    :mother_maiden_name, :mother_first_name, :mother_middle_name,
                    :elem_school_name, :elem_degree_course, :elem_year_graduated,
                    :sec_school_name, :sec_degree_course, :sec_year_graduated,
                    :coll_school_name, :coll_degree_course, :coll_year_graduated, 
                    :q34_a, :q34_b, :q34_b_details,
                    :q35_a, :q35_a_details, :q35_b, :q35_b_details,
                    :q36, :q36_details,
                    :q37, :q37_details,
                    :q38_a, :q38_a_details, :q38_b, :q38_b_details,
                    :q39, :q39_details,
                    :q40_a, :q40_a_details, :q40_b, :q40_b_details, :q40_c, :q40_c_details,
                    :gov_id_type, :gov_id_no, :gov_id_issuance,
                    :status)";
        }

        $this->db->query($sql);
        $this->db->bind(':employee_id', $data['employee_id']);
        $this->db->bind(':surname', $data['surname'] ?? '');
        $this->db->bind(':first_name', $data['first_name'] ?? '');
        $this->db->bind(':middle_name', $data['middle_name'] ?? null);
        $this->db->bind(':name_extension', $data['name_extension'] ?? null);
        $this->db->bind(':date_of_birth', $this->normalizeDateForDb($data['date_of_birth'] ?? null));
        $this->db->bind(':place_of_birth', $data['place_of_birth'] ?? '');
        $this->db->bind(':sex', $data['sex'] ?? 'Male');
        $this->db->bind(':civil_status', $data['civil_status'] ?? 'Single');
        $this->db->bind(':citizenship', $data['citizenship'] ?? null);
        $this->db->bind(':height', $data['height'] ?? null);
        $this->db->bind(':weight', $data['weight'] ?? null);
        $this->db->bind(':blood_type', $data['blood_type'] ?? null);
        $this->db->bind(':gsis', $data['gsis'] ?? null);
        $this->db->bind(':pagibig', $data['pagibig'] ?? null);
        $this->db->bind(':philsys', $data['philsys'] ?? null);
        $this->db->bind(':philhealth', $data['philhealth'] ?? null);
        $this->db->bind(':sss', $data['sss'] ?? null);
        $this->db->bind(':tin', $data['tin'] ?? null);
        $this->db->bind(':agency_employee_no', $data['agency_employee_no'] ?? null);
        $this->db->bind(':residential_address', $data['residential_address'] ?? null);
        $this->db->bind(':res_region_id', $data['res_region_id'] ?? null);
        $this->db->bind(':res_province_id', $data['res_province_id'] ?? null);
        $this->db->bind(':res_municipality_id', $data['res_municipality_id'] ?? null);
        $this->db->bind(':res_barangay_id', $data['res_barangay_id'] ?? null);

        $this->db->bind(':permanent_address', $data['permanent_address'] ?? null);
        $this->db->bind(':perm_region_id', $data['perm_region_id'] ?? null);
        $this->db->bind(':perm_province_id', $data['perm_province_id'] ?? null);
        $this->db->bind(':perm_municipality_id', $data['perm_municipality_id'] ?? null);
        $this->db->bind(':perm_barangay_id', $data['perm_barangay_id'] ?? null);
        $this->db->bind(':telephone_no', $data['telephone_no'] ?? null);
        $this->db->bind(':mobile_no', $data['mobile_no'] ?? null);
        $this->db->bind(':email_address', $data['email_address'] ?? null);

        // Family Background
        $this->db->bind(':spouse_surname', $data['spouse_surname'] ?? null);
        $this->db->bind(':spouse_first_name', $data['spouse_first_name'] ?? null);
        $this->db->bind(':spouse_middle_name', $data['spouse_middle_name'] ?? null);
        $this->db->bind(':father_surname', $data['father_surname'] ?? null);
        $this->db->bind(':father_first_name', $data['father_first_name'] ?? null);
        $this->db->bind(':father_middle_name', $data['father_middle_name'] ?? null);
        $this->db->bind(':mother_maiden_name', $data['mother_maiden_name'] ?? null);
        $this->db->bind(':mother_first_name', $data['mother_first_name'] ?? null);
        $this->db->bind(':mother_middle_name', $data['mother_middle_name'] ?? null);

        // Educational Background
        $this->db->bind(':elem_school_name', $data['elem_school_name'] ?? null);
        $this->db->bind(':elem_degree_course', $data['elem_degree_course'] ?? null);
        $this->db->bind(':elem_year_graduated', $data['elem_year_graduated'] ?? null);
        $this->db->bind(':sec_school_name', $data['sec_school_name'] ?? null);
        $this->db->bind(':sec_degree_course', $data['sec_degree_course'] ?? null);
        $this->db->bind(':sec_year_graduated', $data['sec_year_graduated'] ?? null);
        $this->db->bind(':coll_school_name', $data['coll_school_name'] ?? null);
        $this->db->bind(':coll_degree_course', $data['coll_degree_course'] ?? null);
        $this->db->bind(':coll_year_graduated', $data['coll_year_graduated'] ?? null);

        // Step 6: Questionnaire
        $this->db->bind(':q34_a', $data['q34_a'] ?? null);
        $this->db->bind(':q34_b', $data['q34_b'] ?? null);
        $this->db->bind(':q34_b_details', $data['q34_b_details'] ?? null);
        $this->db->bind(':q35_a', $data['q35_a'] ?? null);
        $this->db->bind(':q35_a_details', $data['q35_a_details'] ?? null);
        $this->db->bind(':q35_b', $data['q35_b'] ?? null);
        $this->db->bind(':q35_b_details', $data['q35_b_details'] ?? null);
        $this->db->bind(':q36', $data['q36'] ?? null);
        $this->db->bind(':q36_details', $data['q36_details'] ?? null);
        $this->db->bind(':q37', $data['q37'] ?? null);
        $this->db->bind(':q37_details', $data['q37_details'] ?? null);
        $this->db->bind(':q38_a', $data['q38_a'] ?? null);
        $this->db->bind(':q38_a_details', $data['q38_a_details'] ?? null);
        $this->db->bind(':q38_b', $data['q38_b'] ?? null);
        $this->db->bind(':q38_b_details', $data['q38_b_details'] ?? null);
        $this->db->bind(':q39', $data['q39'] ?? null);
        $this->db->bind(':q39_details', $data['q39_details'] ?? null);
        $this->db->bind(':q40_a', $data['q40_a'] ?? null);
        $this->db->bind(':q40_a_details', $data['q40_a_details'] ?? null);
        $this->db->bind(':q40_b', $data['q40_b'] ?? null);
        $this->db->bind(':q40_b_details', $data['q40_b_details'] ?? null);
        $this->db->bind(':q40_c', $data['q40_c'] ?? null);
        $this->db->bind(':q40_c_details', $data['q40_c_details'] ?? null);

        // Step 6: Gov ID
        $this->db->bind(':gov_id_type', $data['gov_id_type'] ?? null);
        $this->db->bind(':gov_id_no', $data['gov_id_no'] ?? null);
        $this->db->bind(':gov_id_issuance', $this->normalizeDateForDb($data['gov_id_issuance'] ?? null));

        $this->db->bind(':status', $data['status'] ?? 'draft');

        $saved = $this->db->execute();
        if (!$saved) {
            return false;
        }

        // Keep true PDS schema in sync while preserving current app compatibility.
        return $this->syncToTrueSchema((int)$data['employee_id']);
    }

    /**
     * Helper block for dynamic multi-row tables (Step 4 & 5).
     * Deletes existing rows for the employee, then inserts the fresh array batch.
     */
    public function saveDynamicRows($employeeId, $tableName, $columns, $dataArrays) {
        // Clear old entries
        $this->db->query("DELETE FROM {$tableName} WHERE employee_id = :employee_id");
        $this->db->bind(':employee_id', $employeeId);
        $this->db->execute();

        // Bail if nothing to insert
        if (empty($dataArrays) || empty($dataArrays[array_key_first($dataArrays)])) return true;

        $rowCount = count($dataArrays[array_key_first($dataArrays)]);
        
        // Build SQL
        $cols = implode(", ", $columns);
        $placeholders = implode(", ", array_map(fn($c) => ":{$c}", $columns));
        $sql = "INSERT INTO {$tableName} (employee_id, {$cols}) VALUES (:employee_id, {$placeholders})";
        $dateColumnsByTable = [
            'pds_civil_service' => ['date_of_examination', 'license_date'],
            'pds_work_experience' => ['date_from', 'date_to'],
            'pds_voluntary_work' => ['date_from', 'date_to'],
            'pds_learning_development' => ['date_from', 'date_to'],
        ];

        // Insert line by line
        for ($i = 0; $i < $rowCount; $i++) {
            // Check if row is mostly empty (skip empty visual rows)
            $isEmptyRow = true;
            foreach ($dataArrays as $key => $values) {
                if (!empty(trim($values[$i] ?? ''))) {
                    $isEmptyRow = false;
                    break;
                }
            }
            if ($isEmptyRow) continue;

            // Guard required DB columns per table to avoid NOT NULL constraint errors.
            $requiredByTable = [
                'pds_civil_service' => ['career_service'],
                'pds_work_experience' => ['date_from', 'position_title', 'department_agency'],
                'pds_voluntary_work' => ['organization_name', 'date_from'],
                'pds_learning_development' => ['title', 'date_from']
            ];

            $rowValuesByColumn = [];
            foreach ($columns as $idx => $col) {
                $arrayKey = array_keys($dataArrays)[$idx] ?? null;
                $rawValue = $arrayKey !== null ? ($dataArrays[$arrayKey][$i] ?? null) : null;
                $rowValuesByColumn[$col] = is_string($rawValue) ? trim($rawValue) : $rawValue;
            }

            if (isset($requiredByTable[$tableName])) {
                $missingRequired = false;
                foreach ($requiredByTable[$tableName] as $requiredCol) {
                    $val = $rowValuesByColumn[$requiredCol] ?? null;
                    if ($val === null || $val === '') {
                        $missingRequired = true;
                        break;
                    }
                }

                // Skip incomplete rows instead of failing entire transaction.
                if ($missingRequired) {
                    continue;
                }
            }

            $this->db->query($sql);
            $this->db->bind(':employee_id', $employeeId);
            foreach ($columns as $idx => $col) {
                $val = $rowValuesByColumn[$col] ?? null;
                if (isset($dateColumnsByTable[$tableName]) && in_array($col, $dateColumnsByTable[$tableName], true)) {
                    $val = $this->normalizeDateForDb($val);
                }
                $this->db->bind(":{$col}", $val === '' ? null : $val);
            }
            $this->db->execute();
        }

        // Keep dynamic sections mirrored to true PDS tables.
        return $this->syncDynamicSectionToTrueSchema((int)$employeeId, $tableName);
    }

    public function getCivilService($employeeId) {
        $this->db->query("SELECT * FROM pds_civil_service WHERE employee_id = :employee_id ORDER BY id ASC");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->resultSet();
    }

    public function getWorkExperience($employeeId) {
        $this->db->query("SELECT * FROM pds_work_experience WHERE employee_id = :employee_id ORDER BY date_from DESC");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->resultSet();
    }

    public function getVoluntaryWork($employeeId) {
        $this->db->query("SELECT * FROM pds_voluntary_work WHERE employee_id = :employee_id ORDER BY date_from DESC");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->resultSet();
    }

    public function getLearningDevelopment($employeeId) {
        $this->db->query("SELECT * FROM pds_learning_development WHERE employee_id = :employee_id ORDER BY date_from DESC");
        $this->db->bind(':employee_id', $employeeId);
        return $this->db->resultSet();
    }

    public function updateStatus($employeeId, $status) {
        $this->db->query("UPDATE personal_data_sheet SET status = :status WHERE employee_id = :employee_id");
        $this->db->bind(':status', $status);
        $this->db->bind(':employee_id', $employeeId);
        $saved = $this->db->execute();
        if (!$saved) {
            return false;
        }
        return $this->syncToTrueSchema((int)$employeeId);
    }

    public function getTrueSchemaSections(int $employeeId): array {
        $sections = [
            'person' => null,
            'citizenship' => null,
            'addresses' => ['Residential' => null, 'Permanent' => null],
            'spouse' => null,
            'father' => null,
            'mother' => null,
            'children' => [],
            'education' => [],
            'civil_service' => [],
            'work_experience' => [],
            'voluntary_work' => [],
            'learning_development' => [],
            'skills' => [],
            'distinctions' => [],
            'memberships' => [],
            'references' => [],
            'questionnaire' => null,
            'government_id' => null,
        ];

        if (!$this->isTrueSchemaAvailable()) {
            return $sections;
        }

        $personId = $employeeId;

        $this->db->query("SELECT * FROM persons WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $sections['person'] = $this->db->single() ?: null;

        $this->db->query("SELECT * FROM person_citizenship WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $sections['citizenship'] = $this->db->single() ?: null;

        $this->db->query("SELECT * FROM person_addresses WHERE person_id = :person_id ORDER BY address_type ASC");
        $this->db->bind(':person_id', $personId);
        foreach ($this->db->resultSet() as $row) {
            $type = (string)($row->address_type ?? '');
            if (array_key_exists($type, $sections['addresses'])) {
                $sections['addresses'][$type] = $row;
            }
        }

        $this->db->query("SELECT * FROM person_spouse WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $sections['spouse'] = $this->db->single() ?: null;

        $this->db->query("SELECT * FROM person_father WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $sections['father'] = $this->db->single() ?: null;

        $this->db->query("SELECT * FROM person_mother_maiden WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $sections['mother'] = $this->db->single() ?: null;

        $this->db->query("SELECT * FROM person_children WHERE person_id = :person_id ORDER BY child_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['children'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM person_education WHERE person_id = :person_id ORDER BY education_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['education'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_27_civil_service_eligibility WHERE person_id = :person_id ORDER BY eligibility_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['civil_service'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_28_work_experience WHERE person_id = :person_id ORDER BY work_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['work_experience'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_29_voluntary_work WHERE person_id = :person_id ORDER BY voluntary_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['voluntary_work'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_30_learning_development WHERE person_id = :person_id ORDER BY ld_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['learning_development'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_31_special_skills_hobbies WHERE person_id = :person_id ORDER BY skill_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['skills'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_32_non_academic_distinctions WHERE person_id = :person_id ORDER BY distinction_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['distinctions'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_33_membership_associations WHERE person_id = :person_id ORDER BY membership_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['memberships'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_41_references WHERE person_id = :person_id ORDER BY reference_id ASC");
        $this->db->bind(':person_id', $personId);
        $sections['references'] = $this->db->resultSet();

        $this->db->query("SELECT * FROM pds_34_relationship WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q34 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_35_admin_criminal WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q35 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_36_conviction WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q36 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_37_separation WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q37 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_38_election WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q38 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_39_immigration WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q39 = $this->db->single() ?: (object)[];

        $this->db->query("SELECT * FROM pds_40_categories WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $q40 = $this->db->single() ?: (object)[];

        $sections['questionnaire'] = (object)[
            'q34_a' => $this->charToYesNo($q34->q34a_related_third_degree ?? null),
            'q34_a_details' => $this->trimOrNull($q34->q34a_details ?? null),
            'q34_b' => $this->charToYesNo($q34->q34b_related_fourth_degree ?? null),
            'q34_b_details' => $this->trimOrNull($q34->q34b_details ?? null),
            'q35_a' => $this->charToYesNo($q35->q35a_found_guilty_admin_offense ?? null),
            'q35_a_details' => $this->trimOrNull($q35->q35a_details ?? null),
            'q35_b' => $this->charToYesNo($q35->q35b_criminally_charged ?? null),
            'q35_b_details' => $this->trimOrNull($q35->q35b_details ?? null),
            'q35_b_date_filed' => $this->trimOrNull($q35->q35b_date_filed ?? null),
            'q35_b_status_of_case' => $this->trimOrNull($q35->q35b_status_of_case ?? null),
            'q36' => $this->charToYesNo($q36->q36_convicted ?? null),
            'q36_details' => $this->trimOrNull($q36->q36_details ?? null),
            'q37' => $this->charToYesNo($q37->q37_separated_service ?? null),
            'q37_details' => $this->trimOrNull($q37->q37_details ?? null),
            'q38_a' => $this->charToYesNo($q38->q38a_candidate_last_year ?? null),
            'q38_a_details' => $this->trimOrNull($q38->q38a_details ?? null),
            'q38_b' => $this->charToYesNo($q38->q38b_resigned_to_campaign ?? null),
            'q38_b_details' => $this->trimOrNull($q38->q38b_details ?? null),
            'q39' => $this->charToYesNo($q39->q39_immigrant_or_pr ?? null),
            'q39_details' => $this->trimOrNull($q39->q39_country_details ?? null),
            'q40_a' => $this->charToYesNo($q40->q40a_indigenous_member ?? null),
            'q40_a_details' => $this->trimOrNull($q40->q40a_specify ?? null),
            'q40_b' => $this->charToYesNo($q40->q40b_pwd ?? null),
            'q40_b_details' => $this->trimOrNull($q40->q40b_pwd_id_no ?? null),
            'q40_c' => $this->charToYesNo($q40->q40c_solo_parent ?? null),
            'q40_c_details' => $this->trimOrNull($q40->q40c_solo_parent_id_no ?? null),
        ];

        $this->db->query("SELECT * FROM pds_government_issued_id WHERE person_id = :person_id ORDER BY gov_id_id ASC LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $gov = $this->db->single() ?: null;
        if ($gov) {
            [$issueDate, $issuePlace] = $this->splitGovIdDatePlace($gov->issued_id_date_place ?? null);
            $gov->issued_id_date = $issueDate;
            $gov->issued_id_place = $issuePlace;
        }
        $sections['government_id'] = $gov;

        return $sections;
    }

    public function saveTrueSchemaFromPost(int $employeeId, array $data): bool {
        if (!$this->isTrueSchemaAvailable()) {
            return true;
        }

        $personId = $employeeId;

        try {
            $this->saveTruePersonCore($personId, $data);
            $this->saveTrueCitizenshipAndAddresses($personId, $data);
            $this->saveTrueFamilyAndChildren($personId, $data);
            $this->saveTrueEducation($personId, $data);
            $this->saveTrueWorkLikeTables($personId, $data);
            $this->saveTrueSkillsAndMembership($personId, $data);
            $this->saveTrueQuestionnaireExtras($personId, $data);
            $this->saveTrueReferences($personId, $data);
            $this->saveTrueGovernmentId($personId, $data);
            return true;
        } catch (Exception $e) {
            error_log('saveTrueSchemaFromPost failed for employee ' . $employeeId . ': ' . $e->getMessage());
            return false;
        }
    }

    private function syncToTrueSchema(int $employeeId): bool {
        if (!$this->isTrueSchemaAvailable()) {
            return true;
        }

        $pds = $this->findByEmployeeId($employeeId);
        if (!$pds) {
            return true;
        }

        try {
            $personId = $employeeId;

            $this->upsertPerson($personId, $pds);
            $this->upsertPersonIdentifiers($personId, $pds, $employeeId);
            $this->upsertPersonCitizenship($personId, $pds);
            $this->upsertPersonAddresses($personId, $pds);
            $this->upsertPersonFamily($personId, $pds);
            $this->upsertPersonQuestionnaire($personId, $pds);
            $this->upsertGovernmentIssuedId($personId, $pds);

            return true;
        } catch (Exception $e) {
            error_log('PDS true-schema sync failed for employee ' . $employeeId . ': ' . $e->getMessage());
            return false;
        }
    }

    private function syncDynamicSectionToTrueSchema(int $employeeId, string $tableName): bool {
        if (!$this->isTrueSchemaAvailable()) {
            return true;
        }

        $personId = $employeeId;
        try {
            if ($tableName === 'pds_civil_service') {
                return $this->syncCivilServiceRows($personId);
            }
            if ($tableName === 'pds_work_experience') {
                return $this->syncWorkExperienceRows($personId);
            }
            if ($tableName === 'pds_voluntary_work') {
                return $this->syncVoluntaryWorkRows($personId);
            }
            if ($tableName === 'pds_learning_development') {
                return $this->syncLearningDevelopmentRows($personId);
            }
            return true;
        } catch (Exception $e) {
            error_log('PDS dynamic sync failed for employee ' . $employeeId . ': ' . $e->getMessage());
            return false;
        }
    }

    private function syncCivilServiceRows(int $personId): bool {
        if (!$this->tableExists('pds_civil_service') || !$this->tableExists('pds_27_civil_service_eligibility')) {
            return true;
        }

        $this->db->query("DELETE FROM pds_27_civil_service_eligibility WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $this->db->query("SELECT * FROM pds_civil_service WHERE employee_id = :employee_id ORDER BY id ASC");
        $this->db->bind(':employee_id', $personId);
        $rows = $this->db->resultSet();

        foreach ($rows as $row) {
            $this->db->query("
                INSERT INTO pds_27_civil_service_eligibility
                    (person_id, career_service_eligibility, rating, date_of_examination_conferment, place_of_examination_conferment, license_number, license_valid_until)
                VALUES
                    (:person_id, :career, :rating, :date_exam, :place_exam, :license_no, :license_valid_until)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':career', $this->trimOrNull($row->career_service) ?? '-');
            $this->db->bind(':rating', $this->trimOrNull((string)($row->rating ?? '')));
            $this->db->bind(':date_exam', $this->trimOrNull((string)($row->date_of_examination ?? '')));
            $this->db->bind(':place_exam', $this->trimOrNull($row->place_of_examination));
            $this->db->bind(':license_no', $this->trimOrNull($row->license_number));
            $this->db->bind(':license_valid_until', $this->trimOrNull((string)($row->license_date ?? '')));
            $this->db->execute();
        }

        return true;
    }

    private function syncWorkExperienceRows(int $personId): bool {
        if (!$this->tableExists('pds_work_experience') || !$this->tableExists('pds_28_work_experience')) {
            return true;
        }

        $this->db->query("DELETE FROM pds_28_work_experience WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $this->db->query("SELECT * FROM pds_work_experience WHERE employee_id = :employee_id ORDER BY id ASC");
        $this->db->bind(':employee_id', $personId);
        $rows = $this->db->resultSet();

        foreach ($rows as $row) {
            $this->db->query("
                INSERT INTO pds_28_work_experience
                    (person_id, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, position_title, department_agency_office_company, status_of_appointment, govt_service)
                VALUES
                    (:person_id, :date_from, :date_to, :date_to_text, :position_title, :agency, :status_of_appointment, :govt_service)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':date_from', $row->date_from ?? null);
            $this->db->bind(':date_to', $row->date_to ?? null);
            $this->db->bind(':date_to_text', null);
            $this->db->bind(':position_title', $this->trimOrNull($row->position_title) ?? '-');
            $this->db->bind(':agency', $this->trimOrNull($row->department_agency) ?? '-');
            $this->db->bind(':status_of_appointment', $this->trimOrNull($row->appointment_status));
            $this->db->bind(':govt_service', $this->yesNoToChar($row->gov_service ?? null));
            $this->db->execute();
        }

        return true;
    }

    private function syncVoluntaryWorkRows(int $personId): bool {
        if (!$this->tableExists('pds_voluntary_work') || !$this->tableExists('pds_29_voluntary_work')) {
            return true;
        }

        $this->db->query("DELETE FROM pds_29_voluntary_work WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $this->db->query("SELECT * FROM pds_voluntary_work WHERE employee_id = :employee_id ORDER BY id ASC");
        $this->db->bind(':employee_id', $personId);
        $rows = $this->db->resultSet();

        foreach ($rows as $row) {
            $orgName = $this->trimOrNull($row->organization_name) ?? '-';
            $orgAddress = $this->trimOrNull($row->organization_address);
            $orgCombined = $orgAddress ? ($orgName . ' - ' . $orgAddress) : $orgName;

            $this->db->query("
                INSERT INTO pds_29_voluntary_work
                    (person_id, org_name_address, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, number_of_hours, position_nature_of_work)
                VALUES
                    (:person_id, :org_name_address, :date_from, :date_to, :date_to_text, :hours, :position_nature)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':org_name_address', $orgCombined);
            $this->db->bind(':date_from', $row->date_from ?? null);
            $this->db->bind(':date_to', $row->date_to ?? null);
            $this->db->bind(':date_to_text', null);
            $this->db->bind(':hours', $row->hours ?? null);
            $this->db->bind(':position_nature', $this->trimOrNull($row->position));
            $this->db->execute();
        }

        return true;
    }

    private function syncLearningDevelopmentRows(int $personId): bool {
        if (!$this->tableExists('pds_learning_development') || !$this->tableExists('pds_30_learning_development')) {
            return true;
        }

        $this->db->query("DELETE FROM pds_30_learning_development WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $this->db->query("SELECT * FROM pds_learning_development WHERE employee_id = :employee_id ORDER BY id ASC");
        $this->db->bind(':employee_id', $personId);
        $rows = $this->db->resultSet();

        foreach ($rows as $row) {
            $this->db->query("
                INSERT INTO pds_30_learning_development
                    (person_id, training_title, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, number_of_hours, type_of_ld, conducted_sponsored_by)
                VALUES
                    (:person_id, :training_title, :date_from, :date_to, :date_to_text, :hours, :type_of_ld, :sponsor)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':training_title', $this->trimOrNull($row->title) ?? '-');
            $this->db->bind(':date_from', $row->date_from ?? null);
            $this->db->bind(':date_to', $row->date_to ?? null);
            $this->db->bind(':date_to_text', null);
            $this->db->bind(':hours', $row->hours ?? null);
            $this->db->bind(':type_of_ld', $this->trimOrNull($row->type_of_ld));
            $this->db->bind(':sponsor', $this->trimOrNull($row->conducted_by));
            $this->db->execute();
        }

        return true;
    }

    private function upsertPerson(int $personId, object $pds): bool {
        $this->db->query("
            INSERT INTO persons
                (person_id, surname, first_name, middle_name, name_extension, date_of_birth, place_of_birth, sex_at_birth, civil_status, civil_status_others, height_m, weight_kg, blood_type, telephone_no, mobile_no, email_address)
            VALUES
                (:person_id, :surname, :first_name, :middle_name, :name_extension, :date_of_birth, :place_of_birth, :sex_at_birth, :civil_status, :civil_status_others, :height_m, :weight_kg, :blood_type, :telephone_no, :mobile_no, :email_address)
            ON DUPLICATE KEY UPDATE
                surname = VALUES(surname),
                first_name = VALUES(first_name),
                middle_name = VALUES(middle_name),
                name_extension = VALUES(name_extension),
                date_of_birth = VALUES(date_of_birth),
                place_of_birth = VALUES(place_of_birth),
                sex_at_birth = VALUES(sex_at_birth),
                civil_status = VALUES(civil_status),
                civil_status_others = VALUES(civil_status_others),
                height_m = VALUES(height_m),
                weight_kg = VALUES(weight_kg),
                blood_type = VALUES(blood_type),
                telephone_no = VALUES(telephone_no),
                mobile_no = VALUES(mobile_no),
                email_address = VALUES(email_address)
        ");

        $civilStatusRaw = $this->trimOrNull($pds->civil_status ?? null);
        $civilStatus = $this->normalizeCivilStatus($civilStatusRaw);
        $civilStatusOthers = ($civilStatus === 'Others') ? $civilStatusRaw : null;
        $placeOfBirth = $this->trimOrNull($pds->place_of_birth ?? null) ?? 'N/A';

        $this->db->bind(':person_id', $personId);
        $this->db->bind(':surname', $this->trimOrNull($pds->surname ?? null) ?? '-');
        $this->db->bind(':first_name', $this->trimOrNull($pds->first_name ?? null) ?? '-');
        $this->db->bind(':middle_name', $this->trimOrNull($pds->middle_name ?? null));
        $this->db->bind(':name_extension', $this->trimOrNull($pds->name_extension ?? null));
        $this->db->bind(':date_of_birth', $pds->date_of_birth ?? '1900-01-01');
        $this->db->bind(':place_of_birth', $placeOfBirth);
        $this->db->bind(':sex_at_birth', $this->normalizeSex($pds->sex ?? null));
        $this->db->bind(':civil_status', $civilStatus);
        $this->db->bind(':civil_status_others', $civilStatusOthers);
        $this->db->bind(':height_m', $this->trimOrNull((string)($pds->height ?? '')));
        $this->db->bind(':weight_kg', $this->trimOrNull((string)($pds->weight ?? '')));
        $this->db->bind(':blood_type', $this->trimOrNull($pds->blood_type ?? null));
        $this->db->bind(':telephone_no', $this->trimOrNull($pds->telephone_no ?? null));
        $this->db->bind(':mobile_no', $this->trimOrNull($pds->mobile_no ?? null));
        $this->db->bind(':email_address', $this->trimOrNull($pds->email_address ?? null));
        return $this->db->execute();
    }

    private function upsertPersonIdentifiers(int $personId, object $pds, int $employeeId): bool {
        $agencyEmployeeNo = $this->trimOrNull($pds->agency_employee_no ?? null);
        $this->upsertIdentifier($personId, 'AGENCY_EMPLOYEE', $agencyEmployeeNo ?? (string)$employeeId);
        $this->upsertIdentifier($personId, 'GSIS', $this->trimOrNull($pds->gsis ?? null));
        $this->upsertIdentifier($personId, 'PAGIBIG', $this->trimOrNull($pds->pagibig ?? null));
        $this->upsertIdentifier($personId, 'PHILHEALTH', $this->trimOrNull($pds->philhealth ?? null));
        $this->upsertIdentifier($personId, 'PHILSYS_PSN', $this->trimOrNull($pds->philsys ?? null));
        $this->upsertIdentifier($personId, 'TIN', $this->trimOrNull($pds->tin ?? null));
        return true;
    }

    private function upsertPersonCitizenship(int $personId, object $pds): bool {
        [$citType, $citAcquire, $citCountry] = $this->parseCitizenship($this->trimOrNull($pds->citizenship ?? null));
        $this->db->query("
            INSERT INTO person_citizenship
                (person_id, citizenship_type, dual_citizenship_acquired_by, dual_citizenship_country)
            VALUES
                (:person_id, :citizenship_type, :acquired_by, :country)
            ON DUPLICATE KEY UPDATE
                citizenship_type = VALUES(citizenship_type),
                dual_citizenship_acquired_by = VALUES(dual_citizenship_acquired_by),
                dual_citizenship_country = VALUES(dual_citizenship_country)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':citizenship_type', $citType);
        $this->db->bind(':acquired_by', $citAcquire);
        $this->db->bind(':country', $citCountry);
        return $this->db->execute();
    }

    private function upsertPersonAddresses(int $personId, object $pds): bool {
        $this->upsertAddress(
            $personId,
            'Residential',
            $this->trimOrNull($pds->residential_address ?? null),
            $pds->res_region_id ?? null,
            $pds->res_province_id ?? null,
            $pds->res_municipality_id ?? null,
            $pds->res_barangay_id ?? null
        );
        $this->upsertAddress(
            $personId,
            'Permanent',
            $this->trimOrNull($pds->permanent_address ?? null),
            $pds->perm_region_id ?? null,
            $pds->perm_province_id ?? null,
            $pds->perm_municipality_id ?? null,
            $pds->perm_barangay_id ?? null
        );
        return true;
    }

    private function upsertPersonFamily(int $personId, object $pds): bool {
        $this->db->query("
            INSERT INTO person_spouse
                (person_id, spouse_surname, spouse_first_name, spouse_middle_name, spouse_name_extension, spouse_occupation, spouse_employer_business_name, spouse_business_address, spouse_telephone_no)
            VALUES
                (:person_id, :spouse_surname, :spouse_first_name, :spouse_middle_name, NULL, NULL, NULL, NULL, NULL)
            ON DUPLICATE KEY UPDATE
                spouse_surname = VALUES(spouse_surname),
                spouse_first_name = VALUES(spouse_first_name),
                spouse_middle_name = VALUES(spouse_middle_name)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':spouse_surname', $this->trimOrNull($pds->spouse_surname ?? null));
        $this->db->bind(':spouse_first_name', $this->trimOrNull($pds->spouse_first_name ?? null));
        $this->db->bind(':spouse_middle_name', $this->trimOrNull($pds->spouse_middle_name ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO person_father
                (person_id, father_surname, father_first_name, father_middle_name, father_name_extension)
            VALUES
                (:person_id, :father_surname, :father_first_name, :father_middle_name, NULL)
            ON DUPLICATE KEY UPDATE
                father_surname = VALUES(father_surname),
                father_first_name = VALUES(father_first_name),
                father_middle_name = VALUES(father_middle_name)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':father_surname', $this->trimOrNull($pds->father_surname ?? null));
        $this->db->bind(':father_first_name', $this->trimOrNull($pds->father_first_name ?? null));
        $this->db->bind(':father_middle_name', $this->trimOrNull($pds->father_middle_name ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO person_mother_maiden
                (person_id, mother_maiden_surname, mother_maiden_first_name, mother_maiden_middle_name)
            VALUES
                (:person_id, :mother_surname, :mother_first_name, :mother_middle_name)
            ON DUPLICATE KEY UPDATE
                mother_maiden_surname = VALUES(mother_maiden_surname),
                mother_maiden_first_name = VALUES(mother_maiden_first_name),
                mother_maiden_middle_name = VALUES(mother_maiden_middle_name)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':mother_surname', $this->trimOrNull($pds->mother_maiden_name ?? null));
        $this->db->bind(':mother_first_name', $this->trimOrNull($pds->mother_first_name ?? null));
        $this->db->bind(':mother_middle_name', $this->trimOrNull($pds->mother_middle_name ?? null));
        return $this->db->execute();
    }

    private function upsertPersonEducation(int $personId, object $pds): bool {
        $this->db->query("DELETE FROM person_education WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $rows = [
            ['level' => 'Elementary', 'school' => $this->trimOrNull($pds->elem_school_name ?? null), 'degree' => $this->trimOrNull($pds->elem_degree_course ?? null), 'year' => $this->yearOrNull($pds->elem_year_graduated ?? null)],
            ['level' => 'Secondary',  'school' => $this->trimOrNull($pds->sec_school_name ?? null),  'degree' => $this->trimOrNull($pds->sec_degree_course ?? null),  'year' => $this->yearOrNull($pds->sec_year_graduated ?? null)],
            ['level' => 'College',    'school' => $this->trimOrNull($pds->coll_school_name ?? null), 'degree' => $this->trimOrNull($pds->coll_degree_course ?? null), 'year' => $this->yearOrNull($pds->coll_year_graduated ?? null)],
        ];

        foreach ($rows as $row) {
            if ($row['school'] === null && $row['degree'] === null && $row['year'] === null) {
                continue;
            }
            $this->db->query("
                INSERT INTO person_education
                    (person_id, education_level, school_name, degree_course, attendance_from_year, attendance_to_year, highest_level_units_earned, year_graduated, scholarship_honors)
                VALUES
                    (:person_id, :education_level, :school_name, :degree_course, NULL, NULL, NULL, :year_graduated, NULL)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':education_level', $row['level']);
            $this->db->bind(':school_name', $row['school'] ?? '-');
            $this->db->bind(':degree_course', $row['degree'] ?? '-');
            $this->db->bind(':year_graduated', $row['year']);
            $this->db->execute();
        }
        return true;
    }

    private function upsertPersonQuestionnaire(int $personId, object $pds): bool {
        $this->db->query("
            INSERT INTO pds_34_relationship
                (person_id, q34a_related_third_degree, q34a_details, q34b_related_fourth_degree, q34b_details)
            VALUES
                (:person_id, :q34a, NULL, :q34b, :q34b_details)
            ON DUPLICATE KEY UPDATE
                q34a_related_third_degree = VALUES(q34a_related_third_degree),
                q34a_details = IFNULL(VALUES(q34a_details), q34a_details),
                q34b_related_fourth_degree = VALUES(q34b_related_fourth_degree),
                q34b_details = IFNULL(VALUES(q34b_details), q34b_details)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q34a', $this->yesNoToChar($pds->q34_a ?? null));
        $this->db->bind(':q34b', $this->yesNoToChar($pds->q34_b ?? null));
        $this->db->bind(':q34b_details', $this->trimOrNull($pds->q34_b_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_35_admin_criminal
                (person_id, q35a_found_guilty_admin_offense, q35a_details, q35b_criminally_charged, q35b_details, q35b_date_filed, q35b_status_of_case)
            VALUES
                (:person_id, :q35a, :q35a_details, :q35b, :q35b_details, NULL, NULL)
            ON DUPLICATE KEY UPDATE
                q35a_found_guilty_admin_offense = VALUES(q35a_found_guilty_admin_offense),
                q35a_details = IFNULL(VALUES(q35a_details), q35a_details),
                q35b_criminally_charged = VALUES(q35b_criminally_charged),
                q35b_details = IFNULL(VALUES(q35b_details), q35b_details),
                q35b_date_filed = IFNULL(VALUES(q35b_date_filed), q35b_date_filed),
                q35b_status_of_case = IFNULL(VALUES(q35b_status_of_case), q35b_status_of_case)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q35a', $this->yesNoToChar($pds->q35_a ?? null));
        $this->db->bind(':q35a_details', $this->trimOrNull($pds->q35_a_details ?? null));
        $this->db->bind(':q35b', $this->yesNoToChar($pds->q35_b ?? null));
        $this->db->bind(':q35b_details', $this->trimOrNull($pds->q35_b_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_36_conviction
                (person_id, q36_convicted, q36_details)
            VALUES
                (:person_id, :q36, :q36_details)
            ON DUPLICATE KEY UPDATE
                q36_convicted = VALUES(q36_convicted),
                q36_details = VALUES(q36_details)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q36', $this->yesNoToChar($pds->q36 ?? null));
        $this->db->bind(':q36_details', $this->trimOrNull($pds->q36_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_37_separation
                (person_id, q37_separated_service, q37_details)
            VALUES
                (:person_id, :q37, :q37_details)
            ON DUPLICATE KEY UPDATE
                q37_separated_service = VALUES(q37_separated_service),
                q37_details = VALUES(q37_details)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q37', $this->yesNoToChar($pds->q37 ?? null));
        $this->db->bind(':q37_details', $this->trimOrNull($pds->q37_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_38_election
                (person_id, q38a_candidate_last_year, q38a_details, q38b_resigned_to_campaign, q38b_details)
            VALUES
                (:person_id, :q38a, :q38a_details, :q38b, :q38b_details)
            ON DUPLICATE KEY UPDATE
                q38a_candidate_last_year = VALUES(q38a_candidate_last_year),
                q38a_details = VALUES(q38a_details),
                q38b_resigned_to_campaign = VALUES(q38b_resigned_to_campaign),
                q38b_details = VALUES(q38b_details)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q38a', $this->yesNoToChar($pds->q38_a ?? null));
        $this->db->bind(':q38a_details', $this->trimOrNull($pds->q38_a_details ?? null));
        $this->db->bind(':q38b', $this->yesNoToChar($pds->q38_b ?? null));
        $this->db->bind(':q38b_details', $this->trimOrNull($pds->q38_b_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_39_immigration
                (person_id, q39_immigrant_or_pr, q39_country_details)
            VALUES
                (:person_id, :q39, :q39_details)
            ON DUPLICATE KEY UPDATE
                q39_immigrant_or_pr = VALUES(q39_immigrant_or_pr),
                q39_country_details = VALUES(q39_country_details)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q39', $this->yesNoToChar($pds->q39 ?? null));
        $this->db->bind(':q39_details', $this->trimOrNull($pds->q39_details ?? null));
        $this->db->execute();

        $this->db->query("
            INSERT INTO pds_40_categories
                (person_id, q40a_indigenous_member, q40a_specify, q40b_pwd, q40b_pwd_id_no, q40c_solo_parent, q40c_solo_parent_id_no)
            VALUES
                (:person_id, :q40a, :q40a_details, :q40b, :q40b_id, :q40c, :q40c_id)
            ON DUPLICATE KEY UPDATE
                q40a_indigenous_member = VALUES(q40a_indigenous_member),
                q40a_specify = VALUES(q40a_specify),
                q40b_pwd = VALUES(q40b_pwd),
                q40b_pwd_id_no = VALUES(q40b_pwd_id_no),
                q40c_solo_parent = VALUES(q40c_solo_parent),
                q40c_solo_parent_id_no = VALUES(q40c_solo_parent_id_no)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':q40a', $this->yesNoToChar($pds->q40_a ?? null));
        $this->db->bind(':q40a_details', $this->trimOrNull($pds->q40_a_details ?? null));
        $this->db->bind(':q40b', $this->yesNoToChar($pds->q40_b ?? null));
        $this->db->bind(':q40b_id', $this->trimOrNull(substr((string)($pds->q40_b_details ?? ''), 0, 50)));
        $this->db->bind(':q40c', $this->yesNoToChar($pds->q40_c ?? null));
        $this->db->bind(':q40c_id', $this->trimOrNull(substr((string)($pds->q40_c_details ?? ''), 0, 50)));
        return $this->db->execute();
    }

    private function upsertGovernmentIssuedId(int $personId, object $pds): bool {
        $idType = $this->trimOrNull($pds->gov_id_type ?? null);
        $idNo = $this->trimOrNull($pds->gov_id_no ?? null);
        $idIssue = $this->trimOrNull((string)($pds->gov_id_issuance ?? ''));

        if ($idType === null && $idNo === null && $idIssue === null) {
            return true;
        }

        $this->db->query("
            INSERT INTO pds_government_issued_id
                (person_id, issued_id_type, issued_id_number, issued_id_date_place)
            VALUES
                (:person_id, :issued_id_type, :issued_id_number, :issued_id_date_place)
            ON DUPLICATE KEY UPDATE
                issued_id_type = IFNULL(VALUES(issued_id_type), issued_id_type),
                issued_id_number = IFNULL(VALUES(issued_id_number), issued_id_number),
                issued_id_date_place = IFNULL(VALUES(issued_id_date_place), issued_id_date_place)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':issued_id_type', $idType);
        $this->db->bind(':issued_id_number', $idNo);
        $this->db->bind(':issued_id_date_place', $idIssue);
        return $this->db->execute();
    }

    private function upsertIdentifier(int $personId, string $idType, ?string $idNumber): bool {
        $this->db->query("
            INSERT INTO person_identifiers
                (person_id, id_type, id_number)
            VALUES
                (:person_id, :id_type, :id_number)
            ON DUPLICATE KEY UPDATE
                id_number = VALUES(id_number)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':id_type', $idType);
        $this->db->bind(':id_number', $idNumber);
        return $this->db->execute();
    }

    private function upsertAddress(int $personId, string $addressType, ?string $freeAddress, $regionId, $provinceId, $municipalityId, $barangayId): bool {
        $regionName = $this->lookupLocationName('table_region', 'region_id', 'region_name', $regionId);
        $provinceName = $this->lookupLocationName('table_province', 'province_id', 'province_name', $provinceId);
        $municipalityName = $this->lookupLocationName('table_municipality', 'municipality_id', 'municipality_name', $municipalityId);
        $barangayName = $this->lookupLocationName('table_barangay', 'barangay_id', 'barangay_name', $barangayId);

        $houseBlock = $this->extractSpecificAddressText($freeAddress, $barangayId, $municipalityId, $provinceId);

        $this->db->query("
            INSERT INTO person_addresses
                (person_id, address_type, house_block_lot_no, street, subdivision_village, barangay, city_municipality, province, zip_code)
            VALUES
                (:person_id, :address_type, :house_block_lot_no, NULL, NULL, :barangay, :city_municipality, :province, NULL)
            ON DUPLICATE KEY UPDATE
                house_block_lot_no = IFNULL(VALUES(house_block_lot_no), house_block_lot_no),
                street = IFNULL(VALUES(street), street),
                subdivision_village = IFNULL(VALUES(subdivision_village), subdivision_village),
                barangay = IFNULL(VALUES(barangay), barangay),
                city_municipality = IFNULL(VALUES(city_municipality), city_municipality),
                province = IFNULL(VALUES(province), province),
                zip_code = IFNULL(VALUES(zip_code), zip_code)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':address_type', $addressType);
        $this->db->bind(':house_block_lot_no', $houseBlock);
        $this->db->bind(':barangay', $barangayName);
        $this->db->bind(':city_municipality', $municipalityName);
        $this->db->bind(':province', $provinceName);
        return $this->db->execute();
    }

    private function saveTruePersonCore(int $personId, array $data): void {
        if (!$this->hasAnyInput($data, ['surname', 'first_name', 'middle_name', 'name_extension', 'date_of_birth', 'place_of_birth', 'sex', 'civil_status', 'civil_status_others', 'height', 'weight', 'blood_type', 'telephone_no', 'mobile_no', 'email_address'])) {
            return;
        }

        $this->db->query("SELECT * FROM persons WHERE person_id = :person_id LIMIT 1");
        $this->db->bind(':person_id', $personId);
        $existing = $this->db->single() ?: null;

        $surname = $this->trimOrNull($data['surname'] ?? null) ?? $this->trimOrNull($existing->surname ?? null) ?? '-';
        $firstName = $this->trimOrNull($data['first_name'] ?? null) ?? $this->trimOrNull($existing->first_name ?? null) ?? '-';
        $middleName = $this->trimOrNull($data['middle_name'] ?? null) ?? $this->trimOrNull($existing->middle_name ?? null);
        $nameExtension = $this->trimOrNull($data['name_extension'] ?? null) ?? $this->trimOrNull($existing->name_extension ?? null);
        $dateOfBirth = $this->normalizeDateForDb($data['date_of_birth'] ?? null)
            ?? $this->normalizeDateForDb((string)($existing->date_of_birth ?? ''))
            ?? '1900-01-01';
        $placeOfBirth = $this->trimOrNull($data['place_of_birth'] ?? null) ?? $this->trimOrNull($existing->place_of_birth ?? null) ?? 'N/A';
        $sexAtBirth = array_key_exists('sex', $data)
            ? $this->normalizeSex($data['sex'] ?? null)
            : $this->normalizeSex($existing->sex_at_birth ?? null);

        $civilStatusRaw = array_key_exists('civil_status', $data)
            ? $this->trimOrNull($data['civil_status'] ?? null)
            : $this->trimOrNull($existing->civil_status ?? null);
        $civilStatus = $this->normalizeCivilStatus($civilStatusRaw ?? 'Single');
        $civilStatusOthers = null;
        if ($civilStatus === 'Others') {
            $civilStatusOthers = array_key_exists('civil_status_others', $data)
                ? $this->trimOrNull($data['civil_status_others'] ?? null)
                : $this->trimOrNull($existing->civil_status_others ?? null);
        }

        $height = $this->trimOrNull($data['height'] ?? null) ?? $this->trimOrNull((string)($existing->height_m ?? ''));
        $weight = $this->trimOrNull($data['weight'] ?? null) ?? $this->trimOrNull((string)($existing->weight_kg ?? ''));
        $bloodType = $this->trimOrNull($data['blood_type'] ?? null) ?? $this->trimOrNull($existing->blood_type ?? null);
        $telephoneNo = $this->trimOrNull($data['telephone_no'] ?? null) ?? $this->trimOrNull($existing->telephone_no ?? null);
        $mobileNo = $this->trimOrNull($data['mobile_no'] ?? null) ?? $this->trimOrNull($existing->mobile_no ?? null);
        $emailAddress = $this->trimOrNull($data['email_address'] ?? null) ?? $this->trimOrNull($existing->email_address ?? null);

        $this->db->query("
            INSERT INTO persons
                (person_id, surname, first_name, middle_name, name_extension, date_of_birth, place_of_birth, sex_at_birth, civil_status, civil_status_others, height_m, weight_kg, blood_type, telephone_no, mobile_no, email_address)
            VALUES
                (:person_id, :surname, :first_name, :middle_name, :name_extension, :date_of_birth, :place_of_birth, :sex_at_birth, :civil_status, :civil_status_others, :height_m, :weight_kg, :blood_type, :telephone_no, :mobile_no, :email_address)
            ON DUPLICATE KEY UPDATE
                surname = VALUES(surname),
                first_name = VALUES(first_name),
                middle_name = VALUES(middle_name),
                name_extension = VALUES(name_extension),
                date_of_birth = VALUES(date_of_birth),
                place_of_birth = VALUES(place_of_birth),
                sex_at_birth = VALUES(sex_at_birth),
                civil_status = VALUES(civil_status),
                civil_status_others = VALUES(civil_status_others),
                height_m = VALUES(height_m),
                weight_kg = VALUES(weight_kg),
                blood_type = VALUES(blood_type),
                telephone_no = VALUES(telephone_no),
                mobile_no = VALUES(mobile_no),
                email_address = VALUES(email_address)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':surname', $surname);
        $this->db->bind(':first_name', $firstName);
        $this->db->bind(':middle_name', $middleName);
        $this->db->bind(':name_extension', $nameExtension);
        $this->db->bind(':date_of_birth', $dateOfBirth);
        $this->db->bind(':place_of_birth', $placeOfBirth);
        $this->db->bind(':sex_at_birth', $sexAtBirth);
        $this->db->bind(':civil_status', $civilStatus);
        $this->db->bind(':civil_status_others', $civilStatusOthers);
        $this->db->bind(':height_m', $height);
        $this->db->bind(':weight_kg', $weight);
        $this->db->bind(':blood_type', $bloodType);
        $this->db->bind(':telephone_no', $telephoneNo);
        $this->db->bind(':mobile_no', $mobileNo);
        $this->db->bind(':email_address', $emailAddress);
        $this->db->execute();
    }

    private function saveTrueCitizenshipAndAddresses(int $personId, array $data): void {
        if ($this->hasAnyInput($data, ['citizenship_type', 'dual_citizenship_acquired_by', 'dual_citizenship_country'])) {
            $citType = in_array(($data['citizenship_type'] ?? ''), ['Filipino', 'Dual'], true) ? $data['citizenship_type'] : 'Filipino';
            $acquiredBy = in_array(($data['dual_citizenship_acquired_by'] ?? ''), ['ByBirth', 'ByNaturalization'], true) ? $data['dual_citizenship_acquired_by'] : null;
            $country = $this->trimOrNull($data['dual_citizenship_country'] ?? null);

            $this->db->query("
                INSERT INTO person_citizenship (person_id, citizenship_type, dual_citizenship_acquired_by, dual_citizenship_country)
                VALUES (:person_id, :citizenship_type, :acquired_by, :country)
                ON DUPLICATE KEY UPDATE
                    citizenship_type = VALUES(citizenship_type),
                    dual_citizenship_acquired_by = VALUES(dual_citizenship_acquired_by),
                    dual_citizenship_country = VALUES(dual_citizenship_country)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':citizenship_type', $citType);
            $this->db->bind(':acquired_by', $acquiredBy);
            $this->db->bind(':country', $country);
            $this->db->execute();
        }

        if ($this->hasAnyInput($data, ['res_house_block_lot_no', 'res_street', 'res_subdivision_village', 'res_zip_code', 'res_region_id', 'res_province_id', 'res_municipality_id', 'res_barangay_id', 'residential_address'])) {
            $resSpecificAddress = $this->extractSpecificAddressText(
                $data['residential_address'] ?? null,
                $data['res_barangay_id'] ?? null,
                $data['res_municipality_id'] ?? null,
                $data['res_province_id'] ?? null
            );
            $this->upsertAddressDetailed(
                $personId,
                'Residential',
                $data['res_house_block_lot_no'] ?? $resSpecificAddress,
                $data['res_street'] ?? null,
                $data['res_subdivision_village'] ?? null,
                $data['res_barangay_id'] ?? null,
                $data['res_municipality_id'] ?? null,
                $data['res_province_id'] ?? null,
                $data['res_zip_code'] ?? null
            );
        }

        if ($this->hasAnyInput($data, ['perm_house_block_lot_no', 'perm_street', 'perm_subdivision_village', 'perm_zip_code', 'perm_region_id', 'perm_province_id', 'perm_municipality_id', 'perm_barangay_id', 'permanent_address'])) {
            $permSpecificAddress = $this->extractSpecificAddressText(
                $data['permanent_address'] ?? null,
                $data['perm_barangay_id'] ?? null,
                $data['perm_municipality_id'] ?? null,
                $data['perm_province_id'] ?? null
            );
            $this->upsertAddressDetailed(
                $personId,
                'Permanent',
                $data['perm_house_block_lot_no'] ?? $permSpecificAddress,
                $data['perm_street'] ?? null,
                $data['perm_subdivision_village'] ?? null,
                $data['perm_barangay_id'] ?? null,
                $data['perm_municipality_id'] ?? null,
                $data['perm_province_id'] ?? null,
                $data['perm_zip_code'] ?? null
            );
        }
    }

    private function saveTrueFamilyAndChildren(int $personId, array $data): void {
        if ($this->hasAnyInput($data, ['spouse_surname', 'spouse_first_name', 'spouse_middle_name', 'spouse_name_extension', 'spouse_occupation', 'spouse_employer_business_name', 'spouse_business_address', 'spouse_telephone_no'])) {
            $this->db->query("
                INSERT INTO person_spouse
                    (person_id, spouse_surname, spouse_first_name, spouse_middle_name, spouse_name_extension, spouse_occupation, spouse_employer_business_name, spouse_business_address, spouse_telephone_no)
                VALUES
                    (:person_id, :spouse_surname, :spouse_first_name, :spouse_middle_name, :spouse_name_extension, :spouse_occupation, :spouse_employer_business_name, :spouse_business_address, :spouse_telephone_no)
                ON DUPLICATE KEY UPDATE
                    spouse_surname = VALUES(spouse_surname),
                    spouse_first_name = VALUES(spouse_first_name),
                    spouse_middle_name = VALUES(spouse_middle_name),
                    spouse_name_extension = IFNULL(VALUES(spouse_name_extension), spouse_name_extension),
                    spouse_occupation = IFNULL(VALUES(spouse_occupation), spouse_occupation),
                    spouse_employer_business_name = IFNULL(VALUES(spouse_employer_business_name), spouse_employer_business_name),
                    spouse_business_address = IFNULL(VALUES(spouse_business_address), spouse_business_address),
                    spouse_telephone_no = IFNULL(VALUES(spouse_telephone_no), spouse_telephone_no)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':spouse_surname', $this->trimOrNull($data['spouse_surname'] ?? null));
            $this->db->bind(':spouse_first_name', $this->trimOrNull($data['spouse_first_name'] ?? null));
            $this->db->bind(':spouse_middle_name', $this->trimOrNull($data['spouse_middle_name'] ?? null));
            $this->db->bind(':spouse_name_extension', $this->trimOrNull($data['spouse_name_extension'] ?? null));
            $this->db->bind(':spouse_occupation', $this->trimOrNull($data['spouse_occupation'] ?? null));
            $this->db->bind(':spouse_employer_business_name', $this->trimOrNull($data['spouse_employer_business_name'] ?? null));
            $this->db->bind(':spouse_business_address', $this->trimOrNull($data['spouse_business_address'] ?? null));
            $this->db->bind(':spouse_telephone_no', $this->trimOrNull($data['spouse_telephone_no'] ?? null));
            $this->db->execute();
        }

        if ($this->hasAnyInput($data, ['father_surname', 'father_first_name', 'father_middle_name', 'father_name_extension'])) {
            $this->db->query("
                INSERT INTO person_father
                    (person_id, father_surname, father_first_name, father_middle_name, father_name_extension)
                VALUES
                    (:person_id, :father_surname, :father_first_name, :father_middle_name, :father_name_extension)
                ON DUPLICATE KEY UPDATE
                    father_surname = VALUES(father_surname),
                    father_first_name = VALUES(father_first_name),
                    father_middle_name = VALUES(father_middle_name),
                    father_name_extension = IFNULL(VALUES(father_name_extension), father_name_extension)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':father_surname', $this->trimOrNull($data['father_surname'] ?? null));
            $this->db->bind(':father_first_name', $this->trimOrNull($data['father_first_name'] ?? null));
            $this->db->bind(':father_middle_name', $this->trimOrNull($data['father_middle_name'] ?? null));
            $this->db->bind(':father_name_extension', $this->trimOrNull($data['father_name_extension'] ?? null));
            $this->db->execute();
        }

        if ($this->hasAnyInput($data, ['mother_maiden_name', 'mother_first_name', 'mother_middle_name'])) {
            $this->db->query("
                INSERT INTO person_mother_maiden
                    (person_id, mother_maiden_surname, mother_maiden_first_name, mother_maiden_middle_name)
                VALUES
                    (:person_id, :mother_surname, :mother_first_name, :mother_middle_name)
                ON DUPLICATE KEY UPDATE
                    mother_maiden_surname = VALUES(mother_maiden_surname),
                    mother_maiden_first_name = VALUES(mother_maiden_first_name),
                    mother_maiden_middle_name = VALUES(mother_maiden_middle_name)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':mother_surname', $this->trimOrNull($data['mother_maiden_name'] ?? null));
            $this->db->bind(':mother_first_name', $this->trimOrNull($data['mother_first_name'] ?? null));
            $this->db->bind(':mother_middle_name', $this->trimOrNull($data['mother_middle_name'] ?? null));
            $this->db->execute();
        }

        if (array_key_exists('child_full_name', $data)) {
            $this->db->query("DELETE FROM person_children WHERE person_id = :person_id");
            $this->db->bind(':person_id', $personId);
            $this->db->execute();

            $names = $data['child_full_name'] ?? [];
            $dobs = $data['child_date_of_birth'] ?? [];
            $count = max(count($names), count($dobs));

            for ($i = 0; $i < $count; $i++) {
                $name = $this->trimOrNull($names[$i] ?? null);
                $dob = $this->normalizeDateForDb($dobs[$i] ?? null);
                if ($name === null) {
                    continue;
                }
                $this->db->query("
                    INSERT INTO person_children (person_id, child_full_name, child_date_of_birth)
                    VALUES (:person_id, :child_full_name, :child_date_of_birth)
                ");
                $this->db->bind(':person_id', $personId);
                $this->db->bind(':child_full_name', $name);
                $this->db->bind(':child_date_of_birth', $dob);
                $this->db->execute();
            }
        }
    }

    private function saveTrueEducation(int $personId, array $data): void {
        if (!array_key_exists('edu_level', $data)) {
            return;
        }

        $this->db->query("DELETE FROM person_education WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $levels = $data['edu_level'] ?? [];
        $schools = $data['edu_school_name'] ?? [];
        $courses = $data['edu_degree_course'] ?? [];
        $from = $data['edu_attendance_from'] ?? [];
        $to = $data['edu_attendance_to'] ?? [];
        $units = $data['edu_units_earned'] ?? [];
        $grad = $data['edu_year_graduated'] ?? [];
        $honors = $data['edu_honors'] ?? [];
        $count = max(count($levels), count($schools), count($courses));

        for ($i = 0; $i < $count; $i++) {
            $level = $this->normalizeEducationLevel($levels[$i] ?? null);
            $school = $this->trimOrNull($schools[$i] ?? null);
            $course = $this->trimOrNull($courses[$i] ?? null);
            if ($level === null || $school === null || $course === null) {
                continue;
            }

            $this->db->query("
                INSERT INTO person_education
                    (person_id, education_level, school_name, degree_course, attendance_from_year, attendance_to_year, highest_level_units_earned, year_graduated, scholarship_honors)
                VALUES
                    (:person_id, :education_level, :school_name, :degree_course, :attendance_from_year, :attendance_to_year, :units_earned, :year_graduated, :honors)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':education_level', $level);
            $this->db->bind(':school_name', $school);
            $this->db->bind(':degree_course', $course);
            $this->db->bind(':attendance_from_year', $this->yearOrNull($from[$i] ?? null));
            $this->db->bind(':attendance_to_year', $this->yearOrNull($to[$i] ?? null));
            $this->db->bind(':units_earned', $this->trimOrNull($units[$i] ?? null));
            $this->db->bind(':year_graduated', $this->yearOrNull($grad[$i] ?? null));
            $this->db->bind(':honors', $this->trimOrNull($honors[$i] ?? null));
            $this->db->execute();
        }
    }

    private function saveTrueWorkLikeTables(int $personId, array $data): void {
        if (array_key_exists('career_service', $data)) {
            $this->db->query("DELETE FROM pds_27_civil_service_eligibility WHERE person_id = :person_id");
            $this->db->bind(':person_id', $personId);
            $this->db->execute();

            $career = $data['career_service'] ?? [];
            $rating = $data['civil_rating'] ?? [];
            $examDate = $data['civil_date'] ?? [];
            $examPlace = $data['civil_place'] ?? [];
            $licenseNo = $data['civil_license_no'] ?? [];
            $licenseValid = $data['civil_license_date'] ?? [];
            $count = max(count($career), count($rating), count($examDate), count($examPlace), count($licenseNo), count($licenseValid));

            for ($i = 0; $i < $count; $i++) {
                $careerText = $this->trimOrNull($career[$i] ?? null);
                if ($careerText === null) {
                    continue;
                }

                $this->db->query("
                    INSERT INTO pds_27_civil_service_eligibility
                        (person_id, career_service_eligibility, rating, date_of_examination_conferment, place_of_examination_conferment, license_number, license_valid_until)
                    VALUES
                        (:person_id, :career_service_eligibility, :rating, :date_of_examination_conferment, :place_of_examination_conferment, :license_number, :license_valid_until)
                ");
                $this->db->bind(':person_id', $personId);
                $this->db->bind(':career_service_eligibility', $careerText);
                $this->db->bind(':rating', $this->trimOrNull($rating[$i] ?? null));
                $this->db->bind(':date_of_examination_conferment', $this->trimOrNull($examDate[$i] ?? null));
                $this->db->bind(':place_of_examination_conferment', $this->trimOrNull($examPlace[$i] ?? null));
                $this->db->bind(':license_number', $this->trimOrNull($licenseNo[$i] ?? null));
                $this->db->bind(':license_valid_until', $this->trimOrNull($licenseValid[$i] ?? null));
                $this->db->execute();
            }
        }

        if (array_key_exists('work_from', $data)) {
            $this->db->query("DELETE FROM pds_28_work_experience WHERE person_id = :person_id");
            $this->db->bind(':person_id', $personId);
            $this->db->execute();

            $from = $data['work_from'] ?? [];
            $toDate = $data['work_to'] ?? [];
            $toText = $data['work_to_text'] ?? [];
            $position = $data['work_position'] ?? [];
            $agency = $data['work_agency'] ?? [];
            $status = $data['work_status'] ?? [];
            $gov = $data['work_gov'] ?? [];
            $count = max(count($from), count($position), count($agency));

            for ($i = 0; $i < $count; $i++) {
                $positionTitle = $this->trimOrNull($position[$i] ?? null);
                $dept = $this->trimOrNull($agency[$i] ?? null);
                if ($positionTitle === null || $dept === null) {
                    continue;
                }
                $this->db->query("
                    INSERT INTO pds_28_work_experience
                        (person_id, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, position_title, department_agency_office_company, status_of_appointment, govt_service)
                    VALUES
                        (:person_id, :date_from, :date_to_date, :date_to_text, :position_title, :agency, :status_of_appointment, :govt_service)
                ");
                $this->db->bind(':person_id', $personId);
                $this->db->bind(':date_from', $this->normalizeDateForDb($from[$i] ?? null));
                $this->db->bind(':date_to_date', $this->normalizeDateForDb($toDate[$i] ?? null));
                $this->db->bind(':date_to_text', $this->trimOrNull($toText[$i] ?? null));
                $this->db->bind(':position_title', $positionTitle);
                $this->db->bind(':agency', $dept);
                $this->db->bind(':status_of_appointment', $this->trimOrNull($status[$i] ?? null));
                $this->db->bind(':govt_service', $this->yesNoToChar($gov[$i] ?? null));
                $this->db->execute();
            }
        }

        if (array_key_exists('vol_org', $data)) {
            $this->db->query("DELETE FROM pds_29_voluntary_work WHERE person_id = :person_id");
            $this->db->bind(':person_id', $personId);
            $this->db->execute();

            $org = $data['vol_org'] ?? [];
            $orgAddress = $data['vol_address'] ?? [];
            $from = $data['vol_from'] ?? [];
            $toDate = $data['vol_to'] ?? [];
            $toText = $data['vol_to_text'] ?? [];
            $hours = $data['vol_hours'] ?? [];
            $position = $data['vol_position'] ?? [];
            $count = max(count($org), count($from), count($position));

            for ($i = 0; $i < $count; $i++) {
                $orgName = $this->trimOrNull($org[$i] ?? null);
                if ($orgName === null) {
                    continue;
                }
                $addr = $this->trimOrNull($orgAddress[$i] ?? null);
                $combined = $addr ? ($orgName . ' - ' . $addr) : $orgName;
                $this->db->query("
                    INSERT INTO pds_29_voluntary_work
                        (person_id, org_name_address, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, number_of_hours, position_nature_of_work)
                    VALUES
                        (:person_id, :org_name_address, :date_from, :date_to_date, :date_to_text, :hours, :position_nature_of_work)
                ");
                $this->db->bind(':person_id', $personId);
                $this->db->bind(':org_name_address', $combined);
                $this->db->bind(':date_from', $this->normalizeDateForDb($from[$i] ?? null));
                $this->db->bind(':date_to_date', $this->normalizeDateForDb($toDate[$i] ?? null));
                $this->db->bind(':date_to_text', $this->trimOrNull($toText[$i] ?? null));
                $this->db->bind(':hours', $this->trimOrNull($hours[$i] ?? null));
                $this->db->bind(':position_nature_of_work', $this->trimOrNull($position[$i] ?? null));
                $this->db->execute();
            }
        }

        if (array_key_exists('ld_title', $data)) {
            $this->db->query("DELETE FROM pds_30_learning_development WHERE person_id = :person_id");
            $this->db->bind(':person_id', $personId);
            $this->db->execute();

            $title = $data['ld_title'] ?? [];
            $from = $data['ld_from'] ?? [];
            $toDate = $data['ld_to'] ?? [];
            $toText = $data['ld_to_text'] ?? [];
            $hours = $data['ld_hours'] ?? [];
            $type = $data['ld_type'] ?? [];
            $sponsor = $data['ld_sponsor'] ?? [];
            $count = max(count($title), count($from), count($sponsor));

            for ($i = 0; $i < $count; $i++) {
                $training = $this->trimOrNull($title[$i] ?? null);
                if ($training === null) {
                    continue;
                }
                $this->db->query("
                    INSERT INTO pds_30_learning_development
                        (person_id, training_title, inclusive_date_from, inclusive_date_to_date, inclusive_date_to_text, number_of_hours, type_of_ld, conducted_sponsored_by)
                    VALUES
                        (:person_id, :training_title, :date_from, :date_to_date, :date_to_text, :hours, :type_of_ld, :sponsor)
                ");
                $this->db->bind(':person_id', $personId);
                $this->db->bind(':training_title', $training);
                $this->db->bind(':date_from', $this->normalizeDateForDb($from[$i] ?? null));
                $this->db->bind(':date_to_date', $this->normalizeDateForDb($toDate[$i] ?? null));
                $this->db->bind(':date_to_text', $this->trimOrNull($toText[$i] ?? null));
                $this->db->bind(':hours', $this->trimOrNull($hours[$i] ?? null));
                $this->db->bind(':type_of_ld', $this->trimOrNull($type[$i] ?? null));
                $this->db->bind(':sponsor', $this->trimOrNull($sponsor[$i] ?? null));
                $this->db->execute();
            }
        }
    }

    private function saveTrueSkillsAndMembership(int $personId, array $data): void {
        $this->replaceSingleColumnRows($personId, 'pds_31_special_skills_hobbies', 'skill_id', 'special_skill_hobby', $data['skill_hobby'] ?? null);
        $this->replaceSingleColumnRows($personId, 'pds_32_non_academic_distinctions', 'distinction_id', 'distinction_recognition', $data['distinction_recognition'] ?? null);
        $this->replaceSingleColumnRows($personId, 'pds_33_membership_associations', 'membership_id', 'association_organization', $data['membership_association'] ?? null);
    }

    private function saveTrueQuestionnaireExtras(int $personId, array $data): void {
        if ($this->hasAnyInput($data, ['q34_a', 'q34_a_details', 'q34_b', 'q34_b_details'])) {
            $this->db->query("
                INSERT INTO pds_34_relationship
                    (person_id, q34a_related_third_degree, q34a_details, q34b_related_fourth_degree, q34b_details)
                VALUES
                    (:person_id, :q34a, :q34a_details, :q34b, :q34b_details)
                ON DUPLICATE KEY UPDATE
                    q34a_related_third_degree = VALUES(q34a_related_third_degree),
                    q34a_details = IFNULL(VALUES(q34a_details), q34a_details),
                    q34b_related_fourth_degree = VALUES(q34b_related_fourth_degree),
                    q34b_details = IFNULL(VALUES(q34b_details), q34b_details)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':q34a', $this->yesNoToChar($data['q34_a'] ?? null));
            $this->db->bind(':q34a_details', $this->trimOrNull($data['q34_a_details'] ?? null));
            $this->db->bind(':q34b', $this->yesNoToChar($data['q34_b'] ?? null));
            $this->db->bind(':q34b_details', $this->trimOrNull($data['q34_b_details'] ?? null));
            $this->db->execute();
        }

        if ($this->hasAnyInput($data, ['q35_a', 'q35_a_details', 'q35_b', 'q35_b_details', 'q35_b_date_filed', 'q35_b_status_of_case'])) {
            $this->db->query("
                INSERT INTO pds_35_admin_criminal
                    (person_id, q35a_found_guilty_admin_offense, q35a_details, q35b_criminally_charged, q35b_details, q35b_date_filed, q35b_status_of_case)
                VALUES
                    (:person_id, :q35a, :q35a_details, :q35b, :q35b_details, :date_filed, :status_case)
                ON DUPLICATE KEY UPDATE
                    q35a_found_guilty_admin_offense = VALUES(q35a_found_guilty_admin_offense),
                    q35a_details = IFNULL(VALUES(q35a_details), q35a_details),
                    q35b_criminally_charged = VALUES(q35b_criminally_charged),
                    q35b_details = IFNULL(VALUES(q35b_details), q35b_details),
                    q35b_date_filed = IFNULL(VALUES(q35b_date_filed), q35b_date_filed),
                    q35b_status_of_case = IFNULL(VALUES(q35b_status_of_case), q35b_status_of_case)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':q35a', $this->yesNoToChar($data['q35_a'] ?? null));
            $this->db->bind(':q35a_details', $this->trimOrNull($data['q35_a_details'] ?? null));
            $this->db->bind(':q35b', $this->yesNoToChar($data['q35_b'] ?? null));
            $this->db->bind(':q35b_details', $this->trimOrNull($data['q35_b_details'] ?? null));
            $this->db->bind(':date_filed', $this->trimOrNull($data['q35_b_date_filed'] ?? null));
            $this->db->bind(':status_case', $this->trimOrNull($data['q35_b_status_of_case'] ?? null));
            $this->db->execute();
        }
    }

    private function saveTrueReferences(int $personId, array $data): void {
        if (!array_key_exists('reference_name', $data)) {
            return;
        }

        $this->db->query("DELETE FROM pds_41_references WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        $name = $data['reference_name'] ?? [];
        $address = $data['reference_address'] ?? [];
        $contact = $data['reference_contact'] ?? [];
        $count = max(count($name), count($address), count($contact));

        for ($i = 0; $i < $count; $i++) {
            $refName = $this->trimOrNull($name[$i] ?? null);
            if ($refName === null) {
                continue;
            }
            $this->db->query("
                INSERT INTO pds_41_references (person_id, reference_name, reference_address, reference_contact)
                VALUES (:person_id, :reference_name, :reference_address, :reference_contact)
            ");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':reference_name', $refName);
            $this->db->bind(':reference_address', $this->trimOrNull($address[$i] ?? null));
            $this->db->bind(':reference_contact', $this->trimOrNull($contact[$i] ?? null));
            $this->db->execute();
        }
    }

    private function saveTrueGovernmentId(int $personId, array $data): void {
        if (!$this->hasAnyInput($data, ['gov_id_type', 'gov_id_no', 'gov_id_issuance', 'gov_id_issuance_place'])) {
            return;
        }

        $issueParts = [];
        $issueDate = $this->normalizeDateForDb($data['gov_id_issuance'] ?? null) ?? $this->trimOrNull($data['gov_id_issuance'] ?? null);
        if ($issueDate !== null) {
            $issueParts[] = $issueDate;
        }
        if ($this->trimOrNull($data['gov_id_issuance_place'] ?? null) !== null) {
            $issueParts[] = $this->trimOrNull($data['gov_id_issuance_place'] ?? null);
        }
        $issue = empty($issueParts) ? null : implode(' / ', $issueParts);

        $this->db->query("
            INSERT INTO pds_government_issued_id
                (person_id, issued_id_type, issued_id_number, issued_id_date_place)
            VALUES
                (:person_id, :issued_id_type, :issued_id_number, :issued_id_date_place)
            ON DUPLICATE KEY UPDATE
                issued_id_type = IFNULL(VALUES(issued_id_type), issued_id_type),
                issued_id_number = IFNULL(VALUES(issued_id_number), issued_id_number),
                issued_id_date_place = IFNULL(VALUES(issued_id_date_place), issued_id_date_place)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':issued_id_type', $this->trimOrNull($data['gov_id_type'] ?? null));
        $this->db->bind(':issued_id_number', $this->trimOrNull($data['gov_id_no'] ?? null));
        $this->db->bind(':issued_id_date_place', $issue);
        $this->db->execute();
    }

    private function replaceSingleColumnRows(int $personId, string $table, string $idColumn, string $fieldColumn, $values): void {
        if ($values === null) {
            return;
        }
        $this->db->query("DELETE FROM {$table} WHERE person_id = :person_id");
        $this->db->bind(':person_id', $personId);
        $this->db->execute();

        foreach ((array)$values as $value) {
            $clean = $this->trimOrNull($value);
            if ($clean === null) {
                continue;
            }
            $this->db->query("INSERT INTO {$table} (person_id, {$fieldColumn}) VALUES (:person_id, :field_value)");
            $this->db->bind(':person_id', $personId);
            $this->db->bind(':field_value', $clean);
            $this->db->execute();
        }
    }

    private function upsertAddressDetailed(int $personId, string $addressType, $houseBlock, $street, $subdivision, $barangayId, $municipalityId, $provinceId, $zipCode): void {
        $barangay = $this->lookupLocationName('table_barangay', 'barangay_id', 'barangay_name', $barangayId);
        $cityMunicipality = $this->lookupLocationName('table_municipality', 'municipality_id', 'municipality_name', $municipalityId);
        $province = $this->lookupLocationName('table_province', 'province_id', 'province_name', $provinceId);

        $this->db->query("
            INSERT INTO person_addresses
                (person_id, address_type, house_block_lot_no, street, subdivision_village, barangay, city_municipality, province, zip_code)
            VALUES
                (:person_id, :address_type, :house_block_lot_no, :street, :subdivision_village, :barangay, :city_municipality, :province, :zip_code)
            ON DUPLICATE KEY UPDATE
                house_block_lot_no = VALUES(house_block_lot_no),
                street = VALUES(street),
                subdivision_village = VALUES(subdivision_village),
                barangay = VALUES(barangay),
                city_municipality = VALUES(city_municipality),
                province = VALUES(province),
                zip_code = VALUES(zip_code)
        ");
        $this->db->bind(':person_id', $personId);
        $this->db->bind(':address_type', $addressType);
        $this->db->bind(':house_block_lot_no', $this->trimOrNull($houseBlock));
        $this->db->bind(':street', $this->trimOrNull($street));
        $this->db->bind(':subdivision_village', $this->trimOrNull($subdivision));
        $this->db->bind(':barangay', $barangay);
        $this->db->bind(':city_municipality', $cityMunicipality ?? 'N/A');
        $this->db->bind(':province', $province ?? 'N/A');
        $this->db->bind(':zip_code', $this->trimOrNull($zipCode));
        $this->db->execute();
    }

    private function extractSpecificAddressText($value, $barangayId, $municipalityId, $provinceId): ?string {
        $text = $this->trimOrNull($value);
        if ($text === null) {
            return null;
        }

        $tokens = array_filter([
            $this->lookupLocationName('table_barangay', 'barangay_id', 'barangay_name', $barangayId),
            $this->lookupLocationName('table_municipality', 'municipality_id', 'municipality_name', $municipalityId),
            $this->lookupLocationName('table_province', 'province_id', 'province_name', $provinceId),
        ], static function ($token) {
            return $token !== null && trim((string)$token) !== '';
        });

        $expandedTokens = [];
        foreach ($tokens as $token) {
            $token = trim((string)$token);
            if ($token === '') {
                continue;
            }
            $expandedTokens[] = $token;
            $simplified = trim((string)preg_replace('/\s*\([^)]*\)/', '', $token));
            if ($simplified !== '' && strcasecmp($simplified, $token) !== 0) {
                $expandedTokens[] = $simplified;
            }
        }
        $tokens = array_values(array_unique($expandedTokens));

        usort($tokens, static function ($a, $b) {
            return strlen((string)$b) <=> strlen((string)$a);
        });

        $clean = $text;
        foreach ($tokens as $token) {
            $clean = preg_replace('/(^|[\s,])' . preg_quote((string)$token, '/') . '(?=$|[\s,])/iu', '$1', (string)$clean);
        }

        $clean = preg_replace('/\s*,\s*/', ', ', (string)$clean);
        $clean = preg_replace('/\s{2,}/', ' ', (string)$clean);
        $clean = trim((string)$clean, " ,");

        return $clean !== '' ? $clean : null;
    }

    private function isTrueSchemaAvailable(): bool {
        if ($this->trueSchemaAvailable !== null) {
            return $this->trueSchemaAvailable;
        }

        $required = [
            'persons',
            'person_identifiers',
            'person_citizenship',
            'person_addresses',
            'person_spouse',
            'person_children',
            'person_father',
            'person_mother_maiden',
            'person_education',
            'pds_27_civil_service_eligibility',
            'pds_28_work_experience',
            'pds_29_voluntary_work',
            'pds_30_learning_development',
            'pds_31_special_skills_hobbies',
            'pds_32_non_academic_distinctions',
            'pds_33_membership_associations',
            'pds_34_relationship',
            'pds_35_admin_criminal',
            'pds_36_conviction',
            'pds_37_separation',
            'pds_38_election',
            'pds_39_immigration',
            'pds_40_categories',
            'pds_41_references',
            'pds_government_issued_id'
        ];

        foreach ($required as $table) {
            if (!$this->tableExists($table)) {
                $this->trueSchemaAvailable = false;
                return false;
            }
        }

        $this->trueSchemaAvailable = true;
        return true;
    }

    private function tableExists(string $table): bool {
        $this->db->query("
            SELECT COUNT(*) AS count_rows
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name
        ");
        $this->db->bind(':table_name', $table);
        $row = $this->db->single();
        return ((int)($row->count_rows ?? 0)) > 0;
    }

    private function lookupLocationName(string $table, string $idColumn, string $nameColumn, $id): ?string {
        if (!$id || !$this->tableExists($table)) {
            return null;
        }

        $this->db->query("SELECT {$nameColumn} AS name_val FROM {$table} WHERE {$idColumn} = :id LIMIT 1");
        $this->db->bind(':id', (int)$id);
        $row = $this->db->single();
        return $this->trimOrNull($row->name_val ?? null);
    }

    private function trimOrNull($value): ?string {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string)$value);
        return $trimmed === '' ? null : $trimmed;
    }

    private function yearOrNull($value): ?int {
        $trimmed = $this->trimOrNull($value);
        if ($trimmed === null) {
            return null;
        }
        if (preg_match('/^\d{4}$/', $trimmed) === 1) {
            return (int)$trimmed;
        }
        return null;
    }

    private function normalizeDateForDb($value): ?string {
        $trimmed = $this->trimOrNull($value);
        if ($trimmed === null) {
            return null;
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $trimmed, $m) === 1) {
            $y = (int)$m[1];
            $mo = (int)$m[2];
            $d = (int)$m[3];
            return checkdate($mo, $d, $y) ? sprintf('%04d-%02d-%02d', $y, $mo, $d) : null;
        }

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $trimmed, $m) === 1) {
            $d = (int)$m[1];
            $mo = (int)$m[2];
            $y = (int)$m[3];
            return checkdate($mo, $d, $y) ? sprintf('%04d-%02d-%02d', $y, $mo, $d) : null;
        }

        return null;
    }

    private function hasAnyInput(array $data, array $keys): bool {
        foreach ($keys as $key) {
            if (!array_key_exists($key, $data)) {
                continue;
            }
            $value = $data[$key];
            if (is_array($value)) {
                foreach ($value as $rowVal) {
                    if ($this->trimOrNull($rowVal) !== null) {
                        return true;
                    }
                }
            } else {
                if ($this->trimOrNull($value) !== null) {
                    return true;
                }
            }
        }
        return false;
    }

    private function normalizeEducationLevel($value): ?string {
        $v = strtolower(trim((string)$value));
        return match ($v) {
            'elementary' => 'Elementary',
            'secondary' => 'Secondary',
            'vocational', 'voc' => 'Vocational',
            'college' => 'College',
            'graduate', 'graduate studies', 'graduate study' => 'Graduate',
            default => null,
        };
    }

    private function normalizeSex($value): string {
        $v = strtolower(trim((string)$value));
        return $v === 'female' ? 'Female' : 'Male';
    }

    private function normalizeCivilStatus($value): string {
        $v = strtolower(trim((string)$value));
        if ($v === 'single') {
            return 'Single';
        }
        if ($v === 'married') {
            return 'Married';
        }
        if ($v === 'widowed' || $v === 'widow') {
            return 'Widowed';
        }
        if ($v === 'separated') {
            return 'Separated';
        }
        return 'Others';
    }

    private function parseCitizenship(?string $value): array {
        $v = strtolower(trim((string)$value));
        if ($v === '' || $v === 'filipino') {
            return ['Filipino', null, null];
        }
        if (str_contains($v, 'dual')) {
            return ['Dual', null, null];
        }
        return ['Filipino', null, null];
    }

    private function splitGovIdDatePlace($value): array {
        $clean = $this->trimOrNull($value);
        if ($clean === null) {
            return [null, null];
        }

        $parts = preg_split('/\s*\/\s*/', $clean, 2);
        if (is_array($parts) && count($parts) === 2) {
            return [$this->trimOrNull($parts[0]), $this->trimOrNull($parts[1])];
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean) === 1) {
            return [$clean, null];
        }

        return [null, $clean];
    }

    private function charToYesNo($value): ?string {
        $v = strtolower(trim((string)$value));
        if ($v === 'y' || $v === 'yes') {
            return 'Yes';
        }
        if ($v === 'n' || $v === 'no') {
            return 'No';
        }
        return null;
    }

    private function yesNoToChar($value): ?string {
        $v = strtolower(trim((string)$value));
        if ($v === 'yes' || $v === 'y') {
            return 'Y';
        }
        if ($v === 'no' || $v === 'n') {
            return 'N';
        }
        return null;
    }

}
