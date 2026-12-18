<?php
session_start();
require_once "backend/db.php";
require_once "backend/functions.php";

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

$buyer_id = (int)$_SESSION["user_id"];
$book_id  = (int)($_POST["book_id"] ?? 0);

if ($book_id <= 0) {
    requestReply(false, "الكتاب غير صحيح", "buy_unavailable", 400);
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT id, user_id, status FROM books WHERE id = ? FOR UPDATE");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book)                                  throw new Exception("unavailable");
    if ((int)$book["user_id"] === $buyer_id)     throw new Exception("own_book");
    if ($book["status"] !== "available")         throw new Exception("unavailable");

    $stmt = $pdo->prepare("
        SELECT id FROM requests
        WHERE book_id = ? AND buyer_id = ? AND status IN ('pending', 'accepted')
        LIMIT 1
    ");
    $stmt->execute([$book_id, $buyer_id]);
    if ($stmt->fetch()) throw new Exception("already_requested");

    $stmt = $pdo->prepare("INSERT INTO requests (book_id, buyer_id, message, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$book_id, $buyer_id, "Purchase request"]);

    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();

    $errors = [
        "own_book"          => ["مينفعش تشتري كتابك انت", 403],
        "already_requested" => ["إنت بعتّ طلب شراء للكتاب ده قبل كده", 409],
        "unavailable"       => ["الكتاب ده مش متاح للشراء حاليًا", 409],
    ];
    $key = $e->getMessage();
    if (!isset($errors[$key])) $key = "unavailable";
    requestReply(false, $errors[$key][0], "buy_" . $key, $errors[$key][1]);
}

requestReply(true, "تم إرسال طلب الشراء بنجاح، هيجيلك رد أول ما الأدمن يوافق ✅", "buy_ok");
