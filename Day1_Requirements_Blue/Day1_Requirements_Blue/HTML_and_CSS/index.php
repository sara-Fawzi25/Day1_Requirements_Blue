<?php
// Page 1: Home Page. Student: ____________   ID: ____________
// الصفحة الرئيسية (Home Page): هذا اللي تشوفينه اول ما تفتحين الموقع
// تقرأ الالعاب من ملف games.php وتعرضها كبطاقات (Cards) تلقائي، بدون ما تكتبين كل لعبة يدوي
require "games.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GameZone | Home</title>
  <!-- ملف الالوان والتنسيق (CSS): هو اللي يحدد شكل وألوان كل عناصر الصفحة -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- ======= رأس الصفحة (Header) ======= -->
  <!-- يطلع فوق كل صفحة: الشعار + اسم الموقع "GameZone" -->
  <!-- هنا الشعار واسم الموقع: غيري صورة images/logo.svg بصورتك واسم الموقع من h1 -->
  <header>
    <img src="images/logo.svg" alt="GameZone logo" width="60" height="60">
    <h1>GameZone</h1>
  </header>

  <!-- ======= القائمة (Navigation Bar) ======= -->
  <!-- شريط الروابط تحت الهيدر: يوديك لكل قسم بنفس الصفحة (FAQs, Game Catalog, Enquiry Form, Contact Us) -->
  <!-- القائمة الرئيسية: غيري اسماء الروابط من هنا -->
  <nav>
    <ul>
      <li><a href="#faqs">FAQs</a></li>
      <li><a href="#catalog">Game Catalog</a></li>
      <li><a href="#enquiry">Enquiry Form</a></li>
      <li><a href="#contact">Contact Us</a></li>
    </ul>
  </nav>

  <main>
    <!-- ======= مربع البحث ======= -->
    <!-- خانة نص + زر Search + زر Clear: تقدرين تكتبين اسم لعبة وتفلتر البطاقات تحت بدون ما ترفرش الصفحة -->
    <!-- مربع البحث: يعمل مع ملف js/search.js، وزر Clear يرجع كل الالعاب -->
    <form class="search" id="searchForm">
      <label for="search" class="hidden">Search games</label>
      <input type="search" id="search" placeholder="Search games...">
      <button type="submit">Search</button>
      <button type="reset">Clear</button>
    </form>

    <!-- ======= صورة البانر ======= -->
    <!-- صورة كبيرة عرض الصفحة تحت مربع البحث مباشرة -->
    <!-- هنا صورة البانر الكبيرة: غيري images/banner.svg بصورتك -->
    <img class="banner" src="images/banner.svg" alt="GameZone latest games banner">

    <!-- ======= كتالوج الالعاب (Game Catalog) ======= -->
    <!-- يطبع بطاقة (Card) لكل لعبة موجودة في مصفوفة $games (ملف games.php): صورة + اسم + النوع/الجهاز/السعر + زر "View Details" يودي لصفحة game.php -->
    <!-- كتالوج الالعاب: يتولد تلقائيا من ملف games.php، لا تحتاجين تعدلين هنا -->
    <section id="catalog">
      <h2>Game Catalog</h2>
      <div class="cards">
        <?php foreach ($games as $game) { ?>
        <article class="card">
          <img src="images/<?php echo $game["image"]; ?>" alt="Cover of <?php echo htmlspecialchars($game["title"]); ?>">
          <h3><?php echo htmlspecialchars($game["title"]); ?></h3>
          <p><?php echo $game["genre"]; ?> - <?php echo $game["platform"]; ?> - <?php echo $game["price"]; ?> SAR</p>
          <a class="button" href="game.php">View Details</a>
        </article>
        <?php } ?>
      </div>
    </section>

    <!-- ======= الاسئلة الشائعة (FAQs) ======= -->
    <!-- نص ثابت (سؤال وجواب)، ما له علاقة بقاعدة البيانات -->
    <!-- الاسئلة الشائعة: عدلي الاسئلة والاجابات هنا -->
    <section id="faqs" class="box">
      <h2>FAQs</h2>
      <h3>Do you sell digital games?</h3>
      <p>Yes, we sell both digital and physical games.</p>
      <h3>How can I order?</h3>
      <p>Open a game page and fill in the order form.</p>
    </section>

    <!-- ======= فورم الاستفسار (Enquiry Form) ======= -->
    <!-- فورم فيها 3 خانات: Name, Email, Message. لما تضغطين Send تنرسل لملف send-enquiry.php -->
    <!-- اللي يستقبلها ويتحقق منها ويحفظها في جدول enquiries بقاعدة البيانات gamezone_new -->
    <!-- فورم الاستفسار: البيانات تنحفظ في جدول Enquiries في MySQL عن طريق send-enquiry.php -->
    <section id="enquiry" class="box">
      <h2>Enquiry Form</h2>
      <form action="send-enquiry.php" method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required>
        <label for="email">Email (must contain @)</label>
        <input type="email" id="email" name="email" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required></textarea>
        <p>
          <button type="submit">Send</button>
          <button type="reset">Clear</button>
        </p>
      </form>
    </section>
  </main>

  <!-- ======= الفوتر (Footer) ======= -->
  <!-- يطلع اسفل كل صفحة: الايميل وروابط التواصل الاجتماعي -->
  <!-- الفوتر: روابط التواصل (ديسكورد وانستقرام) روابط عامة غير مرتبطة بحساب، غيريها بروابطك -->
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

  <!-- ملف الجافاسكربت: كود البحث (يفلتر البطاقات فوق حسب اللي تكتبينه بدون ما يرفرش الصفحة) -->
  <script src="js/search.js"></script>
</body>
</html>
