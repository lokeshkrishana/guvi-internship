<?php

header("Content-Type: application/json");

require_once "config.php";

// ----------------------
// Get Form Data
// ----------------------
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// ----------------------
// Validation
// ----------------------
if (empty($fullname) || empty($email) || empty($password)) {

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// ----------------------
// Check Email
// ----------------------
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {

    echo json_encode([
        "success" => false,
        "message" => "Email already exists"
    ]);
    exit;
}

// ----------------------
// Hash Password
// ----------------------
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ----------------------
// Insert User
// ----------------------
try {

    $stmt = $pdo->prepare("
        INSERT INTO users(fullname,email,password)
        VALUES(?,?,?)
    ");

    $stmt->execute([
        $fullname,
        $email,
        $hashedPassword
    ]);

    // ----------------------
    // Insert Profile into MongoDB
    // ----------------------
    $mongoDB->profiles->insertOne([

        "fullname" => $fullname,
        "email" => $email,

        "age" => "",
        "dob" => "",
        "gender" => "",
        "phone" => "",
        "address" => "",
        "city" => "",
        "state" => "",

        "registered_at" => new MongoDB\BSON\UTCDateTime()

    ]);

    echo json_encode([
        "success" => true,
        "message" => "Registration Successful"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}

?>