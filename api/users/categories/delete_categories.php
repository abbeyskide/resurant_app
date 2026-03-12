<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if (isset($_POST['categories_id'])) {

    $categories_id = cleanme($_POST['categories_id']);

    // Validate ID
    if (input_is_invalid($categories_id)) {
        respondBadRequest("Category ID is required.");
        exit;
    }

    if (!is_numeric($categories_id)) {
        respondBadRequest("Category ID must be numeric.");
        exit;
    }

    // STEP 1: Check if category exists
    $checkCategory = $connect->prepare("SELECT id FROM categories WHERE id = ?");
    
    if (!$checkCategory) {
        respondBadRequest("Database error.");
        exit;
    }

    $checkCategory->bind_param("i", $categories_id);
    $checkCategory->execute();
    $result = $checkCategory->get_result();

    if ($result->num_rows == 0) {
        respondBadRequest("Category not found.");
        exit;
    }

    // STEP 2: Delete category
    $deleteCategory = $connect->prepare("DELETE FROM categories WHERE id = ?");

    if (!$deleteCategory) {
        respondBadRequest("Database error.");
        exit;
    }

    $deleteCategory->bind_param("i", $categories_id);
    $deleteCategory->execute();

    if ($deleteCategory->affected_rows > 0) {

        respondOK([], "Category deleted successfully.");

    } else {

        respondBadRequest("Category deletion failed.");

    }

} else {

    respondBadRequest("Invalid request. Category ID is required.");

}
?>