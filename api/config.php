<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client as MongoClient;
use Predis\Client as RedisClient;

// --------------------
// MySQL Connection
// --------------------
$mysqlHost = "localhost";
$mysqlDB   = "guvi_internship";
$mysqlUser = "root";
$mysqlPass = "";

try {
    $pdo = new PDO(
        "mysql:host=$mysqlHost;dbname=$mysqlDB;charset=utf8mb4",
        $mysqlUser,
        $mysqlPass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die(json_encode([
        "success" => false,
        "message" => "MySQL Connection Failed"
    ]));
}

// --------------------
// MongoDB Connection
// --------------------
try {
    $mongo = new MongoClient("mongodb://127.0.0.1:27017");

    $mongoDB = $mongo->guvi_internship;

} catch (Exception $e) {
    die(json_encode([
        "success" => false,
        "message" => "MongoDB Connection Failed"
    ]));
}

// --------------------
// Redis Connection
// --------------------
try {

    $redis = new RedisClient([
        "scheme" => "tcp",
        "host"   => "127.0.0.1",
        "port"   => 6379
    ]);

} catch (Exception $e) {

    die(json_encode([
        "success" => false,
        "message" => "Redis Connection Failed"
    ]));
}

$mongo = new MongoDB\Client("mongodb://127.0.0.1:27017");
$mongoDB = $mongo->guvi_internship;

?>