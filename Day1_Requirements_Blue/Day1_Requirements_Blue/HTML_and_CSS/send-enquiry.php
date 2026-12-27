<?php
// Student: ____________   ID: ____________
// ===== ملف معالجة فورم الاستفسار (Enquiry Form Processor) =====
// ما يفتح مباشرة من المتصفح - يستقبل البيانات بعد ما تضغطين "Send" في فورم Enquiry Form بصفحة index.php
// خطواته: 1) يتحقق من البيانات  2) يحفظها بجدول enquiries بقاعدة البيانات  3) يطبع صفحة نتيجة
require "db.php";

// Function: show a message page and stop the script
// دالة تعرض صفحة نتيجة (Enquiry Result) فيها رسالة وحدة (نجاح "ok" او خطأ "error") وتوقف الكود
function showMessage($text, $class) {
  echo "<!DOCTYPE html>";
  echo "<html lang=\"en\"><head>";
  echo "<meta charset=\"UTF-8\">";
  echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">";
  echo "<title>GameZone | Enquiry Result</title>";
  echo "<link rel=\"stylesheet\" href=\"css/style.css\">";
  echo "</head><body><main>";
  echo "<h1>Enquiry Result</h1>";
  echo "<p class=\"message " . $class . "\">" . $text . "</p>";
  echo "<p><a class=\"button\" href=\"index.php\">Back to Home</a></p>";
  echo "</main></body></html>";
  exit;
}

// Only accept data sent by the enquiry form
// لو حد فتح الملف مباشرة (GET) بدل ما يضغط زر الفورم (POST) يوقف برسالة بسيطة
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the enquiry form.");
}

// ياخذ الخانات الثلاث من الفورم ($_POST) ويشيل المسافات الزايدة
$name = trim($_POST["name"]);
$email = strtolower(trim($_POST["email"]));
$message = trim($_POST["message"]);

// The email must contain @, and the name and message must not be empty
// شرط الايميل: لازم يحتوي @ | شرط الاسم والرسالة: ما يصيروا فاضيين
if (strpos($email, "@") === false) {
  showMessage("The email must contain @.", "error");
}
if ($name == "" || $message == "") {
  showMessage("Please fill in the name and the message.", "error");
}

// Save the enquiry in MySQL
// حفظ الاستفسار في جدول enquiries باستخدام Prepared Statement (الاماكن اللي فيها : قبل الاسم) للحماية من SQL Injection
try {
  $sql = "INSERT INTO Enquiries (FullName, Email, Message) VALUES (:name, :email, :message)";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":email", $email);
  $stmt->bindParam(":message", $message);
  $stmt->execute();
} catch (PDOException $e) {
  // لو صار خطأ وقت الحفظ يطبع رسالة خطأ بدل ما يوقف الموقع كله
  showMessage("Could not save the enquiry. Please try again.", "error");
}

// لو وصل هنا يعني الحفظ تم بنجاح: يطبع رسالة شكر فيها اسم العميل
showMessage("Thank you " . htmlspecialchars($name) . ". Your enquiry was sent.", "ok");
