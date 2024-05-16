<?php
/**
* @author ambrozie
* @copyright 2024
*/

function curPageURL() {
    return 'http://'.$_SERVER[ 'HTTP_HOST' ].$_SERVER[ 'REQUEST_URI' ];
}

function runQueryAffected( $SQLi ) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli( $dbhost, $dbuser, $dbpassword, $database );
    if ( $conn->connect_error ) {
        header( 'HTTP/1.0 404 Error : Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        die();
    }
    $rez = 0;
    $rs = $conn->query( $SQLi );
    if ( $rs === false ) {
        header( 'HTTP/1.0 404 Error :Wrong SQL: ' . $SQLi . ' Error: ' . $conn->error, E_USER_ERROR );
        die( $conn->error );
    } else {
        $rez = $conn->affected_rows;
        ;
    }
    $conn->close();
    return $rez;
}

function get_ip_address() {
    foreach ( array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR' ) as $key ) {
        if ( array_key_exists( $key, $_SERVER ) === true ) {
            foreach ( explode( ',', $_SERVER[ $key ] ) as $ip ) {
                if ( filter_var( $ip, FILTER_VALIDATE_IP ) !== false ) {
                    return $ip;
                }
            }
        }
    }
}

function get_tpl( $tpl ) {
    global $tpl_path,$defaultModuleTemplate;
    $tpl_ret =  $tpl;
    if (file_exists($tpl_ret) === false) { 
        $tpl_ret=$defaultModuleTemplate.$tpl_ret;

    }
    $fh = fopen( $tpl_ret, 'r' ) or die( "Can't open file".$tpl_ret);
    $tpl_r = fread( $fh, filesize( $tpl_ret ) );
    fclose( $fh );
    saveForm();
    return ( $tpl_r );
}

function saveForm() { 
    global $_SESSION;
    $currentFile = $_SERVER[ 'SCRIPT_NAME' ];
    $parts = Explode( '/', $currentFile );
    $currentFile = $parts[ count( $parts ) - 2 ];
    $nosaveform = array( 'start','LLM', 'main.' );
    if ( in_array( substr( $currentFile, 0, 5 ), $nosaveform ) ) {
    

    } else {
            // die("save".$currentFile);

        $_SESSION[ 'form' ] = $currentFile;
        saveSession();
    }
}

function islogin() {
    global $_REQUEST,$_SESSION;
      $rez = 0;
    if ( isset( $_SESSION[ 'userid' ] ) ) {
        if ( $_SESSION[ 'userid' ]>0 ) {
            $rez = 1;
        }
    }
    return $rez;
}

function saveSession() {
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION;
    $db = mysqli_connect( $dbhost, $dbuser, $dbpassword ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
    $iduser = $_SESSION[ 'userid' ];
    $ssession = serialize( $_SESSION );
    $ssession = htmlentities( $ssession, ENT_QUOTES );
    $sstamp = getstampdatetime();
    $SQL = "delete from llm_session where id_user=$iduser";
    mysqli_query( $db, $SQL );
    $SQL = "insert into llm_session (id_user,session,stamp) values($iduser,'$ssession','$sstamp')";
    mysqli_query( $db, $SQL );
    mysqli_close( $db );
    //return $rez;
}

function readSession() {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $_SESSION;
    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
    $iduser = $_SESSION[ 'userid' ];
    if (!is_numeric($iduser)) {die("Fatal Error");}
    $SQL = "select session from llm_session where id_user=$iduser";
    $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    if ( mysqli_num_rows( $result ) == 0 ) {
        $rez = '';
    } else {
        $row = mysqli_fetch_array( $result );
        $arrayString = html_entity_decode( $row[ 'session' ], ENT_QUOTES );
        $rez = unserialize( $arrayString );
    }
    mysqli_close( $db );
    return $rez;
}

/**
* fonction return date time stamp ready to insert in mysql table
*/

function getstampdatetime() {
    //y-m-d hh:mm:ss
    return date( 'Y-m-d : H:i:s', time() );
}

//get template associated in menu_items table

function get_tpl_db( $stpl ) { 
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions, $urlactionsNew;
    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
    $SQL = "SELECT * from llm_menu_items where php='$stpl' limit 0,1 ";
    $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
        $tpl = $row[ 'template' ];
        $ltitlu = $row[ 'titlu' ];
        $ldesc = $row[ 'desc' ];
        $idmenu = $row[ 'id' ];
    }
    // die( $stpl );
    mysqli_close( $db );
    $ltpl = get_tpl( $tpl );

    $ltpl = str_replace( '{title}', $titleTmp, $ltpl );
    $ltpl = str_replace( '{titlu}', $ltitlu, $ltpl );
    $ltpl = str_replace( '{desc}', $ldesc, $ltpl );
    $ltpl = str_replace( '{idmenu}', $idmenu, $ltpl );
    $ltpl = str_replace( '{utlactions}', $urlactions, $ltpl );
    $ltpl = str_replace( '{utlactions2}', $urlactionsNew, $ltpl );
    $ltpl = str_replace( '{rights}', $urlactions, $ltpl );

    return $ltpl;
}

function get_tpl_module( $stpl ) { 
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions, $urlactionsNew;
    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
    $SQL = "SELECT * from llm_menu_items where php='$stpl' limit 0,1 ";
    $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
        $smodule = $row[ 'php' ];
        $ltitlu = $row[ 'titlu' ];
        $ldesc = $row[ 'desc' ];
        $idmenu = $row[ 'id' ];
    }
    mysqli_close( $db );
    $ltpl = get_tpl( "module.htm" );

    $ltpl = str_replace( '{title}', $titleTmp, $ltpl );
    $ltpl = str_replace( '{titlu}', $ltitlu, $ltpl );
    $ltpl = str_replace( '{desc}', $ldesc, $ltpl );
    $ltpl = str_replace( '{idmenu}', $idmenu, $ltpl );
    $ltpl = str_replace( '{utlactions}', $urlactions, $ltpl );
    $ltpl = str_replace( '{utlactions2}', $urlactionsNew, $ltpl );
    $ltpl = str_replace( '{urlphp}', $smodule, $ltpl );
    
    $ltpl = str_replace( '{rights}', $urlactions, $ltpl );

    return $ltpl;
}



function get_tpl_db_auto() {
    global $userid, $ERPclient, $ERPversion, $supportEmail;
    // check my ip
    if ( !getAccess() ) {
        echo 'Accesul la aceasta aplicatie este restrictionat<br/> Daca sunteti indreptatiti sa folositi aplicatia trimiteti email la ambrozie@gmail.com    ' . get_ip_address();
        // send a message with the ip and other informations
        $sbody = '<b>IP:</b> ' . get_ip_address();
        $sbody .= '<br><b>Host:</b> ' . GetHostByName( $REMOTE_ADDR );
        $sbody .= '<br><b>Computer name:</b> ' . gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] );
        $sbody .= '<br><b>User name:</b> ' . getUserName( $_SESSION[ 'userid' ] );
        // error_reporting( E_ALL );
        //ini_set( 'display_errors', '1' );
        //echo $sbody;
        // sendERPEmail( $supportEmail, 'IMPORTANT Error on login', $sbody );

        die;
    }

    $currentFile = $_SERVER[ 'SCRIPT_NAME' ];
    $parts = Explode( '/', $currentFile );
    $currentFile = $parts[ count( $parts ) - 1 ];
    $ltpl_local = get_tpl_db( $currentFile );

    $ltpl_local = str_replace( '{client}', $ERPclient, $ltpl_local );
    $ltpl_local = str_replace( '{ver}', $ERPversion, $ltpl_local );
    $sid = session_id();
    $ltpl_local = str_replace( '{sid}', $sid, $ltpl_local );
    $ltpl_local = str_replace( '{userid}', $userid, $ltpl_local );

    return $ltpl_local;
}

function get_tpl_module_auto() {
    global $userid, $ERPclient, $ERPversion, $supportEmail;
    // check my ip
    if ( !getAccess() ) {
        echo 'Accesul la aceasta aplicatie este restrictionat<br/> Daca sunteti indreptatiti sa folositi aplicatia trimiteti email la ambrozie@gmail.com  ' . get_ip_address();
        // send a message with the ip and other informations
        $sbody = '<b>IP:</b> ' . get_ip_address();
        $sbody .= '<br><b>Host:</b> ' . GetHostByName( $REMOTE_ADDR );
        $sbody .= '<br><b>Computer name:</b> ' . gethostbyaddr( $_SERVER[ 'REMOTE_ADDR' ] );
        $sbody .= '<br><b>User name:</b> ' . getUserName( $_SESSION[ 'userid' ] );
        // error_reporting( E_ALL );
        //ini_set( 'display_errors', '1' );
        //echo $sbody;
        // sendERPEmail( $supportEmail, 'IMPORTANT Error on login', $sbody );

        die;
    }

    $currentFile = $_SERVER[ 'SCRIPT_NAME' ];
    $parts = Explode( '/', $currentFile );
    $currentFile = $parts[ count( $parts ) - 2 ];
    $ltpl_local = get_tpl_module( $currentFile );

    $ltpl_local = str_replace( '{client}', $ERPclient, $ltpl_local );
    $ltpl_local = str_replace( '{ver}', $ERPversion, $ltpl_local );
    $sid = session_id();
    $ltpl_local = str_replace( '{sid}', $sid, $ltpl_local );
    $ltpl_local = str_replace( '{userid}', $userid, $ltpl_local );

    return $ltpl_local;
}


// firewall checks

function getAccess() {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions;
    //$sip = split( '[/.-]', get_ip_address() );
    $sip = explode( '.', get_ip_address() );
    $sip2 = $sip[ 0 ] . '.' . $sip[ 1 ];
    $sip3 = $sip[ 0 ] . '.' . $sip[ 1 ] . '.' . $sip[ 2 ];
    $sip4 = $sip[ 0 ] . '.' . $sip[ 1 ] . '.' . $sip[ 2 ] . '.' . $sip[ 3 ];
    $rez = false;
    $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
    mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
    $SQL = "SELECT * from llm_q_fwips where c=1 and ip ='$sip[0]'
    union select * from llm_q_fwips where c=2 and ip ='$sip2'
    union select * from llm_q_fwips where c=3 and ip ='$sip3'
    union select * from llm_q_fwips where c=4 and ip ='$sip4'";
    $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
    if ( mysqli_num_rows( $result ) > 0 )
    $rez = true;

    return ( $rez );
}


function months_diff($date1, $date2)
{
    $begin = new DateTime( $date1 );
    $end = new DateTime( $date2 );
    $end = $end->modify( '+1 month' );

    $interval = DateInterval::createFromDateString('1 month');

    $period = new DatePeriod($begin, $interval, $end);
    $counter = 0;
    foreach($period as $dt) {
        $counter++;
    }

    return $counter-1;
}
function days_diff($start, $end) {
    $start_ts = strtotime($start);
    $end_ts = strtotime($end);
    $diff = $end_ts - $start_ts;
    return round($diff / 86400);
}
/**
 * Number of days between two dates.
 *
 * @param date $dt1    First date
 * @param date $dt2    Second date
 * @return int
 */
function daysBetween($dt1, $dt2) {
    return date_diff(
        date_create($dt2),  
        date_create($dt1)
    )->format('%a');
}

function add_days($date, $days) {
    $end = new datetime( $date);
    return  $end->modify( "+$days days" )->format('Y-m-d');
}

function addDay($date,$days){

    $date = strtotime("+".$days." days", strtotime($date));
    return  date("Y-m-d", $date);

}

function dateReformat($date){
    $d = explode("-", $date);
    return $d[2]."-".$d[1]."-".$d[0];   
}
?>