<?php
function getAllBooks($pdo, $search = "", $category_id = 0, $user_id = 0) {
    $uid = (int)$user_id;

    $sql = "SELECT b.*, c.name AS cat, u.name AS seller,

            (
                SELECT l.status
                FROM loans l
                WHERE l.book_id = b.id
                AND l.user_id = $uid
                AND l.status IN ('pending', 'approved')
                ORDER BY l.id DESC
                LIMIT 1
            ) AS my_loan_status,

            (
                SELECT r.status
                FROM requests r
                WHERE r.book_id = b.id
                AND r.buyer_id = $uid
                AND r.status = 'pending'
                ORDER BY r.id DESC
                LIMIT 1
            ) AS my_request_status,

            (
                SELECT l.status
                FROM loans l
                WHERE l.book_id = b.id
                AND l.status IN ('pending', 'approved')
                ORDER BY l.id DESC
                LIMIT 1
            ) AS loan_status,

            (
                SELECT r.status
                FROM requests r
                WHERE r.book_id = b.id
                AND r.status = 'pending'
                ORDER BY r.id DESC
                LIMIT 1
            ) AS request_status

            FROM books b
            JOIN categories c ON c.id = b.category_id
            JOIN users u ON u.id = b.user_id
            WHERE 1=1";

    $params = [];

    if ($search !== "") {
        $sql .= " AND (b.title LIKE ? OR b.author LIKE ?)";
        $params[] = "%" . $search . "%";
        $params[] = "%" . $search . "%";
    }

    if ($category_id > 0) {
        $sql .= " AND b.category_id = ?";
        $params[] = $category_id;
    }

    $sql .= " ORDER BY b.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBook($pdo, $id) {
    $stmt = $pdo->prepare("SELECT b.*, c.name AS cat, u.name AS seller
                           FROM books b
                           JOIN categories c ON c.id = b.category_id
                           JOIN users u ON u.id = b.user_id
                           WHERE b.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getCategories($pdo) {
    return $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
}

/* ===== ردود طلبات الاستعارة والشراء (AJAX أو عادي) ===== */
function isAjax() {
    return ($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") === "fetch";
}

function requestReply($ok, $message, $notice, $status = 200) {
    if (isAjax()) {
        http_response_code($status);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(["ok" => $ok, "message" => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header("Location: index.php?notice=" . urlencode($notice));
    exit;
}
