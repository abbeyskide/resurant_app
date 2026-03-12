<?php
$method = "POST";
$cache = "no-cache";
include "../../head.php";

// Expecting 'food_id' as a GET parameter
if (isset($_POST['menu_items_id'])) {
    $menu_items_id = cleanme($_POST['menu_items_id']);

    if ($menu_items_id <= 0) {
        respondBadRequest("Invalid food ID.");
        exit;
    }

    // Fetch the food item
    $query = "
        SELECT mi.id, mi.name, mi.description, mi.price, mi.categories_id, c.name AS category_name, mi.created_at
        FROM menu_items mi
        LEFT JOIN categories c ON mi.categories_id = c.id
        WHERE mi.id = ?
        LIMIT 1
    ";

    $stmt = $connect->prepare($query);
    if (!$stmt) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }

    $stmt->bind_param("i", $menu_items_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        respondBadRequest("Food not found.");
        exit;
    }

    $menu_items = $result->fetch_assoc();
    $menu_items_data = [
        'id' => (int) $menu_items['id'],
        'name' => $menu_items['name'],
        'description' => $menu_items['description'],
        'price' => (float) $menu_items['price'],
        'category_id' => (int) $menu_items['categories_id'],
        'category_name' => $menu_items['category_name'],
        'created_at' => $menu_items['created_at'],
    ];

    respondOK($menu_items_data, "Food retrieved successfully.");

} else {
    respondBadRequest("Menu items ID is required.");
}
?>