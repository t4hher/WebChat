<?php
session_start();

include_once("db.php");

$getUsers = $db->prepare("SELECT * FROM users WHERE unique_id != ?"); // Get users to chat with but you (you can't chat with yourself)
$getUsers->execute([$_SESSION["unique_id"]]);

$output="";

if($getUsers->rowCount()>0){ // If there are some users
    $users=$getUsers->fetchAll(PDO::FETCH_ASSOC);

    foreach($users as $user){
        $getLastMsg=$db->prepare("SELECT * FROM messages
                            WHERE (incoming_msg_id= ? OR outgoing_msg_id= ? ) 
                            AND (outgoing_msg_id= ? OR incoming_msg_id= ? )
                            ORDER BY msg_id DESC LIMIT 1"); // Get last message sent

        $getLastMsg->execute([$user["unique_id"],
                            $user["unique_id"],
                            $_SESSION["unique_id"],
                            $_SESSION["unique_id"]
        ]);


        if($getLastMsg->rowCount()>0){      // If we found the last message (Those two users already talk)
            $lastMsg=$getLastMsg->fetch(PDO::FETCH_ASSOC);              
            $resault=$lastMsg["msg"];

            if($lastMsg["outgoing_msg_id"]==$_SESSION["unique_id"]){ // If you are the sender
                $you="You: ";
            }else{           // If you are the reciever
                $you="";
            }

        }else{ // No past messages so there are no last message
            $resault="No messages available";
            $you="";
        }

        if(strlen($resault)>25){            // if the massage was long we cut it
            $displayedMsg=substr($resault,0,25)."...";
        }else{
            $displayedMsg=$resault;
        }
        
        if($user["status"]=="Offline now"){ // Check (Online/Offline)
            $isOffline="offline";
        }else{
            $isOffline="";
        }

        $output.= "<a href='chat.php?user_id=".$user["unique_id"]."'>
                    <div class='content'>
                        <img src='php/images/".$user["img"]."'>
                        <div class='details'>
                            <span>" .$user["fname"]." ".$user["lname"]."</span>
                            <p><b>".$you."</b>".$displayedMsg."</p>
                        </div>
                    </div>
                    <div class='status-dot ".$isOffline."'><i class='fas fa-circle'></i></div>
                </a>";
    }
}else{                  // No users to chat with
    $output = "No users available to chat with";
}
echo $output;
?>