<?php
// 1. بدء الجلسة للوصول إلى البيانات المخزنة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. إفراغ مصفوفة الجلسة بالكامل من بيانات الطالب
$_SESSION = array();

// 3. تدمير ملف تعريف الارتباط الخاص بالجلسة (Cookie) إذا كان موجوداً لتأمين المتصفح
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. تدمير الجلسة نهائياً من السيرفر
session_destroy();

// 5. توجيه المستخدم تلقائياً إلى صفحة تسجيل الدخول الرئيسية
header("Location: login.php");
exit();
?>