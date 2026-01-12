<?php
header('Content-Type: application/json');
include '../index.php';

// قراءة بيانات الطلب
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من البيانات المطلوبة
if (
    !isset($data['job_id']) ||
    !isset($data['user_id']) ||
    !isset($data['cv_file'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "بيانات التقديم ناقصة: job_id, user_id, cv_file مطلوبة"
    ]);
    exit;
}

// قيم الحقول
$jobId       = $data['job_id'];
$userId      = $data['user_id'];
$cvFile      = $data['cv_file'];
$coverLetter = $data['cover_letter'] ?? null; // اختياري
$status      = $data['status'] ?? 'pending';  // افتراضي pending

try {
    // تحقق إذا كان المستخدم قد قدم للوظيفة مسبقًا
    $checkStmt = $pdo->prepare("SELECT id FROM applying WHERE job_id = :job_id AND user_id = :user_id");
    $checkStmt->execute([':job_id' => $jobId, ':user_id' => $userId]);

    if ($checkStmt->rowCount() > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "لقد تم التقديم لهذه الوظيفة مسبقًا"
        ]);
        exit;
    }

    // إدراج التقديم في جدول applying
    $sql = "INSERT INTO applying 
            (job_id, user_id, cv_file, cover_letter, status, applied_at)
            VALUES 
            (:job_id, :user_id, :cv_file, :cover_letter, :status, NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':job_id'       => $jobId,
        ':user_id'      => $userId,
        ':cv_file'      => $cvFile,
        ':cover_letter' => $coverLetter,
        ':status'       => $status
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "تم تقديم الطلب بنجاح"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "فشل في تقديم الطلب: " . $e->getMessage()
    ]);
}
