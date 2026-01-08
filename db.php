<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "my_website"; // Make sure this matches your phpMyAdmin DB name

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>