<?php
require_once "backend/db.php";
require_once "backend/auth.php";

requireAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_requests.php");
    exit;
}

$request_id = (int)($_POST["request_id"] ?? 0);
$action = $_POST["action"] ?? "";

if ($request_id <= 0 || !in_array($action, ["accept", "reject"])) {
    header("Location: manage_requests.php");
    exit;
}

try {

    $pdo->beginTransaction();

    // Get request
    $stmt = $pdo->prepare("
        SELECT id, book_id, status
        FROM requests
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        throw new Exception("not_found");
    }

    if ($request["status"] !== "pending") {
        throw new Exception("already_processed");
    }

    // Lock the book
    $stmt = $pdo->prepare("
        SELECT id, status
        FROM books
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$request["book_id"]]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        throw new Exception("not_found");
    }

    if ($action === "accept") {

        if ($book["status"] !== "available") {
            throw new Exception("unavailable");
        }

        // Mark book as sold
        $stmt = $pdo->prepare("
            UPDATE books
            SET status = 'sold'
            WHERE id = ?
        ");

        $stmt->execute([$request["book_id"]]);

        // Accept request
        $stmt = $pdo->prepare("
            UPDATE requests
            SET status = 'accepted'
            WHERE id = ?
        ");

        $stmt->execute([$request_id]);

    } elseif ($action === "reject") {

        $stmt = $pdo->prepare("
            UPDATE requests
            SET status = 'rejected'
            WHERE id = ?
        ");

        $stmt->execute([$request_id]);
    }

    $pdo->commit();

    header("Location: manage_requests.php?result=success");
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    header("Location: manage_requests.php?result=" . $e->getMessage());
    exit;
}
