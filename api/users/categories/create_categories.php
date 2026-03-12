<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if (isset($_POST['name']) && isset($_POST['description'])) {

    $name = cleanme($_POST['name']);
    $description = cleanme($_POST['description']); 

    // Validate name
    if (input_is_invalid($name)) {
        respondBadRequest("Category name is required.");
        exit;
    }
     // Validate description
    if (input_is_invalid($description)) {
        respondBadRequest("Category description is required.");
        exit;
    }

    if (strlen($name) < 3) {
        respondBadRequest("Category name must be at least 3 characters.");
        exit;
    }

    if (strlen($description) < 3) {
        respondBadRequest("Category description must be at least 3 characters.");
        exit;
    }

    // STEP 1: Check if category already exists
    $checkCategories = $connect->prepare("SELECT * FROM categories WHERE name = ?");
    $checkCategories->bind_param("s", $name);
    $checkCategories->execute();
    $result = $checkCategories->get_result();

    if ($result->num_rows > 0) {
        respondBadRequest("Category already exists.");
        exit;
    }

   $createCategories = $connect->prepare("
        INSERT INTO categories (name, description, created_at, updated_at)
        VALUES (?, ?, NOW(), NOW())
    ");

    if (!$createCategories) {
        respondBadRequest("Database error.");
    }

    $createCategories->bind_param("ss", $name, $description);
    $createCategories->execute();

    if ($createCategories->affected_rows > 0) {

        respondOK([], "Category created successfully.");

    } else {

        respondBadRequest("Category creation failed.");

    }

} else {

    respondBadRequest("Invalid request. Category name and category description is required.");

}
?>