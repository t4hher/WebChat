<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>MyChatWebApp - Sign In</title>
</head>
<body>
    <div class="wrapper">
        <section class="form login">
            <header>MyChatWebApp - Sign In</header>
            <form action="php/login.php" method="post">
                <div class="error-txt"></div>
                <div class="field input">
                    <label>Email Address</label>
                    <input type="text" name="email" placeholder="Enter your email">
                </div>
                <div class="field input">
                    <label>Password</label>
                    <input type="password" name="pass" placeholder="Enter your password">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="field button">
                    <input type="submit" value="Sign In">
                </div>
            </form>
            <div class="link">Don't have account? <a href="index.php">Register Now</a></div>
        </section>
    </div>
    <script>
        const pass=document.querySelector(".form .field input[type='password']");
        const togglebtn=document.querySelector(".form .field i");
        togglebtn.onclick=()=>{
            if(pass.type=="password"){pass.type="text";}else{pass.type="password";};
        }
    </script>
    <script src="js/login.js"></script>
</body>
</html>