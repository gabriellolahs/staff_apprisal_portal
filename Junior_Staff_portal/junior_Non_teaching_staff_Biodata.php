<?php
// models/BioDataComplete.php
class BioDataComplete {
    private $conn;
    private $bio_table = "bio_data";
    private $qual_table = "qualifications";
    private $service_table = "service_records";
    private $courses_table = "in_service_courses";
    private $training_table = "training_requirements";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        try {
            $this->conn->beginTransaction();
            
            // Insert main bio-data
            $query = "INSERT INTO " . $this->bio_table . " 
                      (user_id, employee_no, surname, other_names, date_of_birth, nationality, 
                       marital_status, number_of_children, department_division, 
                       date_first_appointment, grade_first_appointment, date_confirmation, 
                       confirmation_ref_number, present_grade, date_last_promotion, 
                       present_annual_salary, salary_level, salary_step, status_changes)
                      VALUES (:user_id, :employee_no, :surname, :other_names, :date_of_birth, 
                              :nationality, :marital_status, :number_of_children, 
                              :department_division, :date_first_appointment, 
                              :grade_first_appointment, :date_confirmation, 
                              :confirmation_ref_number, :present_grade, :date_last_promotion, 
                              :present_annual_salary, :salary_level, :salary_step, :status_changes)";
            
            $stmt = $this->conn->prepare($query);
            
            foreach ($data['bio_data'] as $key => $value) {
                $stmt->bindValue(":" . $key, $value);
            }
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to save bio-data");
            } else {
                $bio_data_id = $this->conn->lastInsertId();
            }
            
            $bio_data_id = $this->conn->lastInsertId();
            
            // Insert qualifications
            if (!empty($data['qualifications'])) {
                $this->insertQualifications($bio_data_id, $data['qualifications']);
            }
            
            // Insert service records
            if (!empty($data['service_records'])) {
                $this->insertServiceRecords($bio_data_id, $data['service_records']);
            }
            
            // Insert in-service courses
            if (!empty($data['in_service_courses'])) {
                $this->insertInServiceCourses($bio_data_id, $data['in_service_courses']);
            }
            
            // Insert training requirements
            if (!empty($data['training_requirements'])) {
                $this->insertTrainingRequirements($bio_data_id, $data['training_requirements']);
            }
            
            $this->conn->commit();
            return $bio_data_id;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function update($bio_data_id, $data) {
        try {
            $this->conn->beginTransaction();
            
            // Update main bio-data
            $set_fields = [];
            foreach ($data['bio_data'] as $key => $value) {
                if ($key !== 'user_id') {
                    $set_fields[] = "$key = :$key";
                }
            }
            
            $query = "UPDATE " . $this->bio_table . " SET " . implode(", ", $set_fields) . " 
                      WHERE id = :bio_data_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            
            foreach ($data['bio_data'] as $key => $value) {
                if ($key !== 'user_id') {
                    $stmt->bindValue(":" . $key, $value);
                }
            }
            
            $stmt->execute();
            
            // Delete and re-insert related records
            $this->deleteRelatedRecords($bio_data_id);
            
            if (!empty($data['qualifications'])) {
                $this->insertQualifications($bio_data_id, $data['qualifications']);
            }
            
            if (!empty($data['service_records'])) {
                $this->insertServiceRecords($bio_data_id, $data['service_records']);
            }
            
            if (!empty($data['in_service_courses'])) {
                $this->insertInServiceCourses($bio_data_id, $data['in_service_courses']);
            }
            
            if (!empty($data['training_requirements'])) {
                $this->insertTrainingRequirements($bio_data_id, $data['training_requirements']);
            }
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    private function insertQualifications($bio_data_id, $qualifications) {
        $query = "INSERT INTO " . $this->qual_table . " 
                  (bio_data_id, institution_name, duration_from, duration_to, 
                   qualification_obtained, subjects, grade_obtained)
                  VALUES (:bio_data_id, :institution_name, :duration_from, :duration_to, 
                          :qualification_obtained, :subjects, :grade_obtained)";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($qualifications as $qual) {
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            $stmt->bindValue(":institution_name", $qual['institution_name']);
            $stmt->bindValue(":duration_from", $qual['duration_from'] ?? null);
            $stmt->bindValue(":duration_to", $qual['duration_to'] ?? null);
            $stmt->bindValue(":qualification_obtained", $qual['qualification_obtained']);
            $stmt->bindValue(":subjects", $qual['subjects'] ?? null);
            $stmt->bindValue(":grade_obtained", $qual['grade_obtained'] ?? null);
            $stmt->execute();
        }
    }

    private function insertServiceRecords($bio_data_id, $records) {
        $query = "INSERT INTO " . $this->service_table . " 
                  (bio_data_id, department, date_from, date_to, post_grade, officer_served_under)
                  VALUES (:bio_data_id, :department, :date_from, :date_to, :post_grade, :officer_served_under)";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($records as $record) {
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            $stmt->bindValue(":department", $record['department']);
            $stmt->bindValue(":date_from", $record['date_from'] ?? null);
            $stmt->bindValue(":date_to", $record['date_to'] ?? null);
            $stmt->bindValue(":post_grade", $record['post_grade']);
            $stmt->bindValue(":officer_served_under", $record['officer_served_under'] ?? null);
            $stmt->execute();
        }
    }

    private function insertInServiceCourses($bio_data_id, $courses) {
        $query = "INSERT INTO " . $this->courses_table . " 
                  (bio_data_id, course_date, course_title, institution, duration, award)
                  VALUES (:bio_data_id, :course_date, :course_title, :institution, :duration, :award)";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($courses as $course) {
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            $stmt->bindValue(":course_date", $course['course_date'] ?? null);
            $stmt->bindValue(":course_title", $course['course_title']);
            $stmt->bindValue(":institution", $course['institution']);
            $stmt->bindValue(":duration", $course['duration'] ?? null);
            $stmt->bindValue(":award", $course['award'] ?? null);
            $stmt->execute();
        }
    }

    private function insertTrainingRequirements($bio_data_id, $trainings) {
        $query = "INSERT INTO " . $this->training_table . " 
                  (bio_data_id, course_title, institution, duration)
                  VALUES (:bio_data_id, :course_title, :institution, :duration)";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($trainings as $training) {
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            $stmt->bindValue(":course_title", $training['course_title']);
            $stmt->bindValue(":institution", $training['institution'] ?? null);
            $stmt->bindValue(":duration", $training['duration'] ?? null);
            $stmt->execute();
        }
    }

    private function deleteRelatedRecords($bio_data_id) {
        $tables = [$this->qual_table, $this->service_table, $this->courses_table, $this->training_table];
        foreach ($tables as $table) {
            $query = "DELETE FROM $table WHERE bio_data_id = :bio_data_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":bio_data_id", $bio_data_id);
            $stmt->execute();
        }
    }

    public function findByUserId($user_id) {
        $query = "SELECT * FROM " . $this->bio_table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $bio_data = $stmt->fetch();
        
        if ($bio_data) {
            $bio_data['qualifications'] = $this->getQualifications($bio_data['id']);
            $bio_data['service_records'] = $this->getServiceRecords($bio_data['id']);
            $bio_data['in_service_courses'] = $this->getInServiceCourses($bio_data['id']);
            $bio_data['training_requirements'] = $this->getTrainingRequirements($bio_data['id']);
        }
        
        return $bio_data;
    }

    private function getQualifications($bio_data_id) {
        $query = "SELECT * FROM " . $this->qual_table . " WHERE bio_data_id = :bio_data_id ORDER BY duration_to DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":bio_data_id", $bio_data_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function getServiceRecords($bio_data_id) {
        $query = "SELECT * FROM " . $this->service_table . " WHERE bio_data_id = :bio_data_id ORDER BY date_from DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":bio_data_id", $bio_data_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function getInServiceCourses($bio_data_id) {
        $query = "SELECT * FROM " . $this->courses_table . " WHERE bio_data_id = :bio_data_id ORDER BY course_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":bio_data_id", $bio_data_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function getTrainingRequirements($bio_data_id) {
        $query = "SELECT * FROM " . $this->training_table . " WHERE bio_data_id = :bio_data_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":bio_data_id", $bio_data_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

// api/biodata/submit.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/BioDataComplete.php';
include_once '../../services/WorkflowService.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$biodata = new BioDataComplete($db);
$workflow = new WorkflowService($db);

$current_user = $auth->authorize(['staff_junior', 'staff_senior']);

$data = json_decode(file_get_contents("php://input"), true);

try {
    // Prepare bio-data main fields
    $bio_data_fields = array(
        'user_id' => $current_user->user_id,
        'employee_no' => $data['employee_no'] ?? null,
        'surname' => $data['surname'] ?? null,
        'other_names' => $data['other_names'] ?? null,
        'date_of_birth' => $data['date_of_birth'] ?? null,
        'nationality' => $data['nationality'] ?? 'Nigerian',
        'marital_status' => $data['marital_status'] ?? 'single',
        'number_of_children' => $data['number_of_children'] ?? 0,
        'department_division' => $data['department_division'] ?? null,
        'date_first_appointment' => $data['date_first_appointment'] ?? null,
        'grade_first_appointment' => $data['grade_first_appointment'] ?? null,
        'date_confirmation' => $data['date_confirmation'] ?? null,
        'confirmation_ref_number' => $data['confirmation_ref_number'] ?? null,
        'present_grade' => $data['present_grade'] ?? null,
        'date_last_promotion' => $data['date_last_promotion'] ?? null,
        'present_annual_salary' => $data['present_annual_salary'] ?? null,
        'salary_level' => $data['salary_level'] ?? null,
        'salary_step' => $data['salary_step'] ?? null,
        'status_changes' => $data['status_changes'] ?? null
    );
    
    // Prepare complete data structure
    $complete_data = array(
        'bio_data' => $bio_data_fields,
        'qualifications' => $data['qualifications'] ?? [],
        'service_records' => $data['service_records'] ?? [],
        'in_service_courses' => $data['in_service_courses'] ?? [],
        'training_requirements' => $data['training_requirements'] ?? []
    );
    
    // Check if bio-data exists
    $existing = $biodata->findByUserId($current_user->user_id);
    
    if ($existing) {
        $biodata->update($existing['id'], $complete_data);
        $bio_data_id = $existing['id'];
    } else {
        $bio_data_id = $biodata->create($complete_data);
    }
    
    if (!$bio_data_id) {
        throw new Exception("Failed to save bio-data");
    }
    
    // Submit for approval workflow
    $submission_id = $workflow->submitForApproval('bio_data', $bio_data_id, $current_user->user_id);
    
    http_response_code(201);
    echo json_encode(array(
        "message" => "Bio-data submitted successfully",
        "bio_data_id" => $bio_data_id,
        "submission_id" => $submission_id
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/biodata/view.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/BioDataComplete.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$biodata = new BioDataComplete($db);

$current_user = $auth->authenticate();

$bio_data = $biodata->findByUserId($current_user->user_id);

if ($bio_data) {
    http_response_code(200);
    echo json_encode(array(
        "bio_data" => $bio_data
    ));
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Bio-data not found"));
}

// api/appraisal/submit.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/AppraisalComplete.php';
include_once '../../services/WorkflowService.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$appraisal = new AppraisalComplete($db);
$workflow = new WorkflowService($db);

$current_user = $auth->authorize(['staff_junior', 'staff_senior']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['appraisal_year'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Appraisal year is required"));
    exit();
}

try {
    $appraisal_data = array(
        'user_id' => $current_user->user_id,
        'employee_no' => $data['employee_no'] ?? null,
        'appraisal_year' => $data['appraisal_year'],
        'period_from' => $data['period_from'] ?? '2025-01-01',
        'period_to' => $data['period_to'] ?? '2025-12-31',
        
        // Section B: Nature of Assignment (Staff fills)
        'main_duties' => $data['main_duties'] ?? null,
        'major_difficulties' => $data['major_difficulties'] ?? null,
        'difficulty_solutions' => $data['difficulty_solutions'] ?? null,
        'other_useful_info' => $data['other_useful_info'] ?? null,
        'employee_signature_date' => date('Y-m-d'),
        'status' => 'submitted'
    );
    
    $appraisal_id = $appraisal->create($appraisal_data);
    
    if (!$appraisal_id) {
        throw new Exception("Failed to create appraisal");
    }
    
    // Submit for approval
    $submission_id = $workflow->submitForApproval('appraisal', $appraisal_id, $current_user->user_id);
    
    http_response_code(201);
    echo json_encode(array(
        "message" => "Appraisal submitted successfully",
        "appraisal_id" => $appraisal_id,
        "submission_id" => $submission_id
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}