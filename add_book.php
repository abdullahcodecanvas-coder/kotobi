<?php
session_start();
require "backend/db.php";
require "backend/functions.php";
require "backend/auth.php";
requireAdmin();
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $price = $_POST["price"] ?? "";
    $category_id = (int)($_POST["category_id"] ?? 0);
    if ($title === "") $errors[] = "عنوان الكتاب مطلوب";
    if (!is_numeric($price) || $price < 0 || $price > 999999) $errors[] = "السعر لازم رقم بين 0 و 999999";
    if ($category_id <= 0) $errors[] = "اختار الفئة";
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO books (user_id, category_id, title, author, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION["user_id"], $category_id, $title, $author, $price]);
        header("Location: index.php");
        exit;
    }
}
$cats = getCategories($pdo);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>إضافة كتاب</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="frontend/style.css?v=8">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>إضافة كتاب</h2>
    </div>
    <div class="topbar-actions">
      <a class="btn btn-outline" href="index.php">رجوع</a>
      <a class="btn btn-outline" href="logout.php">خروج</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="book-detail">
    <?php foreach ($errors as $e) echo "<p class='error'>" . htmlspecialchars($e) . "</p>"; ?>

    <form method="post">
      <input name="title" placeholder="عنوان الكتاب" required><br><br>
      <input name="author" placeholder="المؤلف" required><br><br>
      <input name="price" placeholder="السعر" required><br><br>
      <select name="category_id" required>
        <option value="">اختار الفئة</option>
        <?php foreach ($cats as $c) echo "<option value='{$c['id']}'>{$c['name']}</option>"; ?>
      </select><br><br>
      <button class="btn">إضافة</button>
    </form>
  </div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>