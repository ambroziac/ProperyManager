<?php

/**
* @author ambrozie
* @copyright 2024
*/

// ini_set( 'error_reporting', E_ALL );
// ini_set( 'display_errors', 1 );

include ( 'config/config.php' );
if ( session_status() == PHP_SESSION_NONE ) {
    session_start();
}
// identify if the use is loged in
//if not direct to login page
//if yes sent it to start

if ( !isset( $_SESSION ) ) {
    session_start();
}
if ( isset( $_SESSION[ 'userid' ] ) ) {
    $_SESSION = readSession();

    header( "Location: $startpage" ) ;
} else {
    // route to login
    header( "Location: $LoginPage" ) ;
    die( 'LOGIn' );
}

?>