<?php

/**
* @author ambrozie
* @copyright 2024
*/

function getCombo( $ssql, $sid = 'id', $snume = 'nume', $idname = '' ) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

    $result = mysqli_query( $db, $ssql ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    $srez = "";
    while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
        $srez = $srez . "<option value='" . $row[ $sid ] . "'>" . $row[ $snume ] . '</option> ';
    }
    $srez = '<select >' . $srez . '</select>';
    mysqli_close( $db );
    return $srez;
}


function getComboNimic( $ssql, $sid = 'id', $snume = 'nume', $idname = '' ) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

    $result = mysqli_query( $db, $ssql ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    $srez = "<option value='0'>-nimic-</option> ";
    while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
        $srez = $srez . "<option value='" . $row[ $sid ] . "'>" . $row[ $snume ] . '</option> ';
    }
    $srez = '<select >' . $srez . '</select>';
    mysqli_close( $db );
    return $srez;
}

function getFieldVal($ssql, $sfield) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if (strlen($rez) > 0) {
            $srez = $srez . '-';
        }
        $srez = $srez . $row[$sfield];
    }

    mysqli_close($db);
    return $srez;
}

?>