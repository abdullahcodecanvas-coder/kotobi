

<?php
session_start();
require "backend/db.php";
require "backend/functions.php";
require "backend/auth.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$search = trim($_GET["search"] ?? "");
$category_id = (int)($_GET["category_id"] ?? 0);

$cats  = getCategories($pdo);
$books = getAllBooks($pdo, $search, $category_id);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>كتابي</title>
  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="frontend/style.css">

</head>
<body>


<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>أهلاً <?= htmlspecialchars($_SESSION["user_name"]) ?></h2>
    </div>
    <div class="topbar-actions">
           <?php if (isAdmin()): ?>
        <a class="btn" href="add_book.php"><i class="fa-solid fa-plus"></i> إضافة كتاب</a>
      <?php endif; ?>
      <a class="btn btn-outline" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
    </div>
  </div>
</div>

<div class="wrap">
  <form method="get" action="index.php" class="filter">
    <input type="text" name="search" placeholder="اسم الكتاب أو المؤلف" value="<?= htmlspecialchars($search) ?>">
    <select name="category_id">
      <option value="0">كل الفئات</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= $c["id"] ?>" <?= $c["id"] == $category_id ? "selected" : "" ?>><?= htmlspecialchars($c["name"]) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">بحث</button>
    <?php if ($search !== "" || $category_id > 0): ?>
      <a href="index.php">مسح</a>
    <?php endif; ?>
  </form>

  <?php if (!$books): ?>
    <p class="empty"><?= ($search !== "" || $category_id > 0) ? "مفيش نتايج للبحث ده." : "مفيش كتب لسه." ?></p>
  <?php endif; ?>

 <div class="books">
  <?php foreach ($books as $b): ?>
    <div class="book">
      <div class="book-cover"><i class="fa-solid fa-book"></i></div>
      <div class="book-body">
        <span class="badge"><?= htmlspecialchars($b["cat"]) ?></span>
        <a class="book-title" href="book.php?id=<?= $b["id"] ?>"><?= htmlspecialchars($b["title"]) ?></a>
        <p class="book-meta"><i class="fa-solid fa-pen-nib"></i> <?= htmlspecialchars($b["author"]) ?></p>
        <p class="book-seller"><i class="fa-regular fa-user"></i> <?= htmlspecialchars($b["seller"]) ?></p>

        <div class="book-footer">
          <span class="book-price"><?= $b["price"] ?> جنيه</span>
          <?php if (isAdmin()): ?>
            <div class="book-actions">
              <a class="act edit" href="edit_book.php?id=<?= $b["id"] ?>" title="تعديل"><i class="fa-solid fa-pen"></i></a>
              <a class="act del" href="delete_book.php?id=<?= $b["id"] ?>" title="حذف" onclick="return confirm('متأكد؟')"><i class="fa-solid fa-trash"></i></a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
</div>

<script src="frontend/validate.js"></script>
</body>
</html>