<?php
$method = "POST";
$cache = "no-cache";
include "../../head.php";

if (
    isset($_POST['categories_id']) &&
    isset($_POST['name']) &&
    isset($_POST['description']) &&
    isset($_POST['price'])
) {
    $categories_id = cleanme($_POST['categories_id']);
    $name =cleanme($_POST['name']);
    $description = cleanme($_POST['description']);
    $price = cleanme($_POST['price']);

    // Validate inputs
    if (input_is_invalid($name)) {
        respondBadRequest("Food name is required.");
        exit;
    }
    if (input_is_invalid($description)) {
        respondBadRequest("Food description is required.");
        exit;
    }
    if ($price <= 0) {
        respondBadRequest("Food price must be numeric and greater than 0.");
        exit;
    }
    if ($categories_id <= 0) {
        respondBadRequest("Category ID must be numeric and greater than 0.");
        exit;
    }
    if (strlen($name) < 3) {
        respondBadRequest("Food name must be at least 3 characters.");
        exit;
    }
    if (strlen($description) < 3) {
        respondBadRequest("Food description must be at least 3 characters.");
        exit;
    }

    // STEP 1: Check if category exists
    $checkCategories = $connect->prepare("SELECT id FROM categories WHERE id = ?");
    if (!$checkCategories) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }
    $checkCategories->bind_param("i", $categories_id);
    $checkCategories->execute();
    $checkCategories->store_result();

    if ($checkCategories->num_rows == 0) {
        respondBadRequest("Category does not exist.");
        exit;
    }

    // STEP 2: Check if food already exists in the same category
    $checkFood = $connect->prepare("SELECT id FROM menu_items WHERE name = ? AND categories_id = ?");
    if (!$checkFood) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }
    $checkFood->bind_param("si", $name, $categories_id);
    $checkFood->execute();
    $checkFood->store_result();

    if ($checkFood->num_rows > 0) {
        respondBadRequest("Food already exists in this category.");
        exit;
    }

    // STEP 3: Insert food
    $createFood = $connect->prepare("
        INSERT INTO menu_items (name, description, price, categories_id, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");

    if (!$createFood) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }

    $createFood->bind_param("ssdi", $name, $description, $price, $categories_id);
    $createFood->execute();

    if ($createFood->affected_rows > 0) {
        respondOK([], "Food added successfully.");
    } else {
        respondBadRequest("Food creation failed.");
    }

} else {
    respondBadRequest("Invalid request. Food name, description, price and category ID are required.");
}
?>