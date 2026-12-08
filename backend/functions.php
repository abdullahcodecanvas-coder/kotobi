
<?php
function getAllBooks($pdo, $search = "", $category_id = 0) {
    $sql = "SELECT b.*, c.name AS cat, u.name AS seller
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