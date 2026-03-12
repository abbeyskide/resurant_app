<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if (isset($_POST['users_id']) && isset($_POST['password'])) {

    $users_id  = (cleanme($_POST['users_id']));
    $password = (cleanme($_POST['password']));

    // Validation
    if (input_is_invalid($users_id) || input_is_invalid($password)) {
        respondBadRequest("Users ID and password are required.");
        exit;
    }

    if (!is_numeric($users_id)) {
        respondBadRequest("Users ID must be numeric.");
        exit;
    }


    // Check if users exists

    $checkUser = $connect->prepare("SELECT * FROM users WHERE id = ?");
    $checkUser->bind_param("i", $users_id);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if ($result->num_rows == 0) {
        // User does not exist
        respondBadRequest("Users not found.");
        exit;
    }


       //STEP 2: Check password
    
    $checkPassword = $connect->prepare("SELECT * FROM users WHERE id = ? AND password = ?");
    $checkPassword->bind_param("is", $users_id, $password);
    $checkPassword->execute();
    $passwordResult = $checkPassword->get_result();

    if ($passwordResult->num_rows == 0) {
        // Password incorrect
        respondBadRequest("Incorrect password.");
        exit;
        
    }

    $accesstoken=getTokenToSendAPI($users_id);

    // Login successful
    respondOK( ['access_token'=>$accesstoken],"Login successful.");

} else {
    respondBadRequest("Invalid request. User ID and password are required.");
}
?>