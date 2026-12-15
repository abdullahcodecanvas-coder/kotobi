<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isAdmin() {
    return ($_SESSION["role"] ?? "") === "admin";
}

function requireAdmin() {
    if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
    if (!isAdmin()) { http_response_code(403); exit("مسموح للأدمن بس"); }
}