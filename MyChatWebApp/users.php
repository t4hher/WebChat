<?php

session_start();

if(!isset($_SESSION["unique_id"])){             // check is the user logged in
    header("location: login.php");
    exit();
}

include_once("php/db.php");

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
    <title>MyChatWebApp - Home</title>
</head>
<body>
    <div class="wrapper">
        <section class="users">
            <header>
                <?php
                ?>
                <div class="content">
                    <img src="php/images/<?=$thisUser["img"]?>" alt="">
                    <div class="details">
                        <span><?=$thisUser["fname"]." ".$thisUser["lname"]?></span>
                        <p><?=$thisUser["status"]?></p>
                    </div>
                </div>
                <a href="php/logout.php?user_id=<?=$thisUser["unique_id"]?>" class="logout">Logout</a>
            </header>
            <div class="search">
                <span class="text">Select an user to start</span>
                <input type="text" placeholder="Search...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div class="users-list">
                
            </div>
        </section>
    </div>
    <script src="js/users.js"></script>
</body>
</html>