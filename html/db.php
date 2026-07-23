<?php

$host = "mysqldb";
$db   = "practical";
$user = "admin";
$pass = "2403161@SIT.singaporetech.edu.sg";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database connection failed.");

}
