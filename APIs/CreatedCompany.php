<?php
header("Content-Type: application/json");

// تضمين ملف الاتصال بالقاعدة
include_once "../index.php";  // تأكد من المسار الصحيح

// قراءة البيانات من الـ body كـ JSON
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من البيانات المطلوبة
if (!empty($data['company_name']) && !empty($data['email'])) {

    $company_name = trim($data['company_name']);
    $email = trim($data['email']);
    $description = !empty($data['description']) ? trim($data['description']) : null;
    $location = !empty($data['location']) ? trim($data['location']) : null;

    try {
        // تحقق إذا كان البريد موجودًا مسبقًا
        $checkSql = "SELECT id FROM company WHERE email = :email";
        $stmt = $pdo->prepare($checkSql);
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "error",
                "message" => "Email already exists"
            ]);
            exit;
        }

        // إدراج الشركة في جدول الشركة
        $sql = "INSERT INTO company (company_name, description, location, created_at, email)
                VALUES (:company_name, :description, :location, NOW(), :email)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':company_name' => $company_name,
            ':description' => $description,
            ':location' => $location,
            ':email' => $email
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Company account created successfully"
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Incomplete data. company_name and email are required"
    ]);
}
