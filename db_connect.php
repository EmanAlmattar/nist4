<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "institute_final"; // استبدليها باسم قاعدة البيانات لديك

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// دعم اللغة العربية والرموز
$conn->set_charset("utf8mb4");
?>