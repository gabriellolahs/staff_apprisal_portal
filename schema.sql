-- Database Schema for Federal Polytechnic Staff Management System
-- Based on Annual Performance Evaluation Report (CONTEDISS 05 & Below)

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_no VARCHAR(50) UNIQUE,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('staff_junior', 'staff_senior', 'hou', 'hod', 'hr_admin', 'registrar') NOT NULL,
    department_id INT,
    unit_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_role (role),
    INDEX idx_department (department_id),
    INDEX idx_unit (unit_id)
);

-- Departments Table
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    hod_user_id INT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hod_user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Units Table
CREATE TABLE units (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    department_id INT NOT NULL,
    hou_user_id INT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (hou_user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Bio-Data Table (PART A - Employee Information)
CREATE TABLE bio_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    employee_no VARCHAR(50),
    
    -- Section 1-4: Basic Information
    surname VARCHAR(100),
    other_names VARCHAR(200),
    date_of_birth DATE,
    nationality VARCHAR(100) DEFAULT 'Nigerian',
    marital_status ENUM('married', 'single') DEFAULT 'single',
    number_of_children INT DEFAULT 0,
    department_division VARCHAR(255),
    
    -- Section 5-9: Employment Details
    date_first_appointment DATE,
    grade_first_appointment VARCHAR(50),
    date_confirmation DATE,
    confirmation_ref_number VARCHAR(100),
    present_grade VARCHAR(50),
    date_last_promotion DATE,
    present_annual_salary DECIMAL(12,2),
    salary_level VARCHAR(20),
    salary_step VARCHAR(20),
    
    -- Section 11: Status Changes
    status_changes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_employee (user_id)
);

-- Educational Qualifications (Section 10)
CREATE TABLE qualifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bio_data_id INT NOT NULL,
    institution_name VARCHAR(255) NOT NULL,
    duration_from DATE,
    duration_to DATE,
    qualification_obtained VARCHAR(255),
    subjects TEXT,
    grade_obtained VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bio_data_id) REFERENCES bio_data(id) ON DELETE CASCADE,
    INDEX idx_biodata (bio_data_id)
);

-- Service Record (Section 12)
CREATE TABLE service_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bio_data_id INT NOT NULL,
    department VARCHAR(255),
    date_from DATE,
    date_to DATE,
    post_grade VARCHAR(100),
    officer_served_under VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bio_data_id) REFERENCES bio_data(id) ON DELETE CASCADE,
    INDEX idx_biodata (bio_data_id)
);

-- In-Service Courses (Section 13)
CREATE TABLE in_service_courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bio_data_id INT NOT NULL,
    course_date DATE,
    course_title VARCHAR(255),
    institution VARCHAR(255),
    duration VARCHAR(100),
    award VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bio_data_id) REFERENCES bio_data(id) ON DELETE CASCADE,
    INDEX idx_biodata (bio_data_id)
);

-- Training Requirements (Section 14)
CREATE TABLE training_requirements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bio_data_id INT NOT NULL,
    course_title VARCHAR(255),
    institution VARCHAR(255),
    duration VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bio_data_id) REFERENCES bio_data(id) ON DELETE CASCADE,
    INDEX idx_biodata (bio_data_id)
);

-- Annual Performance Appraisals
CREATE TABLE appraisals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    employee_no VARCHAR(50),
    appraisal_year YEAR NOT NULL,
    period_from DATE DEFAULT '2025-01-01',
    period_to DATE DEFAULT '2025-12-31',
    
    -- SECTION B: Nature of Assignment (Employee fills)
    main_duties TEXT,
    major_difficulties TEXT,
    difficulty_solutions TEXT,
    other_useful_info TEXT,
    employee_signature_date DATE,
    
    -- PART B SECTION A: Supervision Assessment
    sick_leave_with_cert INT DEFAULT 0,
    sick_leave_without_cert INT DEFAULT 0,
    health_centre_frequency ENUM('few', 'many', 'too_many') DEFAULT 'few',
    sanctions_incurred TEXT,
    supervisor_signature_date DATE,
    
    -- SECTION B: Performance Evaluation (Supervisor/HOU fills)
    main_work_performed TEXT,
    exceptional_work TEXT,
    training_recommended TEXT,
    other_supervisor_info TEXT,
    
    -- Performance Ratings (A=5, B=4, C=3, D=2, E=1)
    conduct_rating INT CHECK (conduct_rating BETWEEN 1 AND 5),
    relationship_colleagues_rating INT CHECK (relationship_colleagues_rating BETWEEN 1 AND 5),
    level_responsibility_rating INT CHECK (level_responsibility_rating BETWEEN 1 AND 5),
    quality_work_rating INT CHECK (quality_work_rating BETWEEN 1 AND 5),
    quantity_output_rating INT CHECK (quantity_output_rating BETWEEN 1 AND 5),
    initiative_rating INT CHECK (initiative_rating BETWEEN 1 AND 5),
    adaptability_rating INT CHECK (adaptability_rating BETWEEN 1 AND 5),
    expression_paper_rating INT CHECK (expression_paper_rating BETWEEN 1 AND 5),
    oral_expression_rating INT CHECK (oral_expression_rating BETWEEN 1 AND 5),
    punctuality_regularity_rating INT CHECK (punctuality_regularity_rating BETWEEN 1 AND 5),
    management_subordinates_rating INT CHECK (management_subordinates_rating BETWEEN 1 AND 5),
    organisation_work_rating INT CHECK (organisation_work_rating BETWEEN 1 AND 5),
    self_improvement_rating INT CHECK (self_improvement_rating BETWEEN 1 AND 5),
    attitude_work_rating INT CHECK (attitude_work_rating BETWEEN 1 AND 5),
    degree_reliability_rating INT CHECK (degree_reliability_rating BETWEEN 1 AND 5),
    knowledge_rules_rating INT CHECK (knowledge_rules_rating BETWEEN 1 AND 5),
    personality_rating INT CHECK (personality_rating BETWEEN 1 AND 5),
    
    -- Overall Assessment
    overall_score DECIMAL(4,2),
    overall_grade ENUM('A', 'B', 'C', 'D', 'E'),
    service_duration_years INT,
    service_duration_months INT,
    reporting_officer_name VARCHAR(255),
    reporting_officer_status VARCHAR(100),
    reporting_officer_signature_date DATE,
    
    -- Employee Response
    employee_agrees BOOLEAN,
    employee_comments TEXT,
    employee_response_date DATE,
    
    -- PART III: HOD Assessment and Recommendations
    hod_recommendation ENUM('confirm', 'extend_six_months', 'terminate'),
    hod_termination_date DATE,
    hod_comments TEXT,
    hod_signature_date DATE,
    hod_name VARCHAR(255),
    
    -- PART IV: Promotion Recommendation
    promotion_recommended BOOLEAN DEFAULT FALSE,
    promotion_justification TEXT,
    years_in_department INT,
    hod_promotion_signature_date DATE,
    
    -- PART V: Increment Recommendation
    increment_recommended BOOLEAN DEFAULT FALSE,
    increment_comments TEXT,
    hod_increment_signature_date DATE,
    
    -- PART VI: Registrar's Assessment
    three_year_average_1 DECIMAL(4,2),
    three_year_average_2 DECIMAL(4,2),
    three_year_average_3 DECIMAL(4,2),
    registrar_signature_date DATE,
    
    -- Workflow Status
    status ENUM('draft', 'submitted', 'hou_review', 'hou_approved', 'hou_rejected', 
                'hod_review', 'hod_approved', 'hod_rejected', 'registrar_review', 
                'registrar_approved', 'completed') DEFAULT 'draft',
    
    current_reviewer_id INT,
    submission_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (current_reviewer_id) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_appraisal (user_id, appraisal_year)
);

-- Submission Workflow Table
CREATE TABLE submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    submission_type ENUM('bio_data', 'appraisal') NOT NULL,
    reference_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'hou_review', 'hou_approved', 'hou_rejected',
                'hod_review', 'hod_approved', 'hod_rejected', 
                'registrar_review', 'registrar_approved', 'completed') DEFAULT 'pending',
    
    current_stage ENUM('staff', 'hou', 'hod', 'registrar', 'completed', 'rejected') DEFAULT 'staff',
    current_reviewer_id INT,
    
    submitted_at TIMESTAMP NULL,
    hou_reviewed_at TIMESTAMP NULL,
    hod_reviewed_at TIMESTAMP NULL,
    registrar_reviewed_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (current_reviewer_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_stage (current_stage),
    INDEX idx_type (submission_type)
);

-- Approval History Table
CREATE TABLE approval_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    submission_id INT NOT NULL,
    reviewer_id INT NOT NULL,
    reviewer_role ENUM('hou', 'hod', 'registrar') NOT NULL,
    action ENUM('approved', 'rejected', 'commented') NOT NULL,
    comments TEXT,
    rejection_reason TEXT,
    action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_submission (submission_id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    related_submission_id INT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (related_submission_id) REFERENCES submissions(id) ON DELETE SET NULL,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created (created_at)
);

-- Activity Logs Table
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(100),
    entity_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    details JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
);

-- Session Tokens Table
CREATE TABLE refresh_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(500) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_expires (expires_at)
);

-- Insert Sample Data
INSERT INTO departments (name, code, description) VALUES
('Administration', 'ADM', 'Administrative Department'),
('Registry', 'REG', 'Registry Department'),
('Bursary', 'BUR', 'Bursary and Accounts'),
('Works and Maintenance', 'WRK', 'Works and Maintenance Department'),
('Library', 'LIB', 'Library Services'),
('Security', 'SEC', 'Security Department');

INSERT INTO units (name, code, department_id, description) VALUES
('General Administration', 'GA', 1, 'General Administration Unit'),
('Human Resources', 'HR', 1, 'Human Resources Unit'),
('Student Affairs', 'SA', 2, 'Student Affairs Unit'),
('Examinations', 'EXM', 2, 'Examinations Unit'),
('Accounts', 'ACC', 3, 'Accounts Unit'),
('Electrical', 'ELC', 4, 'Electrical Maintenance'),
('Plumbing', 'PLB', 4, 'Plumbing and Sanitation');