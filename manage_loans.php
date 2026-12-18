<?php
session_start();

require "backend/db.php";
require "backend/auth.php";

requireAdmin();

$stmt = $pdo->query("
    SELECT loans.*,
           books.title AS book_title,
           users.name AS user_name
    FROM loans
    JOIN books ON books.id = loans.book_id
    JOIN users ON users.id = loans.user_id
    ORDER BY loans.requested_at DESC
");

$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة طلبات الاستعارة</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="frontend/style.css?v=8">
</head>

<body>

<div class="topbar">
    <div class="wrap">
        <div class="brand">
      <i class="fa-solid fa-book-open"></i>
      <h2>إدارة طلبات الاستعارة</h2>
    </div>
        <div class="topbar-actions"><a href="index.php" class="btn btn-outline">رجوع</a></div>
    </div>
</div>

<div class="wrap">

    <?php if (isset($_GET["result"])): ?>

        <?php if ($_GET["result"] === "success"): ?>
            <p class="badge badge-available">
                تم تحديث طلب الاستعارة بنجاح.
            </p>

        <?php elseif ($_GET["result"] === "already_borrowed"): ?>
            <p class="badge badge-pending">
                لا يمكن الموافقة، الكتاب تمت استعارته بالفعل.
            </p>

        <?php elseif ($_GET["result"] === "not_found"): ?>
            <p class="badge badge-pending">
                الطلب غير موجود أو تم التعامل معه مسبقًا.
            </p>
        <?php endif; ?>

    <?php endif; ?>

    <h3>طلبات الاستعارة</h3>

    <?php if (!$loans): ?>

        <p class="empty">لا توجد طلبات استعارة حاليًا.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>الكتاب</th>
                    <th>المستخدم</th>
                    <th>تاريخ الطلب</th>
                    <th>موعد الإرجاع</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($loans as $loan): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($loan["book_title"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($loan["user_name"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($loan["requested_at"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($loan["due_date"] ?? "—") ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($loan["status"]) ?>
                        </td>

                        <td>

                            <?php if ($loan["status"] === "pending"): ?>

                                <form action="update_loan.php" method="POST">

                                    <input type="hidden" name="loan_id"
                                           value="<?= (int)$loan["id"] ?>">

                                    <button name="action" value="approve"
                                            class="btn">
                                        موافقة
                                    </button>

                                    <button name="action" value="reject"
                                            class="btn btn-outline">
                                        رفض
                                    </button>

                                </form>

                            <?php elseif ($loan["status"] === "approved"): ?>

                                <form action="update_loan.php" method="POST">

                                    <input type="hidden" name="loan_id"
                                           value="<?= (int)$loan["id"] ?>">

                                    <button name="action" value="return"
                                            class="btn">
                                        تأكيد الإرجاع
                                    </button>

                                </form>

                            <?php else: ?>

                                لا يوجد إجراء

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

</div>

</body>
</html>