<?php

header("Content-Type: application/json");

require_once "config.php";

// Get Session ID
$sessionId = trim($_POST['session_id'] ?? '');

if (empty($sessionId)) {
    echo json_encode([
        "success" => false,
        "message" => "Session ID Missing"
    ]);
    exit;
}

try {

    // Delete session from Memurai/Redis
    $redis->del("session_" . $sessionId);

    echo json_encode([
        "success" => true,
        "message" => "Logout Successful"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}

?>