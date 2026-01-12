<?php
header("Content-Type: application/json");

include_once "../index.php"; // الاتصال بقاعدة البيانات

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['email']) && !empty($data['new_password'])) {

    $email = trim($data['email']);
    $new_password = password_hash($data['new_password'], PASSWORD_DEFAULT);

    try {
        // التحقق أن الإيميل موجود
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() === 0) {
            echo json_encode([
                "status" => "error",
                "message" => "Email not found"
            ]);
            exit;
        }

        // تحديث كلمة المرور
        $updateStmt = $pdo->prepare(
            "UPDATE users SET password = :password WHERE email = :email"
        );
        $updateStmt->execute([
            ':password' => $new_password,
            ':email' => $email
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Password changed successfully"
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
        "message" => "Email and new_password are required"
    ]);
}
