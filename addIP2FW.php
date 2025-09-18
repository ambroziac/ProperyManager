<?php

/**
 * @author ambrozie
 * @copyright 2024
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
include ("config/config.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    if (isset($_REQUEST['usr'])) {$usr=strtolower($_REQUEST['usr']);} else {$usr ='-';}
    if (isset($_REQUEST['pass'])) {$pass=strtolower($_REQUEST['pass']);} else {$pass ='-';}
    if (inet_pton($_REQUEST['ips']) == false) {die("this is not nice!");}
global $dbhost, $dbuser_ro, $dbpassword_ro, $database; 
// die($dbhost. $dbuser_ro. $dbpassword_ro. $database);
    $conn = new mysqli($dbhost, $dbuser_ro, $dbpassword_ro, $database);
// check connection
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
$usr = $conn->real_escape_string($usr);
$pass = $conn->real_escape_string($pass);

if (!(strlen(trim($usr))>3 and strlen(trim($pass)) >3)) {die("password too short");}

    $SQL = "SELECT id,pass from users where del=0 and LCASE(user)='$usr' or LCASE(email)='$user' ";

    $stmt=$conn->query($SQL);


//     var_dump($stmt->num_rows);
//    $res = $stmt->get_result();
     
    if ($stmt === false) {
        die('Wrong SQL: ' . $sql . ' Error: ' . $conn->error);
    } else {
//        var_dump($stmt->num_rows);
      if ($stmt->num_rows >= 1) {
        $row = $stmt->fetch_assoc();
        $rez = $row['pass'];
        $userid=$row['id'];
        $stmt->free();
        $conn->close();
        // die(password_hash($pass, PASSWORD_DEFAULT));
        if (password_verify($pass,$rez)) {   


            echo "Validation ok!";
           $aff= runQueryAffected("INSERT INTO `llm_fwips` (`del`, `ip`, `comment`,  `autoTool`,`user_id`) VALUES ( '0', '{$_REQUEST['ips']}', 'automatic tool',  '1',$userid);");
           if ($aff==0) {
            
            die("<h1>REJECT!!!</h1>");} 

           else {
                            // Get the current URL
                $currentUrl = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

                // Remove everything from the last '/' to the end
                $redirectUrl = preg_replace("/\/[^\/]*$/", "", $currentUrl);

                // Perform the redirection
                header("Location: $redirectUrl", true, 301);
                exit(); // Ensure no further code execution

            
            
            die("<h1>Welcome</h1>");}
        }
        else {die ("Invalid password");}
        } else {die("ERROR");}
//        $rs1->free();
//        $conn->close();
    }


    
    die();
}
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Firewall add IP</title>
        <meta name="description" content="">
        <meta name="author" content="">
        <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.1/jquery.js"></script> -->
        <script src="js/library/jquery.js"></script>
        <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css" rel="stylesheet">
        <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script>
        <!-- Le styles -->


        <style>
            .form-signin
            {
                max-width: 330px;
                padding: 15px;
                margin: 0 auto;
            }
            .form-signin .form-signin-heading, .form-signin .checkbox
            {
                margin-bottom: 10px;
            }
            .form-signin .checkbox
            {
                font-weight: normal;
            }
            .form-signin .form-control
            {
                position: relative;
                font-size: 16px;
                height: auto;
                padding: 10px;
                -webkit-box-sizing: border-box;
                -moz-box-sizing: border-box;
                box-sizing: border-box;
            }
            .form-signin .form-control:focus
            {
                z-index: 2;
            }
            .form-signin input[type="text"]
            {
                margin-bottom: -1px;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
            }
            .form-signin input[type="password"]
            {
                margin-bottom: 10px;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
            .account-wall
            {
                margin-top: 20px;
                padding: 40px 0px 20px 0px;
                background-color: #f7f7f7;
                -moz-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
                -webkit-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
                box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
            }
            .login-title
            {
                color: #555;
                font-size: 18px;
                font-weight: 400;
                display: block;
            }
            .profile-img
            {
                width: 96px;
                height: 96px;
                margin: 0 auto 10px;
                display: block;
                -moz-border-radius: 50%;
                -webkit-border-radius: 50%;
                border-radius: 50%;
            }
            .need-help
            {
                margin-top: 10px;
            }
            .new-account
            {
                display: block;
                margin-top: 10px;
            }        
        </style>

    </head>
    <body>

        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-4 col-md-offset-4">
                    <h1 class="text-center login-title">
                        <?php
                        
                        $yourIP = get_ip_address();
                        echo "<h1>Hi !!! $yourIP </h1> <br />"
                        . "I'm going to add you in our firewall<br>"
                        . "but you have to input our magic words<br>";
                        ?>
                    </h1>
                    <div class="account-wall">
                        <img class="profile-img" src="http://upload.wikimedia.org/wikipedia/commons/7/7e/AnonymousChe.jpg"
                             alt="">
                        <form class="form-signin" method="post">
                            <input type="hidden" name="ips" value="<?php echo $yourIP; ?>">
                            <input type="text" name="usr" class="form-control" placeholder="Username" required autofocus>
                            <input type="password" name="pass" class="form-control" placeholder="Password" required>
                            <button class="btn btn-lg btn-primary btn-block" type="submit">
                                Add Me !!!</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
