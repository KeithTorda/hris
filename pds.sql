-- =========================================================
-- CS Form 212 (Revised 2025) - PDS Database Schema (Page 1–4)
-- MySQL 8+ / InnoDB
-- Signature / Thumbmark / Photo are NOT stored (manual)
-- =========================================================
 
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
 
-- ---------------------------------------------------------
-- 0) MAIN PERSON RECORD (Page 1 - Personal Information)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS persons;
CREATE TABLE persons (
  person_id INT AUTO_INCREMENT PRIMARY KEY,
 
  -- 1-2 Names
  surname        VARCHAR(100) NOT NULL,   -- #1
  first_name     VARCHAR(100) NOT NULL,   -- #2
  middle_name    VARCHAR(100) NULL,       -- #2
  name_extension VARCHAR(20)  NULL,       -- #2 (JR/SR/III)
 
  -- 3-4 Birth
  date_of_birth  DATE NOT NULL,           -- #3
  place_of_birth VARCHAR(255) NOT NULL,   -- #4
 
  -- 5-6
  sex_at_birth   ENUM('Male','Female') NOT NULL, -- #5
  civil_status   ENUM('Single','Married','Widowed','Separated','Others') NOT NULL, -- #6
  civil_status_others VARCHAR(100) NULL,  -- #6 if Others
 
  -- 7-9
  height_m       DECIMAL(5,2) NULL,       -- #7
  weight_kg      DECIMAL(6,2) NULL,       -- #8
  blood_type     VARCHAR(30) NULL,        -- #9
 
  -- 19-21 Contact (you can also normalize, but this is simple)
  telephone_no   VARCHAR(50) NULL,        -- #19
  mobile_no      VARCHAR(50) NULL,        -- #20
  email_address  VARCHAR(255) NULL,       -- #21
 
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 10-15 Government IDs (Page 1)
-- (Stored as rows so it's flexible)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_identifiers;
CREATE TABLE person_identifiers (
  identifier_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  id_type ENUM('GSIS','PAGIBIG','PHILHEALTH','PHILSYS_PSN','TIN','AGENCY_EMPLOYEE') NOT NULL,
  id_number VARCHAR(100) NULL,
 
  UNIQUE KEY uq_person_idtype (person_id, id_type),
  INDEX idx_ident_person (person_id),
  CONSTRAINT fk_ident_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 16 Citizenship (Page 1)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_citizenship;
CREATE TABLE person_citizenship (
  person_id INT PRIMARY KEY,
 
  citizenship_type ENUM('Filipino','Dual') NOT NULL,                 -- #16
  dual_citizenship_acquired_by ENUM('ByBirth','ByNaturalization') NULL, -- #16
  dual_citizenship_country VARCHAR(100) NULL,                        -- #16
 
  CONSTRAINT fk_cit_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 17-18 Addresses (Page 1)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_addresses;
CREATE TABLE person_addresses (
  address_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  address_type ENUM('Residential','Permanent') NOT NULL, -- #17/#18
 
  house_block_lot_no VARCHAR(100) NULL,
  street             VARCHAR(150) NULL,
  subdivision_village VARCHAR(150) NULL,
  barangay           VARCHAR(150) NULL,
  city_municipality  VARCHAR(150) NOT NULL,
  province           VARCHAR(150) NOT NULL,
  zip_code           VARCHAR(20) NULL,
 
  UNIQUE KEY uq_person_addtype (person_id, address_type),
  INDEX idx_addr_person (person_id),
  CONSTRAINT fk_addr_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 22 Spouse (Page 1 - Family Background)
-- (0 or 1 record per person)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_spouse;
CREATE TABLE person_spouse (
  person_id INT PRIMARY KEY,
 
  spouse_surname        VARCHAR(100) NULL,
  spouse_first_name     VARCHAR(100) NULL,
  spouse_middle_name    VARCHAR(100) NULL,
  spouse_name_extension VARCHAR(20)  NULL,
 
  spouse_occupation     VARCHAR(150) NULL,
  spouse_employer_business_name VARCHAR(255) NULL,
  spouse_business_address TEXT NULL,
  spouse_telephone_no   VARCHAR(50) NULL,
 
  CONSTRAINT fk_spouse_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 23 Children (Page 1 - Family Background) (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_children;
CREATE TABLE person_children (
  child_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  child_full_name VARCHAR(255) NOT NULL,  -- #23
  child_date_of_birth DATE NULL,          -- #23
 
  INDEX idx_child_person (person_id),
  CONSTRAINT fk_child_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 24 Father (Page 1)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_father;
CREATE TABLE person_father (
  person_id INT PRIMARY KEY,
 
  father_surname        VARCHAR(100) NULL,
  father_first_name     VARCHAR(100) NULL,
  father_middle_name    VARCHAR(100) NULL,
  father_name_extension VARCHAR(20)  NULL,
 
  CONSTRAINT fk_father_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 25 Mother's maiden name (Page 1)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_mother_maiden;
CREATE TABLE person_mother_maiden (
  person_id INT PRIMARY KEY,
 
  mother_maiden_surname     VARCHAR(100) NULL,
  mother_maiden_first_name  VARCHAR(100) NULL,
  mother_maiden_middle_name VARCHAR(100) NULL,
 
  CONSTRAINT fk_mother_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 26 Educational Background (Page 1) (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS person_education;
CREATE TABLE person_education (
  education_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  education_level ENUM('Elementary','Secondary','Vocational','College','Graduate') NOT NULL,
  school_name   VARCHAR(255) NOT NULL,
  degree_course VARCHAR(255) NOT NULL,
 
  attendance_from_year INT NULL,
  attendance_to_year   INT NULL,
 
  highest_level_units_earned VARCHAR(100) NULL,
  year_graduated INT NULL,
  scholarship_honors VARCHAR(255) NULL,
 
  INDEX idx_edu_person (person_id),
  CONSTRAINT fk_edu_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- =========================================================
-- PAGE 2
-- =========================================================
 
-- ---------------------------------------------------------
-- 27 Civil Service Eligibility (Page 2) (multiple rows)
-- Date of exam/conferment = TEXT (as requested)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_27_civil_service_eligibility;
CREATE TABLE pds_27_civil_service_eligibility (
  eligibility_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  career_service_eligibility VARCHAR(255) NOT NULL,
  rating VARCHAR(50) NULL,
  date_of_examination_conferment TEXT NULL,
  place_of_examination_conferment VARCHAR(255) NULL,
  license_number VARCHAR(100) NULL,
  license_valid_until VARCHAR(50) NULL,
 
  INDEX idx_27_person (person_id),
  CONSTRAINT fk_27_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 28 Work Experience (Page 2) (multiple rows)
-- Inclusive "To" = Date OR Text
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_28_work_experience;
CREATE TABLE pds_28_work_experience (
  work_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  inclusive_date_from DATE NULL,
  inclusive_date_to_date DATE NULL,
  inclusive_date_to_text VARCHAR(50) NULL,
 
  position_title VARCHAR(255) NOT NULL,
  department_agency_office_company VARCHAR(255) NOT NULL,
  status_of_appointment VARCHAR(50) NULL,
  govt_service CHAR(1) NULL, -- Y/N
 
  INDEX idx_28_person (person_id),
  CONSTRAINT fk_28_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- =========================================================
-- PAGE 3
-- =========================================================
 
-- ---------------------------------------------------------
-- 29 Voluntary Work (multiple rows)
-- Inclusive "To" = Date OR Text
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_29_voluntary_work;
CREATE TABLE pds_29_voluntary_work (
  voluntary_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  org_name_address VARCHAR(255) NOT NULL,
  inclusive_date_from DATE NULL,
  inclusive_date_to_date DATE NULL,
  inclusive_date_to_text VARCHAR(50) NULL,
 
  number_of_hours INT NULL,
  position_nature_of_work TEXT NULL,
 
  INDEX idx_29_person (person_id),
  CONSTRAINT fk_29_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 30 Learning and Development (multiple rows)
-- Inclusive "To" = Date OR Text
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_30_learning_development;
CREATE TABLE pds_30_learning_development (
  ld_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  training_title VARCHAR(255) NOT NULL,
  inclusive_date_from DATE NULL,
  inclusive_date_to_date DATE NULL,
  inclusive_date_to_text VARCHAR(50) NULL,
 
  number_of_hours INT NULL,
  type_of_ld VARCHAR(50) NULL,
  conducted_sponsored_by VARCHAR(255) NULL,
 
  INDEX idx_30_person (person_id),
  CONSTRAINT fk_30_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 31 Special Skills and Hobbies (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_31_special_skills_hobbies;
CREATE TABLE pds_31_special_skills_hobbies (
  skill_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  special_skill_hobby VARCHAR(255) NOT NULL,
 
  INDEX idx_31_person (person_id),
  CONSTRAINT fk_31_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 32 Non-academic distinctions (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_32_non_academic_distinctions;
CREATE TABLE pds_32_non_academic_distinctions (
  distinction_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  distinction_recognition VARCHAR(255) NOT NULL,
 
  INDEX idx_32_person (person_id),
  CONSTRAINT fk_32_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 33 Membership in association/organization (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_33_membership_associations;
CREATE TABLE pds_33_membership_associations (
  membership_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  association_organization VARCHAR(255) NOT NULL,
 
  INDEX idx_33_person (person_id),
  CONSTRAINT fk_33_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- =========================================================
-- PAGE 4
-- =========================================================
 
-- ---------------------------------------------------------
-- 34 Relationship by consanguinity/affinity (1 row per person)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_34_relationship;
CREATE TABLE pds_34_relationship (
  person_id INT PRIMARY KEY,
 
  q34a_related_third_degree CHAR(1) NULL, -- Y/N
  q34a_details TEXT NULL,
 
  q34b_related_fourth_degree CHAR(1) NULL, -- Y/N
  q34b_details TEXT NULL,
 
  CONSTRAINT fk_34_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 35 Administrative offense / Criminal charge
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_35_admin_criminal;
CREATE TABLE pds_35_admin_criminal (
  person_id INT PRIMARY KEY,
 
  q35a_found_guilty_admin_offense CHAR(1) NULL, -- Y/N
  q35a_details TEXT NULL,
 
  q35b_criminally_charged CHAR(1) NULL, -- Y/N
  q35b_details TEXT NULL,
  q35b_date_filed TEXT NULL,
  q35b_status_of_case TEXT NULL,
 
  CONSTRAINT fk_35_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 36 Conviction
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_36_conviction;
CREATE TABLE pds_36_conviction (
  person_id INT PRIMARY KEY,
 
  q36_convicted CHAR(1) NULL, -- Y/N
  q36_details TEXT NULL,
 
  CONSTRAINT fk_36_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 37 Separated from service
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_37_separation;
CREATE TABLE pds_37_separation (
  person_id INT PRIMARY KEY,
 
  q37_separated_service CHAR(1) NULL, -- Y/N
  q37_details TEXT NULL,
 
  CONSTRAINT fk_37_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 38 Election-related
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_38_election;
CREATE TABLE pds_38_election (
  person_id INT PRIMARY KEY,
 
  q38a_candidate_last_year CHAR(1) NULL, -- Y/N
  q38a_details TEXT NULL,
 
  q38b_resigned_to_campaign CHAR(1) NULL, -- Y/N
  q38b_details TEXT NULL,
 
  CONSTRAINT fk_38_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 39 Immigration / PR
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_39_immigration;
CREATE TABLE pds_39_immigration (
  person_id INT PRIMARY KEY,
 
  q39_immigrant_or_pr CHAR(1) NULL, -- Y/N
  q39_country_details TEXT NULL,
 
  CONSTRAINT fk_39_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 40 Indigenous / PWD / Solo parent
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_40_categories;
CREATE TABLE pds_40_categories (
  person_id INT PRIMARY KEY,
 
  q40a_indigenous_member CHAR(1) NULL, -- Y/N
  q40a_specify TEXT NULL,
 
  q40b_pwd CHAR(1) NULL, -- Y/N
  q40b_pwd_id_no VARCHAR(50) NULL,
 
  q40c_solo_parent CHAR(1) NULL, -- Y/N
  q40c_solo_parent_id_no VARCHAR(50) NULL,
 
  CONSTRAINT fk_40_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- 41 References (multiple rows)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_41_references;
CREATE TABLE pds_41_references (
  reference_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  reference_name VARCHAR(255) NOT NULL,
  reference_address VARCHAR(255) NULL,
  reference_contact VARCHAR(255) NULL, -- contact no and/or email
 
  INDEX idx_41_person (person_id),
  CONSTRAINT fk_41_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
-- ---------------------------------------------------------
-- Government Issued ID box (below #42)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS pds_government_issued_id;
CREATE TABLE pds_government_issued_id (
  gov_id_id INT AUTO_INCREMENT PRIMARY KEY,
  person_id INT NOT NULL,
 
  issued_id_type VARCHAR(100) NULL,        -- e.g., PRC ID
  issued_id_number VARCHAR(100) NULL,      -- id/license/passport no
  issued_id_date_place VARCHAR(255) NULL,  -- combined text if needed
 
  INDEX idx_govid_person (person_id),
  CONSTRAINT fk_govid_person FOREIGN KEY (person_id) REFERENCES persons(person_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
 
SET FOREIGN_KEY_CHECKS = 1;