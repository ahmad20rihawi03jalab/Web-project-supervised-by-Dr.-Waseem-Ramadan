<?php
header('Content-Type: application/json');
include '../index.php';

// قراءة بيانات الطلب (POST Body)
$data = json_decode(file_get_contents('php://input'), true);
$jobId = $data['job_id'] ?? null;

if (!$jobId) {
    echo json_encode([
        "status" => "error",
        "message" => "معرف الوظيفة مطلوب للحذف"
    ]);
    exit;
}

try {
    // التحقق أن الوظيفة موجودة
    $stmt = $pdo->prepare("SELECT id FROM jobs WHERE id = :id");
    $stmt->execute([':id' => $jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        echo json_encode([
            "status" => "error",
            "message" => "الوظيفة غير موجودة"
        ]);
        exit;
    }

    // حذف الوظيفة
    $deleteStmt = $pdo->prepare("DELETE FROM jobs WHERE id = :id");
    $deleteStmt->execute([':id' => $jobId]);

    echo json_encode([
        "status" => "success",
        "message" => "تم حذف الوظيفة بنجاح"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "فشل في حذف الوظيفة: " . $e->getMessage()
    ]);
}
