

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
  <link rel="stylesheet" href="frontend/style.css">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <h2>كتابي</h2>
    <div>
      <a class="btn btn-outline" href="register.php">حساب جديد</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="book-detail">
    <h2>تسجيل الدخول</h2>

    <?php if ($error) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>

    <form method="post">
      <input name="email" placeholder="الإيميل"><br><br>
      <input name="password" type="password" placeholder="الباسورد"><br><br>
      <button class="btn">دخول</button>
    </form>
    <p class="empty">معندكش حساب؟ <a href="register.php">سجّل من هنا</a></p>
  </div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>