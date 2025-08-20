<?php
// this code for the search feature

session_start();

include_once("db.php");

$searchValue=$_POST["searchValue"];         // get the search term
$sqlSearchValue = "%".$searchValue."%";         // just for the SQL request

// this SQl to get the users matched with the search term
$getSearchRslt = $db->prepare("SELECT * FROM users WHERE unique_id != ? AND (fname LIKE ? OR lname LIKE ?)");
$getSearchRslt->execute([$_SESSION["unique_id"],$sqlSearchValue, $sqlSearchValue]);

$output="";

if($getSearchRslt->rowCount()>0){ // if we found some users matched
    $searchUsrs=$getSearchRslt->fetchAll(PDO::FETCH_ASSOC);

    foreach($searchUsrs as $searchedUser){
         // SQL to get last message sent
        $getLastMsg=$db->prepare("SELECT * FROM messages
        WHERE (incoming_msg_id=?) OR (outgoing_msg_id=?) ORDER BY msg_id DESC LIMIT 1");
        $getLastMsg->execute([$searchedUser["unique_id"],$searchedUser["unique_id"]]);

        if($getLastMsg->rowCount()>0){      // If we found the last message (Those two users already talk)
            $LastMsg=$getLastMsg->fetch(PDO::FETCH_ASSOC);
            $resault=$LastMsg["msg"];

            if($LastMsg["outgoing_msg_id"]==$_SESSION["unique_id"]){    // If you are the sender
                $you="You: ";
            }else{              // If you are the reciever
                $you="";
            }
        }else{          // No past messages so there are no last message
            $resault="No messages available";
            $you="";
        }

        if(strlen($resault)>25){                // if the massage was long we cut it
            $txtMsg=substr($resault,0,25)."...";
        }else{
            $txtMsg=$resault;
        }

        if($searchedUser["status"]=="Offline now"){     // Check (Online/Offline)
            $isOffline="offline";
        }else{
            $isOffline="";
        }

        $output.= "<a href='chat.php?user_id=".$searchedUser["unique_id"]."'>
                    <div class='content'>
                        <img src='php/images/".$searchedUser["img"]."'>
                        <div class='details'>
                            <span>" .$searchedUser["fname"]." ".$searchedUser["lname"]."</span>
                            <p>".$you.$txtMsg."</p>
                        </div>
                    </div>
                    <div class='status-dot ".$isOffline."'><i class='fas fa-circle'></i></div>
                </a>";
    }
}else{
    $output = "No users found!";
}
echo $output;
?>