<?php

/**
* @author ambrozie
* @copyright 2024
*/

// if userid exits in the session route to main
// else display the page

error_reporting( E_ALL );
ini_set( 'display_errors', 1 );
include ( 'config/config.php' );

if ( !isset( $_SESSION ) ) {
    session_start();
}
if ( isset( $_SESSION[ 'userid' ] ) ) {
    header( "Location: $startpage" ) ;
}
$sError = '';

if ( $_SERVER[ 'REQUEST_METHOD' ] === 'POST' ) {

    if ( isset( $_REQUEST[ 'usr' ] ) ) {
        $usr = strtolower( $_REQUEST[ 'usr' ] );
    } else {
        $usr = '-';
    }
    if ( isset( $_REQUEST[ 'pass' ] ) ) {
        $pass = trim(strtolower( $_REQUEST[ 'pass' ] ));
    } else {
        $pass = '-';
    }

    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    $conn = new mysqli( $dbhost, $dbuser_ro, $dbpassword_ro, $database );
    // check connection
    if ( $conn->connect_error ) {
        die( 'Database connection failed: ' . $conn->connect_error );
    }
    $usr = $conn->real_escape_string( $usr );
    $pass = trim($pass) ;

    if ( !( strlen( trim( $usr ) )>3 and strlen( trim( $pass ) ) >3 ) ) {
        $sError = 'password too short' ;
    } else {
        $sfield= (isContain($usr,'@')==false)?'user':'email';
        $SQL = "SELECT id,pass,user from users where del=0 and LCASE($sfield)='$usr' ";
        $stmt = $conn->query( $SQL );

        if ( $stmt === false ) {
            die( 'Wrong SQL: ' . $sql . ' Error: ' . $conn->error );
        } else {

            if ( $stmt->num_rows >= 1 ) {
                $row = $stmt->fetch_assoc();
                $rez = trim($row[ 'pass']);
                $userid = $row[ 'id' ];
                $stmt->free();
                $conn->close();
                // echo $userid."<br>". $pass."<br>". $rez;
                //  die( password_hash( $pass, PASSWORD_DEFAULT ) );
                if ( password_verify( $pass, $rez ) ) {
                    // set session user
                    $_SESSION[ 'userid' ] = $userid;
                    $_SESSION[ 'UserName' ] =  $row[ 'user' ];
                    header( "Location: $startpage" ) ;

                } else {
                    $sError = 'Invalid password' ;
                }
            } else {
                die( 'ERROR' );
            }
        }

        //die();
    }
}
?>
<!DOCTYPE html>
<html lang = 'en'>
<head>
<meta charset = 'utf-8'>
<title>LLM Login</title>
<meta name = 'description' content = ''>
<meta name = 'author' content = 'InfoData'>
<script src = 'js/library/jquery.js'></script>
<link href = '//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css' rel = 'stylesheet'>
<script src = '//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js'></script>
<link href="main/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="main/css/home-main.css?{sid}" rel="stylesheet">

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
.form-signin input[ type = 'text' ]
 {
    margin-bottom: -1px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    margin-bottom: 10px;
}
.form-signin input[ type = 'password' ]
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
    -moz-box-shadow: 0px 2px 2px rgba( 0, 0, 0, 0.3 );
    -webkit-box-shadow: 0px 2px 2px rgba( 0, 0, 0, 0.3 );
    box-shadow: 0px 2px 2px rgba( 0, 0, 0, 0.3 );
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
    /* width: 96px;
    height: 96px;
    */
    margin: 0 auto 10px;
    display: block;
    /* -moz-border-radius: 50%;
    -webkit-border-radius: 50%;
    border-radius: 50%;
    */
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

<div class = 'container'>
<div class = 'row'>
<div class = 'col-sm-6 col-md-4 col-md-offset-4'>
<h1 class = 'text-center login-title'>
</h1>
<div class = 'account-wall'>
<img class = 'profile-img' src = '<?php echo $sLogo ?>' 
alt="" style="width: 150px;">
<?php echo $sError;
?>
<form class = 'form-signin' method = 'post'>
<input type = 'text' name = 'usr' class = 'form-control' placeholder = 'Username' required autofocus>
<input type = 'password' name = 'pass' class = 'form-control' placeholder = 'Password' required>
<button class = 'btn btn-lg btn-primary btn-block' type = 'submit'>
Login</button>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
