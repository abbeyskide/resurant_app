<?php
$method="POST";
$cache="no-cache";
include "../../head.php";

// user id and password
if(isset($_POST['users_id'])){
      $users_id=cleanme($_POST['users_id']);
    //validation composer
    if(input_is_invalid($users_id) ){
        respondBadRequest("User ID is required");
    }else if(!is_numeric($users_id)){ 
        respondBadRequest("User ID must be numeric");
    }else{
        $getdataemail =  $connect->prepare("SELECT * FROM users where id=?"); 
        $getdataemail->bind_param("i",$users_id);
        $getdataemail->execute();
        $getresultemail = $getdataemail->get_result();
        if( $getresultemail->num_rows> 0){
          respondOK(["users_id"=>$users_id],"Logout successful");
        }else{ respondBadRequest("user not found"); } 
 }
}else{
   respondBadRequest("Invalid request. User ID is required.");
}
 
?>
