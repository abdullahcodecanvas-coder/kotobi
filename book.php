

<?php
session_start();
require "backend/db.php";
require "backend/functions.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$id = (int)($_GET["id"] ?? 0);
$book = getBook($pdo, $id);
if (!$book) { echo "الكتاب مش موجود"; exit; }
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($book["title"]) ?></title>
  <link rel="stylesheet" href="frontend/style.css">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <h2><?= htmlspecialchars($book["title"]) ?></h2>
    <div>
      <a class="btn btn-outline" href="index.php">رجوع</a>
      <a class="btn btn-outline" href="logout.php">خروج</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="book-detail">
    <p>المؤلف: <?= htmlspecialchars($book["author"]) ?></p>
    <p>السعر: <strong><?= $book["price"] ?> جنيه</strong></p>
    <p>الفئة: <span class="badge"><?= htmlspecialchars($book["cat"]) ?></span></p>
    <p>صاحب الكتاب: <?= htmlspecialchars($book["seller"]) ?></p>
  </div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>