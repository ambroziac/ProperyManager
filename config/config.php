<?php
/**
 * @author ambrozie
 * @copyright 2024
 */


         error_reporting( E_ALL );
        ini_set( 'display_errors', '1' );
// die('qoq');
//namespace ERP;
ini_set('display_errors', 'On');
error_reporting(E_ALL | E_STRICT);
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


// common functions
include("functions.php");
include("dbfunctions.php");
include("jqgridfunctions.php");
include("frontend.php");

// clean the input
//  array_walk_recursive($_REQUEST,'clean_array');

if (isset($_REQUEST['PHPSESSID'])) {
    unset($_REQUEST['PHPSESSID']);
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


//  $tenantid = "1ea4c80f-35c4-4547-a505-2ffa9a50423b";
// $objectidentifier = "08de42f0-5542-4b33-a252-38ffb4716803";
// $defaultAvatar = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGAAAABgCAMAAADVRocKAAAABGdBTUEAALGPC/xhBQAAAAFzUkdCAK7OHOkAAAAgY0hSTQAAeiYAAICEAAD6AAAAgOgAAHUwAADqYAAAOpgAABdwnLpRPAAAAORQTFRFsbGxv7+/wcHBu7u72dnZ7u7u/////Pz85ubmy8vLtbW1wsLC5OTk/f3939/ft7e34eHh+vr61NTUs7OzwMDA8/Pz7OzsxMTE9PT0vLy8+/v7+fn5urq6vb298fHxtLS0srKyzc3N9/f32NjYtra209PT7e3t7+/v/v7+yMjI3t7e4+Pj6+vr6urq4uLi19fXx8fH0tLS9fX1ubm59vb2z8/PuLi4+Pj429vbzs7O0NDQ4ODg1dXV2tra1tbWzMzMxcXF6enp0dHR8vLyysrKxsbG3d3d6Ojovr6+5eXl5+fn8PDwYCkYCwAAAAFiS0dEBmFmuH0AAAAJcEhZcwAAdTAAAHUwAd0zcs0AAAKgSURBVGje7ZjdVtpQEIUByxCIIRKtYECgSSVULbWopRDBarVq+/7vU1raBcTMmbEzueha7Ous/XEOZ35zuY022mij/0z5QqGQmfnWqyL8VskqV/Tt7W1YkVN1de0rO5BQzdtV9N97Dc+1r3eIegnS1DhQ8rd9SFezpeJ/2ARM7Y6Cf7cIuCwFgAcmvRH7t3wjIBCHXBXMCoX+rkMA/LcywBFQOpIBeiQgkt1QnwSAKNre0f6ylxoyAMcSwAkDsC8BnDIAgQQQMQCOBNBmAECSUotZA95zAJIrGjD8mxLABwagKAGcMQADCYCTiz5KAIxsCnkRwCP9hyJ/uqKJayb1UJ1zIeDc3FXAjtCfCoWa9ADzzv3CBLgU+8/HphLuf6rgn8uVUf/GJxUA2hwFOu37rzOk3tJQawCZy075p7eFTeO6OmHiECN5455Q63OwtG+PdWbM+qQaXx0uL2oa96IoGsxWE+h1bB1P7H9x3wpHi59bNQwZ7p+q3fZeOtR+Wan3DXQ/YS+vzYlf8mjd9Z7RuUr9ajdcS+ZOzE5Ml7Xkm7xJidn8s7bMP2PZd+OUqGom01onTKlF/VsOAJn7vpZXnmZrFqR/dUf7j9Hc5lu39UIlfz+Jh/g3ZA/g4psDlhrU5EwNxqSILuCA0WqZRUzOU6k/gPEldUdyQM8E4HS7lPqmtMSZW0mZSsWNBsA0OQdye+P6oqLhDz4O2FMBAJ6273QAdRRAzxssTVDANx3AFAVYOgB88OQsPxh6QAHCWvBX6GyuEwbzooMBHpUAaKTdKwEA61zHcuuFsMlnpgV4zDbO8FzxpAXA2i/Wio4jbHy+kFsv5CEAcrXCFdJ8uVr+WFXOqwFOMg5k+J5xIGMbebVAhh8ZBzK2KVQLZKituP4EqRB824c6sq4AAAAldEVYdGRhdGU6Y3JlYXRlADIwMTQtMTAtMjlUMjA6MjQ6MTktMDU6MDBCpOLkAAAAJXRFWHRkYXRlOm1vZGlmeQAyMDE0LTEwLTI5VDIwOjI0OjE5LTA1OjAwM/laWAAAAABJRU5ErkJggg==";
if (strpos(curPageURL(), "/dev/") !== false) { 
    include ("dev.php");
} else { 

    include ("prod.php");
}
// die('qoq');

$bDebug = 0;
$urlactions = 'actions.php';
$urlactionsNew = 'autocomplete_actions2.php';
$startpage = 'start.php';
$LoginPage = "lgn.php";
$logoutlink = 'start.php?t=1';
$sLogo='https://www.group-alfa.ro/static/img/logo.png';
$sCopyright="Copyright &copy; InfoData 2024";
$defaultModuleTemplate="../default/";
// $logoutlink = 'disconnect.php';


$titleTmp = '         <h1 class="ms-font-su">{titlu}</h1>
        		<div class="ms-font-m-plus" id="description">{desc}</div>';


//    $lcss = '<link rel="stylesheet" type="text/css" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.11.1/themes/hot-sneaks/jquery-ui.css" />';
$lcss = '<link rel="stylesheet" type="text/css" media="screen" href="/js/library/jquery-ui/jquery-ui.min.css" />';                

?>
