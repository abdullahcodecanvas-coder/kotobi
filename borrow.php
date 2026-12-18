<?php
session_start();
require __DIR__ . "/backend/db.php";
require __DIR__ . "/backend/functions.php";

if (!isset($_SESSION["user_id"])) {
    if (isAjax()) {
        requestReply(false, "لازم تسجّل دخول الأول", "", 401);
    }
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION["user_id"];
$book_id = (int)($_POST["book_id"] ?? 0);

if ($book_id <= 0) {
    requestReply(false, "الكتاب غير صحيح", "borrow_unavailable", 400);
}

$stmt = $pdo->prepare("SELECT id, user_id, status FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book || $book["status"] !== "available") {
    requestReply(false, "الكتاب ده مش متاح حاليًا", "borrow_unavailable", 409);
}

if ((int)$book["user_id"] === $user_id) {
    requestReply(false, "مينفعش تستعير كتابك انت", "borrow_own", 403);
}

$stmt = $pdo->prepare("
    SELECT id FROM loans
    WHERE book_id = ? AND user_id = ? AND status IN ('pending', 'approved')
");
$stmt->execute([$book_id, $user_id]);

if ($stmt->fetch()) {
    requestReply(false, "إنت بعتّ طلب استعارة للكتاب ده قبل كده", "borrow_exists", 409);
}

$stmt = $pdo->prepare("INSERT INTO loans (book_id, user_id, status) VALUES (?, ?, 'pending')");
$stmt->execute([$book_id, $user_id]);

requestReply(true, "تم إرسال طلب الاستعارة بنجاح، هيجيلك رد أول ما الأدمن يوافق ✅", "borrow_ok");
