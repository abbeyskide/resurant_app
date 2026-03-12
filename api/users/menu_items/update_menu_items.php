<?php
$method = "POST";
$cache = "no-cache";
include "../../head.php";

// Required fields
if (isset($_POST['menu_items_id'])) {

    $menu_items_id = cleanme($_POST['menu_items_id']);
    $name = isset($_POST['name']) ? trim(cleanme($_POST['name'])) : null;
    $description = isset($_POST['description']) ? trim(cleanme($_POST['description'])) : null;
    $price = isset($_POST['price']) ? cleanme($_POST['price']) : null;
    $categories_id = isset($_POST['categories_id']) ? cleanme($_POST['categories_id']) : null;

    // Validate menu_items_id
    if (input_is_invalid($menu_items_id) || !is_numeric($menu_items_id) || $menu_items_id <= 0) {
        respondBadRequest("Invalid menu item ID.");
        exit;
    }

    // STEP 1: Check if menu item exists
    $checkMenuitems = $connect->prepare("SELECT id, categories_id FROM menu_items WHERE id = ?");
    $checkMenuitems->bind_param("i", $menu_items_id);
    $checkMenuitems->execute();
    $result = $checkMenuitems->get_result();

    if ($result->num_rows == 0) {
        respondBadRequest("Menu item not found.");
        exit;
    }

    $existingItem = $result->fetch_assoc();

    // Prepare dynamic update fields
    $fields = [];
    $params = [];
    $types = "";

    // Name validation
    if ($name !== null) {
        if (strlen($name) < 3) {
            respondBadRequest("Menu item name must be at least 3 characters.");
            exit;
        }

        // Check duplicate name in same category
        $categoryToCheck = $categories_id !== null ? $categories_id : $existingItem['categories_id'];
        $checkDuplicate = $connect->prepare("SELECT id FROM menu_items WHERE name = ? AND categories_id = ? AND id != ?");
        $checkDuplicate->bind_param("sii", $name, $categoryToCheck, $menu_items_id);
        $checkDuplicate->execute();
        $dupResult = $checkDuplicate->get_result();
        if ($dupResult->num_rows > 0) {
            respondBadRequest("Another menu item with this name exists in the same category.");
            exit;
        }

        $fields[] = "name = ?";
        $types .= "s";
        $params[] = $name;
    }

    // Description validation
    if ($description !== null) {
        if (strlen($description) < 3) {
            respondBadRequest("Menu item description must be at least 3 characters.");
            exit;
        }
        $fields[] = "description = ?";
        $types .= "s";
        $params[] = $description;
    }

    // Price validation
    if ($price !== null) {
        if (!is_numeric($price) || $price <= 0) {
            respondBadRequest("Menu item price must be numeric and greater than 0.");
            exit;
        }
        $fields[] = "price = ?";
        $types .= "d";
        $params[] = (float)$price;
    }

    // Categories validation
    if ($categories_id !== null) {
        if (!is_numeric($categories_id) || $categories_id <= 0) {
            respondBadRequest("Category ID must be numeric and greater than 0.");
            exit;
        }

        // Check if category exists
        $checkCategory = $connect->prepare("SELECT id FROM categories WHERE id = ?");
        $checkCategory->bind_param("i", $categories_id);
        $checkCategory->execute();
        $catResult = $checkCategory->get_result();
        if ($catResult->num_rows == 0) {
            respondBadRequest("Category not found.");
            exit;
        }

        $fields[] = "categories_id = ?";
        $types .= "i";
        $params[] = (int)$categories_id;
    }

    if (empty($fields)) {
        respondBadRequest("No fields provided to update.");
        exit;
    }

    // Always update timestamp
    $fields[] = "updated_at = NOW()";

    // Build dynamic query
    $query = "UPDATE menu_items SET " . implode(", ", $fields) . " WHERE id = ?";
    $types .= "i";
    $params[] = $menu_items_id;

    $updateMenuitems = $connect->prepare($query);
    if (!$updateMenuitems) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }

    $updateMenuitems->bind_param($types, ...$params);
    $updateMenuitems->execute();

    if ($updateMenuitems->affected_rows > 0) {
        respondOK([], "Menu item updated successfully.");
    } else {
        respondBadRequest("No changes made or update failed.");
    }

} else {
    respondBadRequest("Menu item ID is required.");
}
?>