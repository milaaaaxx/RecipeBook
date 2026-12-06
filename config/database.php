<?php 
$host = "localhost";
$database = "recipebook";
$username = "recipebook_app";
$password = "hagelslag";

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username,$password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
} catch (PDOException $error) {
    exit("could not connect to the database");
}
