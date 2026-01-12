<?php
header("Content-Type: application/json");
include_once "../index.php";

// قراءة البيانات من body
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من البيانات
if (!empty($data['name']) && !empty($data['email']) && !empty($data['type']) && !empty($data['password'])) {

    $name = trim($data['name']);
    $email = trim($data['email']);
    $type = trim($data['type']); // مثلاً "user" أو "company"
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $cv = !empty($data['cv']) ? trim($data['cv']) : null; // اختياري
    $location = !empty($data['location']) ? trim($data['location']) : null; // اختياري

    try {
        // تحقق إذا كان البريد موجودًا مسبقًا
        $checkSql = "SELECT id FROM users WHERE email = :email";
        $stmt = $pdo->prepare($checkSql);
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "error",
                "message" => "Email already exists"
            ]);
            exit;
        }

        // إدراج المستخدم
        $sql = "INSERT INTO users (name, email, type, password, cv, location)
                VALUES (:name, :email, :type, :password, :cv, :location)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':type' => $type,
            ':password' => $password,
            ':cv' => $cv,
            ':location' => $location
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "User created successfully"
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
        "message" => "Incomplete data"
    ]);
}
