<?php
session_start();
require "backend/db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        header("Location: index.php");
        exit;
    }
    $error = "الإيميل أو الباسورد غلط";
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>دخول</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="frontend/style.css?v=4">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>كتابي</h2>
    </div>
    <div class="topbar-actions">
      <a class="btn btn-outline" href="register.php">حساب جديد</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="auth-layout">

    <!-- الكارت الأول: تسجيل الدخول -->
    <div class="auth-card">
      <div class="auth-icon"><i class="fa-solid fa-book-open-reader"></i></div>
      <h2>أهلًا بيك في كتابي </h2>
      <p class="auth-sub">مكتبتك الخاصة لبيع وشراء الكتب. سجّل دخولك وكمّل رحلتك مع القراءة.</p>

      <?php if ($error) echo "<p class='error-box'>" . htmlspecialchars($error) . "</p>"; ?>

      <form method="post">
        <label for="email">الإيميل</label>
        <input id="email" name="email" type="email" placeholder="name@example.com" required>

        <label for="password">الباسورد</label>
        <input id="password" name="password" type="password" placeholder="••••••••" required>

        <button class="btn btn-block">
          <i class="fa-solid fa-right-to-bracket"></i> دخول
        </button>
      </form>

      <p class="auth-foot">معندكش حساب؟ <a href="register.php">سجّل من هنا</a></p>
    </div>

    <!-- الكارت التاني: المميزات -->
    <div class="auth-card features-card">
      <div class="auth-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
      <h2>تقدر تعمل إيه في كتابي؟</h2>
      <p class="auth-sub">كل اللي محتاجه لإدارة كتبك في مكان واحد.</p>

      <div class="features">
        <div class="feature">
          <div class="feature-icon fi-add"><i class="fa-solid fa-circle-plus"></i></div>
          <div>
            <h3>أضف كتبك</h3>
            <p>ضيف أي كتاب بسهولة مع المؤلف والسعر والتصنيف.</p>
          </div>
        </div>

        <div class="feature">
          <div class="feature-icon fi-del"><i class="fa-solid fa-trash-can"></i></div>
          <div>
            <h3>احذف أو عدّل</h3>
            <p>تحكّم كامل في كتبك، احذف أو عدّل أي كتاب في أي وقت.</p>
          </div>
        </div>

        <div class="feature">
          <div class="feature-icon fi-find"><i class="fa-solid fa-location-dot"></i></div>
          <div>
            <h3>اعرف الكتاب فين</h3>
            <p>ابحث عن أي كتاب واعرف هو موجود في أنهي مكتبة.</p>
          </div>
        </div>
<div class="feature">
  <div class="feature-icon fi-star"><i class="fa-solid fa-tag"></i></div>
  <div>
    <h3>اعرف السعر وصاحب الكتاب</h3>
    <p>شوف سعر كل كتاب واسم صاحبه، وتواصل معاه بسهولة.</p>
  </div>
</div>

      </div>
    </div>

  </div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>