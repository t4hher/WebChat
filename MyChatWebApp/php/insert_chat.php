<?php
// this code to send messages (insert to database)

session_start();

if(isset($_SESSION["unique_id"])){ // check if the user is logged in
    
    include_once("db.php");

    $outgoing_id=$_POST["outgoing_id"];
    $incoming_id=$_POST["incoming_id"];
    $message=$_POST["message"];

    if(!empty($message)){
        $insertMsg=$db->prepare("INSERT INTO messages (incoming_msg_id,outgoing_msg_id,msg) VALUES(?,?,?)");
        $insertMsg->execute([$incoming_id,$outgoing_id,$message]);
    }
}else{      // if the user isn't logged in he'll be redirected to login page
    header("location: ../login.php");
}
?>