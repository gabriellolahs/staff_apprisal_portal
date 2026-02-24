<?php
// api/hou/evaluate-appraisal.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/AppraisalComplete.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$appraisal = new AppraisalComplete($db);

$current_user = $auth->authorize(['hou']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['appraisal_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Appraisal ID is required"));
    exit();
}

try {
    // PART B SECTION A: Supervision Assessment
    $supervision_data = array(
        'sick_leave_with_cert' => $data['sick_leave_with_cert'] ?? 0,
        'sick_leave_without_cert' => $data['sick_leave_without_cert'] ?? 0,
        'health_centre_frequency' => $data['health_centre_frequency'] ?? 'few',
        'sanctions_incurred' => $data['sanctions_incurred'] ?? null,
        'supervisor_signature_date' => date('Y-m-d')
    );
    
    // SECTION B: Performance Evaluation
    $evaluation_data = array(
        'main_work_performed' => $data['main_work_performed'] ?? null,
        'exceptional_work' => $data['exceptional_work'] ?? null,
        'training_recommended' => $data['training_recommended'] ?? null,
        'other_supervisor_info' => $data['other_supervisor_info'] ?? null,
        
        // Performance Ratings (1-5 scale)
        'conduct_rating' => $data['conduct_rating'] ?? null,
        'relationship_colleagues_rating' => $data['relationship_colleagues_rating'] ?? null,
        'level_responsibility_rating' => $data['level_responsibility_rating'] ?? null,
        'quality_work_rating' => $data['quality_work_rating'] ?? null,
        'quantity_output_rating' => $data['quantity_output_rating'] ?? null,
        'initiative_rating' => $data['initiative_rating'] ?? null,
        'adaptability_rating' => $data['adaptability_rating'] ?? null,
        'expression_paper_rating' => $data['expression_paper_rating'] ?? null,
        'oral_expression_rating' => $data['oral_expression_rating'] ?? null,
        'punctuality_regularity_rating' => $data['punctuality_regularity_rating'] ?? null,
        'management_subordinates_rating' => $data['management_subordinates_rating'] ?? null,
        'organisation_work_rating' => $data['organisation_work_rating'] ?? null,
        'self_improvement_rating' => $data['self_improvement_rating'] ?? null,
        'attitude_work_rating' => $data['attitude_work_rating'] ?? null,
        'degree_reliability_rating' => $data['degree_reliability_rating'] ?? null,
        'knowledge_rules_rating' => $data['knowledge_rules_rating'] ?? null,
        'personality_rating' => $data['personality_rating'] ?? null,
        
        'service_duration_years' => $data['service_duration_years'] ?? null,
        'service_duration_months' => $data['service_duration_months'] ?? null,
        'reporting_officer_name' => $data['reporting_officer_name'] ?? null,
        'reporting_officer_status' => $data['reporting_officer_status'] ?? 'Head of Unit',
        'reporting_officer_signature_date' => date('Y-m-d')
    );
    
    // Calculate overall score
    $ratings = [
        $data['conduct_rating'] ?? 0,
        $data['relationship_colleagues_rating'] ?? 0,
        $data['level_responsibility_rating'] ?? 0,
        $data['quality_work_rating'] ?? 0,
        $data['quantity_output_rating'] ?? 0,
        $data['initiative_rating'] ?? 0,
        $data['adaptability_rating'] ?? 0,
        $data['expression_paper_rating'] ?? 0,
        $data['oral_expression_rating'] ?? 0,
        $data['punctuality_regularity_rating'] ?? 0,
        $data['management_subordinates_rating'] ?? 0,
        $data['organisation_work_rating'] ?? 0,
        $data['self_improvement_rating'] ?? 0,
        $data['attitude_work_rating'] ?? 0,
        $data['degree_reliability_rating'] ?? 0,
        $data['knowledge_rules_rating'] ?? 0,
        $data['personality_rating'] ?? 0
    ];
    
    $total_ratings = array_filter($ratings);
    $count = count($total_ratings);
    $overall_score = $count > 0 ? array_sum($total_ratings) / $count : 0;
    
    // Determine grade
    if ($overall_score >= 4.50) {
        $overall_grade = 'A';
    } elseif ($overall_score >= 3.50) {
        $overall_grade = 'B';
    } elseif ($overall_score >= 2.40) {
        $overall_grade = 'C';
    } elseif ($overall_score >= 1.50) {
        $overall_grade = 'D';
    } else {
        $overall_grade = 'E';
    }
    
    $evaluation_data['overall_score'] = round($overall_score, 2);
    $evaluation_data['overall_grade'] = $overall_grade;
    
    // Merge all data
    $complete_evaluation = array_merge($supervision_data, $evaluation_data);
    
    // Update appraisal
    $appraisal->update($data['appraisal_id'], $complete_evaluation);
    
    http_response_code(200);
    echo json_encode(array(
        "message" => "Evaluation completed successfully",
        "overall_score" => $overall_score,
        "overall_grade" => $overall_grade
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/hou/approve-with-evaluation.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../services/WorkflowService.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$workflow = new WorkflowService($db);

$current_user = $auth->authorize(['hou']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['submission_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Submission ID is required"));
    exit();
}

try {
    // First evaluate the appraisal if it's an appraisal submission
    if (!empty($data['evaluation_data'])) {
        $appraisal = new AppraisalComplete($db);
        
        $submission = new Submission($db);
        $submission_details = $submission->findById($data['submission_id']);
        
        if ($submission_details['submission_type'] === 'appraisal') {
            // Save evaluation data
            $appraisal->update($submission_details['reference_id'], $data['evaluation_data']);
        }
    }
    
    // Then approve and forward to HOD
    $workflow->approveByHOU($data['submission_id'], $current_user->user_id, $data['comments'] ?? null);
    
    http_response_code(200);
    echo json_encode(array("message" => "Submission evaluated and approved successfully"));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/hod/review-appraisal.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/AppraisalComplete.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$appraisal = new AppraisalComplete($db);

$current_user = $auth->authorize(['hod']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['appraisal_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Appraisal ID is required"));
    exit();
}

try {
    // PART III: HOD Assessment
    $hod_assessment = array(
        'hod_recommendation' => $data['recommendation'] ?? null,
        'hod_termination_date' => $data['termination_date'] ?? null,
        'hod_comments' => $data['comments'] ?? null,
        'hod_signature_date' => date('Y-m-d'),
        'hod_name' => $data['hod_name'] ?? null
    );
    
    // PART IV: Promotion Recommendation
    if (isset($data['promotion_recommended'])) {
        $hod_assessment['promotion_recommended'] = $data['promotion_recommended'];
        $hod_assessment['promotion_justification'] = $data['promotion_justification'] ?? null;
        $hod_assessment['years_in_department'] = $data['years_in_department'] ?? null;
        $hod_assessment['hod_promotion_signature_date'] = date('Y-m-d');
    }
    
    // PART V: Increment Recommendation
    if (isset($data['increment_recommended'])) {
        $hod_assessment['increment_recommended'] = $data['increment_recommended'];
        $hod_assessment['increment_comments'] = $data['increment_comments'] ?? null;
        $hod_assessment['hod_increment_signature_date'] = date('Y-m-d');
    }
    
    // Update appraisal
    $appraisal->update($data['appraisal_id'], $hod_assessment);
    
    http_response_code(200);
    echo json_encode(array(
        "message" => "HOD assessment completed successfully"
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/hod/approve-with-recommendation.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../services/WorkflowService.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$workflow = new WorkflowService($db);

$current_user = $auth->authorize(['hod']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['submission_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Submission ID is required"));
    exit();
}

try {
    // Save HOD recommendation if provided
    if (!empty($data['hod_assessment'])) {
        $appraisal = new AppraisalComplete($db);
        $submission = new Submission($db);
        $submission_details = $submission->findById($data['submission_id']);
        
        if ($submission_details['submission_type'] === 'appraisal') {
            $appraisal->update($submission_details['reference_id'], $data['hod_assessment']);
        }
    }
    
    // Approve and forward to Registrar for final review
    $workflow->approveByHOD($data['submission_id'], $current_user->user_id, $data['comments'] ?? null);
    
    http_response_code(200);
    echo json_encode(array("message" => "Submission approved and forwarded to Registrar"));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/registrar/final-assessment.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/AppraisalComplete.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$appraisal = new AppraisalComplete($db);

$current_user = $auth->authorize(['registrar']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['appraisal_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Appraisal ID is required"));
    exit();
}

try {
    // PART VI: Registrar's Assessment - Three Year Average
    $registrar_assessment = array(
        'three_year_average_1' => $data['three_year_average_1'] ?? null,
        'three_year_average_2' => $data['three_year_average_2'] ?? null,
        'three_year_average_3' => $data['three_year_average_3'] ?? null,
        'registrar_signature_date' => date('Y-m-d'),
        'status' => 'completed'
    );
    
    $appraisal->update($data['appraisal_id'], $registrar_assessment);
    
    http_response_code(200);
    echo json_encode(array(
        "message" => "Registrar final assessment completed"
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// api/staff/employee-response.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../middleware/auth.php';
include_once '../../models/AppraisalComplete.php';

$database = new Database();
$db = $database->getConnection();
$auth = new AuthMiddleware($db);
$appraisal = new AppraisalComplete($db);

$current_user = $auth->authorize(['staff_junior', 'staff_senior']);

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['appraisal_id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Appraisal ID is required"));
    exit();
}

try {
    // Employee's response to evaluation
    $employee_response = array(
        'employee_agrees' => $data['agrees'] ?? null,
        'employee_comments' => $data['comments'] ?? null,
        'employee_response_date' => date('Y-m-d')
    );
    
    $appraisal->update($data['appraisal_id'], $employee_response);
    
    http_response_code(200);
    echo json_encode(array(
        "message" => "Response submitted successfully"
    ));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => $e->getMessage()));
}

// models/AppraisalComplete.php
class AppraisalComplete {
    private $conn;
    private $table = "appraisals";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $fields = [];
        $placeholders = [];
        
        foreach ($data as $key => $value) {
            $fields[] = $key;
            $placeholders[] = ":$key";
        }
        
        $query = "INSERT INTO " . $this->table . " (" . implode(", ", $fields) . ") 
                  VALUES (" . implode(", ", $placeholders) . ")";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($appraisal_id, $data) {
        $set_clause = [];
        foreach ($data as $key => $value) {
            $set_clause[] = "$key = :$key";
        }
        
        $query = "UPDATE " . $this->table . " SET " . implode(", ", $set_clause) . " 
                  WHERE id = :appraisal_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":appraisal_id", $appraisal_id);
        
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        return $stmt->execute();
    }

    public function findById($id) {
        $query = "SELECT a.*, u.full_name, u.email, u.employee_no as user_employee_no
                  FROM " . $this->table . " a
                  JOIN users u ON a.user_id = u.id
                  WHERE a.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  ORDER BY appraisal_year DESC, created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}