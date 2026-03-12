<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

if(
    isset($_POST['firstname']) &&
    isset($_POST['surname']) &&
    isset($_POST['password']) &&
    isset($_POST['email']) &&
    isset($_POST['phone'])
){

    $firstname  = cleanme($_POST['firstname']);
    $surname    = cleanme($_POST['surname']);
    $password   = cleanme($_POST['password']);
    $email      = cleanme($_POST['email']);
    $phone      = cleanme($_POST['phone']);

    // Validation
    if(
        input_is_invalid($firstname) ||
        input_is_invalid($surname) ||
        input_is_invalid($password) ||
        input_is_invalid($email) ||
        input_is_invalid($phone)
    ){
        respondBadRequest("All fields are required.");
        exit;
    }

    // Firstname length
    if(strlen($firstname) < 3){
        respondBadRequest("First name must be at least 3 characters.");
        exit;
    }

    // Surname length
    if(strlen($surname) < 3){
        respondBadRequest("Surname must be at least 3 characters.");
        exit;
    }

    // Password length
    if(strlen($password) < 6){
        respondBadRequest("Password must be at least 6 characters.");
        exit;
    }

    // Validate email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        respondBadRequest("Invalid email format.");
        exit;
    }

    // Phone must be numeric
    if(!is_numeric($phone)){
        respondBadRequest("Phone number must be numeric.");
        exit;
    }

    // Phone must be 11 digits
    if(strlen($phone) != 11){
        respondBadRequest("Phone number must be exactly 11 digits.");
        exit;
    }

    // Check if email already exists
    $checkUser = $connect->prepare("SELECT id FROM users WHERE email = ?");
    $checkUser->bind_param("s", $email);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if($result->num_rows > 0){
        respondBadRequest("Email already exists.");
        exit;
    }

       // Insert users (AUTO_INCREMENT id)

       $createProfile = $connect->prepare("
    INSERT INTO users (firstname, surname, password, email, phone, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, NOW(), NOW())
");

if(!$createProfile){
    die("Prepare failed: " . $connect->error);
}

$createProfile->bind_param("sssss", $firstname, $surname, $password, $email, $phone);
$createProfile->execute();

    if($createProfile->affected_rows > 0){
        respondOK([], "Profile created successfully");
    } else {
        respondBadRequest("Profile creation failed.");
    }

}else{
    respondBadRequest("Invalid request. All fields are required.");
}
?>

