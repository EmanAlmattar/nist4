<?php
// كود تشخيصي سريع لمعرفة أين تكمن المشكلة
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>فحص تشخيصي</h1>";

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'institute_final';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("<p style='color:red'>فشل الاتصال: " . $conn->connect_error . "</p>");
}

echo "<p style='color:green'>الاتصال بقاعدة البيانات يعمل بنجاح</p>";

$result = $conn->query("SELECT * FROM students LIMIT 1");
if (!$result) {
    echo "<p style='color:red'>خطأ في الاستعلام: " . $conn->error . "</p>";
} else {
    echo "<p style='color:green'>تم العثور على جدول students بنجاح</p>";
    $row = $result->fetch_assoc();
    echo "<pre>بيانات الطالب الأول: <br>";
    print_r($row);
    echo "</pre>";
}

$conn->close();
?>