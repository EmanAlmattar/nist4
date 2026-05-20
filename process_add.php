<?php
// 1. الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "nist_institute_db");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// 2. التحقق من الضغط على زر الإضافة
if (isset($_POST['btn_add_student'])) {
    
    // استقبال البيانات من النموذج
    $name = $_POST['std_name'];
    $major = $_POST['major_id'];

    // 3. جملة الاستعلام (تأكدي من أسماء الجداول والأعمدة في الـ 32 جدول عندك)
    $sql = "INSERT INTO students (full_name, major_id) VALUES ('$name', '$major')";

    if ($conn->query($sql) === TRUE) {
        // إذا نجح، يعود للوحة التحكم مع رسالة نجاح
        header("Location: dashboard.php?status=success");
    } else {
        // إذا فشل، سيطبع لكِ الخطأ الحقيقي (مثلاً: عمود غير موجود)
        echo "خطأ في القاعدة: " . $conn->error;
    }
}
?>