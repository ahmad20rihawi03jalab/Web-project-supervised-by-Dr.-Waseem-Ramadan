<?php
header('Content-Type: application/json');
include 'db_config.php'; // تأكد من المسار صحيح

// الحصول على معرف الوظيفة من GET
$jobId = isset($_GET['id']) ? $_GET['id'] : null;

if (!$jobId) {
    echo json_encode([
        "status" => "error",
        "message" => "يرجى تحديد معرف الوظيفة"
    ]);
    exit;
}

try {
    // جلب بيانات الوظيفة
    $sql = "SELECT 
                id,
                company_id,
                title,
                job_type,
                salary,
                experience,
                location,
                description,
                requirements,
                created_at
            FROM jobs 
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($job) {
        echo json_encode([
            "status" => "success",
            "data" => $job
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "الوظيفة غير موجودة"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "فشل في جلب بيانات الوظيفة: " . $e->getMessage()
    ]);
}
