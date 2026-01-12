<?php
header('Content-Type: application/json');
include_once "../index.php";

try {
    // جلب كل الوظائف بدون أي شرط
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
            ORDER BY created_at DESC"; // الأحدث أولاً

    $stmt = $pdo->query($sql);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $jobs
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "فشل في جلب الوظائف: " . $e->getMessage()
    ]);
}
