<?php

header("Content-Type: application/json");

require_once "config.php";

// ----------------------
// Read POST Data
// ----------------------
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {

    echo json_encode([
        "success" => false,
        "message" => "Email and Password are required"
    ]);
    exit;
}

// ----------------------
// Check MySQL User
// ----------------------
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
    exit;
}

// ----------------------
// Verify Password
// ----------------------
if (!password_verify($password, $user["password"])) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid Password"
    ]);
    exit;
}

// ----------------------
// Create Redis Session
// ----------------------
$session_id = bin2hex(random_bytes(16));

$redis->setex(
    "session_" . $session_id,
    3600,
    $email
);

// ----------------------
// Get MongoDB Profile
// ----------------------
$profile = $mongoDB->profiles->findOne([
    "email" => $email
]);

if (!$profile) {

    $profile = [
        "fullname" => $user["fullname"],
        "email" => $email,
        "age" => "",
        "dob" => "",
        "gender" => "",
        "phone" => "",
        "address" => "",
        "city" => "",
        "state" => ""
    ];

}

// ----------------------
// Return JSON
// ----------------------
echo json_encode([
    "success" => true,
    "message" => "Login Successful",
    "session_id" => $session_id,
    "user" => $profile
]);

?>