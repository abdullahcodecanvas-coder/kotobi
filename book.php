<?php
session_start();
require "backend/db.php";
require "backend/functions.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$id = (int)($_GET["id"] ?? 0);
$book = getBook($pdo, $id);
if (!$book) { echo "الكتاب مش موجود"; exit; }

$uid = (int)$_SESSION["user_id"];
$isMine = ((int)$book["user_id"] === $uid);

$q = $pdo->prepare("SELECT status FROM loans WHERE book_id = ? AND user_id = ? AND status IN ('pending','approved') ORDER BY id DESC LIMIT 1");
$q->execute([$id, $uid]);
$myLoan = $q->fetchColumn() ?: null;

$q = $pdo->prepare("SELECT status FROM requests WHERE book_id = ? AND buyer_id = ? AND status = 'pending' ORDER BY id DESC LIMIT 1");
$q->execute([$id, $uid]);
$myBuy = $q->fetchColumn() ?: null;

$q = $pdo->prepare("SELECT 1 FROM loans WHERE book_id = ? AND status = 'approved' LIMIT 1");
$q->execute([$id]);
$borrowedNow = (bool)$q->fetchColumn();

$showBorrow = !$isMine && ($myLoan !== null || ($book["status"] === "available" && !$borrowedNow));
$showBuy    = !$isMine && ($myBuy  !== null || $book["status"] === "available");
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($book["title"]) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="frontend/style.css?v=8">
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
    <?php if ($showBorrow || $showBuy): ?>
    <div class="book-requests">
      <?php if ($showBorrow): ?>
        <button type="button" class="btn btn-borrow js-request"
                data-type="borrow" data-book="<?= (int)$book["id"] ?>" data-url="borrow.php"
                <?= $myLoan ? "disabled" : "" ?>>
          <?php if ($myLoan): ?>
            <i class="fa-solid fa-hourglass-half"></i> تم طلب الاستعارة
          <?php else: ?>
            <i class="fa-solid fa-hand-holding-hand"></i> طلب استعارة
          <?php endif; ?>
        </button>
      <?php endif; ?>

      <?php if ($showBuy): ?>
        <button type="button" class="btn btn-buy js-request"
                data-type="buy" data-book="<?= (int)$book["id"] ?>" data-url="request_buy.php"
                <?= $myBuy ? "disabled" : "" ?>>
          <?php if ($myBuy): ?>
            <i class="fa-solid fa-hourglass-half"></i> تم طلب الشراء
          <?php else: ?>
            <i class="fa-solid fa-cart-shopping"></i> طلب شراء
          <?php endif; ?>
        </button>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<div id="toast" class="toast" role="status" aria-live="polite"></div>

<script src="frontend/validate.js"></script>
<script src="frontend/requests.js?v=2"></script>
</body>
</html>