<?php
$method = "GET";
$cache = "no-cache";
include "../../head.php";

// Fetch all foods
$query = "
    SELECT mi.id, mi.name, mi.description, mi.price, mi.categories_id, c.name AS category_name, mi.created_at
    FROM menu_items mi
    LEFT JOIN categories c ON mi.categories_id = c.id
    ORDER BY mi.created_at DESC
";

$result = $connect->query($query);

if (!$result) {
    respondBadRequest("Database error: " . $connect->error);
    exit;
}

$foods = [];

while ($row = $result->fetch_assoc()) {
    $foods[] = [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'description' => $row['description'],
        'price' => (float) $row['price'],
        'category_id' => (int) $row['categories_id'],
        'category_name' => $row['category_name'],
        'created_at' => $row['created_at'],
    ];
}

respondOK($foods, "Foods retrieved successfully.");
?>