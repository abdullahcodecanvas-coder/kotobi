<?php
session_start();
require "backend/db.php";
require "backend/auth.php";
requireAdmin();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) { echo "الكتاب مش موجود"; exit; }

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $price = $_POST["price"] ?? "";
    if ($title === "") $errors[] = "عنوان الكتاب مطلوب";
    if (!is_numeric($price) || $price < 0 || $price > 999999) $errors[] = "السعر لازم رقم بين 0 و 999999";
    if (!$errors) {
        $upd = $pdo->prepare("UPDATE books SET title = ?, author = ?, price = ? WHERE id = ? AND user_id = ?");
        $upd->execute([$title, $author, $price, $id, $_SESSION["user_id"]]);
        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تعديل كتاب</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="frontend/style.css?v=8">
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>تعديل كتاب</h2>
    </div>
    <div class="topbar-actions">
      <a class="btn btn-outline" href="index.php">رجوع</a>
      <a class="btn btn-outline" href="logout.php">خروج</a>
    </div>
  </div>
</div>

<div class="wrap">
  <?php foreach ($errors as $e) echo "<p class='error'>" . htmlspecialchars($e) . "</p>"; ?>

  <form method="post">
    <input name="title" value="<?= htmlspecialchars($book['title']) ?>" placeholder="عنوان الكتاب"><br><br>
    <input name="author" value="<?= htmlspecialchars($book['author']) ?>" placeholder="المؤلف"><br><br>
    <input name="price" value="<?= $book['price'] ?>" placeholder="السعر"><br><br>
    <button class="btn">حفظ</button>
  </form>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>