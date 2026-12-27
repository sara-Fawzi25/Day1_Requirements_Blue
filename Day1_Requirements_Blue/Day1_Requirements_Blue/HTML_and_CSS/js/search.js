// ===== ملف جافاسكربت: بحث الالعاب (Search) =====
// يشتغل بس على صفحة index.php (الرئيسية)، على مربع البحث فوق كتالوج الالعاب
// خانة البحث في الصفحة الرئيسية: تفلتر بطاقات الالعاب حسب اسم اللعبة فقط (بدون اعادة تحميل الصفحة)
document.getElementById("searchForm").addEventListener("submit", function (event) {
  // event.preventDefault() يوقف الفورم عن ارسال الصفحة لسيرفر (يبقينا بنفس الصفحة ويفلتر بس)
  event.preventDefault();
  // ياخذ اللي مكتوب بخانة البحث ويحوله لحروف صغيرة عشان البحث ما يفرق بين كبير وصغير
  var text = document.getElementById("search").value.toLowerCase();
  // يجيب كل بطاقات الالعاب (article.card) اللي بصفحة index.php
  var cards = document.querySelectorAll(".card");
  // يمر على كل بطاقة: لو اسم اللعبة (h3) يحتوي النص المكتوب يبينها، غير كذا يخفيها (display: none)
  cards.forEach(function (card) {
    var title = card.querySelector("h3").textContent.toLowerCase();
    card.style.display = title.includes(text) ? "" : "none";
  });
});

// زر Clear: يرجع كل الالعاب ويفضي الخانة
// لما تضغطين Clear، الفورم يصفر الخانة تلقائي، وهذا الكود يرجع يبين كل البطاقات اللي كانت مخفية
document.getElementById("searchForm").addEventListener("reset", function () {
  // setTimeout بصفر ميلي ثانية: ننتظر لحظة بسيطة عشان المتصفح يخلص يصفر خانة البحث قبل ما نبين البطاقات
  setTimeout(function () {
    document.querySelectorAll(".card").forEach(function (card) {
      card.style.display = "";
    });
  }, 0);
});
