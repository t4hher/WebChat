<?php
session_start();

if(!isset($_SESSION["unique_id"])){         // check is the user logged in
    header("location: login.php");
    exit();
}
include_once("php/db.php");

$user_id=$_GET["user_id"];

// get the selected user to chat
$getUser=$db->prepare("SELECT * FROM users WHERE unique_id=?");
$getUser->execute([$user_id]);
if($getUser->rowCount()>0){
    $user=$getUser->fetch(PDO::FETCH_ASSOC);
}

// get the actual user
$getThisUser=$db->prepare("SELECT * FROM users WHERE unique_id=?");
$getThisUser->execute([$_SESSION["unique_id"]]);
if($getThisUser->rowCount()>0){
    $thisUser=$getThisUser->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>MyChatWebApp - Chat With <?=$user["fname"]." ".$user["lname"]?></title>
</head>
<body>
    
    <div class="wrapper">
        <section class="chat-area">
            <header>
                <a href="users.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
                <img src="php/images/<?=$user["img"]?>" alt="">
                    <div class="details">
                        <span><?=$user["fname"]." ".$user["lname"]?></span>
                        <p><?=$user["status"]?></p>
                    </div>
            </header>
            <div class="chat-box">
                
            </div>
            <form action="" class="typing-area">
                <input type="text" name="message" class="input-field" placeholder="Type..." autocomplete="off">
                <input type="hidden" name="outgoing_id" value="<?=$_SESSION["unique_id"]?>">
                <input type="hidden" name="incoming_id" value="<?=$user_id?>">
                <button><i class="fab fa-telegram-plane"></i></button>
            </form>
        </section>
    </div>
    <script src="js/chat.js"></script>
</body>
</html>