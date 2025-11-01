<?php
// Database connection
$host = 'localhost';
$dbname = 'lms_law';
$uname = 'root';
$pass = '';

try {
    $con = new PDO("mysql:host=$host;dbname=$dbname", $uname, $pass);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
