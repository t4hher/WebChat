<?php
// login feature

session_start();

include_once("db.php");

// get all inputs fields
$email=$_POST["email"];
$pass=$_POST["pass"];

if(!empty($email) && !empty($pass)){        // check that all fields are not empty
    // select user matched with the login informations
    $getUser=$db->prepare("SELECT * FROM users WHERE email=? AND password=?");
    $getUser->execute([$email,$pass]);

    if($getUser->rowCount()>0){             // if the login informayions are corrects
        $user=$getUser->fetch(PDO::FETCH_ASSOC);
        $status="Active now"; 

        // change the status to active now
        $sql1=$db->prepare("UPDATE users SET status=? WHERE unique_id=?");
        if($sql1->execute([$status,$user["unique_id"]])){
            $_SESSION["unique_id"]=$user["unique_id"];
            echo "Success!";
        }
        
    }else{                          // if the login informayions are incorrects
        echo "Email or password is incorrect!";
    }
}else{
    echo "All fields are required!";
}
?>