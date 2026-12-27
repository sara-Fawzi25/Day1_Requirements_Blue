<?php
// ملف الالعاب: كل صفحات الموقع (index.php و game.php) تقرأ الالعاب من هنا، مافي اي لعبة مكتوبة يدوي بصفحات الـ HTML
// هذا الملف ما يطبع ولا سطر HTML بنفسه - هو بس "مصدر بيانات" تقرأه الصفحات الثانية
// هنا تعدلين اسماء الالعاب والنوع والجهاز والسعر واسم الصورة (الصورة تكون داخل مجلد images)
// لاضافة لعبة جديدة: انسخي سطر array كامل (من array( الى ),) وغيري البيانات
// ملاحظة: اول لعبة بالقائمة (index [0] = Sky Quest) هي اللي تطلع تفاصيلها بصفحة game.php
$games = array(
  // title = اسم اللعبة | genre = النوع | platform = الجهاز | price = السعر بالريال
  // image = اسم ملف الصورة (لازم يكون موجود داخل مجلد images) | info = وصف قصير يطلع تحت الجدول بصفحة game.php
  array("title" => "Sky Quest", "genre" => "Adventure", "platform" => "PS5", "price" => 199, "image" => "game1.svg", "info" => "Explore floating islands, solve challenges and collect rewards."),
  array("title" => "Speed Racer", "genre" => "Racing", "platform" => "Xbox", "price" => 149, "image" => "game2.svg", "info" => "Race on fast tracks and unlock new cars."),
  array("title" => "Puzzle World", "genre" => "Puzzle", "platform" => "PC", "price" => 79, "image" => "game3.svg", "info" => "Solve hundreds of relaxing puzzles.")
);
