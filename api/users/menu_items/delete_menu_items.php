<?php
$method = "POST";
$cache = "no-cache";
include "../../head.php";

// Expecting 'food_id' in POST
if (isset($_POST['menu_items_id'])) {
    $menu_items_id = cleanme($_POST['menu_items_id']);

    // Validate input
    if ($menu_items_id <= 0) {
        respondBadRequest("Invalid food ID.");
        exit;
    }

    // STEP 1: Check if food exists
    $checkFood = $connect->prepare("SELECT id FROM menu_items WHERE id = ?");
    if (!$checkFood) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }
    $checkFood->bind_param("i", $menu_items_id);
    $checkFood->execute();
    $checkFood->store_result();

    if ($checkFood->num_rows == 0) {
        respondBadRequest("Food not found.");
        exit;
    }

    // STEP 2: Delete the food
    $deleteFood = $connect->prepare("DELETE FROM menu_items WHERE id = ?");
    if (!$deleteFood) {
        respondBadRequest("Database error: " . $connect->error);
        exit;
    }
    $deleteFood->bind_param("i", $menu_items_id);
    $deleteFood->execute();

    if ($deleteFood->affected_rows > 0) {
        respondOK([], "Food deleted successfully.");
    } else {
        respondBadRequest("Failed to delete food.");
    }

} else {
    respondBadRequest("Food ID is required to delete a food item.");
}
?>