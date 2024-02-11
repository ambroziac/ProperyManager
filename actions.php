<?php

/**
* @author ambrozie
* @copyright 2024
*/
include( 'config/config.php' );
$method = $_SERVER[ 'REQUEST_METHOD' ];
if ( isset( $_REQUEST[ 't' ] ) ) {
    $t = $_REQUEST[ 't' ];
} else {
    $t = 0;
}
if ( isset( $_REQUEST[ 'model' ] ) ) {
    $model = $_REQUEST[ 'model' ];
} else {
    $model = '';
}
if ( isset( $_REQUEST[ 'erp' ] ) ) {
    $erp = $_REQUEST[ 'erp' ];
} else {
    $erp = 0;
}
if ( isset( $_REQUEST[ 'userid' ] ) ) {
    $userid = $_REQUEST[ 'userid' ];
} else {
    $userid = 0;
}

if ( !isset( $_SESSION ) ) {
    session_start();
}
// store session data
if ( $userid == 0 ) {
    if ( isset( $_SESSION[ 'userid' ] ) ) {
        $userid = $_SESSION[ 'userid' ];
    }
} else {
    $_SESSION[ 'userid' ] = $userid;
}

if ( $model == 'combo' ) {

    if ( $t == 'menu' ) {
        //
        echo getCombo( 'SELECT id,titlu from llm_menu_items ;', 'id', 'titlu' );
    }

}
?>