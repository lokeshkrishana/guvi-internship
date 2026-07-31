<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client as MongoClient;
use Predis\Client as RedisClient;


// --------------------
// MySQL Connection (Railway)
// --------------------

$mysqlHost = "mysql.railway.internal";
$mysqlPort = "3306";
$mysqlDB   = "railway";
$mysqlUser = "root";
$mysqlPass = "CxbdSUpoMCfUyJXkDKfqCrxeoViaYxBb";

try {

    $pdo = new PDO(
        "mysql:host=$mysqlHost;port=$mysqlPort;dbname=$mysqlDB;charset=utf8mb4",
        $mysqlUser,
        $mysqlPass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die(json_encode([
        "success" => false,
        "message" => "MySQL Connection Failed: " . $e->getMessage()
    ]));
}


// --------------------
// MongoDB Connection
// --------------------
// Replace with MongoDB Atlas connection string later

try {

    $mongo = new MongoClient(
        "YOUR_MONGODB_CONNECTION_STRING"
    );

    $mongoDB = $mongo->guvi_internship;

} catch (Exception $e) {

    die(json_encode([
        "success" => false,
        "message" => "MongoDB Connection Failed: " . $e->getMessage()
    ]));
}


// --------------------
// Redis Connection
// --------------------
// Replace with Redis Cloud details later

try {

    $redis = new RedisClient([

        "scheme" => "tcp",
        "host"   => "YOUR_REDIS_HOST",
        "port"   => 6379,
        "password" => "YOUR_REDIS_PASSWORD"

    ]);

} catch (Exception $e) {

    die(json_encode([
        "success" => false,
        "message" => "Redis Connection Failed: " . $e->getMessage()
    ]));
}

?>