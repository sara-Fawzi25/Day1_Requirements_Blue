<?php
// ===== ملف الاتصال بقاعدة البيانات (Database Connection) =====
// هذا الملف ما يطبع ولا شي على الصفحة - بس يفتح اتصال مع MySQL ويعطي باقي الملفات متغير $conn يستخدمونه
// اي ملف يحتاج يقرا/يكتب بقاعدة البيانات (زي place-order.php و send-enquiry.php) يسوي require "db.php" فوق
// الاتصال بقاعدة البيانات MySQL باستخدام PDO
// اذا جهازك فيه اسم مستخدم او كلمة سر مختلفة غيريهم هنا (XAMPP الافتراضي: root وبدون كلمة سر)
$servername = "localhost";
$username = "root";
$password = "";
// اسم قاعدة البيانات بالضبط زي ما سويتها في phpMyAdmin - لازم يكون نفس الاسم حرفيًا
$dbname = "gamezone_new";
try {
  // Create the connection
  // PDO = طريقة آمنة للاتصال بقاعدة البيانات في PHP (تدعم Prepared Statements اللي تحمي من SQL Injection)
  $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
  // Show errors as exceptions
  // لو صار خطأ بأي كويري، يرمي Exception بدل ما يسكت، عشان نقدر نمسكه بـ try/catch في باقي الملفات
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  // لو فشل الاتصال (مثلا السيرفر مطفي او القاعدة مو موجودة) يطبع هذي الرسالة ويوقف الصفحة
  die("Connection failed. Did you import sql/gamezone_setup.sql in phpMyAdmin?");
}
