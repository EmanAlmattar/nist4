<?php
// 1. إظهار الأخطاء بوضوح
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>فحص تشخيصي لملف student_dashboard.php</h1>";

// 2. بيانات الاتصال
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'institute_final';

// 3. الاتصال
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("<p style='color:red;'>خطأ في الاتصال بقاعدة البيانات: " . $conn->connect_error . "</p>");
}

echo "<p style='color:green;'>1. الاتصال بقاعدة البيانات يعمل بنجاح.</p>";

// 4. فحص وجود جدول الطلاب
$result = $conn->query("SHOW TABLES LIKE 'students'");
if ($result->num_rows > 0) {
    echo "<p style='color:green;'>2. جدول 'students' موجود في قاعدة البيانات.</p>";
} else {
    die("<p style='color:red;'>2. جدول 'students' غير موجود في قاعدة البيانات، تأكدي من اسمه!</p>");
}

// 5. محاولة جلب طالب تجريبي (رقم 3 - محمد عبدالله الصبري)
$stmt = $conn->prepare("SELECT * FROM students WHERE tudent_id = ? OR student_id = ?");
$id_to_test = '3';
$stmt->bind_param("ss", $id_to_test, $id_to_test);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo "<p style='color:green;'>3. تم العثور على الطالب بنجاح واسمه: <b>" . $row['name'] . "</b></p>";
} else {
    echo "<p style='color:orange;'>3. لم يتم العثور على الطالب بالرقم 3، قد يكون رقم القيد مختلفاً.</p>";
}

$stmt->close();
$conn->close();
echo "<p>انتهى الفحص بنجاح.</p>";
?>