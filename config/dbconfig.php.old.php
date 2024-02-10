<?php
// die('qoq');
//namespace ERP;
//ini_set('display_errors', 'On');
//error_reporting(E_ALL | E_STRICT);
ini_set('session.gc_maxlifetime', 3 * 60 * 60); // 3 hours
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
//ini_set('session.cookie_secure', FALSE);
//ini_set('session.use_only_cookies', TRUE);
//ini_set('session.use_trans_sid', 0);

ini_set("session.use_cookies", 1);
ini_set("session.use_only_cookies", 1);
//ini_set("session.use_trans_sid", 1);

set_time_limit(0);
ini_set('mysql.connect_timeout', '0');
ini_set('max_execution_time', '0');
ini_set('display_errors', '0');

// clean the input
 array_walk_recursive($_REQUEST,'clean_array');

if (isset($_REQUEST['PHPSESSID'])) {
    unset($_REQUEST['PHPSESSID']);
}
// clean cacti id
if (isset($_REQUEST['Cacti'])) {
    unset($_REQUEST['Cacti']);
}

if (isset($_REQUEST['_ga'])) {
    unset($_REQUEST['_ga']);
}
/**
  // cookie session management
  // the scope of this functionality is to create session namespace to manage tabs
  $cookie_name = "tab";
  session_start();
  if(!isset($_COOKIE[$cookie_name])) {
  //    echo "Cookie named '" . $cookie_name . "' does not exist!";
  $cookie_value=unique_id(18);
  setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
  } else {
  $cookie_value =$_COOKIE[$cookie_name];
  }

 */
$tenantid = "1ea4c80f-35c4-4547-a505-2ffa9a50423b";
$objectidentifier = "08de42f0-5542-4b33-a252-38ffb4716803";
$defaultAvatar = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAMAAADVRocKAAAABGdBTUEAALGPC/xhBQAAAAFzUkdCAK7OHOkAAAAgY0hSTQAAeiYAAICEAAD6AAAAgOgAAHUwAADqYAAAOpgAABdwnLpRPAAAAORQTFRFsbGxv7+/wcHBu7u72dnZ7u7u/////Pz85ubmy8vLtbW1wsLC5OTk/f3939/ft7e34eHh+vr61NTUs7OzwMDA8/Pz7OzsxMTE9PT0vLy8+/v7+fn5urq6vb298fHxtLS0srKyzc3N9/f32NjYtra209PT7e3t7+/v/v7+yMjI3t7e4+Pj6+vr6urq4uLi19fXx8fH0tLS9fX1ubm59vb2z8/PuLi4+Pj429vbzs7O0NDQ4ODg1dXV2tra1tbWzMzMxcXF6enp0dHR8vLyysrKxsbG3d3d6Ojovr6+5eXl5+fn8PDwYCkYCwAAAAFiS0dEBmFmuH0AAAAJcEhZcwAAdTAAAHUwAd0zcs0AAAKgSURBVGje7ZjdVtpQEIUByxCIIRKtYECgSSVULbWopRDBarVq+/7vU1raBcTMmbEzueha7Ous/XEOZ35zuY022mij/0z5QqGQmfnWqyL8VskqV/Tt7W1YkVN1de0rO5BQzdtV9N97Dc+1r3eIegnS1DhQ8rd9SFezpeJ/2ARM7Y6Cf7cIuCwFgAcmvRH7t3wjIBCHXBXMCoX+rkMA/LcywBFQOpIBeiQgkt1QnwSAKNre0f6ylxoyAMcSwAkDsC8BnDIAgQQQMQCOBNBmAECSUotZA95zAJIrGjD8mxLABwagKAGcMQADCYCTiz5KAIxsCnkRwCP9hyJ/uqKJayb1UJ1zIeDc3FXAjtCfCoWa9ADzzv3CBLgU+8/HphLuf6rgn8uVUf/GJxUA2hwFOu37rzOk3tJQawCZy075p7eFTeO6OmHiECN5455Q63OwtG+PdWbM+qQaXx0uL2oa96IoGsxWE+h1bB1P7H9x3wpHi59bNQwZ7p+q3fZeOtR+Wan3DXQ/YS+vzYlf8mjd9Z7RuUr9ajdcS+ZOzE5Ml7Xkm7xJidn8s7bMP2PZd+OUqGom01onTKlF/VsOAJn7vpZXnmZrFqR/dUf7j9Hc5lu39UIlfz+Jh/g3ZA/g4psDlhrU5EwNxqSILuCA0WqZRUzOU6k/gPEldUdyQM8E4HS7lPqmtMSZW0mZSsWNBsA0OQdye+P6oqLhDz4O2FMBAJ6273QAdRRAzxssTVDANx3AFAVYOgB88OQsPxh6QAHCWvBX6GyuEwbzooMBHpUAaKTdKwEA61zHcuuFsMlnpgV4zDbO8FzxpAXA2i/Wio4jbHy+kFsv5CEAcrXCFdJ8uVr+WFXOqwFOMg5k+J5xIGMbebVAhh8ZBzK2KVQLZKituP4EqRB824c6sq4AAAAldEVYdGRhdGU6Y3JlYXRlADIwMTQtMTAtMjlUMjA6MjQ6MTktMDU6MDBCpOLkAAAAJXRFWHRkYXRlOm1vZGlmeQAyMDE0LTEwLTI5VDIwOjI0OjE5LTA1OjAwM/laWAAAAABJRU5ErkJggg==";
if (strpos(curPageURL(), "/erp-dev/") !== false) { 
    $isDev = true;
    $dbhost = 'localhost';
    $dbuser = 'development';
    $dbpassword = 'r4BLVtdpml4Lv9Ws';
    $database = 'dev';
    $tpl_path = 'tpl';
    $tpl_main = 'main.htm';
    $ERPversion = 'ERP :DEVEL: V.0.8';
    $ERPclient = 'Step One SRL';
    $ERPUrl='erp-dev.stepone.ro/erp-dev/';
//    $lcss = '<link rel="stylesheet" type="text/css" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.11.1/themes/hot-sneaks/jquery-ui.css" />';
    $lcss = '<link rel="stylesheet" type="text/css" media="screen" href="themes/jquery-ui-1.11.1.custom-white/jquery-ui.min.css" />';

    class Constants {

        const CLIENT_ID = 'c1d39212-6bb2-4af1-bf60-bf8e651a2026';
        const CLIENT_SECRET = 'Ff72nZRGlZfT+w7gkAC2vj+UQhJEBBzQgQtvoH/rdeY=';
        const REDIRECT_URI = 'https://erp-dev.stepone.ro/erp-dev/index1.php';
        const AUTHORITY_URL = 'https://login.microsoftonline.com/common';
        const AUTHORIZE_ENDPOINT = '/oauth2/authorize';
        const TOKEN_ENDPOINT = '/oauth2/token';
        const LOGOUT_ENDPOINT = '/oauth2/logout';
        const RESOURCE_ID = 'https://graph.microsoft.com';
        
//    const CLIENT_ID = '4af0b6dc-088b-406e-a395-ea1870106380';
//    const CLIENT_SECRET = 'zounbZBGEW586@qpUF04={$';        
//        
//    const REDIRECT_URI = 'https://erp-dev.stepone.ro/erp-dev/index1.php';
//    const AUTHORITY_URL = 'https://login.microsoftonline.com/organizations';
//    const AUTHORIZE_ENDPOINT = '/oauth2/v2.0/authorize';
//    const TOKEN_ENDPOINT = '/oauth2/v2.0/token';
//    const RESOURCE_ID = 'https://graph.microsoft.com';        
//    const LOGOUT_ENDPOINT = '/oauth2/logout';        
    
        const SENDMAIL_ENDPOINT = '/v1.0/me/microsoft.graph.sendmail';
        const GRAPH_ENDPOINT = '/v1.0/me/photo';
        const PictureBlob_ENDPOINT = '/v1.0/me/Photos';

        
    }

} else { 
    $isDev = false;
    $dbhost = 'localhost';
    $dbuser = 'ambrozie';
    $dbpassword = 'TEWTEQOKAItYelre';//'ss8Jnjltg7uL2yPb';
    $database = 'facturare';
    $tpl_path = 'tpl';
    $tpl_main = 'main.htm';
    $ERPversion = 'ERP :PROD: V.0.8';
    $ERPclient = 'Step One Spedition SRL';
    $lcss = '<link rel="stylesheet" type="text/css" media="screen" href="themes/dev/jqueryui.min.css" />';
    $ERPUrl='erp.stepone.ro/erp/';
    class Constants {

        const CLIENT_ID = '34caa1fc-a07f-43ce-a11c-54bce3e4eef2';
        const CLIENT_SECRET = 'L1nUZSL7ZRVRJT0xTFp28mBxSXetODSHjAmMH+vX33o=';
        const REDIRECT_URI = 'http://erp.stepone.ro/erp/index1.php';
        const AUTHORITY_URL = 'https://login.microsoftonline.com/common';
        const AUTHORIZE_ENDPOINT = '/oauth2/authorize';
        const TOKEN_ENDPOINT = '/oauth2/token';
        const LOGOUT_ENDPOINT = '/oauth2/logout';
        const RESOURCE_ID = 'https://graph.microsoft.com';
        const SENDMAIL_ENDPOINT = '/v1.0/me/microsoft.graph.sendmail';
        const GRAPH_ENDPOINT = '/v1.0/me/photo';
        const PictureBlob_ENDPOINT = '/v1.0/me/Photos';

    }

}
$bDebug = 0;
$urlactions = 'autocomplete_actions.php';
$urlactionsNew = 'autocomplete_actions2.php';
$startpage = 'start.php';
$loginpage = "index1.php";
//$logoutlink = 'index1.php?t=1';
$logoutlink = 'disconnect.php';


//$imgpath='\\\\192.168.16.250\public1\documente_camioane_scanate\\';
// export excel twicks
const FORMAT_DATE_YYYYMMDD2 = 'yyyy-mm-dd';
const FORMAT_NUMBER_COMMA_SEPARATED4 = '#,##0.0000';
$imgpath = '..\scan\\';
$imgpathweb = '..\scan\\';
$signaturefolder = "signature/";
$folderLogo = "logo/";
$server_path = "http://192.168.16.2/erp/";
$cifolder = "C.I.CAMIOANE";
$ciremorcifolder = "C.I.REMORCI";
$taloanefolder = "TALOANE_CAMIOANE";
$taloaneremorcifolder = "TALOANE_REMORCI";
$expExcNrFldEF = array("ID", 'id', 'intarziere', "cnp", "telefon", "nr_aviz", "an");
$expExcStrField = array("cnp", "telefon");
$fordecimalsFields = array("curs", "Curs");

$ErrDiv = "<div style=\"padding: 0 .7em;\" class=\"ui-state-error ui-corner-all\"> ";
$ErrDiv2 = "<div style=\\\"padding: 0 .7em;\\\" class=\\\"ui-state-error ui-corner-all\\\"> ";
$ErrIco = "<span style=\"float: left; margin-right: .3em;\" class=\"ui-icon ui-icon-alert\"></span> ";
$ErrIco2 = "<span style=\\\"float: left; margin-right: .3em;\\\" class=\\\"ui-icon ui-icon-alert\\\"></span> ";
$InfoDiv = '<div style="margin-top: 20px; padding: 0 .7em;" class="ui-state-highlight ui-corner-all">';
$InfoIco = '<span style="float: left; margin-right: .3em;" class="ui-icon ui-icon-info"></span>';
$FavMenuTPL = '<button id="fav{id}">{name}</button>
<script>
$("#fav{id}").button({
  icons: {
    primary: "ui-icon-heart"
  }
}).click(function(e) {
    onclick=openmodule(\'{php}\');
     
  });</script>';

$loginTPL = 'login.htm';
$titleTmp = '<h1>
                        <a id="shortcut_add_remove" title="Add / Remove Shortcut..." href="#" onclick="javascript: add_remove_fav({idmenu});" class="shortcut-add"></a>
                        {titlu}
	                    <a class="help" id="slide-help" href="help.php" title="Help!">
	                        <small>Help</small>
	                    </a>
                        <script>
                        $("#slide-help").pageSlide({ width: "181px", direction: "left" });
                        </script>
                </h1>
';


$titleTmp = '            <div id="form_title" class="page-header">
        		<div id="t5">{titlu}</div>
        		<div id="description">{desc}</div>
          </div>';

$titleTmp = '         <h1 class="ms-font-su">{titlu}</h1>
        		<div class="ms-font-m-plus" id="description">{desc}</div>';

///////// classes
//include_once('classSession.php');
////////////////////


function get_tpl($tpl) {
//echo "<br />>>>>>>>>>>>>".$tpl;
    global $tpl_path;
    $tpl_ret = $tpl_path . '/' . $tpl;
    $fh = fopen($tpl_ret, 'r') or die("Can't open file");
    $tpl_r = fread($fh, filesize($tpl_ret));
    fclose($fh);

    saveForm();

    return ($tpl_r);
}

function getAccess_static() {
    // $sip = split('[/.-]', get_ip_address());
    $sip= multiexplode( array(".","-","/"), get_ip_address());
    
    $sip2 = $sip[0] . '.' . $sip[1];
    $sip3 = $sip[0] . '.' . $sip[1] . '.' . $sip[2];
    $sip4 = $sip[0] . '.' . $sip[1] . '.' . $sip[2] . '.' . $sip[3];
    //   print_r($sip);
    $rez = false;
    if ($sip[0] == '192')
        $rez = true;
    if ($sip[0] == '127')
        $rez = true;
    if ($sip3 == '88.158.139')
        $rez = true;
    if ($sip3 == '94.15.103')
        $rez = true; //sky
    if ($sip2 == '176.26')
        $rez = true;
    if ($sip4 == '88.158.1.186')
        $rez = true;
    if ($sip4 == '89.122.77.21')
        $rez = true; //ploiesti
    if ($sip2 == '213.233')
        $rez = true; //voda


    if ($sip4 == '89.121.241.250')
        $rez = true; //erp1
    if ($sip3 == '213.233.92')
        $rez = true; //turda

    return ($rez);
}

function getAccess() {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions;
    //$sip= split('[/.-]', get_ip_address());
    $sip = explode('.', get_ip_address());
    $sip2 = $sip[0] . '.' . $sip[1];
    $sip3 = $sip[0] . '.' . $sip[1] . '.' . $sip[2];
    $sip4 = $sip[0] . '.' . $sip[1] . '.' . $sip[2] . '.' . $sip[3];
    $rez = false;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT * from f_q_fwips where c=1 and ip ='$sip[0]'
    union select * from f_q_fwips where c=2 and ip ='$sip2'
    union select * from f_q_fwips where c=3 and ip ='$sip3'
    union select * from f_q_fwips where c=4 and ip ='$sip4'";
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." .  mysqli_error($db));
    if (mysqli_num_rows($result) > 0)
        $rez = true;

    return ($rez);
}

function get_tpl_db_auto() {
    global $userid, $ERPclient, $ERPversion;
// check my ip
    if (!getAccess()) {
        echo "Accesul la aceasta aplicatie este restrictionat<br/> Daca sunteti indreptatiti sa folositi aplicatia trimiteti email la it@stepone.ro  " . get_ip_address();
        // send a message with the ip and other informations
        $sbody = "<b>IP:</b> " . get_ip_address();
        $sbody .= "<br><b>Host:</b> " . GetHostByName($REMOTE_ADDR);
        $sbody .= "<br><b>Computer name:</b> " . gethostbyaddr($_SERVER['REMOTE_ADDR']);
        $sbody .= "<br><b>ERP User name:</b> " . getUserName($_SESSION['userid']);
// error_reporting(E_ALL);
//ini_set('display_errors', '1');
//echo $sbody;
        sendERPEmail("it@stepone.ro", "IMPORTANT Error on login", $sbody);


        die;
    }
    if (!ValidBrowser()) {
        echo "Browserul Dumneavoastra nu este compatibil<br/> aplicatia ruleaza doar cu browserul CHROME";
        die;
    }
    $currentFile = $_SERVER["SCRIPT_NAME"];
    $parts = Explode('/', $currentFile);
    $currentFile = $parts[count($parts) - 1];
    $ltpl_local = get_tpl_db($currentFile);

    $ltpl_local = str_replace("{client}", $ERPclient, $ltpl_local);
    $ltpl_local = str_replace("{ver}", $ERPversion, $ltpl_local);
    $sid = session_id();
    $ltpl_local = str_replace("{sid}", $sid, $ltpl_local);
    $ltpl_local = str_replace("{userid}", $userid, $ltpl_local);

    return $ltpl_local;
}

function get_tpl_db_user_auto() {
    global $userid, $ERPclient, $ERPversion;
    $currentFile = $_SERVER["SCRIPT_NAME"];
    $parts = Explode('/', $currentFile);
    $currentFile = $parts[count($parts) - 1];
    $ltpl_local = get_tpl_db_user($currentFile, $_SESSION['userid']);
    $ltpl_local = str_replace("{client}", $ERPclient, $ltpl_local);
    $ltpl_local = str_replace("{ver}", $ERPversion, $ltpl_local);
    $ltpl_local = str_replace("{userid}", $userid, $ltpl_local);
    $ltpl_local = str_replace("{urlphp}", $currentFile, $ltpl_local);
    $sid = session_id();
    $ltpl_local = str_replace("{sid}", $sid, $ltpl_local);


    return $ltpl_local;
}

function get_tpl_db($stpl) {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions, $urlactionsNew;


    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT * from menu_items where php='$stpl' limit 0,1 ";
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." .  mysqli_error($db));
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $tpl = $row['template'];
        $ltitlu = $row['titlu'];
        $ldesc = $row['desc'];
        $idmenu = $row['id'];
    }

    mysqli_close($db);
    $ltpl = get_tpl($tpl);

    $ltpl = str_replace("{title}", $titleTmp, $ltpl);
    $ltpl = str_replace("{titlu}", $ltitlu, $ltpl);
    $ltpl = str_replace("{desc}", $ldesc, $ltpl);
    $ltpl = str_replace("{idmenu}", $idmenu, $ltpl);
    $ltpl = str_replace("{utlactions}", $urlactions, $ltpl);
    $ltpl = str_replace("{utlactions2}", $urlactionsNew, $ltpl);
    $ltpl = str_replace("{rights}", $urlactions, $ltpl);



    return $ltpl;
}

function get_tpl_db_user($stpl, $userid) {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions, $urlactionsNew;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT * from f_q_menu_rights where php='$stpl' and id_user=$userid limit 0,1 ";

// echo $SQL;die('cc');
    $result = mysqli_query($db,$SQL); //or die("Couldn t execute query." .  mysqli_error($db));
    $r = '>' . mysqli_errno($db) .  mysqli_error($db);
    if (mysqli_errno($db) != 0) {
        echo "<script> window.location.href = '$loginpage'; </script>";
        header("refresh: 1; url=$loginpage");
        die;
    }

    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        echo "This user doesn't have enough permissions ";
        die;
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $tpl = $row['template'];
        $ltitlu = $row['titlu'];
        $ldesc = $row['desc'];
        $idmenu = $row['id_menu_item'];
        //    $idmenu=$row['id'];
        $srights = $row['drept'];
        $_SESSION['rights']=array();
        $_SESSION['rights'] = $srights;
        // echo($srights); 
        // print_r($_SESSION['rights'][$idmenu]);
        // die();
    }

    mysqli_close($db);
    $ltpl = get_tpl($tpl);

    $ltpl = str_replace("{title}", $titleTmp, $ltpl);
    $ltpl = str_replace("{titlu}", $ltitlu, $ltpl);
    $ltpl = str_replace("{title}", $ltitlu, $ltpl);

    $ltpl = str_replace("{desc}", $ldesc, $ltpl);
    $ltpl = str_replace("{idmenu}", $idmenu, $ltpl);
    $ltpl = str_replace("{utlactions}", $urlactions, $ltpl);
    $ltpl = str_replace("{utlactions2}", $urlactionsNew, $ltpl);
    $ltpl = str_replace("{rights}", $srights, $ltpl);
    // saveform($stpl);


    return $ltpl;
}

function get_rights($stpl, $userid) {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions, $urlactionsNew;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT * from f_q_menu_rights where php='$stpl' and id_user=$userid limit 0,1 ";

// echo $SQL;
    $result = mysqli_query($db,$SQL); //or die("Couldn t execute query." .  mysqli_error($db));
    $r = '>' . mysqli_errno($db) .  mysqli_error($db);


    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        echo "This user doesn't have enough permissions ";
        die;
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srights = $row['drept'];
    }
    mysqli_close($db);
    return $srights;
}

// expirat =1 este sa puna la cele normale text cu alb
function nmCol($iip) {
    $iDiv = $iip % 26;
    $iPre = (int) ($iip / 26);
    $sPrefix = ($iip >= 26) ? chr($iPre + 64) : "";
    return $sPrefix . chr($iDiv + 65);
}

function exportexcel_query($header, $data, $title, $headertitle, $group = 0, $datacond = 0, $iid = 0, $expirat = 0, $landscape = 0, $fit = 0) {
    //die('t';

    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;

//    if (strlen($title)==0) $title="unknown";
// group este nr campului din arai dupa care se face gruparea el trebuie sa fie sortat in rezultate
    if (!isset($headertitle)) {
        $headertitle = $header;
    }
    if (!isset($group)) {
        $group = 0;
    }
//echo $data;
    require_once 'Classes/PHPExcel.php';


// Create new PHPExcel object
//echo date('H:i:s') . " Create new PHPExcel object\n";
    $objPHPExcel = new PHPExcel();

// Redirect output to a client�s web browser (Excel5)
    $catecoloane = count($headertitle) - 1;
    $maxcolLitera = nmCol($catecoloane);

    // Create new PHPExcel object
    $objPHPExcel = new PHPExcel();
    $objReader = PHPExcel_IOFactory::createReader('Excel5');
    $objPHPExcel = $objReader->load("tpl/exceltpl.xls");

    // Set properties
    $objPHPExcel->getProperties()->setCreator("ERP STEPONE")
            ->setLastModifiedBy("ERP STEPONE")
            ->setTitle($title)
            ->setSubject($title)
            ->setDescription("Generate by ERP STEPONE")
            ->setKeywords($title)
            ->setCategory($title);


    $styleArray_title = array(
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT),
        'font' => array('bold' => false, 'size' => 18, 'color' => array('rgb' => '#6678B1'), 'name' => "Lucida Grande")
    );


// add header olways 6 line
    $_ipos = 0;
    $_iline = 1;

//$objPHPExcel->getActiveSheet()->setTitle($title);
    if ($landscape = 1) {
        $objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    }
    if ($fit = 1) {
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToPage(true);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
        $objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
    }
    $sheet = $objPHPExcel->setActiveSheetIndex(0);
    // titlu
    $sheet->setCellValueByColumnAndRow($_ipos, $_iline - 1, $title);
//    $sheet->duplicateStyleArray($styleArray_title, "a5:" . $maxcolLitera . "5");

    foreach ($headertitle as $hvar) {
        //  echo $hvar;
        $charPos = nmCol($_ipos);
        //echo $charPos.' ';

        $sheet->setCellValueByColumnAndRow($_ipos, $_iline, $hvar);
        $sheet->getStyle($charPos . $_iline)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_WHITE);
        $sheet->getStyle($charPos . $_iline)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle($charPos . $_iline)->getFill()->getStartColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
        $sheet->getStyle($charPos . $_iline)->getFill()->getStartColor()->setRGB('CF1010');
        $sheet->getColumnDimension($charPos)->setAutoSize(true);
        $_ipos++;
    }
// format header
//    $sheet->duplicateStyleArray(array(
//        "font" => array("bold" => true),
//        "alignment" => array(
//            "horizontal" => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//            "vertical" => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//            "wrap" => false
//        )
//            ), "1:1");
//
// add data
    $_iline++;
    $_iline2 = 1;
    $sgrop = '';

    while ($row = mysqli_fetch_array($data)) {
        $_ipos = 0;
        // echo "|";  
        set_time_limit(0);
        // test is odd or even 
        if ($group > 0) {
            // sa verifice daca este diferit de ala dinainte si daca ie sa incrementeze linia
            if (($sgroup != $row[$group])) {

                // se schimba
                if ($sgroup != '') {
                    // coloreaza linia
                    $sheet->getStyle('a' . $_iline . ':' . nmCol($catecoloane) . $_iline)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                    $sheet->getStyle('a' . $_iline . ':' . nmCol($catecoloane) . $_iline)->getFill()->getStartColor()->setRGB('FFE372');

                    $_iline++;
                }
                $sgroup = $row[$group];
                //  echo $sgroup." >>".$row[$group].">>".$group.'cate'.$catecoloane; die; 
                $_iline2 = 1;
            }
        } // >0

        foreach ($header as $hvar) {
            //        echo $hvar;
            if (!is_odd($_iline2) and ( $group == 0)) {
                //  $sheet->getStyle(chr($_ipos+65).$_iline)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
                $sheet->getStyle(nmCol($_ipos) . $_iline)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle(nmCol($_ipos) . $_iline)->getFill()->getStartColor()->setRGB('E4EAF4');
            }
            //$objPHPExcel->setActiveSheetIndex(0)->setCellValue($col.$_iline, $row[$hvar]);
            // $sheet->setCellValueByColumnAndRow($_ipos, $_iline, $row[$hvar]); 
            $sheet->getCell(nmCol($_ipos) . $_iline)->setValueExplicit($row[$hvar], PHPExcel_Cell_DataType::TYPE_STRING);
            $_test = substr($row[$hvar], 4, 1) . substr($row[$hvar], 7, 1);

            //  test for data is numeric excent id
            //echo $hvar;

            if (in_array(trim($hvar), $expExcNrFldEF)) {
                
            } else {

                if (is_numeric($row[$hvar])) {
                    //echo  $row[$hvar] ; die;
                    if (in_array(trim($hvar), $expExcStrField)) {
                        //                      echo '>'. $row[$hvar];
                        $sheet->getStyleByColumnAndRow($_ipos, $_iline)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    } else {
                        //     echo '-'. $row[$hvar].'<br>';   
                        //$sheet->getStyleByColumnAndRow($_ipos, $_iline)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE  );
                        // $sheet->getStyle(chr($_ipos+65).$_iline)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1  );
                        $sheet->getCell(nmCol($_ipos) . $_iline)->setValueExplicit($row[$hvar], PHPExcel_Cell_DataType::TYPE_NUMERIC);
                        // test is 4 decimals or 2 
                        //  print_r($fordecimalsFields); die;
                        if (in_array(trim($hvar), $fordecimalsFields)) {

                            $sheet->getStyleByColumnAndRow($_ipos, $_iline)->getNumberFormat()->setFormatCode(FORMAT_NUMBER_COMMA_SEPARATED4);
                        } else
                            $sheet->getStyleByColumnAndRow($_ipos, $_iline)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    }
                }
            }
            // if data is date
            //    echo ($hvar);
            if (($_test == "--") and ( $hvar != 'data_angajarii')) {
                //echo '>-'. $row[$hvar].'<br>';
                $dateString = $row[$hvar];
                $ExcelDateValue = PHPExcel_Shared_Date::stringToExcel($dateString);
                $sheet->setCellValueByColumnAndRow($_ipos, $_iline, $ExcelDateValue);
                $sheet->getStyleByColumnAndRow($_ipos, $_iline)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_DDMMYYYY2);
                // colorez data daca
                if ($expirat == 1) {
                    $sheet->getStyle(nmCol($_ipos) . $_iline)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_WHITE);
                }
                if ($datacond == 1) {
                    $sdays = dateDiff(date("Y-m-d"), $dateString);
                    // echo $dateString."--". date("Y-m-d") ."--".$sdays."--".$hvar.'<br />' ;
                    if ($hvar == 'rovinieta') {
                        $maxyellowdays = 3;
                    } else {
                        $maxyellowdays = 30;
                    }
                    if ($sdays <= $maxyellowdays) {
                        // faci galben
                        $sheet->getStyle(nmCol($_ipos) . $_iline)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle(nmCol($_ipos) . $_iline)->getFill()->getStartColor()->setARGB(PHPExcel_Style_Color::COLOR_YELLOW);
                        $sheet->getStyle(nmCol($_ipos) . $_iline)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLACK);
                    }
                    if ($sdays <= 1) {
                        // faci rosu
                        $sheet->getStyle(nmCol($_ipos) . $_iline)->getFill()->getStartColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
                        $sheet->getStyle(nmCol($_ipos) . $_iline)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_WHITE);
                    }
                }
            }
            $_ipos++;
        }
        $_iline++;
        $_iline2++;
        // echo $_iline++;
        //  echo '-';     
    }


//die;
// Rename sheet
//$objPHPExcel->getActiveSheet()->setTitle($title);
// Set active sheet index to the first sheet, so Excel opens this as the first sheet
    $objPHPExcel->setActiveSheetIndex(0);
//echo "cc";

    ob_end_clean();

    /**
     *       header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
     *         header("Cache-Control: no-store, no-cache, must-revalidate");
     *         header("Cache-Control: post-check=0, pre-check=0", false);
     *         header("Pragma: no-cache");
     *         header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
     *         header('Content-Disposition: attachment;filename="Report.xlsx"');

     *         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
     *         ob_end_clean();
     *         
     *         $objWriter->save('php://output');
     *         $objPHPExcel->disconnectWorksheets();
     *         unset($excel);




     * die;
     */
// Redirect output to a client�s web browser (Excel5)
    header('Content-Disposition: attachment; filename="ERP_export_' . $title . '.xls"');
    header("Content-Type: application/vnd.ms-excel");
    header('Cache-Control: max-age=0');
    ob_end_clean();
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->save('php://output');
}

function is_odd($int) {
    return( $int & 1 );
}

function dateDiff_1($start, $end) {
    $start_ts = strtotime($start);
    $end_ts = strtotime($end);
    $diff = $end_ts - $start_ts;
    return round($diff / 86400);
}

function dateDiff($sStartDate, $sEndDate) {
    $start = strtotime($sStartDate);
//$end = strtotime($sEndDate);
    $end = strtotime(date("Y-m-d", strtotime($sEndDate)) . " +1 day");

    return (ceil(($end - $start) / 86400));
}

function getFieldVal($ssql, $sfield) {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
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

// end getCombo
// ruleaza prima si daca nu are inregistrari o ruleaza pe a doua
// dre fraza lu select vorbeam
function getFieldValNoNoting($ssql, $ssql2, $sfield) {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "";
    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        $result = mysqli_query($db,$ssql2) or die("Couldn t execute query." .  mysqli_error($db));
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if (strlen($rez) > 0) {
            $srez = $srez . '-';
        }
        $srez = $srez . $row[$sfield];
    }

    mysqli_close($db);
    return $srez;
}

// end getCombo

function getCombo($ssql, $sid = 'id', $snume = 'nume', $idname = '') {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "<option value='0'>-nimic-</option> ";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $srez . "<option value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    $srez = "<select >" . $srez . "</select>";
    mysqli_close($db);
    return $srez;
}

// end getCombo

function getComboDef($ssql, $sid = 'id', $snume = 'nume', $idname = '', $idid = '', $idnameid = '') { //$idnameid lookup field for idname
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    if ($idnameid == '') {
        $idnameid = $sid;
    }
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    if ($idname == '') {
        $srez = "<option value='0'>-nimic-</option> ";
    }
    if (strlen($idid) > 0) {
        $idid = "id=\"$idid\"  name=\"$idid\"";
    }
    //else
    {
        $srez = "";
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($idname == $row[$idnameid]) {
            $optselect = 'selected="selected"';
        } else {
            $optselect = '';
        }
        $srez = $srez . "<option $optselect value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    $srez = "<select $idid >" . $srez . "</select>";
    mysqli_close($db);
    return $srez;
}

// end getCombo

/**
 * ca ala de mai sus numai ca nu pune select
 */
function getComboDef2($ssql, $sid = 'id', $snume = 'nume', $idname = '') {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    if ($idname == '') {
        $srez = "<option value='0'>-nimic-</option> ";
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($idname == $row[$sid]) {
            $optselect = 'selected="selected"';
        } else {
            $optselect = '';
        }
        $srez = $srez . "<option $optselect value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    //   $srez="<select $idid >".$srez ."</select>";
    mysqli_close($db);
    return $srez;
}

// end getCombo

function getComboDefNimic($ssql, $sid = 'id', $snume = 'nume', $idname = '', $id_name = '') {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "<option value='0'>-nimic-</option> ";

    if (strlen($id_name) == 0) {
        $ssid = '';
    } else {
        $ssid = " id='$id_name'";
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($idname == $row[$sid]) {
            $optselect = 'selected="selected"';
        } else {
            $optselect = '';
        }
        $srez = $srez . "<option role=\"option\" $optselect value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    $srez = "<select $ssid>" . $srez . "</select>";

//echo "cur". $srez ; die;
    mysqli_close($db);
    return $srez;
}

// end getCombo

function getJSONDefNimic($ssql, $sid = 'id', $snume = 'nume', $idname = '', $id_name = '') {
    global $dbhost, $dbuser, $dbpassword, $database;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $r = array();
    $srez = "<option value='0'>-nimic-</option> ";
    $r[0] = '-nimic-';
    if (strlen($id_name) == 0) {
        $ssid = '';
    } else {
        $ssid = " id='$id_name'";
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($idname == $row[$sid]) {
            $optselect = 'selected="selected"';
        } else {
            $optselect = '';
        }
        $srez = $srez . "<option $optselect value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
        $r[$row[$sid]] = $row[$snume];
    }
    $srez = "<select $ssid>" . $srez . "</select>";

//echo "cur". $srez ; die;
    mysqli_close($db);
    //return  $srez;
//    
//    $responce->page = $page;
//        $responce->rows[$i]['cell']=array($row['id']);
    echo json_encode($r);
}

// end getCombo
// faca un select si daca nu are inregistrari face al doikea
function getComboDef2var($ssql, $ssql2, $sid = 'id', $snume = 'nume', $idname = '') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    //$srez="<option value='0'>-nimic-</option> ";
    $srez = "";
    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        $result = mysqli_query($db,$ssql2) or die("Couldn t execute query." .  mysqli_error($db));
    }
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $optselect = ($idname == $row[$sid]) ? 'selected="selected"' : '';
        $srez = $srez . "<option $optselect value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    $srez = "<select >" . $srez . "</select>";
    mysqli_close($db);
    return $srez;
}

// end getCombo

function getComboSelect($ssql, $sid = 'id', $snume = 'nume') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $srez . "<option value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    mysqli_close($db);
    return $srez;
}

// end getCombo

function getRadioBtn($ssql, $sid = 'id', $snume = 'nume', $nimic = '0') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $dbu = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dbu));
    mysqli_select_db($dbu,$database) or die("Error conecting to db.");

    $result = mysqli_query($dbu,$ssql) or die("Couldn t execute query." .  mysqli_error($dbu));
    $srez = "";

    if ($nimic != '0') {
        $srez = '<input type="radio" id="0" value="0" name="radio" checked="checked" /><label for="0">' . $nimic . '</label>';
    }

    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $srez . '<input type="radio" id="' . $row[$sid] . '" value="' . $row[$sid] . '" name="radio" /><label for="' . $row[$sid] . '">' . $row[$snume] . '</label>';
        //$srez=$srez."<option value='".$row[$sid]."'>".$row[$snume]."</option> ";
    }
    mysqli_close($dbu);
    return $srez;
}

// end getCombo

function getComboData($ssql, $sid = 'id', $snume = 'nume') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = "<option value='0'>-nimic-</option> ";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $srez . "<option value='" . $row[$sid] . "'>" . $row[$snume] . "</option> ";
    }
    $srez = $srez;
    mysqli_close($db);
    return $srez;
}

// end getComboData

function isAdmin($sid = 0) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select adm from utilizatori where ID=$sid";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $row['adm'];
    }
    mysqli_close($db);
    return $srez;
}

// end getComboData

function getUpdate($parmarray) {
    unset($parmarray['id']);
    unset($parmarray['t']);
    unset($parmarray['oper']);
    $srez = '';
//print_r($parmarray); 
    foreach ($parmarray as $key => $value) {
        if (strlen($srez) > 0) {
            $srez = $srez . ',';
        }
        $srez = $srez . "$key='$value' ";

        // if (isset($parmarray[$sparm]) or ($parmarray[$sparm]<>'') ) {$rez=$rez. "$sparm='". $_REQUEST[$sparm]."' ";}  
    }

    return $srez;
}

function getnamefromid($ssql, $varid, $sid = "id", $snume = "denumire") {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$ssql . " where id=$varid limit 0,1") or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $row[$snume];
    }
    mysqli_close($db);
    return $srez;
}

// end getCombo

function datatoNull($sval) {
    if (($sval == "0000-00-00") or ( $sval == "")) {
        $res = "null";
    } else {
        $res = " '$sval'";
    }
    return $res;
}

function incremmentday($daynr) {
    $sdate = date("Y-m-d"); // current date
    if ($daynr > 0) {
        $sdate = strtotime(date("Y-m-d", strtotime($sdate)) . " +$daynr day");
    } else {
        $sdate = strtotime("now");
    }
    return $sdate;
}

function sendEmailAdmin($address, $emailName, $ssubject, $body) {
    require_once('Classes/PHPMailer/class.phpmailer.php');
//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded

    $mail = new PHPMailer();

//$body             = file_get_contents('contents.html');
    $body = eregi_replace("[\]", '', $body);

    $mail->IsSMTP(); // telling the class to use SMTP
    $mail->Host = "mail.stepone.ro"; // SMTP server
    $mail->SMTPDebug = 1;                     // enables SMTP debug information (for testing)
    // 1 = errors and messages
    // 2 = messages only
    $mail->SMTPAuth = true;                  // enable SMTP authentication
    $mail->Host = "mail.stepone.ro"; // sets the SMTP server
    $mail->Port = 25;                    // set the SMTP port for the GMAIL server
    $mail->Username = "bogdan.dragomir"; // SMTP account username
    $mail->Password = "steptw0";        // SMTP account password

    $mail->SetFrom($address, $emailName . ' | Step One');

    $mail->AddReplyTo($address, $emailNamer . ' | Step One');

    $mail->Subject = "REMINDER: $ssubject";
    $mail->AddEmbeddedImage($server_path . 'tpl\email\default_files\image001.jpg', 'logo', 'image001.jpg');
    $mail->AltBody = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test
    $mail->MsgHTML($body);
//$mail->Body = "<h1>Test 1 of PHPMailer html</h1>   <p>This is a test picture: <img src=\"cid:logo\" /></p>";
//$mail->AltBody="This is text only alternative body.";

    if ($mail->IsError()) {
        echo "<br> BA:" . $mail->ErrorInfo;
    }
//$address = "whoto@otherdomain.com";
    $mail->AddAddress($address, "user");

//$mail->AddAttachment("images/phpmailer.gif");      // attachment
//$mail->AddAttachment("images/phpmailer_mini.gif"); // attachment
//
    if (!$mail->Send()) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    } else {
        echo "Message sent!";
    }
}

function sendERPEmail($address, $ssubject, $body) {
    require_once('Classes/PHPMailer/class.phpmailer.php');
//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded
    $emailName = "ERP ";
    $mail = new PHPMailer();

//$body             = file_get_contents('contents.html');
    $body = eregi_replace("[\]", '', $body);

    $mail->IsSMTP(); // telling the class to use SMTP
    $mail->Host = "mail.stepone.ro"; // SMTP server
    $mail->SMTPDebug = 1;                     // enables SMTP debug information (for testing)
    // 1 = errors and messages
    // 2 = messages only
    $mail->SMTPAuth = true;                  // enable SMTP authentication
    $mail->Host = "mail.stepone.ro"; // sets the SMTP server
    $mail->Port = 25;                    // set the SMTP port for the GMAIL server
    $mail->Username = "erp@stepone.ro"; // SMTP account username
    $mail->Password = "20erp20";        // SMTP account password

    $mail->SetFrom($address, $emailName . ' | Step One');

    $mail->AddReplyTo($address, $emailNamer . ' | Step One');

    $mail->Subject = "ERP: $ssubject";

    $mail->MsgHTML($body);


    if ($mail->IsError()) {
        echo "<br> BA:" . $mail->ErrorInfo;
    }
//$address = "whoto@otherdomain.com";
    $mail->AddAddress($address, $emailName);

//$mail->AddAttachment("images/phpmailer.gif");      // attachment
//$mail->AddAttachment("images/phpmailer_mini.gif"); // attachment
//
    if (!$mail->Send()) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    } else {
        echo "Message sent!";
    }
}

function getVINid($sid) { // s=1 camioane s=2 semiremorci
    $param = explode("-", $sid);
    if (count($param) > 1) {
        return getVIN($param[0], $param[1]);
    } else {
        return '';
    }
}

function getVIN($id, $s) { // s=1 camioane s=2 semiremorci
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    if ($s == 1) {
        $s_s = 's=1';
    }
    if ($s == 2) {
        $s_s = '(s=2 or s=3)';
    }
    $sql = " select serie_sasiu from all_auto where id=$id and $s_s limit 0,1";
    //echo $sql;
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $row['serie_sasiu'];
    }
    mysqli_close($db);
    return $srez;
}

// end getVIN
// end getVIN

function getIDbyVin($vin) { // s=1 camioane s=2 semiremorci
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select id from f_auto where vin='$vin' limit 0,1";
    //echo $sql;
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $row['id'];
    }
    mysqli_close($db);
    return $srez;
}

// end getVIN

function getVinbyID($iid) { // s=1 camioane s=2 semiremorci
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select vin from f_auto where id='$iid' limit 0,1";
    // echo $sql;
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = $row['vin'];
    }
    mysqli_close($db);
    return $srez;
}

// end getVIN

function getMaxDatAlocareVin($vin) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $maxdata = date("Y-m-d");
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT MAX(datas) as max from camioane_flota where vin='$vin'";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $maxdata = $row['max'];
    }
    mysqli_close($db);
    return $maxdata;
}

function getMaxDatAlocareID($iid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $maxdata = date("Y-m-d");
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT MAX(datas) as max from f_auto_flota where id=$iid";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $maxdata = $row['max'];
    }
    mysqli_close($db);
    return $maxdata;
}

function getUserName($iId) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT Nume ,Prenume from utilizatori where id=$iId";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['Nume'] . ' ' . $row['Prenume'];
    }
    mysqli_close($db);
    return $rez;
}

function getsoldflota($iidflota, $iidmoneda) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "select sum(suma) as s,id_moneda from f_soferi_bani_flota where id_flota=$iidflota and id_moneda=$iidmoneda and del=0 group by id_moneda ";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['s'];
    }
    mysqli_close($db);
    return $rez;
}

function getNrFactura($icompany) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $SQL = "select concat(serie_factura,' ',lastnrfactura) as rez from f_company where id=$icompany ;";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['rez'];
    }

    $SQL = "UPDATE f_company SET lastnrfactura= lastnrfactura + 1 where id=$icompany ;";
    mysqli_query($db,$SQL);
    writeLog('f_company', $SQL);
    mysqli_close($db);
    return $rez;
}

function getNrFactura_2($icompany) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "call getnrfactura($icompany,@l);select @l;";

    //UPDATE f_company SET lastnrfactura= lastnrfactura + 1 where id=$icompany;";

    mysqli_query($db,$SQL);
    writeLog('f_company', $SQL);
//    $SQL="select concat(serie_factura,' ',lastnrfactura) as rez from f_company where id=$icompany";                    
//    $result = mysqli_query($db,$SQL); 
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['@l'];
    }
    mysqli_close($db);

    return $rez;
}

function setFacturaPrint($idfactura, $suma, $suma_ron, $userid, $stamp) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "UPDATE f_factura SET print_total=$suma ,print_total_ron=$suma_ron ,print_iduser=$userid, print_stamp='$stamp' where id=$idfactura";
    writeLog("f_factura", $SQL);
//echo $SQL; die;
    mysqli_query($db,$SQL);
    mysqli_close($db);
    return $rez;
}

function convertKaufTemp($r) {
    // conversie temperatura din R in +/- grade
    $arr = array("r11" => "FNF", 'r12' => "+15", 'r13' => "+1", 'r14' => "-24");
    $rez = $arr[$r];
    return $rez;
}

function convertDateDMYtoYMD($sData) {
    // list($day, $month, $year) = split('[/.-]', $sData);
    list($year, $month, $day) = multiexplode( array(".","-","/"), $sData);

    //Y-m-d
    return $year . '-' . $month . '-' . $day;
}

function convertDateYMDtoDMY($sData) { 
     list($year, $month, $day) = multiexplode( array(".","-","/"), $sData);
//Y-m-d
  return $day . '-' . $month . '-' . $year;
}

function build_sql_insert($table, $data) {
    unset($data['t']);
    unset($data['oper']);
    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (" . implode(', ', $key) . ") "
            . "VALUES ('" . implode("', '", $val) . "')";

    return($sql);
}

function multiexplode ($delimiters,$string) {

    $ready = str_replace($delimiters, $delimiters[0], $string);
    $launch = explode($delimiters[0], $ready);
    return  $launch;
}
function clear_param(&$data) {
    unset($data['t']);
    unset($data['oper']);
    unset($data['filters']);

    unset($data['nd']);
    unset($data['_search']);
    unset($data['rows']);
    unset($data['page']);
    unset($data['sidx']);
    unset($data['sord']);
    unset($data['drange']);
    unset($data['export']);
    unset($data['title']);
    unset($data['predef']);
    return ($data);
}

function build_sql_insert_id($table, $data) {
    unset($data['t']);
    unset($data['oper']);
    if (isset($data['id'])) {
        if ($data['id'] != 'NULL')
            unset($data['id']);
    }
//    unset ($data['id']);

    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (" . implode(', ', $key) . ") "
            . "VALUES ('" . implode("', '", $val) . "')";

    $sql = str_replace("'LAST_INSERT_ID()'", "LAST_INSERT_ID()", $sql);
    $sql = str_replace("'NULL'", "NULL", $sql);

    return($sql);
}

function build_sql_insert_fld($table, $data, $fld) {
    unset($data['t']);
    unset($data['oper']);
    unset($data['id']);
    unset($data[$fld]);


    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (`" . implode('`, `', $key) . "`) "
            . "VALUES ('" . implode("', '", $val) . "')";
    // extrag ' for last id'
    $sql = str_replace("'LAST_INSERT_ID()'", "LAST_INSERT_ID()", $sql);
    $sql = str_replace("'NULL'", "NULL", $sql);

    return($sql);
}

/* function to build SQL UPDATE string */

function build_sql_update($table, $data, $where) {
    unset($data['t']);
    unset($data['oper']);
    $cols = array();
    foreach ($data as $key => $val) {
        $key=trim($key);
        $cols[] = "`$key` = '$val'";
    }
    $sql = "UPDATE $table SET " . implode(', ', $cols) . " WHERE $where";

    return($sql);
}

function build_sql_update_id($table, $data) {
    $where = 'id=' . $data['id'];
    unset($data['id']);
    return (build_sql_update($table, $data, $where));
}

function build_sql_update_fld($table, $data, $fld) {
    $where = "$fld='" . $data[$fld] . "'";
    unset($data['id']);
    return (build_sql_update($table, $data, $where));
}

function build_sql_where($data) {
    $cols = array();
    foreach ($data as $key => $val) {
        $cols[] = "$key = '$val'";
    }
    $sql = implode(' and ', $cols);

    return($sql);
}

function build_sql_whereLike($data) {
    $cols = array();
    foreach ($data as $key => $val) {
        if ((substr($key, 0, 3) == 'id_') or ( substr($key, 0, 4) == 'data') or ( strpos($key, "total") !== false ) or ( strpos($key, "suma") !== false )) {
            $cols[] = "$key = '$val'";
        } else {
            $vv = "%" . trim($val) . "%";
            $cols[] = "$key like \"" . $vv . "\"";
        }
    }
    $sql = implode(' and ', $cols);

    return($sql);
}

function build_sql_whereLike2($data) {
    $cols = array();
    foreach ($data as $key => $val) {
        $tip = 1;
        if ((substr($key, 0, 3) == 'id_') or ( substr($key, 0, 4) == 'data') or ( substr($key, 0, 2) == 'km') or ( $key == 'id') or ( strpos($key, "indicativ") !== false ) or ( strpos($key, "total") !== false ) or ( strpos($key, "suma") !== false )) {
            $tip = 0;
        }
        if ($key == "id_client") {
            $tip = 1;
        }
        if ($val != "undefined") {
            if ($tip == 0) {
                $cols[] = "$key = '$val'";
            } else {
                $cols[] = "$key like '%$val%'";
            }
        }
    }
    $sql = implode(' and ', $cols);

    return($sql);
}

function build_sql_select_id($table, $data) {
    return ("select id from $table where id=" . $data['id']);
}

function build_sql_select_fld($table, $data, $fld = 'id') {
    return ("select id from $table where $fld='" . $data[$fld] . "'");
}

/**
 *  Function make update or insert in specific table base ID
 */
function insert_update_id($table, $data) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_id($table, $data);
    $lsqlU = build_sql_update_id($table, $data);
    $lsqlS = build_sql_select_id($table, $data);

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
    if ($data['id'] != '') {
        $result = mysqli_query($db,$lsqlS);
        //if (mysqli_affected_rows()==0) {
        if (mysqli_num_rows($result) == 0) {
            $result = mysqli_query($db,$lsqlI);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
                die;
            }
            $r = mysqli_insert_id($db);
            writeLog($table, $lsqlI);

            //echo $lsqlI;
        } else {
            $result = mysqli_query($db,$lsqlU);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlU BECAUSE: " .  mysqli_error($db));
                die;
            }
            writeLog($table, $lsqlU);
            $r = $data['id'];
        }
    } else {
        $result = mysqli_query($db,$lsqlI);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        $r = mysqli_insert_id($db);
        writeLog($table, $lsqlI);
    }
    echo $lsqli;
    return $r;
}

function insert_return_id($table, $data) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_id($table, $data);

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
//echo 'id='.$data['id'];
    $data['id'] = trim($data['id']);

    if ($data['id'] == '') {
        //if (mysqli_affected_rows()==0) {
        $result = mysqli_query($db,$lsqlI);
        $r = mysqli_insert_id($db);
        //echo 'r'.$r.$lsqlI;
        // return ("{success: $r}");
        return $r;
    } else
        return 0;
    mysqli_close($db);
}

function update_key($table, $data, $key) {
    global $dbhost, $dbuser, $dbpassword, $database;

    $lsqlU = build_sql_update($table, $data, $key);
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $result = mysqli_query($db,$lsqlU);

    $r = '>' . mysqli_errno($db) .  mysqli_error($db);
    if (mysqli_errno($db) == 0) {
        $r = '';
    }
    // echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    mysqli_close($db);
    // return ("{success: $r}");
    return $r;
}

function insert_h_l_byID($table, $data, $tableL, $dataL, $idintableL) { // autodata2 este campul din a doua tabela in care se pune id-ul
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

//*** Start Transaction ***//  
    mysqli_query($db,'SET AUTOCOMMIT=0') or die( mysqli_error($db));
    mysqli_query($db,'START TRANSACTION') or die( mysqli_error($db));
    $data['id'] = 'NULL';
    $lsqlI = build_sql_insert_id($table, $data);
//echo $lsqlI;
    $result = mysqli_query($db,$lsqlI);
    $lastid = mysqli_insert_id($db);

    $dataL[$idintableL] = $lastid;
    //$dataL[$idintableL]='LAST_INSERT_ID()';

    writeLog($table, $lsqlI);
    $lsqlI = build_sql_insert_id($tableL, $dataL);
//echo $lsqlI;

    $result = mysqli_query($db,$lsqlI);

    $r = ">" . mysqli_errno($db) .  mysqli_error($db);
    if (mysqli_errno($db) == 0) {
        $r = '';
    }
    // echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    writeLog($tableL, $lsqlI);
    mysqli_query($db,'COMMIT') or die( mysqli_error($db));
    mysqli_query($db,'SET AUTOCOMMIT=1') or die( mysqli_error($db));

    mysqli_close($db);
    // return ("{success: $r}");
    return $r;
}

function insert_h_l_byIDArray($table, $data, $tableL, $dataLa, $idintableL) { // autodata2 este campul din a doua tabela in care se pune id-ul
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

//*** Start Transaction ***//  
    mysqli_query($db,'SET AUTOCOMMIT=0') or die( mysqli_error($db));
    mysqli_query($db,'START TRANSACTION') or die( mysqli_error($db));
    $data['id'] = 'NULL';
    $lsqlI = build_sql_insert_id($table, $data);
//echo $lsqlI;
    $result = mysqli_query($db,$lsqlI);
    $lastid = mysqli_insert_id($db);

    foreach ($dataLa as &$dataL) {
        $dataL[$idintableL] = $lastid;
        $dataL[$idintableL] = $lastid;
        writeLog($table, $lsqlI);
        $lsqlI = build_sql_insert_id($tableL, $dataL);
        $result = mysqli_query($db,$lsqlI);
    }



    $r = ">" . mysqli_errno($db) .  mysqli_error($db);
    if (mysqli_errno($db) == 0) {
        $r = '';
    }
    // echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    writeLog($tableL, $lsqlI);
    mysqli_query($db,'COMMIT') or die( mysqli_error($db));
    mysqli_query($db,'SET AUTOCOMMIT=1') or die( mysqli_error($db));

    mysqli_close($db);
    // return ("{success: $r}");
    return $r;
}

function insert_update_fld($table, $data, $fld = 'id') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_fld($table, $data, $fld);
    $lsqlU = build_sql_update_fld($table, $data, $fld);
    $lsqlS = build_sql_select_fld($table, $data, $fld);
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
    if ($data['id'] != '') {
        $result = mysqli_query($db,$lsqlS);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        //if (mysqli_affected_rows()==0) {
        if (mysqli_num_rows($result) == 0) {
            $result = mysqli_query($db,$lsqlI);
            writeLog($table, $lsqlI);
            $r = 'I';
            //echo $lsqlI;
        } else {
            $result = mysqli_query($db,$lsqlU);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
                die;
            }
            writeLog($table, $lsqlU);
            $r = 'U';
        }
    } else {
        $result = mysqli_query($db,$lsqlI);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        writeLog($table, $lsqlI);
        $r = 'I';
    }

//echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    mysqli_close($db);
    return ("{success: $r}");
}

/**
 *  Function return id from nomenclator
 */
function return_id($table, $field, $svalue) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlS = "select id from $table where $field='$svalue';";
//die($lsqlS);
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $result = mysqli_query($db,$lsqlS);
    $res = 0;
    if (mysqli_num_rows($result) == 0) {
        $res = 0;
    } else {
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $res = $row['id'];
        }
    }
    mysqli_close($db);
    return ($res);
}

function return_field($table, $field) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlS = "$table ;";
//die($lsqlS);
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $result = mysqli_query($db,$lsqlS);
    $res = 0;
    if (mysqli_num_rows($result) == 0) {
        $res = 0;
    } else {
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $res = $row[$field];
        }
    }
    mysqli_close($db);
    return ($res);
}

/**
 *  Function that add idd record in array for insert/update
 */
function build_array_with_id($data) {
    // id sofer
    //if (in_array("sofer", $data)) { echo "Got Irix"; }   
    if (isset($data['sofer'])) {
        $data['id_sofer'] = return_id('angajati', 'nume', $data['sofer']);
    }
    // id camion
    if (isset($data['nr_camion'])) {
        $data['id_camion'] = return_id('(select * from f_q_auto where sold=0 and del=0 and tip="autotractor" ) as t ', 'nr', $data['nr_camion']);
    }
    // id semiremorca
    if (isset($data['nr_semiremorca'])) {
        $data['id_semiremorca'] = return_id('(select * from f_q_auto where sold=0 and del=0 and tip="semiremorca" ) as t ', 'nr', $data['nr_semiremorca']);
    }

    return ($data);
}

/**
 *  Function do DEL
 */
function del_id($localtable, $iid, $idfld = 'id') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "update $localtable set del=1 where $idfld='$iid'";
    writeLog($localtable, $ssql);
//	echo $ssql;
    mysqli_query($db,$ssql);
    mysqli_close($db);
    return ( $ssql);
}

function replacefromarray($txt, $data) {
    foreach ($data as $key => $val) {
        // $cols[] = "$key = '$val'";
        $txt = str_replace("{" . $key . "}", $val, $txt);
    }
    return ($txt);
}

/**
 * fonction return date time stamp ready to insert in mysql table
 */
function getstampdatetime() {
    //y-m-d hh:mm:ss
    return date("Y-m-d : H:i:s", time());
}

function getstampdate() {
    //y-m-d hh:mm:ss
    return date("Y-m-d", time());
}

/**
 * returneaza datele clientului pt factura
 */
function getclientdata4fact($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select * from clienti where ID=$id ";
    //echo $sql;
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srez = "<br/>Cumparator: <b>" . $row['Nume'] . "</b><br />
        Reg. Com.:<b> " . $row['NrInregFiscala'] . "</b><br />
        CIF:<b> " . $row['CodFiscal'] . "</b><br />
        Iban:<b> " . $row['NrCont'] . "</b><br />
        Banca:<b> " . $row['banca'] . "</b><br />
        Sediu:<b> " . $row['AdresaClient'] . '</b><br />'
                . "<b>" . $row['extratext'] . '</b>';
    }
    mysqli_close($db);
    return $srez;
}

// end 

/**
 * genNrIntermediere($userid,getstampdatetime());
 */
function genNrIntermediere($iid, $user, $sdata) {
    // codul userului
    $oldID = userIntermediereCodOLD($iid);
    if (strlen($oldID) > 2) { // daca cursa este intermediata da acelasi nr
        return $oldID;
    } else {
        $scod = userIntermediereCod($user);
        // format data
        $sdata = substr($sdata, 0, 10);
        list($year, $month, $day) = explode('-', $sdata);
        $part = 'STP' . $day . $month . $year;
        //catepe zi
        $icate = userIntermediereCount($scod, $sdata, $part) + 1;
        $icate = str_pad($icate, 4, '0', STR_PAD_LEFT);
        return $scod . $icate . $part;
    }
}

function userIntermediereCodOLD($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $rez = '';
    $sql = "select id,i_nr from f_curse where id=$id limit 0,1";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['i_nr'];
    }
    //  echo ">". $rez;
    mysqli_close($db);
    return $rez;
}

function userIntermediereCod($user) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $rez = '';
    $sql = "select id, left(nume,1) as n, left(ifnull(prenume,''),1) as p from utilizatori where del=0 and id=$user limit 0,1";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['n'] . $row['p'];
    }
    //  echo ">". $rez;
    mysqli_close($db);
    return $rez;
}

function userIntermediereCount($scod, $sdata, $part) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $rez = 0;
//    $sql = "select count(*) as c from  f_curse where date(i_save_stamp)=date('$sdata') and i_id_user=$user limit 0,1";
    $sql = "select i_nr from  f_curse where date(i_save_stamp)=str_to_date('$sdata', '%Y-%m-%d') and i_nr like '%{$scod}%' order by i_nr DESC limit 0,1";
//die($sql);
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['i_nr'];
        $rez = str_replace($part, '', $rez);
        $rez = str_replace($scod, '', $rez);
    }
    mysqli_close($db);
    return intval($rez);
}

/**
 * returneaza datele de companiei pt factura
 */
function getcompanydata4fact($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select * from f_company where id=$id";
    //echo $sql;
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';

    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
//    print_r($row);
    $srezi = "<br/>Emitent/Seller: <b>" . $row['denumire'] . "</b><br />Nr de ordine in reg.com./anul: <b>" . $row['j'] .
            "</b><br />Sediul:<b> " . $row['adresa'] .
            "</b><br />Capital Social:<b> " . $row['capital_social'] .
            "</b><br />Cod TVA/VAT:<b> " . $row['cui'] . '</b>';
    //echo $srezi; 
    mysqli_close($db);
    return $srezi;
}

// end 
//        "</b><br />Contul:<b>".$contu."</b><br />Banca/Bank:<b>".$row['banca']."</b><br />Swift code:<b>".$row['swift'].'</b>';


function getcompanyBank($arrbank, $defaultM) {
    global $dbhost, $dbuser, $dbpassword, $database;
    //die (count($arrbank));
    //if (strlen($arrbank)==0) die("NU A FOST ALES NICI UN CONT !!!");
    $inlist = '';
    $rows = 0;
//   $srezi='';
    foreach ($arrbank as $key => $value) {
        if (strlen($inlist) > 0) {
            $inlist = $inlist . ',';
        }
        $inlist = $inlist . "$value";
    }

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select *, get_moneda(id_moneda) as moneda from f_company_bank where id in ($inlist) order by id_moneda";

    $result = mysqli_query($db,$sql) or die("NU A FOST ALES NICI UN CONT !!! <br />Couldn t execute query." .  mysqli_error($db));
    $srezi = '';
    $stxt = '';
    $bCurrency = 0;
    $lastCurrency = 0;
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $srezi = $srezi . "<br />Contul:<b> " . $row['iban'] . ' - ' . $row['moneda'] . "</b><br />Banca/Bank:<b> " . $row['bank'] . "</b><br />Swift code:<b> " . $row['swift'] . '</b>';
        $stxt = $row['txt'];
        $id_moneda = $row['id_moneda'];
        $rows += 3;
        if ($lastCurrency != 0) {
            if ($lastCurrency != $row['id_moneda']) {
                $bCurrency = 1;
                $lastCurrency = $row['id_moneda'];
            }
        } else {
            $lastCurrency = $row['id_moneda'];
        }
        if (strlen($row['bank']) > 30) {
            $rows += (strlen($row['bank']) / 30);
        }
    }
    if (bCurrency > 0) {
        //many currencies
        // get default
        $id_moneda = $defaultM;
    }

    mysqli_close($db);
    return array($srezi, $stxt, $id_moneda, $rows);
}

// end 

/**
 * returneaza datele de user pt factura
 */
function getuserdata4fact($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select * from utilizatori where ID=$id limit 0,1";

    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
//        $srez = '<b>Semnatura si stampila</b><br>' . $row['Nume'] . ' ' . $row['Prenume'] . '&nbsp;' . $row['SeriaNR'] . '<br /> CNP:' . $row['CNP'];
         $srez = '<b>Semnatura si stampila</b><br>' . $row['Nume'] . ' ' . $row['Prenume'] ;
    }
    mysqli_close($db);
    return $srez;
}

function getuserdata4factA($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $sql = "select Nume, Prenume from utilizatori where ID=$id limit 0,1";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    mysqli_close($db);
    return $row;
}

// end 

function get_intermediere_template($id_client) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select clienti.ID,f_nom_clienti_tip_marfa.contract from
        clienti left join f_nom_clienti_tip_marfa on clienti.id_tip_marfa=f_nom_clienti_tip_marfa.id
        where clienti.ID=$id_client";

    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $tpl = $row['contract'];

    mysqli_close($db);
    $tpl_ret = $tpl_path . '/intermedieri/' . $tpl;
//   die($tpl_ret);
    $fh = fopen($tpl_ret, 'r') or die("Can't open file");
    $tpl_r = fread($fh, filesize($tpl_ret));
    fclose($fh);
    return $tpl_r;
}

// end 

function get_intermediere_firma($id_client) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from f_q_furnizor where ID=$id_client";

    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $tpl = "<b>CATRE:</b>" . $row['Nume'] . "<br>";
    $tpl .= "<b>IN ATENTIA:</b>" . $row['PersoanaContact'] . "<br>";
    $tpl .= "<b>FAX:</b>" . $row['TelefonContact'];

    mysqli_close($db);

    return $tpl;
}

// end 

function get_intermediere_descarcari($id_cursa) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from f_curse_l where del=0 and id_cursa=$id_cursa order by pos ASC,  unload_time ASC ";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $ll = '';
    $ii = 1;
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $ii++;
        $tip = get_pctInt_type($row["pos"], $row["tip_pctintermediar"]);
        $ll .= "<br /><b>" . $ii . ". " . $tip . ":</b> " . $row["unload_loc"] . ", " . $row["address_unload"] . "<br />";
        $ll .= "&nbsp;<b>Data  " . $row["tipu"] . ":</b> " . format_datetime_datetime($row["unload_time"]) . "<br />";
    }
    mysqli_close($db);

    return $ll;
}

function get_pctInt_type($pos, $tip) {
    $rez = '';
    if ($tip == 1) {
        $rez .= " Descarcare";
    } else {
        $rez .= " Incarcare";
    }
    if ($pos >= 80) {
        $rez .= " Finala";
    };
    return $rez;
}

function get_intermediere_parola($id_cursa) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from f_curse where id=$id_cursa ";

    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $ii++;
        $ll .= "<b>NUMAR DE REFERINTA LA INCARCARE (USER):</b>&nbsp;" . $row["ref_user"] . "<br>";
        $ll .= "<b>CHECK NUMBER (PAROLA):</b>&nbsp;" . $row["ref_pass"] . "<br>";
    }



    mysqli_close($db);

    return $ll;
}

// end

function get_intermediere_user($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from utilizatori where ID=$id ";


    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $ii++;
        $ll .= $row["Nume"] . " " . $row["Prenume"] . "<br />";
        $ll .= "Mobil:" . $row["mobil"] . "<br />";
        $ll .= "Tel:" . $row["telefon"] . "<br />";
        $ll .= "Fax:" . $row["fax"] . "<br />";
        $ll .= "Email:" . $row["email"];
    }



    mysqli_close($db);

    return "" . $ll;
}

// end

function get_intermediere_signature($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from utilizatori where ID=$id ";


    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = $signaturefolder . $row["signature"];
    mysqli_close($db);

    return $ll;
}

// end
/**
 * Get logo for display
 * @global string $dbhost
 * @global string $dbuser
 * @global string $dbpassword
 * @global string $database
 * @global string $tpl_path
 * @global string $signaturefolder
 * @param type $id
 * @return string
 */
function get_logo($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder, $folderLogo;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $sql = "select logo from f_company where id=$id ";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = $folderLogo . $row["logo"];
    mysqli_close($db);

    return $ll;
}

/**
 * Get company address
 * @global string $dbhost
 * @global string $dbuser
 * @global string $dbpassword
 * @global string $database
 * @global string $tpl_path
 * @global string $signaturefolder
 * @global string $folderLogo
 * @param type $id
 * @return type
 */
function getCompanyAddress($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder, $folderLogo;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $sql = "select * from f_company where id=$id ";
    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = "<b>" . $row["denumire"] . "</b>" . $row["print_address"];
    mysqli_close($db);

    return $ll;
}

// end

function get_intermediere_header($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from f_company where id=$id ";


    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = $signaturefolder . $row["header"];
    mysqli_close($db);

    return $ll;
}

// end

function get_intermediere_stamp($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select * from f_company where id=$id ";


    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = $signaturefolder . $row["stamp"];
    mysqli_close($db);

    return $ll;
}

// end

function get_companyName($id) {
    global $dbhost, $dbuser, $dbpassword, $database, $tpl_path, $signaturefolder;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = "select denumire from f_company where id=$id ";


    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));

    $ll = '';
    $ii = 1;
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $ii++;
    $ll = $row["denumire"];
    mysqli_close($db);

    return $ll;
}

// end

/**
 *  session functions
 * 
 */
function saveForm() {
    //global $_SESSION;
    $currentFile = $_SERVER["SCRIPT_NAME"];
    $parts = Explode('/', $currentFile);
    $currentFile = $parts[count($parts) - 1];



    $nosaveform = array("start", "main.");
    if (in_array(substr($currentFile, 0, 5), $nosaveform)) {
        
    } else {
        $_SESSION['form'] = $currentFile;
        saveSession();
    }
}

function saveSession() {
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION;

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    $ssession = serialize($_SESSION);
    $ssession = htmlentities($ssession, ENT_QUOTES);
    $sstamp = getstampdatetime();
    $SQL = "delete from f_session where id_user=$iduser";
    mysqli_query($db,$SQL);
    $SQL = "insert into f_session (id_user,session,stamp) values($iduser,'$ssession','$sstamp')";
    mysqli_query($db,$SQL);
    mysqli_close($db);
    //return $rez;
}

function readSession() {
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    $SQL = "select session from f_session where id_user=$iduser";
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." .  mysqli_error($db));
    if (mysqli_num_rows($result) == 0) {
        $rez = '';
    } else {
        $row = mysqli_fetch_array($result);
        $arrayString = html_entity_decode($row['session'], ENT_QUOTES);
        $rez = unserialize($arrayString);
    }
    mysqli_close($db);
    return $rez;
}

function writeLog($stable, $ssql) {
    //  echo 'writlog'."\n";
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION, $_SERVER;
    $dblog = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dblog));
    mysqli_select_db($dblog,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    //  echo 'log'."\n";
    $ssql = htmlentities($ssql, ENT_QUOTES);
    if (isset($_SESSION['form'])) {
        $sform = $_SESSION['form'];
    } else
        $sform = '-';
    $sip = $_SERVER['REMOTE_ADDR'];
    $sip2 = get_ip_address();
    $SQL = "insert into f_log (tbl,phrase,id_user,form,ip,ip2) values('$stable','$ssql',$iduser,'$sform','$sip','$sip2')";
    // echo 'log sql '.$SQL."\n";
    mysqli_query($dblog,$SQL);
    //   echo 'log query'."\n";
    //  mysqli_close($dblog);
    $rez=true;
    return $rez;
//    echo 'log'."\n";
}

function format_datetime_date($sdate) {
    $a = explode(' ', $sdate);
    $b = explode('-', $a[0]);
    $rez = $b[2] . "." . $b[1] . "." . $b[0];
    return $rez;
}

function format_datetime_datetime($sdate) {
    $a = explode(' ', $sdate);
    $b = explode('-', $a[0]);
    $c = explode(':', $a[1]);
    $rez = $b[2] . "." . $b[1] . "." . $b[0] . " " . $c[0] . ":" . $c[1];
    return $rez;
}

function get_ip_address() {
    foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                    return $ip;
                }
            }
        }
    }
}

function pers_needdata($iId) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $SQL = "SELECT need_data from f_personal_properties where id=$iId";
    $result = mysqli_query($db,$SQL);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $rez = $row['need_data'];
    }
    mysqli_close($db);
    return $rez;
}

function ValidBrowser() {
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $bname = 'Unknown';
    $platform = 'Unknown';
    $version = "";
    $rez = false;
// touch support for any browser
    return true;
    if (strpos($u_agent, "Touch") > 0)
        return true;

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    } elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    } elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }

    // Next get the name of the useragent yes seperately and for good reason
    if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    } elseif (preg_match('/Firefox/i', $u_agent)) {
        $bname = 'Mozilla Firefox';
        $ub = "Firefox";
    } elseif (preg_match('/Chrome/i', $u_agent)) {
        $bname = 'Google Chrome';
        $ub = "Chrome";
        $rez = true;
    } elseif (preg_match('/Safari/i', $u_agent)) {
        $bname = 'Apple Safari';
        $ub = "Safari";
    } elseif (preg_match('/Opera/i', $u_agent)) {
        $bname = 'Opera';
        $ub = "Opera";
    } elseif (preg_match('/Netscape/i', $u_agent)) {
        $bname = 'Netscape';
        $ub = "Netscape";
    }

    // finally get the correct version number
    $known = array('Version', $ub, 'other');
    $pattern = '#(?<browser>' . join('|', $known) .
            ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (!preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }

    // see how many we have
    $i = count($matches['browser']);
    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
            $version = $matches['version'][0];
        } else {
            $version = $matches['version'][1];
        }
    } else {
        $version = $matches['version'][0];
    }

    // check if we have a number
    if ($version == null || $version == "") {
        $version = "?";
    }
//    die( $ub);
    if ($ub == "MSIE" && $version > 9)
        $rez = true;
    return $rez;
}

function checkValueId($reqValue, $sType, $sData) {
    $res = '';
    $reqValue = strtolower($reqValue);
    $sData = "'$sData'";
    if (strlen(trim($reqValue)) > 0) {
    switch ($sType) {
        case "sofer":
//            $squery = "(select * from (select id, lower(trim(concat(f_personal.nume,' ',ifnull(f_personal.prenume,'')))) AS np,get_pers_status_data(id,'$sData') AS id_status from f_personal where id_profesie=1 and del=0) as t where id_status=1 ) as t  ";
//            $IDL = return_id($squery, 'np', $reqValue);            
            $squery = "select getPersId('$reqValue') as np";
            $IDL = return_field($squery, 'np');
            Break;
        case "camion":
//            $squery = "(select id , lower(nr) as np from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sData) AS `sold` from `f_auto` where id_auto_type=1 and del=0) as t where sold=0 ) as t  ";
            $squery = "select get_camionID('$reqValue', $sData) as np";
            $IDL = return_field($squery, 'np');
//            die($squery);
            break;
        case "semiremorca":
//            $squery = "(select id, lower(nr) as np from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sData) AS `sold` from `f_auto` where id_auto_type=2 and del=0) as t where sold=0 ) as t  ";
            $squery = "select get_camionID('$reqValue', $sData) as np";
            $IDL = return_field($squery, 'np');
            break;
    }
//die($squery);

//        $IDL = return_id($squery, 'np', $reqValue);
//        $IDL = return_field($squery, 'np');
        if ($IDL == 0) {
            $res = "</br> $sType $reqValue nu exista ";
        }
    } else {
        $res = "</br> $sType $reqValue nu exista ";
    }
    return array($res, $IDL);
}

function checkGetValue($reqValue, $sType, $sdata) {
    $res = '';
    $id = 0;
    $arr = array();

    if (strlen(trim($reqValue)) > 0) {
        switch ($sType) {
            case "camion":
                $squery = "(select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,'$sdata') AS `sold` from `f_auto` where id_auto_type=1 and del=0) as t where sold=0) as t  ";
                break;
            case "semiremorca":
                $squery = "(select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,'$sdata') AS `sold` from `f_auto` where id_auto_type=2 and del=0) as t where sold=0) as t  ";
                break;
            case "alteauto":
                $squery = "(select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,'$sdata') AS `sold` from `f_auto` where id_auto_type>2 and del=0) as t where sold=0) as t  ";
                break;
        }

        $id = return_id($squery, 'nr', $reqValue);
        if ($id == 0 or trim($id) == '') {
            $res = "</br> $sType $reqValue nu exista ";
            $id = 0;
        }
//        else $rez=$id;
    }
    $arr['id'] = $id;
    $arr['err'] = $res;
    return json_encode($arr);
//    return $res;
}

function checkParamTypeNr($aData, $sField, $errMsg) {
    $rez = "";
    if (isset($aData[$sField])) {
        if (is_numeric($aData[$sField])) {
            if ($aData[$sField] < 0) {
                $rez .= "$errMsg negativ";
            }
        } else
            $rez .= "$errMsg nu este numeric";
    }
    if (strlen($rez) > 0) {
        $rez = "<br />" . $rez;
    }
    return $rez;
}

function sendErrorDie($err) {
    header("HTTP/1.0 404 Error $err");
    die;
}

function checkParamStrLen($aData, $sField, $slen, $errMsg) {
    $rez = "--";
    if (isset($aData[$sField])) {
        if (strlen(trim($aData[$sField])) < 3) {
            $rez .= "$errMsg prea mic";
        }
    } else
        $rez .= "8";
    if (strlen($rez) > 0) {
        $rez = "<br />" . $rez;
    }
    return $rez;
}

// calcul conform contract
// without intermediar destinations
function calcul_contract($id_contract, $sursa, $destinatia, $owrt, $stemp, &$skm, &$imoneda) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $dbu = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dbu));
    mysqli_select_db($dbu,$database) or die("Error conecting to db.");
    $srez = "-1";
    $ssql = "select f_contract_dest_tarife.*, get_moneda(`f_contract`.id_moneda) as id_moneda from f_contract_dest_tarife left join f_contract on f_contract_dest_tarife.id_contract=f_contract.id where sursa='$sursa' and locatie='$destinatia' and id_contract=$id_contract and auto_suma=1";
    //echo $ssql;
    $result = mysqli_query($dbu,$ssql) or die("Couldn t execute query." .  mysqli_error($dbu));
    $num_rows = mysqli_num_rows($result);


    if ($num_rows == 0) {
        $srez = "-1";
    } else {
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $skm = $row["distanta"];
            $imoneda = $row["id_moneda"];
//            die( $ssql); 
            if ($stemp == 'prelata') {

                if ($owrt == 'RT') {
                    $fld = "rt";
                }
                if ($owrt == 'OW') {
                    $fld = "ow";
                }
            }
            if ($stemp == 'frigo') {

                if ($owrt == 'RT') {
                    $fld = "rt_frigo";
                }
                if ($owrt == 'OW') {
                    $fld = "ow_frigo";
                }
            }
            if ($stemp == 'congelate') {
                if ($owrt == 'RT') {
                    $fld = "congelate_rt";
                }
                if ($owrt == 'OW') {
                    $fld = "congelate_ow";
                }
            }
            $srez = $row[$fld];
//            echo "<br>fiels: " . $fld . "<br>";
        }
    }
    mysqli_close($dbu);
    return $srez;
}

function getContractCostMediu($iid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select  cost_mediu as rez from f_contract  where id=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = 0;
    if ($num_rows > 1)
        $srez = -1;
    else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = $row["rez"];
    }
    mysqli_close($db);
    return $srez;
}
function calcul_contract3($id_contract, $sursa, $destinatia, $destinatii, $owrt, $stemp, &$skm, &$imoneda) {
    $srez=calcul_contract2($id_contract, $sursa, $destinatia, $destinatii, $owrt, $stemp, $skm, $imoneda);
    if ($id_contract==80) {echo ("<br>gasit".$srez);}
    if ($srez==-1) {
        // echo("$id_contract<br>");
        $srez=getContractCostMediu($id_contract);
    }
    if ($id_contract==80) {echo ("<br>gasit".$srez);}
    return $srez;
}

// with combi if it is tested
function calcul_contract2($id_contract, $sursa, $destinatia, $destinatii, $owrt, $stemp, &$skm, &$imoneda) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $dbu = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dbu));
    mysqli_select_db($dbu,$database) or die("Error conecting to db.");
    $srez = "-1";
    $typeC = getContractCombi($id_contract);

    switch ($typeC) {
        case 1: $destinatia = $destinatii;
        case 0: $ssql = "select f_contract_dest_tarife.*, get_moneda(`f_contract`.id_moneda) as id_moneda from f_contract_dest_tarife left join f_contract on f_contract_dest_tarife.id_contract=f_contract.id where sursa='$sursa' and locatie='$destinatia' and id_contract=$id_contract and f_contract_dest_tarife.del=0";
            $result = mysqli_query($dbu,$ssql) or die("Couldn t execute query." .  mysqli_error($dbu));
            $num_rows = mysqli_num_rows($result);

            break;
        case 4:
            $ssql = "select f_contract_dest_tarife.*, get_moneda(`f_contract`.id_moneda) as id_moneda from f_contract_dest_tarife left join f_contract on f_contract_dest_tarife.id_contract=f_contract.id where sursa='$sursa' and locatie='$destinatii' and id_contract=$id_contract and f_contract_dest_tarife.del=0";
            $result = mysqli_query($dbu,$ssql) or die("Couldn t execute query." .  mysqli_error($dbu));
            $num_rows = mysqli_num_rows($result);
            if ($num_rows == 0) {
                $ssql = "select f_contract_dest_tarife.*, get_moneda(`f_contract`.id_moneda) as id_moneda from f_contract_dest_tarife left join f_contract on f_contract_dest_tarife.id_contract=f_contract.id where sursa='$sursa' and locatie='$destinatia' and id_contract=$id_contract and f_contract_dest_tarife.del=0";
                $result = mysqli_query($dbu,$ssql) or die("Couldn t execute query." .  mysqli_error($dbu));
                $num_rows = mysqli_num_rows($result);
            }
            break;
        default:
            return -1;
    }

//    $ssql = "select f_contract_dest_tarife.*, get_moneda(`f_contract`.id_moneda) as id_moneda from f_contract_dest_tarife left join f_contract on f_contract_dest_tarife.id_contract=f_contract.id where sursa='$sursa' and locatie='$destinatia' and id_contract=$id_contract";
//    $result = mysqli_query($db,$ssql, $dbu) or die("Couldn t execute query." .  mysqli_error($db));
//    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        $srez = "-1";
    } else {
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $skm = $row["distanta"];
//            pentru ca aducea moneda nasol
//            $imoneda = $row["id_moneda"];
            if ($stemp == 'prelata') {

                if ($owrt == 'RT') {
                    $fld = "rt";
                }
                if ($owrt == 'OW') {
                    $fld = "ow";
                }
            }
            if ($stemp == 'frigo') {

                if ($owrt == 'RT') {
                    $fld = "rt_frigo";
                }
                if ($owrt == 'OW') {
                    $fld = "ow_frigo";
                }
            }
            if ($stemp == 'congelate') {
                if ($owrt == 'RT') {
                    $fld = "congelate_rt";
                }
                if ($owrt == 'OW') {
                    $fld = "congelate_ow";
                }
            }
            $srez = $row[$fld];
        }
    }
    mysqli_close($dbu);
    return $srez;
}

//

function cleanData(&$str) {
    $str = preg_replace("/\t/", "\\t", $str);
    $str = preg_replace("/\r?\n/", "\\n", $str);
    if (strstr($str, '"'))
        $str = '"' . str_replace('"', '""', $str) . '"';
}

// filename for download
function exportexcel_query2($data, $title) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";
    // die('no'.mysqli_num_rows($data));
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
 
$i=0;
    $flag = false;
    //$result = pg_query("SELECT * FROM table ORDER BY field") or die('Query failed!');
    while (($row = mysqli_fetch_array($data, MYSQLI_ASSOC))) {
        if (!$flag) {
            // display field/column names as first row
            echo implode("\t", array_keys($row)) . "\r\n";
            $flag = true;
        }
        array_walk($row, 'cleanData');
        echo implode("\t", array_values($row)) . "\r\n";
// echo $i.'<br>'; $i++;
    }
}

// without fileds list
function exportexcel_query25($data, $title, $htitle) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");

    $flag = false;
    //$result = pg_query("SELECT * FROM table ORDER BY field") or die('Query failed!');
    while (($row = mysqli_fetch_array($data, MYSQLI_ASSOC))) {
        if (!$flag) {
            // display field/column names as first row
            echo implode("\t", $htitle) . "\r\n";
            $flag = true;
        }
        array_walk($row, 'cleanData');
        echo implode("\t", array_values($row)) . "\r\n";
    }
}

function exportexcel_query3($hval, $data, $title, $htitle) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");

    $flag = false;
    //$result = pg_query("SELECT * FROM table ORDER BY field") or die('Query failed!');
    //$i= count($hval);   
     
    while (($row = mysqli_fetch_array($data, MYSQLI_ASSOC))) {
        if (!$flag) {
            // display field/column names as first row
            echo implode("\t", $htitle) . "\r\n";
            $flag = true;
        }
        // array_walk($row, 'cleanData');
        foreach ($hval as $element) {
            echo covertNumeric4Export($row[$element]) . "\t";
        }

        echo "\r\n";
    }
}

function exportexcel_query_class2($data, $title, $htitle) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");

    $flag = false;
    //$result = pg_query("SELECT * FROM table ORDER BY field") or die('Query failed!');
    //$i= count($hval);  
    if ($data !== false)
        while ($row = $data->fetch_assoc()) {
            if (!$flag) {
                // display field/column names as first row
                echo implode("\t", $htitle) . "\r\n";
                $flag = true;
            }
            array_walk($row, 'cleanData');
            echo implode("\t", array_values($row)) . "\r\n";

            echo "\r\n";
        }
}

function exportexcel_query_class($hval, $data, $title, $htitle) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");

    $flag = false;
    //$result = pg_query("SELECT * FROM table ORDER BY field") or die('Query failed!');
    //$i= count($hval);  
    if ($data !== false)
        while ($row = $data->fetch_assoc()) {
            if (!$flag) {
                // display field/column names as first row
                echo implode("\t", $htitle) . "\r\n";
                $flag = true;
            }
            // array_walk($row, 'cleanData');
            foreach ($hval as $element) {
                echo covertNumeric4Export($row[$element]) . "\t";
            }

            echo "\r\n";
        }
}

function exportexcel_array($hval, $data, $title, $htitle) {
    global $dbhost, $dbuser, $dbpassword, $database, $expExcNrFldEF, $fordecimalsFields, $expExcStrField;
    $filename = "ERP_data_" . date('Ymd') . ".xls";

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");

    $flag = false;
    if (!$flag) {
        // display field/column names as first row
        echo implode("\t", $htitle) . "\r\n";
        $flag = true;
    }

//while (false !== ($row = mysqli_fetch_array($data, MYSQLI_ASSOC))) {
    foreach ($data as $row) {
        foreach ($hval as $element) {
            echo covertNumeric4Export($row[$element]) . "\t";
        }

        echo "\r\n";
    }
}

function cleaArrayData(&$item, $key) {
    $item = trim($item);
    $item = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $item);
}

///while($row = mysqli_fetch_array($data)){
/**
 * create between condition based on data range sent by datarange picker
 * @param type $data
 */
function createDateBetween($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        return "'" . $ad[0] . "' and '" . date('Y-m-d', strtotime('+1 day', strtotime($ad[0]))) . "'";
    }
    return "'" . $ad[0] . "' and '" . date('Y-m-d', strtotime('+1 day', strtotime($ad[1]))) . "'";
}

function createDateTimeBetween($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        return "'{$ad[0]} 00:00:00' and '{$ad[0]} 23:59:59'";
    }
    return "'{$ad[0]} 00:00:00' and '{$ad[1]} 23:59:59'";
}

function drangeTimeToList($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        return array("'{$ad[0]} 00:00:00'", "'{$ad[0]} 23:59:59'");
    }
    return array("'{$ad[0]} 00:00:00'" , "'{$ad[1]} 23:59:59'");
}
function drangeToList($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        return array("{$ad[0]}", "{$ad[0]} ");
    }
    return array("{$ad[0]} " , "{$ad[1]}");
}


function getDaysinMonthPerioada($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        $ddat=$ad[0];
         
    } else {$ddat=$ad[1];}

    $dad=explode('-',$ddat );
    return cal_days_in_month(CAL_GREGORIAN, $dad[1], $dad[0]);
}

function daysInRange($data) {
    $ad = explode(' - ', $data);
    if (count($ad) == 1) {
        return 1;
    }
    return  dateDiff_1($ad[0],$ad[1])+1;
}


function getLastDayInRange($data) {
    $ad = explode(' - ', $data);
    return  $ad[count($ad)-1];
}

function getClientInvoiceNote($iid, $itype = 1) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select distinct id_client as rez ,get_clientname(id_client) as client from f_curse  where exp_nr=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = ($itype == 1) ? 0 : "Noua";
    if ($num_rows > 1) {
        $srez = ($itype == 1) ? -1 : "Mai multi clienti";
    } else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = ($itype == 1) ? $row["rez"] : $row["client"];
        if (strlen($srez) == 0)
            $srez = "Noua";
    }
    mysqli_close($db);
    return $srez;
}

function getCurrencyInvoiceNote($iid, $itype = 1) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select distinct id_moneda as rez ,get_moneda(id_moneda) as moneda from f_curse  where exp_nr=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = ($itype == 1) ? 0 : "-";
    if ($num_rows > 1) {
        $srez = ($itype == 1) ? -1 : "Mai multi monede";
    } else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = ($itype == 1) ? $row["rez"] : $row["moneda"];
        if (strlen($srez) == 0)
            $srez = "-";
    }
    mysqli_close($db);
    return $srez;
}

function getContractType($iid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select  typeContract as rez from f_contract  where id=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = 0;
    if ($num_rows > 1)
        $srez = -1;
    else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = $row["rez"];
    }
    mysqli_close($db);
    return $srez;
}

function getContractPrag($idContract, $km) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $dbt = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dbt));
    mysqli_select_db($dbt,$database) or die("Error conecting to db.");
    $ssql = "select  tarif as rez from f_contract_praguri  where id_contract=$idContract and km >=$km order by km ASC limit 1 ";
//    die($ssql);
//    SELECT * FROM `f_contract_praguri` where id_contract=2 and km >=11250 order by km ASC limit 1
    $result = mysqli_query($dbt,$ssql) or die("Couldn t execute query." .  mysqli_error($dbt));
    $num_rows = mysqli_num_rows($result);
    $srez = 0;
    if ($num_rows > 1)
        $srez = -1;
    else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = $row["rez"];
    }
    mysqli_close($dbt);
    return $srez;
}

function getClientCursa($iid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select  id_client as rez from f_curse  where id=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = 0;
    if ($num_rows > 1)
        $srez = -1;
    else {
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $srez = $row["rez"];
    }
    mysqli_close($db);
    return $srez;
}

function getInternationalInvoiceNote($iid, $itype = 1) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "select distinct international as rez from f_curse  where exp_nr=$iid ";
    $result = mysqli_query($db,$ssql) or die("Couldn t execute query." .  mysqli_error($db));
    $num_rows = mysqli_num_rows($result);
    $srez = 0;
    if ($num_rows == 0) {
        $srez = -2;
    } else {
        if ($num_rows > 1) {
            $srez = -1;
        } else {
            $row = mysqli_fetch_array($result, MYSQLI_BOTH);
            $srez = $row["rez"];
        }
    }
    mysqli_close($db);
    if ($itype == 2) {
        switch ($srez) {
            case -2: $srez = "-";
                break;
            case 1: $srez = "International";
                break;
            case 0: $srez = "National";
                break;
            default:
                $srez = "too many";
                break;
        }
    }

    return $srez;
}

function httpPost($url, $params) {
    $postData = '';
    //create name value pairs seperated by &
    foreach ($params as $k => $v) {
        $postData .= $k . '=' . urlencode($v) . '&';
    }
//    die($postData );
    rtrim($postData, '&');
//   print_r();
//   die($postData );
//    die(getUrlPath() . $url.$postData );
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, getUrlPath() . $url);

    curl_setopt($ch, CURLOPT_HEADER, false);
//    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $fOutput = curl_exec($ch);
    $reponseInfo = curl_getinfo($ch);
    $httpResponseCode = $responseInfo['http_code'];
// echo "<br>response info:"; print_r($reponseInfo)   ; 
// echo "response code:"; var_dump($httpResponseCode)   ; 
// var_dump($fOutput);
    curl_close($ch);
    return trim($fOutput);
}

function getScriptName() {
    $arrStr = explode("/", $_SERVER['SCRIPT_NAME']);
    $arrStr = array_reverse($arrStr);
    return $arrStr[0];
}

function getUrlPath() {
    $t = $_SERVER['REQUEST_URI'];
    $t = str_replace(getScriptName(), "", $t);
    $t = $_SERVER['HTTP_HOST'] . "/" . $t;
    $t = str_replace("//", "/", $t);
    $protocol = stripos($_SERVER['SERVER_PROTOCOL'], 'https') === true ? 'https://' : 'https://';

    return $protocol . $t;
}

function getNoInvoice($sid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $SQL = "select nr from f_factura where id=$sid";
//    echo $SQL;
    $result = mysqli_query($db,$SQL);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    return $row["nr"];
}

function curPageURL_strange() {
    $pageURL = 'http';
    if ($_SERVER["HTTPS"] == "on") {
        $pageURL .= "s";
    }
    $pageURL .= "://";
    if ($_SERVER["SERVER_PORT"] != "80") {
        $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
    } else {
        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    }
    return $pageURL;
}

function curPageURL() {
    return "http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
}

function createInvoiceNote() {
    global $dbhost, $dbuser, $database, $dbpassword, $userid, $localtable_v1;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
            or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    $sql_add = "insert into f_invoicenote (id_user) values ($iduser)";
    mysqli_query($db,$sql_add);
    return mysqli_insert_id($db);
}

function deleteInvoiceNote($id) {
    global $dbhost, $dbuser, $database, $dbpassword, $userid, $localtable_v1;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
            or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    $nodeId = $id;
    $sql_add = "update f_invoicenote set del=1 where id=$nodeId;";
    mysqli_query($db,$sql_add);
    $sql_add = "update f_curse set exp_nr=NULL where exp_nr=$nodeId;";
    mysqli_query($db,$sql_add);
}

function checkCurse0km($cond) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $dbt = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dbt));
    mysqli_select_db($dbt,$database) or die("Error conecting to db.");
    $rez = 0;
    $SQL = "SELECT count(*) as c FROM `f_q_curse` left join `f_contract_dest_tarife` on id_id_contract=f_contract_dest_tarife.id_contract and sursa=load_loc and locatie=unload_loc where f_q_curse.km_tarifari=0 and f_q_curse.del=0 $cond ";
//   die($SQL);
    $result = mysqli_query($dbt,$SQL) or die("Couldn t execute query." .  mysqli_error($dbt));
    $row = mysqli_fetch_array($result, MYSQLI_BOTH);
    $rez = $row['c'];

    mysqli_close($dbt);
    return $rez;
}

function unique_id($l = 8) {
    return substr(md5(uniqid(mt_rand(), true)), 0, $l);
}

function getContractCombi($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = 0;
    $id = (int) $id;
    $SQL = "SELECT combitur as c FROM `f_contract` where id=$id ";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row['c'];
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function delFromInvoiceNote($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }


    $sql = "UPDATE f_invoicenote SET id_invoice=0 WHERE id_invoice=$id";

    if ($conn->query($sql) === TRUE) {
        $rez = "Record updated successfully";
    } else {
        $rez = "Error updating record: " . $conn->error;
    }
    return $rez;
}

function addobjectid($id, $objectid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $sql = "UPDATE utilizatori SET objectid='" . $objectid . "' WHERE ID=$id";
    if ($conn->query($sql) === TRUE) {
        $rez = "object updated successfully";
    } else {
        $rez = "Error updating record: " . $conn->error;
    }
    return $rez;
}

function getInvoiceCurrency($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = 0;
    $id = (int) $id;
    $SQL = "SELECT id_moneda as c FROM `f_factura` where id=$id ";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row['c'];
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getCurrencyName($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = 0;
    $id = (int) $id;
    $SQL = "SELECT moneda as c FROM `f_nom_moneda` where id=$id ";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row['c'];
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getInvoiceData($id) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = array();
    $id = (int) $id;
    $SQL = "SELECT nr,data_factura,id_client,id_company,id_moneda,reserved FROM `f_factura` where id=$id ";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row;
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getValueById($table, $returnField, $idField) {
    return getValueByField($table, $returnField, $idField, "id");
}

function getInvoiceNr($id) {
    return getValueByField('f_factura', 'nr', $id, "id");
}

function getValueByField($table, $returnField, $idField, $keyFieldName) {
    global $dbhost, $dbuser, $dbpassword, $database;

    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = 0;
    $id = (int) $id;
    $returnField = trim($returnField);
    $keyFieldName = trim($keyFieldName);
    $SQL = "SELECT `$returnField` as tr FROM $table where $keyFieldName=$idField ";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row['tr'];
        //    print_r($row);
    }
    $rs->free();
    $conn->close();
    return $rez;
}

function getVINnou($id) { // s=1 camioane s=2 semiremorci
    return getValueById('f_q_auto', 'vin', $id);
}

function getClientInvoiceRon($id) {
    return getValueByField('clienti', 'alwaysron', $id, 'ID');
}

function getComenziName($sid) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = 0;
    $id = (int) $id;
    $SQL = "select GROUP_CONCAT(DISTINCT txt) as rez from 
( select if(tip=0 OR tip is null,cc,contract) as txt from (
select nr_comanda as cc, id_contract as contract,
(select info_in_invoice from f_contract_dest_tarife where load_loc=sursa and unload_loc=locatie and f_contract_dest_tarife.del=0 and f_contract_dest_tarife.id_contract=id_id_contract limit 1) 
as tip
from f_q_curse where exp_nr=$sid 
) as t 
) as tt";
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        $row = $rs->fetch_assoc();
        $rez = $row['rez'];
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getComenziDetails($noteID) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = "";
    $SQL = "SELECT *, date(load_time) as load_date, date(unload_time) as unload_date FROM `f_q_curse` WHERE exp_nr=$noteID";

    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows >= 1) {
            $rez .= "<tr><td  width=\"21\"></td><td align=\"left\"width=\"250\"></td><td width=\"20\"></td><td width=\"70\"></td><td ></td><td ></td><td ></td></tr>";
            while ($row = $rs->fetch_assoc()) {
                $rez .= "<tr>";
                $rez .= "<td></td><td align=\"left\"><b>Loading date:&nbsp;</b>" . $row["load_date"] . "</td>";
                $rez .= "<td></td><td colspan=\"4\" align=\"left\"><b>Registration plate:&nbsp;</b>" . $row["nr_camion"] . "/" . $row["nr_semiremorca"] . "</td>";
                $rez .= "</tr><tr>";
                $rez .= "<td></td><td align=\"left\"><b>From:&nbsp;</b>" . $row["load_loc"] . "</td>";
                $rez .= "<td></td><td colspan=\"4\" align=\"left\"><b>TO:&nbsp;</b>" . $row["unload_loc"] . "</td>";
                $rez .= "</tr><tr>";
                $rez .= "<td></td><td colspan=\"6\" style=\"border-bottom: 0.5px solid #cc0000 \" align=\"left\"><b></b>" . $row["nr_comanda"] . "</td>";
                $rez .= "</tr>";
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getComenziRoute($notes) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT *, date(load_time) as load_date, date(unload_time) as unload_date FROM `f_q_curse` WHERE exp_nr in ($notes)";
    $rez = array("descarcare_loc" => "", "descarcare_data" => "", "incarcare_loc" => "", "incarcare_data" => "", "nr_auto" => "", "nr_comanda" => "");
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows >= 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez = array("descarcare_loc" => $row["unload_loc"], "descarcare_data" => $row["unload_date"], "incarcare_loc" => $row["load_loc"], "incarcare_data" => $row["load_date"], "nr_auto" => $row["nr_camion"] . "/" . $row["nr_semiremorca"], "nr_comanda" => $row["nr_comanda"]);
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getFlotaIndicator($idFlota) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT * FROM `f_flote` WHERE id= {$idFlota} and del=0"; 
    // die($SQL);
    $rez = array("ind_medConsumRealAT" => "", "ind_medConsumRealTK" => "", "ind_tarifKM" => "", "ind_totalKMes" => "", "ind_alimFizAT" => "","ind_tarifmed"=>"");
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez = array("ind_medConsumRealAT" => $row["ind_medConsumRealAT"], "ind_medConsumRealTK" => $row["ind_medConsumRealTK"], "ind_tarifKM" => $row["ind_tarifKM"],
                 "ind_totalKMes" => $row["ind_totalKMes"], "ind_alimFizAT" => $row["ind_alimFizAT"],
                 "ind_tarifmed"=> $row["ind_tarifmed"] ,
                 "ind_anvAT"=> $row["ind_anvAT"],
                 "ind_anvSR"=> $row["ind_anvSR"],
                 "ind_carb"=> $row["ind_carb"],
                 "ind_servAT"=> $row["ind_servAT"],
                 "ind_servSR"=> $row["ind_servSR"],);
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}


function getFlotaIndicatorData($idFlota,$datas) { 
    $rez = array("ind_medConsumRealAT" => "", "ind_medConsumRealTK" => "", "ind_tarifKM" => "", "ind_totalKMes" => "", "ind_alimFizAT" => "","ind_tarifmed"=>"");
        $rez["ind_medConsumRealAT"] =getIndicator($idFlota,2,$datas); 
        $rez["ind_medConsumRealTK" ] = getIndicator($idFlota,3,$datas); 
        $rez["ind_tarifKM" ] = getIndicator($idFlota,4,$datas);
        $rez["ind_totalKMes" ] = getIndicator($idFlota,5,$datas); 
        $rez["ind_alimFizAT" ] = getIndicator($idFlota,6,$datas);
        $rez["ind_tarifmed"] = getIndicator($idFlota,7,$datas) ;
        $rez["ind_anvAT"] = getIndicator($idFlota,8,$datas);
        $rez["ind_anvSR"] = getIndicator($idFlota,9,$datas);
        $rez["ind_carb"] = getIndicator($idFlota,10,$datas);
        $rez["ind_servAT"] = getIndicator($idFlota,11,$datas);
        $rez["ind_servSR"] = getIndicator($idFlota,12,$datas);
        

    return $rez;
}

function getIndicator($idFlota,$idTarget,$dDate) { 
//     ini_set('display_errors', 1); 
// error_reporting(E_ALL);
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT indicator FROM `f_targets` WHERE id_flota= {$idFlota} and id_target={$idTarget} and datas<='{$dDate}' and del=0 order by datas Desc limit 1"; 
    // die($SQL);
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez=$row['indicator'];
            }
        } else {$rez='';}
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getTarget($idFlota,$idTarget,$dDate) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT target FROM `f_targets` WHERE id_flota= {$idFlota} and id_target={$idTarget} and datas<='{$dDate}' and del=0 order by datas Desc limit 1"; 
    // die($SQL);
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez=$row['target'];
            }
        } else {$rez='';}
        $rs->free();
        $conn->close();
    }
    return $rez;
}


function getVirtFlotaDef($idFlota) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    $rez=$idFlota;
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT virtualaDef FROM `f_flote` WHERE id= {$idFlota} and del=0"; 
    // die($SQL);
    $rez =$idFlota;
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                if (strlen(trim($row['virtualaDef'])) == 0)
                {$rez = $idFlota;}
                else {$rez = $row["virtualaDef"];}
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}
function getFloteName($idFlotas,$separator) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT GROUP_CONCAT(Denumire SEPARATOR '$separator') as txt FROM `f_flote` WHERE id in ($idFlotas)"; 
    // die($SQL);
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez = $row["txt"];
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}


function getIndicatorBarem($idFlota,$dData,$ikm) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT * FROM `f_costkm` WHERE id_flota= {$idFlota} and del=0 and data_start<'$dData' order by data_start Desc limit 1"; 
    // die($SQL);
    $rez = '{}';
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows == 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez = $row["grila"];
            }
        }
        $rs->free();
        $conn->close();
    }

// die($idFlota.$dData.$ikm);
    $agrila=json_decode($rez);
    // echo "<pre>";
    // print_r($agrila);

$iprev=0;
$isemafor=0;
    while (list($key, $val) = each($agrila)) {
        if ($key>$ikm and $iprev==0) {$iprev=$key;$isemafor=$val;}
        // echo "$key => $val\n";
    }
    // die("km".$ikm.">>>".$iprev);
    return ($isemafor);
    
}

function getIndicatorMax($sIndicator){
    // expand indicator for values
    $ind = explode('/', $sIndicator);
   return max($ind);
    
   }

   
function getIndicatorMin($sIndicator){
    // expand indicator for values
    $ind = explode('/', $sIndicator);
   return min($ind);
    
   }

function getIndicatorColour($ival,$sIndicator){
 // expand indicator for values
 // we are looking for two calues
 // put checks
 $bulletRed=" style=\" float:left; height: 15px; width: 15px; background-color: #D65532; border-radius: 50%; display: inline-block;\"";
 $bulletAmber=" style=\"float:left; height: 15px; width: 15px; background-color: #EAC282; border-radius: 50%; display: block;\"";
 $bulletGreen=" style=\" float:left; height: 15px; width: 15px; background-color: #68a490; border-radius: 50%; display: inline-block;\"";

//  die( $ival);
 $ind = explode('/', $sIndicator);
 if (count($ind) == 2) { 
     // only for two
     // red/amber/green
     if ($ind[0] < $ind[1]) {
        if ($ival>=$ind[1]) {$rez=$bulletRed;}
        else if ($ival>=$ind[0]) {$rez=$bulletAmber;}
        else {$rez=$bulletGreen;}
     }
     else {   
         if ($ival>=$ind[0]) {$rez=$bulletGreen;}
     else if ($ival>=$ind[1]) {$rez=$bulletAmber;}
     else {$rez=$bulletRed;}}

 } else { $rez="" ;}
 return $rez;

}
function getIndicatorColourZero($ival,$sIndicator){
    // expand indicator for values
    // we are looking for two calues
    // put checks
    if ($ival>0) {
    $bulletRed=" style=\" float:left; height: 15px; width: 15px; background-color: #D65532; border-radius: 50%; display: inline-block;\"";
    $bulletAmber=" style=\"float:left; height: 15px; width: 15px; background-color: #EAC282; border-radius: 50%; display: block;\"";
    $bulletGreen=" style=\" float:left; height: 15px; width: 15px; background-color: #68a490; border-radius: 50%; display: inline-block;\"";
   
   //  die( $ival);
    $ind = explode('/', $sIndicator);
    if (count($ind) == 2) { 
        // only for two
        // red/amber/green
        if ($ind[0] < $ind[1]) {
           if ($ival>=$ind[1]) {$rez=$bulletRed;}
           else if ($ival>=$ind[0]) {$rez=$bulletAmber;}
           else {$rez=$bulletGreen;}
        }
        else {   
            if ($ival>=$ind[0]) {$rez=$bulletGreen;}
        else if ($ival>=$ind[1]) {$rez=$bulletAmber;}
        else {$rez=$bulletRed;}}
   
    } else { $rez="" ;}
} else {$rez="";}
    return $rez;
   
   }


function formatNegative($iNr){
    $rez=$iNr;
    if ($iNr <0) {
        $rez="<span  style=\" color:red;\" >$iNr</span>";
    }
    return $rez;
}


function getMyFloteArray($me) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "select id_flota from flote_utilizatori where del=0 and id_utilizator=$me ";

    $rez = array();
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows >= 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez[] = $row["id_flota"];
            }
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function getContractError() {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = "";
    $SQL = "SELECT distinct id_contract, getContractDesc(id_contract) as contract,sursa, locatie, count(*) as c, group_concat(distanta) as distante FROM `f_contract_dest_tarife` WHERE del=0 and id_contract>0 group by id_contract, sursa,locatie having c >1";

    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows > 1) {
            // header
            $rez .= "<table id=\"hor-minimalist-b\"><tbody><tr>";
            $rez .= "<th>Contract</th><th>Sursa</th><th>Destinatie</th><th>Cate</th><th>Distante</th>";
            $rez .= "</tr>";
            while ($row = $rs->fetch_assoc()) {
                $rez .= "<tr>";
                $rez .= "<td>" . $row["contract"] . "</td>";
                $rez .= "<td>" . $row["sursa"] . "</td>";
                $rez .= "<td>" . $row["locatie"] . "</td>";
                $rez .= "<td>" . $row["c"] . "</td>";
                $rez .= "<td>" . $row["distante"] . "</td>";
                $rez .= "</tr>";
            }
            $rez .= "</tbody></table>";
        }
        $rs->free();
        $conn->close();
    }
    return $rez;
}

function runQuery($SQLi) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    if ($conn->connect_error) {
        header("HTTP/1.0 404 Error : Database connection failed: " . $conn->connect_error, E_USER_ERROR);
        die();
    }
    $rez = 0;
    $rs = $conn->query($SQLi);
    if ($rs === false) {
        header("HTTP/1.0 404 Error :Wrong SQL: " . $SQLi . ' Error: ' . $conn->error, E_USER_ERROR);
        die();
    } else {
        $rez = $conn->insert_id;
    }
    $conn->close();
    return $rez;
}

function runQueryAffected($SQLi) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    if ($conn->connect_error) {
        header("HTTP/1.0 404 Error : Database connection failed: " . $conn->connect_error, E_USER_ERROR);
        die();
    }
    $rez = 0;
    $rs = $conn->query($SQLi);
    if ($rs === false) {
        header("HTTP/1.0 404 Error :Wrong SQL: " . $SQLi . ' Error: ' . $conn->error, E_USER_ERROR);
        die($conn->error);
    } else {
        $rez = $conn->affected_rows;
        ;
    }
    $conn->close();
    return $rez;
}

function validateIP($ip) {
    return inet_pton($ip) !== false;
}

function exportCSV($hval, $htitle, &$result) {
    $aResult = array();
    $filename = "ERP_data_" . date('Ymd') . ".xls";
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.ms-excel");
    echo implode("\t", $htitle) . "\r\n";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        foreach ($hval as $element) {
            echo covertNumeric4Export($row[$element]) . "\t";
        }
        echo "\r\n";
    }
    die;
}

function covertNumeric4Export($var) {
    if (is_numeric($var)) {
//        $var = str_replace(",", "", $var);
//        $var = str_replace(".", ",", $var);
    }
    $var = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $var);
    return $var;
}

function convertNrUS2RO($nr) {
    $rez = number_format($nr, 2, ',', ' ');
    return $rez;
}

function DuplicateMySQLRecord($table, $id_field, $id, $descFieldCopy = '') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
            or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    // load the original record into an array
    $result = mysqli_query($db,"SELECT * FROM {$table} WHERE {$id_field}={$id}");
    $original_record = mysqli_fetch_assoc($result);
    // insert the new record and get the new auto_increment id
    mysqli_query($db,"INSERT INTO {$table} (`{$id_field}`) VALUES (NULL)");
    $newid = mysqli_insert_id($db);
//    die("INSERT INTO {$table} (`{$id_field}`) VALUES (NULL)");
    // generate the query to update the new record with the previous values
    $query = "UPDATE {$table} SET ";
    foreach ($original_record as $key => $value) {
        if ($key == $descFieldCopy) {
            $value = "Copy of $value";
        }
        if ($key != $id_field) {
            $query .= '`' . $key . '` = "' . str_replace('"', '\"', $value) . '", ';
        }
    }
    $query = substr($query, 0, strlen($query) - 2); // lop off the extra trailing comma
    $query .= " WHERE {$id_field}={$newid}";
    mysqli_query($db,$query);
    return $newid;
}

function DuplicateMySQLRecordS($table, $key_field, $key_value, $oldKeyValue, $idField) {

    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
    if ($conn->connect_error) {
        header("HTTP/1.0 404 Error : Database connection failed: " . $conn->connect_error, E_USER_ERROR);
        die();
    }
    $rs = $conn->query("SELECT * FROM {$table}");
    $fields = 'NULL';
    while ($row = $rs->fetch_field()) {
        $fieldName = $row->name;
        if ($fieldName == $idField) {
            $fieldName = NULL;
        }
        if ($fieldName == $key_field) {
            $fieldName = $key_value;
        }
        $fields = $fields . $fieldName . ', ';
    }

//    die($fields);
    $query = 'INSERT INTO ' . $table . ' (SELECT ' . $fields;
    $query = substr($query, 0, strlen($query) - 2);
    $query .= ' FROM ' . $table . ' WHERE ' . $key_field . ' = "' . $oldKeyValue . '")';
    $rs = $conn->query($query);
    $affected = $conn->affected_rows;
    return $affected;
}


// clean for unwanted invisible characters
function clean_array(&$item, $key) {
   $item=clean_formatting( $item);  
//   $item=Encoding::toUTF8($item);  
}
// the clean is simple everything out of 31-127 ascii map is removed
function clean_formatting($Str)
{
     $StrArr = str_split($Str); $NewStr = '';
  foreach ($StrArr as $Char) {    
    $CharNo = ord($Char);
    if (($CharNo == 163) or  ($CharNo == 156)) { $NewStr .= $Char; continue; } // keep £ 
    if ($CharNo > 31 && $CharNo < 127) {
      $NewStr .= $Char;    
    }
  }  
  return $NewStr;
}



function html2Pdf($sHtml,$repTitle){
    require_once('Classes/tcpdf/config/lang/eng.php');
    require_once('Classes/tcpdf/tcpdf.php');
    class MYPDF extends TCPDF {

        //Page header
        public function Header() {
            global  $svar, $cellstyleheader, $rezH, $isDev;

            if ($isDev == true)
                $prnTitle = strrev("raport ");
            else
                $prnTitle = "raport " ;
//            $image_file = K_PATH_IMAGES . $iheader;
            $iheader = get_intermediere_header($_SESSION['id_company']);
            $image_file ="Images/". $iheader;

// die($image_file);        
//
    $html = '<table Cellspacing="8"> ' .
                    "<tr><td colspan=\"2\"><img  src=\"$image_file\"  ></td></tr>"
                    . "</table>";
        //    echo $html;
                   ob_clean();
            //die;
            // output the HTML content
//                    $this->writeHTML($html, true, false, true, false, '');  
            $this->SetFont('helvetica', '', 9);
            $this->writeHTMLCell($w = 0, $h = 0, $x = '', $y = '', $html, $border = 0, $ln = 1, $fill = 0, $reseth = true, $align = 'top', $autopadding = true);
        }

        // Page footer
        public function Footer() {
            global $printAddress;
            // Position at 15 mm from bottom
            $this->SetY(-15);
            // Set font
            $this->SetFont('helvetica', '', 8);
            // Page number
//            echo $tt; die;
            //$this->writeHTMLCell(0, 10,$tt, true, false, true, false, ''); 
//        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $this->Cell(0, 0, 'Pagina ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), "B", false, 'C', 0, '', 0, false, 'F', 'M');
            $this->writeHTML("Confidential", true, false, true, false, '');
        }

    }

    $pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    // $pdf = new MYPDF('PDF_PAGE_ORIENTATION', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
    //Add a custom size  
    $width = 900;  
    $height = 1660; 
    $pageLayout = array($width, $height); //  or array($height, $width) 
    $pdf = new MYPDF('p', 'pt', $pageLayout, true, 'UTF-8', false);

     // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ERP');
        $pdf->SetTitle($repTitle);
        $pdf->SetSubject($repTitle );
        $pdf->SetKeywords('stepone, erp, Raport eficient flota' );
    
    // set default header data
        // $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
    
    // set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    
    // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    //set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT-5, PDF_MARGIN_TOP + 102, PDF_MARGIN_RIGHT-5);
    //$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    //$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    //set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    
    //set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    //set some language-dependent strings
        $pdf->setLanguageArray($l);

    // ---------------------------------------------------------
    // set font
    //    $pdf->SetFont('courier', '', 10);
    // add a page
    // echo ("lll<br>");
        $pdf->AddPage();
        die('ttdsdft');
    //        $image_file = K_PATH_IMAGES.'logo-step.jpg';
    //        $pdf->Image($image_file, 10, 0, 180, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    
    
        $pdf->Ln(0);
        $pdf->SetFont('helvetica', '', 8);

        ob_clean();
    //die;
    // output the HTML content
    //    $pdf->writeHTML($html, true, false, true, false, '');
    // print_v( fixHTMLCode( $sHtml, $default_css = '', $tagvs = '', $tidy_options = '' )); die();
     
        // $pdf->writeHTML($sHtml, true, false, true, false, '');
        $pdf->writeHTML($sHtml, true, 0, true, true);
    // echo $rez;die;
    // ---------------------------------------------------------
    //Close and output PDF document
        $pdf->Output($repTitle.'.pdf', 'I');
    echo('saved');
        header('Cache-Control: max-age=0');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$repTitle.'.pdf'.'";');
        header('Content-Length: ' . filesize($repTitle.'.pdf'));
}

function composeLinkCamion($nr_camion,$drange,$idFlota){
    global $ERPUrl;
//https://erp-dev.stepone.ro/erp-dev/comenzi.php?erp=0&drange=2021-01-01%20-%202021-01-31&nr_camion=122

$url= "https://".$ERPUrl."comenzi.php?erp=0&drange={$drange}&nr_camion={$nr_camion}&id_flota={$idFlota}";
return '<a href="'.$url.'" target="_blank">'.$nr_camion.'</a>';
}
function composeLinkCursa($id,$drange){
    global $ERPUrl;
//https://erp-dev.stepone.ro/erp-dev/comenzi.php?erp=0&drange=2021-01-01%20-%202021-01-31&nr_camion=122

$url= "https://".$ERPUrl."comenzi.php?erp=0&drange={$drange}&id={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}

function composeLinkViewCursa($id,$drange){
    global $ERPUrl;
$url= "https://".$ERPUrl."comenzi.php?erp=0&t=12&drange={$drange}&id={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}

function composeLinkViewCursaID($id){
    global $ERPUrl;
$url= "https://".$ERPUrl."comenzi.php?erp=0&t=12&id={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}

function composeLinkSofer($sofer,$drange,$idFlota){
    global $ERPUrl;
$url= "https://".$ERPUrl."comenzi.php?erp=0&drange={$drange}&sofer={$sofer}&id_flota={$idFlota}";
return '<a href="'.$url.'" target="_blank">'.$sofer.'</a>';
}

function composeLinkFFid($id){
    global $ERPUrl;
$url= "https://".$ERPUrl."factura_furnizori.php?t=12&id={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}
function composeLinkFFnr($id){
    global $ERPUrl;
$url= "https://".$ERPUrl."factura_furnizori.php?t=12&nr_factura={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}
function composeLinkCheid($id){
    global $ERPUrl;
$url= "https://".$ERPUrl."cheltuiala_flota.php?t=12&id={$id}";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}
function composeLinkInvoiceid($id){
    global $ERPUrl;
$url= "https://".$ERPUrl."factura.php?t=12&id={$id}&banka%5B%5D=1";
return '<a href="'.$url.'" target="_blank">'.$id.'</a>';
}





   
function get_format_destinatii($id)
{
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
// check connection
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $rez = "";
    $SQL = "SELECT  * FROM `f_curse_l` where id_cursa=$id order by pos ASC";

    $rs = $conn->query($SQL);
  
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
  
            while ($row = $rs->fetch_assoc()) {
                $tip=($row["tip_pctintermediar"]==0?"<b>Incarcare</b>":"<b>Descarcare</b>");
                $tipI=($row["tip_pctintermediar"]==1?'<span class="material-icons red">pin_drop</span>':'<span class="material-icons red">add_location</span>');
                
                $rez .= "<tr>";
                $rez .= "<td>" . $tipI .$tip. "&nbsp;";
                $rez .= " <b>{$row['unload_loc']} </b> {$row['unload_time']} (efectiva {$row['unload_time_fix']}) <b>{$row['address_unload']}</b><br>";
                $rez .= "".
                (strlen(trim($row['unload_obs_d']))>0?"<b>&nbsp;&nbsp; &nbsp;  Probleme {$tip} </b> {$row['unload_obs_d']}":"<b>&nbsp; &nbsp; &nbsp; Fara probleme {$tip}</b>") .
                (strlen(trim($row['unload_obs_t']))>0?"<br>&nbsp;&nbsp; &nbsp; <b>Probleme Tehnice </b> {$row['unload_obs_t']}":"<b> Fara probleme Tehnice</b>") .
                (strlen(trim($row['unload_obs_alte']))>0? "<br>&nbsp;&nbsp; &nbsp; <b>Altele Probleme </b> {$row['unload_obs_alte']}":"<b> Fara Alte probleme </b>") ;
                $rez .= "</td>";
                $rez .= "</tr>";
        }
        $rs->free();
        $conn->close();
    }

    return $rez;
}


function getWeekday($date) {
    return date('w', strtotime($date));
}
function isWeekend ($date){
    return ((getWeekday($date)==6) or (getWeekday($date)==0))?yes:false;
}
?>
