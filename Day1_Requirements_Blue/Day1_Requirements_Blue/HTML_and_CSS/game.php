<?php
// Page 2: Game Page (details + order form). Student: ____________   ID: ____________
// صفحة اللعبة: تعرض تفاصيل اللعبة الاولى من games.php (بياناتها) + فورم طلب الشراء
require "games.php";
// $game ياخذ اول لعبة بس من المصفوفة (index [0] = Sky Quest). لو تبين تعرضين لعبة ثانية غيري الرقم هنا
$game = $games[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- عنوان التبويب يتغير حسب اسم اللعبة تلقائيًا -->
  <title>GameZone | <?php echo htmlspecialchars($game["title"]); ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- ======= رأس الصفحة ======= -->
  <!-- هنا الشعار واسم الموقع -->
  <header>
    <img src="images/logo.svg" alt="GameZone logo" width="60" height="60">
    <h1>GameZone</h1>
  </header>

  <!-- ======= القائمة ======= -->
  <!-- هنا الرابط الاول "Home" يرجعك لـ index.php، والباقي يفتحون index.php على قسم معين -->
  <!-- القائمة الرئيسية -->
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php#faqs">FAQs</a></li>
      <li><a href="index.php#enquiry">Enquiry Form</a></li>
      <li><a href="index.php#contact">Contact Us</a></li>
    </ul>
  </nav>

  <main>
    <!-- ======= تفاصيل اللعبة (Game Specifications) ======= -->
    <!-- يطبع: العنوان، الصورة، جدول فيه (النوع، الجهاز، السعر)، ووصف قصير عن اللعبة -->
    <!-- هنا اسم اللعبة ومواصفاتها وصورتها: تتغير من ملف games.php (اول لعبة في القائمة) -->
    <section class="box">
      <h2><?php echo htmlspecialchars($game["title"]); ?></h2>
      <div class="details">
        <img src="images/<?php echo $game["image"]; ?>" alt="Cover of <?php echo htmlspecialchars($game["title"]); ?>">
        <table>
          <caption>Game Specifications</caption>
          <tbody>
            <tr><th scope="row">Genre</th><td><?php echo $game["genre"]; ?></td></tr>
            <tr><th scope="row">Platform</th><td><?php echo $game["platform"]; ?></td></tr>
            <tr><th scope="row">Price</th><td><?php echo $game["price"]; ?> SAR</td></tr>
          </tbody>
        </table>
      </div>
      <p class="info"><?php echo htmlspecialchars($game["info"]); ?></p>
    </section>

    <!-- ======= فورم الطلب (Order Now) ======= -->
    <!-- فورم فيها: Name, Email, Phone, Game (قائمة اختيار), Quantity، ومربع Total يحسب تلقائي -->
    <!-- لما تضغطين Place Order تنرسل البيانات لملف place-order.php اللي يتحقق منها ويحفظها بقاعدة البيانات -->
    <!-- فورم طلب اللعبة: البيانات تنحفظ في جدول Orders في MySQL عن طريق place-order.php -->
    <section class="box" id="order">
      <h2>Order Now</h2>
      <form class="order" action="place-order.php" method="post">
        <div>
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div>
          <label for="email">Email (must contain @)</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div>
          <label for="phone">Phone (10 digits)</label>
          <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required>
        </div>
        <div>
          <label for="game">Game</label>
          <select id="game" name="game">
            <!-- كل الالعاب تطلع كخيارات هنا (مو بس اول وحدة)، عشان تقدرين تطلبين اي لعبة -->
            <!-- الخيارات تتولد من games.php، والسعر في data-price لحساب المجموع -->
            <?php foreach ($games as $g) { ?>
            <option value="<?php echo htmlspecialchars($g["title"]); ?>" data-price="<?php echo $g["price"]; ?>"><?php echo htmlspecialchars($g["title"]); ?> - <?php echo $g["price"]; ?> SAR</option>
            <?php } ?>
          </select>
        </div>
        <div>
          <label for="quantity">Quantity</label>
          <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" required>
        </div>
        <!-- المجموع (Total) يحسبه js/total.js تلقائي كل ما تغيرين اللعبة او الكمية، قبل حتى ما تضغطين ارسال -->
        <!-- المجموع يحسبه ملف js/total.js -->
        <div>
          <p>Total: <output id="total">0</output> SAR</p>
        </div>
        <!-- زر الارسال (Place Order) يرسل الفورم لـ place-order.php، وزر Clear يفرغ كل الخانات -->
        <!-- زر الارسال وجنبه زر المسح Clear -->
        <div>
          <button type="submit">Place Order</button>
          <button type="reset">Clear</button>
        </div>
      </form>
    </section>
  </main>

  <!-- ======= الفوتر ======= -->
  <!-- الفوتر: روابط التواصل (ديسكورد وانستقرام) غيريها بروابطك -->
 <footer id="contact">
  <p>Contact us:
    <a href="mailto:info@gamezone.example">info@gamezone.example</a>
  </p>

  <p>
    <a href="https://discord.com/" target="_blank" rel="noopener">Discord</a> |
    <a href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram</a> |
    <a href="https://www.tiktok.com/" target="_blank" rel="noopener">TikTok</a> |
    <a href="https://www.snapchat.com/" target="_blank" rel="noopener">Snapchat</a> |
    <a href="https://x.com/" target="_blank" rel="noopener">X</a>
  </p>
</footer>

  <!-- ملف الجافاسكربت: يحسب مجموع الطلب (Total) مباشرة في المتصفح بدون ما يحتاج يرسل للسيرفر -->
  <script src="js/total.js"></script>
</body>
</html>
