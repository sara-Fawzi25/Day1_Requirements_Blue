<?php
// Student: ____________   ID: ____________
// ===== ملف معالجة فورم الطلب (Order Form Processor) =====
// هذا الملف ما تفتحينه مباشرة من المتصفح - هو اللي يستقبل البيانات بعد ما تضغطين "Place Order" في game.php
// خطواته بالترتيب: 1) يتحقق من البيانات (Validation)  2) ياخذ السعر من games.php  3) يحفظ الطلب بقاعدة البيانات  4) يطبع صفحة نتيجة (نجاح او خطأ)
require "db.php";
require "games.php";

// Function: show a message page and stop the script
// دالة تعرض صفحة نتيجة (Order Result) فيها رسالة واحدة بس (نجاح بالأخضر "ok" او خطأ بالأحمر "error") وتوقف تنفيذ الكود بعدها
function showMessage($text, $class) {
  echo "<!DOCTYPE html>";
  echo "<html lang=\"en\"><head>";
  echo "<meta charset=\"UTF-8\">";
  echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">";
  echo "<title>GameZone | Order Result</title>";
  echo "<link rel=\"stylesheet\" href=\"css/style.css\">";
  echo "</head><body><main>";
  echo "<h1>Order Result</h1>";
  echo "<p class=\"message " . $class . "\">" . $text . "</p>";
  echo "<p><a class=\"button\" href=\"index.php\">Back to Home</a> ";
  echo "<a class=\"button\" href=\"game.php\">Back to Game Page</a></p>";
  echo "</main></body></html>";
  exit;
}

// Only accept data sent by the order form
// لو حد حاول يفتح الملف مباشرة من المتصفح (GET) بدل ما يضغط زر الفورم (POST) يوقف الكود برسالة بسيطة
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  die("Use the order form.");
}

// Read the form values and remove extra spaces
// ياخذ كل خانة من الفورم ($_POST) ويشيل المسافات الزايدة من اول وآخر النص (trim)
$name = trim($_POST["name"]);
$email = strtolower(trim($_POST["email"]));
$phone = trim($_POST["phone"]);
$game = trim($_POST["game"]);
$quantity = (int)$_POST["quantity"];

// Check 1: the email must contain @
// شرط الايميل: لازم يحتوي على @ - لو ما فيه @ يطبع رسالة خطأ ويوقف (ما يكمل للكود اللي تحت)
if (strpos($email, "@") === false) {
  showMessage("The email must contain @.", "error");
}

// Check 2: name is filled and phone is exactly 10 digits
// شرط الاسم والجوال: الاسم ما يصير فاضي، والجوال لازم يكون بالضبط 10 ارقام (regex: ^[0-9]{10}$)
if ($name == "" || !preg_match("/^[0-9]{10}$/", $phone)) {
  showMessage("Please check the name and the phone (10 digits).", "error");
}

// Check 3: quantity between 1 and 10
// شرط الكمية: لازم تكون بين 1 و 10 فقط
if ($quantity < 1 || $quantity > 10) {
  showMessage("Quantity must be between 1 and 10.", "error");
}

// Check 4: find the game price in games.php (the price is never taken from the browser)
// السعر ناخذه من games.php مو من المتصفح عشان ما احد يغيره (لو حد عدل السعر من ادوات المطور بالمتصفح ما يأثر)
// يدور باسم اللعبة اللي اختارتها الفورم جوا مصفوفة $games ويجيب سعرها الحقيقي
$price = 0;
foreach ($games as $g) {
  if ($g["title"] == $game) {
    $price = $g["price"];
  }
}
// لو ما لقى اسم اللعبة بالقائمة (يعني صار تلاعب بالبيانات) يوقف برسالة خطأ
if ($price == 0) {
  showMessage("Game not found.", "error");
}
// المجموع الكلي = السعر الحقيقي من games.php × الكمية اللي كتبتها
$total = $price * $quantity;

// Save the order in MySQL (prepared statement with named placeholders)
// حفظ الطلب في جدول orders: نستخدم Prepared Statement (الاماكن اللي فيها : قبل الاسم) عشان نحمي من SQL Injection
// حفظ الطلب في جدول Orders
try {
  $sql = "INSERT INTO Orders (CustomerName, Email, Phone, GameTitle, Quantity, TotalPrice)
          VALUES (:name, :email, :phone, :game, :quantity, :total)";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(":name", $name);
  $stmt->bindParam(":email", $email);
  $stmt->bindParam(":phone", $phone);
  $stmt->bindParam(":game", $game);
  $stmt->bindParam(":quantity", $quantity);
  $stmt->bindParam(":total", $total);
  $stmt->execute();
} catch (PDOException $e) {
  // لو صار اي خطأ وقت الحفظ (مثلا القاعدة مقطوعة) يطبع رسالة خطأ بدل ما يوقف الموقع كله
  showMessage("Could not save the order. Please try again.", "error");
}

// لو وصل هنا يعني كل شي تم بنجاح: يطبع رسالة شكر فيها اسم العميل والمجموع الكلي
showMessage("Thank you " . htmlspecialchars($name) . ". Your order was saved. Total: " . $total . " SAR.", "ok");
