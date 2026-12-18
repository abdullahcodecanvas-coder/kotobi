<?php
session_start();

require "backend/db.php";
require "backend/auth.php";

requireAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_loans.php");
    exit;
}

$loan_id = (int)($_POST["loan_id"] ?? 0);
$action = $_POST["action"] ?? "";

if ($loan_id <= 0 || !in_array($action, ["approve", "reject", "return"])) {
    header("Location: manage_loans.php");
    exit;
}

try {
    $pdo->beginTransaction();

    if ($action === "return") {

        $stmt = $pdo->prepare("
            UPDATE loans
            SET status = 'returned',
                returned_at = NOW()
            WHERE id = ? AND status = 'approved'
        ");

        $stmt->execute([$loan_id]);

    } else {

        $stmt = $pdo->prepare("
            SELECT id, book_id
            FROM loans
            WHERE id = ? AND status = 'pending'
            FOR UPDATE
        ");

        $stmt->execute([$loan_id]);
        $loan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$loan) {
            $pdo->rollBack();
            header("Location: manage_loans.php?result=not_found");
            exit;
        }

        if ($action === "approve") {

            $stmt = $pdo->prepare("
                SELECT id FROM books
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->execute([$loan["book_id"]]);

            $stmt = $pdo->prepare("
                SELECT id FROM loans
                WHERE book_id = ?
                AND status = 'approved'
                LIMIT 1
            ");

            $stmt->execute([$loan["book_id"]]);

            if ($stmt->fetch()) {
                $pdo->rollBack();
                header("Location: manage_loans.php?result=already_borrowed");
                exit;
            }

            $stmt = $pdo->prepare("
                UPDATE loans
                SET status = 'approved',
                    borrowed_at = NOW(),
                    due_date = DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                WHERE id = ?
            ");

            $stmt->execute([$loan_id]);

        } else {

            $stmt = $pdo->prepare("
                UPDATE loans
                SET status = 'rejected'
                WHERE id = ?
            ");

            $stmt->execute([$loan_id]);
        }
    }

    $pdo->commit();

    header("Location: manage_loans.php?result=success");
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("حدث خطأ أثناء تحديث الطلب.");
}
