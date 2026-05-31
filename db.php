<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tamirgah";

// اتصال به پایگاه‌داده
$conn = new mysqli($servername, $username, $password, $dbname);

// ست کردن زبان UTF8
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("اتصال برقرار نشد: " . $conn->connect_error);
}
?>
