<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if(
    isset($_POST['users_id']) &&
    isset($_POST['total_amount']) &&
    isset($_POST['delivery_address'])
){

    $users_id = cleanme($_POST['users_id']);
    $total_amount = cleanme($_POST['total_amount']);
    $delivery_address = cleanme($_POST['delivery_address']);
    $status = isset($_POST['status']) ? cleanme($_POST['status']) : "completed";

    // Validate user id.
    if(input_is_invalid($users_id)){
        respondBadRequest("User ID is required.");
        exit;
    }

    if(!is_numeric($users_id)){
        respondBadRequest("User ID must be numeric.");
        exit;
    }

    // Validate total amount
    if(input_is_invalid($total_amount)){
        respondBadRequest("Total amount is required.");
        exit;
    }

    if(!is_numeric($total_amount) || $total_amount <= 0){
        respondBadRequest("Total amount must be numeric and greater than 0.");
        exit;
    }

    // Validate delivery address
    if(input_is_invalid($delivery_address)){
        respondBadRequest("Delivery address is required.");
        exit;
    }

    if(strlen($delivery_address) < 5){
        respondBadRequest("Delivery address must be at least 5 characters.");
        exit;
    }

    // Validate status
    $allowed_status = ["pending","confirmed","preparing","completed"];

    if(!in_array($status, $allowed_status)){
        respondBadRequest("Invalid order status.");
        exit;
    }

    // Generate order id
    $order_id = "ORD-" . strtoupper(uniqid());

    // Insert order
    $createOrder = $connect->prepare("
        INSERT INTO order
        (order_id, users_id, total_amount, delivery_address, status, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    if(!$createOrder){
        respondBadRequest("Database error: ".$connect->error);
        exit;
    }

    $createOrder->bind_param("sidss", $order_id, $users_id, $total_amount, $delivery_address, $status);
    $createOrder->execute();

    if($createOrder->affected_rows > 0){

        respondOK([], "Order created successfully.");

    }else{

        respondBadRequest("Order creation failed.");

    }

}else{

    respondBadRequest("User ID, total amount and delivery address are required.");

}
?>