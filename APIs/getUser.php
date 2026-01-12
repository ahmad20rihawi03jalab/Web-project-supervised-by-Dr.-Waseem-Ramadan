<?php
header('Content-Type: application/json');
include_once "../index.php";

// قراءة جسم الطلب
$data = json_decode(file_get_contents("php://input"), true);

$userId = $data['id'] ?? null;
$table  = $data['table'] ?? null; // أي جدول: users أو companies

if (!$userId || !$table) {
    echo json_encode([
        "status" => "error",
        "message" => "بيانات الطلب غير مكتملة"
    ]);
    exit;
}

// حماية بسيطة لتجنب SQL Injection
$allowedTables = ['users', 'company'];
if (!in_array($table, $allowedTables)) {
    echo json_encode([
        "status" => "error",
        "message" => "الجدول غير مسموح"
    ]);
    exit;
}

try {
    // جلب كل الحقول إلا كلمة المرور
    $sql = "SELECT * FROM $table WHERE id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $userId]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profile) {
        // إزالة كلمة المرور إذا كانت موجودة
        unset($profile['password']);

        echo json_encode([
            "status" => "success",
            "data" => $profile
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "الحساب غير موجود"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "خطأ في جلب بيانات الحساب: " . $e->getMessage()
    ]);
}
