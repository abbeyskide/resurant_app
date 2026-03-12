<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if (isset($_POST['categories_id']) && isset($_POST['name']) && isset($_POST['description'])) {

    $categories_id = cleanme($_POST['categories_id']);
    $name = cleanme($_POST['name']);
    $description = cleanme($_POST['description']);

    // Validate ID
    if (input_is_invalid($categories_id)) {
        respondBadRequest("Category ID is required.");
        exit;
    }

    if (!is_numeric($categories_id)) {
        respondBadRequest("Category ID must be numeric.");
        exit;
    }

    // Validate Name
    if (input_is_invalid($name)) {
        respondBadRequest("Category name is required.");
        exit;
    }

    if (strlen($name) < 3) {
        respondBadRequest("Category name must be at least 3 characters.");
        exit;
    }

    // Validate Description
    if (input_is_invalid($description)) {
        respondBadRequest("Category description is required.");
        exit;
    }

    if (strlen($description) < 3) {
        respondBadRequest("Category description must be at least 3 characters.");
        exit;
    }

    // STEP 1: Check if category exists
    $checkCategory = $connect->prepare("SELECT id FROM categories WHERE id = ?");
    $checkCategory->bind_param("i", $categories_id);
    $checkCategory->execute();
    $result = $checkCategory->get_result();

    if ($result->num_rows == 0) {
        respondBadRequest("Category not found.");
        exit;
    }

    // STEP 2: Check duplicate name (excluding current ID)
    $checkDuplicate = $connect->prepare(
        "SELECT id FROM categories WHERE name = ? AND id != ?"
    );
    $checkDuplicate->bind_param("si", $name, $categories_id);
    $checkDuplicate->execute();
    $duplicateResult = $checkDuplicate->get_result();

    if ($duplicateResult->num_rows > 0) {
        respondBadRequest("Another category with this name already exists.");
        exit;
    }

    // STEP 3: Update category
    $updateCategory = $connect->prepare("
        UPDATE categories 
        SET name = ?, description = ?, updated_at = NOW()
        WHERE id = ?
    ");

    if (!$updateCategory) {
        respondBadRequest("Database error.");
    }

    $updateCategory->bind_param("ssi", $name, $description, $categories_id);
    $updateCategory->execute();

    if ($updateCategory->affected_rows > 0) {

        respondOK([], "Category updated successfully.");

    } else {

        respondBadRequest("No changes made or update failed.");

    }

} else {

    respondBadRequest("Invalid request. ID, name and description are required.");

}
?>