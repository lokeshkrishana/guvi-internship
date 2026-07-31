<?php

header("Content-Type: application/json");

require_once "config.php";

// -----------------------------
// Read POST data
// -----------------------------
$session_id = trim($_POST['session_id'] ?? '');
$fullname   = trim($_POST['fullname'] ?? '');
$age        = trim($_POST['age'] ?? '');
$dob        = trim($_POST['dob'] ?? '');
$gender     = trim($_POST['gender'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$address    = trim($_POST['address'] ?? '');
$city       = trim($_POST['city'] ?? '');
$state      = trim($_POST['state'] ?? '');

// -----------------------------
// Validate
// -----------------------------
if (
    empty($session_id) ||
    empty($fullname) ||
    empty($age) ||
    empty($dob) ||
    empty($gender) ||
    empty($phone) ||
    empty($address) ||
    empty($city) ||
    empty($state)
) {

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);

    exit;
}

// -----------------------------
// Verify Redis Session
// -----------------------------
try {

    $email = $redis->get("session_" . $session_id);

    if (!$email) {

        echo json_encode([
            "success" => false,
            "message" => "Session expired. Please login again."
        ]);

        exit;
    }

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Redis Error"
    ]);

    exit;
}

// -----------------------------
// Update MongoDB
// -----------------------------
try {

    $collection = $mongoDB->profiles;

    $collection->updateOne(

        ["email" => $email],

        [
            '$set' => [

                "fullname" => $fullname,
                "age"      => (int)$age,
                "dob"      => $dob,
                "gender"   => $gender,
                "phone"    => $phone,
                "address"  => $address,
                "city"     => $city,
                "state"    => $state

            ]
        ],

        [
            "upsert" => true
        ]
    );

    echo json_encode([

        "success" => true,
        "message" => "Profile Updated Successfully"

    ]);

} catch (Exception $e) {

    echo json_encode([

        "success" => false,
        "message" => "MongoDB Update Failed"

    ]);

}

?>