<?php

header("Content-Type: application/json");

require_once "config.php";

// --------------------
// Get Session ID
// --------------------
$sessionId = trim($_POST['session_id'] ?? '');

if (empty($sessionId)) {

    echo json_encode([
        "success" => false,
        "message" => "Session Missing"
    ]);
    exit;
}

// --------------------
// Read Email from Redis
// --------------------
$email = $redis->get("session_" . $sessionId);

if (!$email) {

    echo json_encode([
        "success" => false,
        "message" => "Session Expired"
    ]);
    exit;
}

// --------------------
// Read Profile from MongoDB
// --------------------
$profile = $mongoDB->profiles->findOne([
    "email" => $email
]);

if (!$profile) {

    echo json_encode([
        "success" => false,
        "message" => "Profile not found"
    ]);
    exit;
}

// --------------------
// Return Profile
// --------------------
echo json_encode([
    "success" => true,
    "user" => [
        "fullname" => $profile["fullname"] ?? "",
        "email"    => $profile["email"] ?? "",
        "age"      => $profile["age"] ?? "",
        "dob"      => $profile["dob"] ?? "",
        "gender"   => $profile["gender"] ?? "",
        "phone"    => $profile["phone"] ?? "",
        "address"  => $profile["address"] ?? "",
        "city"     => $profile["city"] ?? "",
        "state"    => $profile["state"] ?? ""
    ]
]);

?>