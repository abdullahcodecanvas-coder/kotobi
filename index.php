<?php
session_start();
require "backend/db.php";
require "backend/functions.php";
require "backend/auth.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$search = trim($_GET["search"] ?? "");
$category_id = (int)($_GET["category_id"] ?? 0);

$cats  = getCategories($pdo);
$books = getAllBooks($pdo, $search, $category_id, $_SESSION["user_id"]);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>كتابي</title>
  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="frontend/style.css?v=8">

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

    <a class="btn" href="add_book.php">
        <i class="fa-solid fa-plus"></i> إضافة كتاب
    </a>

    <a class="btn" href="manage_loans.php">
        <i class="fa-solid fa-book-open"></i> طلبات الاستعارة
    </a>
    <a class="btn" href="manage_requests.php">
    <i class="fa-solid fa-cart-shopping"></i>
    طلبات الشراء
</a>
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
  <?php foreach ($books as $b):
    $isMine  = ((int)$b["user_id"] === (int)$_SESSION["user_id"]);
    $myLoan  = $b["my_loan_status"] ?? null;
    $myBuy   = $b["my_request_status"] ?? null;

    // شارة الاستعارة
    if ($myLoan === "pending")                { $loanCls = "badge-mine";     $loanTxt = "طلب استعارتك قيد الانتظار"; }
    elseif ($myLoan === "approved")           { $loanCls = "badge-mine";     $loanTxt = "تمت الموافقة على استعارتك"; }
    elseif ($b["loan_status"] === "approved") { $loanCls = "badge-borrowed"; $loanTxt = "تمت الاستعارة"; }
    elseif ($b["loan_status"] === "pending")  { $loanCls = "badge-pending";  $loanTxt = "قيد انتظار الموافقة للاستعارة"; }
    else                                      { $loanCls = "badge-available"; $loanTxt = "متاح للاستعارة"; }

    // شارة الشراء
    if ($b["status"] === "sold")                { $buyCls = "badge-sold";      $buyTxt = "تم الشراء"; }
    elseif ($myBuy === "pending")               { $buyCls = "badge-mine";      $buyTxt = "طلب شرائك قيد الانتظار"; }
    elseif ($b["request_status"] === "pending") { $buyCls = "badge-pending";   $buyTxt = "قيد الانتظار للشراء"; }
    else                                        { $buyCls = "badge-available"; $buyTxt = "متاح للشراء"; }

    $showBorrow = !$isMine && ($myLoan !== null || ($b["status"] === "available" && $b["loan_status"] !== "approved"));
    $showBuy    = !$isMine && ($myBuy  !== null || $b["status"] === "available");
  ?>
    <div class="book <?= ($myLoan || $myBuy) ? "has-request" : "" ?>">
      <div class="book-cover"><i class="fa-solid fa-book"></i></div>
      <div class="book-body">
        <span class="badge"><?= htmlspecialchars($b["cat"]) ?></span>

        <span class="badge js-loan-badge <?= $loanCls ?>"><?= $loanTxt ?></span>
        <span class="badge js-buy-badge <?= $buyCls ?>"><?= $buyTxt ?></span>

        <a class="book-title" href="book.php?id=<?= $b["id"] ?>"><?= htmlspecialchars($b["title"]) ?></a>
        <p class="book-meta"><i class="fa-solid fa-pen-nib"></i> <?= htmlspecialchars($b["author"]) ?></p>
        <p class="book-seller"><i class="fa-regular fa-user"></i> <?= htmlspecialchars($b["seller"]) ?></p>

        <?php if ($showBorrow || $showBuy): ?>
        <div class="book-requests">
          <?php if ($showBorrow): ?>
            <button type="button" class="btn btn-sm btn-borrow js-request"
                    data-type="borrow" data-book="<?= (int)$b["id"] ?>" data-url="borrow.php"
                    <?= $myLoan ? "disabled" : "" ?>>
              <?php if ($myLoan): ?>
                <i class="fa-solid fa-hourglass-half"></i> تم طلب الاستعارة
              <?php else: ?>
                <i class="fa-solid fa-hand-holding-hand"></i> استعارة
              <?php endif; ?>
            </button>
          <?php endif; ?>

          <?php if ($showBuy): ?>
            <button type="button" class="btn btn-sm btn-buy js-request"
                    data-type="buy" data-book="<?= (int)$b["id"] ?>" data-url="request_buy.php"
                    <?= $myBuy ? "disabled" : "" ?>>
              <?php if ($myBuy): ?>
                <i class="fa-solid fa-hourglass-half"></i> تم طلب الشراء
              <?php else: ?>
                <i class="fa-solid fa-cart-shopping"></i> شراء
              <?php endif; ?>
            </button>
          <?php endif; ?>
        </div>
        <?php endif; ?>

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
<div id="toast" class="toast" role="status" aria-live="polite"></div>

<script src="frontend/validate.js"></script>
<script src="frontend/requests.js?v=2"></script>
</body>
</html>