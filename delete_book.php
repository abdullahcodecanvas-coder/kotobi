<?php
session_start();
require "backend/db.php";
require "backend/auth.php";
requireAdmin();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
$stmt->execute([$id]);
header("Location: index.php");
exit;