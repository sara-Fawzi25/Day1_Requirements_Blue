// ===== ملف جافاسكربت: حساب المجموع (Total) =====
// يشتغل بس على صفحة game.php، على مربع "Total: ... SAR" تحت فورم الطلب
// حساب المجموع في فورم الطلب: السعر ياخذه من data-price في القائمة المنسدلة، ويضربه في الكمية
function updateTotal() {
  var select = document.getElementById("game");       // القائمة المنسدلة لاختيار اللعبة
  var quantity = document.getElementById("quantity"); // خانة الكمية
  var total = document.getElementById("total");       // <output> اللي يطبع فيها الرقم النهائي
  // لو اي عنصر من الثلاثة مو موجود بالصفحة نوقف الدالة (حماية من اي خطأ)
  if (!select || !quantity || !total) return;
  // ياخذ سعر اللعبة المختارة من data-price (محطوط بملف game.php جوا كل <option>)
  var price = Number(select.options[select.selectedIndex].dataset.price || 0);
  var qty = Number(quantity.value || 0);
  // المجموع = السعر × الكمية، ويطبعه مباشرة بمربع Total بدون ما يحتاج ضغط اي زر
  total.textContent = price * qty;
}

// أول ما تفتح الصفحة: نحسب المجموع مرة اولى، وبعدها كل ما تتغير اللعبة او الكمية يعيد الحساب تلقائي
document.addEventListener("DOMContentLoaded", function () {
  var select = document.getElementById("game");
  var quantity = document.getElementById("quantity");
  if (select) select.addEventListener("change", updateTotal);   // لما تغيرين اللعبة
  if (quantity) quantity.addEventListener("input", updateTotal); // لما تغيرين الكمية
  updateTotal(); // حساب اول مرة عند فتح الصفحة
});

// بعد الضغط على Clear: نعيد حساب المجموع بعد ما يرجع الفورم لقيمته الافتراضية
document.addEventListener("DOMContentLoaded", function () {
  var form = document.querySelector("form.order");
  if (form) {
    form.addEventListener("reset", function () {
      // ننتظر لحظة بسيطة (0 ميلي ثانية) عشان المتصفح يخلص يصفر الفورم قبل ما نحسب المجموع من جديد
      setTimeout(updateTotal, 0);
    });
  }
});
