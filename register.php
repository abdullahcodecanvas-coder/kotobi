<?php
require "backend/db.php";
$errors = [];
$done = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $email_re = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/';

    if ($name === "") $errors[] = "الاسم مطلوب";
    if (!preg_match($email_re, $email)) $errors[] = "الإيميل غير صحيح، اكتبه بالشكل name@gmail.com";
    if (strlen($password) < 6) $errors[] = "الباسورد لازم 6 حروف على الأقل";

    if (!$errors) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = "الإيميل ده متسجل قبل كده";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $done = true;
        }
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تسجيل</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="frontend/style.css?v=5">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>كتابي</h2>
    </div>
    <div class="topbar-actions">
      <a class="btn btn-outline" href="login.php">دخول</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="auth-layout">

    <!-- الكارت الأول: إنشاء حساب -->
    <div class="auth-card">
      <?php if ($done): ?>
        <div class="auth-icon success"><i class="fa-solid fa-circle-check"></i></div>
        <h2>تم إنشاء الحساب 🎉</h2>
        <p class="auth-sub">حسابك جاهز، تقدر تدخل دلوقتي وتبدأ تضيف كتبك.</p>
        <a class="btn btn-block" href="login.php">
          <i class="fa-solid fa-right-to-bracket"></i> ادخل من هنا
        </a>
      <?php else: ?>
        <div class="auth-icon"><i class="fa-solid fa-user-plus"></i></div>
        <h2>إنشاء حساب جديد</h2>
        <p class="auth-sub">اعمل حسابك في ثواني وانضم لمجتمع كتابي.</p>

        <?php foreach ($errors as $e) echo "<p class='error-box'>" . htmlspecialchars($e) . "</p>"; ?>

        <form method="post">
          <label for="name">الاسم</label>
          <input id="name" name="name" placeholder="اسمك" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

          <label for="email">الإيميل</label>
          <input id="email" name="email" placeholder="name@gmail.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

          <label for="password">الباسورد</label>
          <input id="password" name="password" type="password" placeholder="6 حروف على الأقل">

          <button class="btn btn-block">
            <i class="fa-solid fa-user-plus"></i> تسجيل
          </button>
        </form>

        <p class="auth-foot">عندك حساب؟ <a href="login.php">ادخل من هنا</a></p>
      <?php endif; ?>
    </div>

    <!-- الكارت التاني: ليه تعمل حساب -->
    <div class="auth-card features-card">
      <div class="auth-icon"><i class="fa-solid fa-gift"></i></div>
      <h2>ليه تعمل حساب في كتابي؟</h2>
      <p class="auth-sub">حساب واحد وكل مميزات المكتبة معاك.</p>

      <div class="features">
        <div class="feature">
          <div class="feature-icon fi-add"><i class="fa-solid fa-bolt"></i></div>
          <div>
            <h3>سريع وسهل</h3>
            <p>اسم وإيميل وباسورد وتبدأ على طول.</p>
          </div>
        </div>

        <div class="feature">
          <div class="feature-icon fi-star"><i class="fa-solid fa-book"></i></div>
          <div>
            <h3>أضف واحذف كتبك</h3>
            <p>تحكّم كامل في الكتب اللي بتعرضها.</p>
          </div>
        </div>

        <div class="feature">
          <div class="feature-icon fi-find"><i class="fa-solid fa-location-dot"></i></div>
          <div>
            <h3>اعرف الكتاب فين</h3>
            <p>ابحث واعرف الكتاب موجود في أنهي مكتبة.</p>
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