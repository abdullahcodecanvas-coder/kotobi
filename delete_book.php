ده delete_book.php:

<?php
session_start();
require "backend/db.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("DELETE FROM books WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);
header("Location: index.php");
exit;