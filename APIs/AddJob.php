<?php
header('Content-Type: application/json');
include_once "../index.php";

$data = json_decode(file_get_contents('php://input'), true);

// التحقق من البيانات المطلوبة
if (
    isset($data['company_id']) &&
    isset($data['title']) &&
    isset($data['job_type']) &&
    isset($data['salary']) &&
    isset($data['experience']) &&
    isset($data['location']) &&
    isset($data['description']) &&
    isset($data['requirements'])
) {
    try {
        $sql = "INSERT INTO jobs 
                (company_id, title, job_type, salary, experience, location, description, requirements, created_at)
                VALUES 
                (:company_id, :title, :job_type, :salary, :experience, :location, :description, :requirements, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':company_id'   => $data['company_id'],
            ':title'        => $data['title'],
            ':job_type'     => $data['job_type'],
            ':salary'       => $data['salary'],
            ':experience'   => $data['experience'],
            ':location'     => $data['location'],
            ':description'  => $data['description'],
            ':requirements' => $data['requirements']
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "تم نشر الوظيفة بنجاح"
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            "status" => "error",
            "message" => "فشل في إنشاء الوظيفة: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "بيانات الوظيفة غير مكتملة"
    ]);
}
