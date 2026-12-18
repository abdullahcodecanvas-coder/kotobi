<?php
require_once "backend/db.php";
require_once "backend/auth.php";

requireAdmin();

$stmt = $pdo->prepare("
    SELECT
        r.id,
        r.book_id,
        r.buyer_id,
        r.message,
        r.status,
        r.created_at,
        b.title,
        b.price,
        u.name AS buyer_name
    FROM requests r
    JOIN books b ON b.id = r.book_id
    JOIN users u ON u.id = r.buyer_id
    ORDER BY r.created_at DESC
");

$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusNames = [
    "pending" => "قيد الانتظار",
    "accepted" => "تمت الموافقة",
    "rejected" => "مرفوض"
];
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Purchase Requests</title>
    <link rel="stylesheet" href="frontend/style.css?v=8">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="manage-requests-page" dir="rtl">

<div class="topbar">
<div class="wrap requests-content">
        <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>إدارة طلبات الشراء</h2>
    </div>
        <div class="topbar-actions"><a href="index.php" class="btn btn-outline">رجوع</a></div>
    </div>
</div>

<div class="wrap">

    <h3>
        <i class="fa-solid fa-cart-shopping"></i>
       إدارة طلبات شراء الكتب
    </h3>

    <?php if (isset($_GET["result"])): ?>

        <?php if ($_GET["result"] === "success"): ?>
            <p class="empty">تم تحديث الطلب بنجاح.</p>

        <?php elseif ($_GET["result"] === "unavailable"): ?>
            <p class="empty">الكتاب لم يعد متاحًا للبيع.</p>

        <?php elseif ($_GET["result"] === "already_processed"): ?>
            <p class="empty">تم التعامل مع هذا الطلب من قبل.</p>

        <?php elseif ($_GET["result"] === "not_found"): ?>
            <p class="empty">الطلب غير موجود.</p>
        <?php endif; ?>

    <?php endif; ?>

    <?php if (count($requests) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>اسم الكتاب</th>
                    <th>المشتري</th>
                    <th>السعر</th>
                    <th>الرسالة</th>
                    <th>تاريخ الطلب</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($requests as $request): ?>

                <tr>
                    <td><?= $request["id"] ?></td>

                    <td><?= htmlspecialchars($request["title"]) ?></td>

                    <td><?= htmlspecialchars($request["buyer_name"]) ?></td>

                    <td><?= htmlspecialchars($request["price"]) ?></td>

                    <td><?= htmlspecialchars($request["message"] ?? "") ?></td>

                    <td><?= $request["created_at"] ?></td>

                    <td>
                        <?= $statusNames[$request["status"]] ?? $request["status"] ?>
                    </td>

                    <td>
                        <?php if ($request["status"] === "pending"): ?>

                            <form action="update_request.php" method="POST">

                                <input type="hidden" name="request_id"
                                       value="<?= $request["id"] ?>">

                                <button type="submit" name="action"
                                        value="accept" class="btn">
                                    موافقة
                                </button>

                                <button type="submit" name="action"
                                        value="reject" class="btn">
                                    رفض
                                </button>

                            </form>

                        <?php else: ?>

                            <span>تمت المعالجة</span>

                        <?php endif; ?>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    <?php else: ?>

        <div class="empty">
            لا توجد طلبات شراء حاليًا.
        </div>

    <?php endif; ?>

</div>

</body>
</html>