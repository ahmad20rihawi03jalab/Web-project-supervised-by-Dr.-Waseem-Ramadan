<?php
header("Content-Type: application/json");

include_once "../index.php"; // ملف الاتصال بقاعدة البيانات

$data = json_decode(file_get_contents("php://input"), true);

// مفتاح سري (غيّره ولا تشاركه)
$secret_key = "CHANGE_THIS_SECRET_KEY";

if (!empty($data['email']) && !empty($data['password'])) {

    $email = trim($data['email']);
    $password = $data['password'];

    try {
        // جلب المستخدم
        $sql = "SELECT id, password FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // التحقق من كلمة المرور
            if (password_verify($password, $user['password'])) {

                // إنشاء JWT
                $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
                $payload = json_encode([
                    'user_id' => $user['id'],
                    'email' => $email,
                    'exp' => time() + (60 * 60 * 24 * 7) // صالح أسبوع
                ]);

                $base64UrlHeader = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
                $base64UrlPayload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

                $signature = hash_hmac(
                    'sha256',
                    $base64UrlHeader . "." . $base64UrlPayload,
                    $secret_key,
                    true
                );

                $base64UrlSignature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

                $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;

                echo json_encode([
                    "status" => "success",
                    "message" => "Login successful",
                    "token" => $jwt
                ]);
            } else {
                echo json_encode([
                    "status" => "error",
                    "message" => "Invalid email or password"
                ]);
            }
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Invalid email or password"
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Email and password are required"
    ]);
}
