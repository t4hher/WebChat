<?php
// logout feature

session_start();

include_once("db.php");

// check the required informations for logging out
if(isset($_SESSION["unique_id"]) && isset($_GET["user_id"])){
    $logout_id=$_GET["user_id"];
    $status="Offline now";

    // change the status to active now
    $sql=$db->prepare("UPDATE users SET status=? WHERE unique_id=?");
    if($sql->execute([$status,$logout_id])){
        // destroy session
        session_unset();
        session_destroy();

        // redirect to the login page
        header("location: ../login.php");
    }
}else{      // if the user isn't even logged in
    header("location: ../login.php");       // redirect to the login page
}
?>