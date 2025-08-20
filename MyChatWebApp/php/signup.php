<?php
// code for signing up (create new user)

session_start();

include_once("db.php");

// get all inputs fields
$fname=$_POST["fname"];
$lname=$_POST["lname"];
$email=$_POST["email"];
$pass=$_POST["pass"];
$image=$_FILES["image"];

if(!empty($fname) && !empty($lname) && !empty($email) && !empty($pass)){ // check that all fields are not empty
    if(filter_var($email,FILTER_VALIDATE_EMAIL)){                   // check email

        $isEmailExist=$db->prepare("SELECT email FROM users WHERE email=?");
        $isEmailExist->execute([$email]);

        if($isEmailExist->rowCount()>0){            // check if the email already exist
            echo "$email - Already exist";

        }else{
            if(isset($_FILES["image"])){                // check the image file
                // get image file properties
                $img_name=$_FILES["image"]["name"];
                $img_type=$_FILES["image"]["type"];
                $tmp_name=$_FILES["image"]["tmp_name"];

                // get image extension
                $img_explode=explode(".",$img_name);
                $img_ext=end($img_explode);

                $extensions=["png","jpeg","jpg"];

                if(in_array($img_ext,$extensions)){ // check extension is jpg or jpeg or png

                    $time=time();
                    $new_img_name=$time.$img_name; // to avoid images with the same name

                    if(move_uploaded_file($tmp_name,"images/".$new_img_name)){ // move image to another file

                        $status="Active now";
                        $random_id = random_int(100000, 999999999); // generate unique ID

                        // create new account
                        $createUser=$db->prepare("INSERT INTO users(unique_id,fname,lname,email,password,img,status) VALUES (?,?,?,?,?,?,?)");
                        $createUser->execute([$random_id,$fname,$lname,$email,$pass,$new_img_name,$status]);

                        if($createUser){            // check is the account created
                            $checkUser=$db->prepare("SELECT * FROM users WHERE email=?");
                            $checkUser->execute([$email]);

                            if($checkUser->rowCount()>0){
                                $user=$checkUser->fetch(PDO::FETCH_ASSOC);
                                $_SESSION["unique_id"]=$user["unique_id"];
                                echo "Success!";
                            }
                        }
                    }
                }else{                          // if image's extension not valide
                    echo "Please select an image file - png, jpeg, jpg";
                }
            }else{                              // if no image is uploaded
                echo "Please select a picture";
            }
        }
    }else{                           // if email isn't valide
        echo "$email - Isn't valide";
    }
}else{                              // if one of the fields is empty
    echo "All fields are required";
}
?>