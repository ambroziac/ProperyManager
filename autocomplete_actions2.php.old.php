<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include("config/dbconfig.php");
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['func'])) {
    $func = $_REQUEST['func'];
} else {
    $func = 0;
}
if (isset($_REQUEST['model'])) {
    $model = $_REQUEST['model'];
} else {
    $model = '';
}
if (isset($_REQUEST['term'])) {
    $term = $_REQUEST['term'];
} else {
    $term = '';
}

//print_r($_REQUEST);
//select2
if ($model == 'select2') {
    if ($func == "autoWithSoldInfo") {
//        die($_REQUEST['term']);
        echo autocompleteS2("(select id, nr, vin, CONCAT(nr , if(sold=1,' Vanduta(acum)','')) as nr2   from f_q_auto where !ISNULL(nr)  order by sold ASC, nr ASC) as t",$term,"id", "nr2");
        die();
    }
    if ($func == "furnizori") {
//        die($_REQUEST['term']);
        echo autocompleteS2("(    select *, concat(name,if(del=1,' (sters)','')) as dName from (
select i_id_furnizor as id, clienti.Nume as name, clienti.del from
(select distinct i_id_furnizor from f_curse where del=0 and i_id_furnizor>0) as t left join clienti on i_id_furnizor=clienti.ID )
as tt order by name 
) as t",$term,"id", "dName");
        die();
    }

    
    die($func);
}

die("err");
function autocompleteS2($sSql, $termen, $fid, $fname) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli($dbhost, $dbuser, $dbpassword, $database);
//    $termen = strip_tags(trim($termen));
    if ($conn->connect_error) {
        trigger_error('Database connection failed: ' . $conn->connect_error, E_USER_ERROR);
    }
    $SQL = "SELECT $fid, $fname  FROM $sSql WHERE $fname like '%$termen%'"; //die($SQL);
    $rs = $conn->query($SQL);
    if ($rs === false) {
        trigger_error('Wrong SQL: ' . $sql . ' Error: ' . $conn->error, E_USER_ERROR);
    } else {
        if ($rs->num_rows >= 1) {
            while ($row = $rs->fetch_assoc()) {
                $rez[] = array("id" => $row[$fid], "text" => $row[$fname]);
            }
        } else     $rez[] = array("id" => "0", "text" => "No items");

        $rs->free();
        $conn->close();
    }
    return json_encode($rez);
}
