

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
  <link rel="stylesheet" href="frontend/style.css">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <h2>كتابي</h2>
    <div class="topbar-actions">
      <a class="btn btn-outline" href="login.php">دخول</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="book-detail">
    <h2>إنشاء حساب</h2>

    <?php if ($done): ?>
      <p><span class="badge">تم إنشاء الحساب</span></p>
      <p><a href="login.php">ادخل من هنا</a></p>
    <?php else: ?>
      <?php foreach ($errors as $e) echo "<p class='error'>" . htmlspecialchars($e) . "</p>"; ?>
      <form method="post">
        <input name="name" placeholder="الاسم"><br><br>
        <input name="email" placeholder="الإيميل"><br><br>
        <input name="password" type="password" placeholder="الباسورد"><br><br>
        <button class="btn">تسجيل</button>
      </form>
      <p class="empty">عندك حساب؟ <a href="login.php">ادخل من هنا</a></p>
    <?php endif; ?>
  </div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>