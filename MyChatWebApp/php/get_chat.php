<?php
// this code to show the messages between the sender and the reciever

session_start();

if(isset($_SESSION["unique_id"])){ // check if the user is logged in

    include_once("db.php");

    $outgoing_id=$_POST["outgoing_id"];
    $incoming_id=$_POST["incoming_id"];

    $output="";

    // this request to get the messages between the sender and the reciever
    $getMsgs=$db->prepare("SELECT * FROM messages 
                        JOIN users ON users.unique_id=messages.outgoing_msg_id
                        WHERE (outgoing_msg_id=? AND incoming_msg_id=?) 
                        OR (outgoing_msg_id=? AND incoming_msg_id=?) 
                        ORDER BY msg_id ASC");
    $getMsgs->execute([$outgoing_id,$incoming_id,$incoming_id,$outgoing_id]);

    if($getMsgs->rowCount()>0){ // check the messages between the sender and the reciever
        $msgs=$getMsgs->fetchAll(PDO::FETCH_ASSOC);

        foreach($msgs as $msg){
            if($msg["outgoing_msg_id"]==$outgoing_id){ 
                // if the message is sent
                $output.="<div class='chat outgoing'>
                            <div class='details'>
                                <p>".$msg["msg"]."</p>
                            </div>
                        </div>";
                        
            }else{          // if the message is recieved
                $output.="<div class='chat incoming'>
                            <img src='php/images/".$msg["img"]."'>
                            <div class='details'>
                                <p>".$msg["msg"]."</p>
                            </div>
                        </div>";
            }
        }
        echo $output;
    }else{          // no messages between the sender and the reciever

    }
}else{          // if the user isn't logged in he'll be redirected to login page
    header("location: ../login.php");
}
?>