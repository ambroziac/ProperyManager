<?php

/**
 * @author ambrozie
 * @copyright 2024
 */

include('../../config/config.php');
$local_edit_table = 'contracts';
$local_view_table = 'q_contracts';


$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['t'])) {
    $t = $_REQUEST['t'];
} else {
    $t = 0;
}
if (isset($_REQUEST['erp'])) {
    $erp = $_REQUEST['erp'];
} else {
    $erp = 0;
}
if (isset($_REQUEST['userid'])) {
    $userid = $_REQUEST['userid'];
} else {
    $userid = 0;
}

if (!isset($_SESSION)) {
    session_start();
}
// store session data
if ($userid == 0) {
    if (isset($_SESSION['userid'])) {
        $userid = $_SESSION['userid'];
    }
} else {
    $_SESSION['userid'] = $userid;
}


//$t = $_REQUEST[ 't' ];
// show reminder index
if ($t == 0) {
    $ltpl_local = get_tpl_module_auto();
    echo $ltpl_local;
}

if ($t == 1) {
    if ($method == 'GET') {

        $page = $_REQUEST['page'];
        $limit = $_REQUEST['rows'];
        $sidx = $_REQUEST['sidx'];
        $sord = $_REQUEST['sord'];
        $sCustomWhere ='';
        // create query from filters
        $_REQUEST['ladata']=$_REQUEST['ladata']??date('Y-m-d');
        if (isset($_REQUEST['ladata'])) {
            $dd = $_REQUEST['ladata'];
            $sCustomWhere = " and '$dd'<=end_date and '$dd'>=start_date";
            unset($_REQUEST['ladata']);
        } 

        $sGenWhere = build_where_search($_REQUEST);
        if (strlen($sCustomWhere) > 0) {
            $sGenWhere = $sCustomWhere . ' and ' . $sGenWhere;
        } else {
            $sGenWhere = $sCustomWhere;
        }

        //connect
        if (!$sidx) $sidx = 1;
        $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

        if (!$db) {
            die('Connection Error: ' . mysqli_connect_error());
        }
        mysqli_select_db($db, $database) or die('Error conecting to db.');

        // calculate the number of rows for the query. We need this to paging the result
        $result = mysqli_query($db, "SELECT COUNT(*) AS count FROM $local_view_table where 1=1 $sGenWhere ");
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $count = $row['count'];

        // calculation of total pages for the query
        if ($count > 0) {
            $total_pages = ceil($count / $limit);
        } else {
            $total_pages = 0;
        }

        if ($page > $total_pages) $page = $total_pages;
        $start = $limit * $page - $limit;
        // do not put $limit*( $page - 1 )
        if ($start < 0) $start = 0;

        // the actual query for the grid data
        // $SQL = "select * from $local_view_table where 1=1 $sGenWhere  ORDER BY  $sidx $sord LIMIT $start , $limit;";
        $SQL = "select `id` ,`name` ,`id_client`,`id_building`, `m2_leased`, `parking_leased`,`m2_alte_leased`,
        `get_chirieSurface`(`id`,'$dd') AS `chirie_surface`,
        `get_chirieParcare`(`id`,'$dd') AS `chirie_parcare`,
        `get_chirieAlte`(`id`,'$dd') AS `chirie_alte`,
         `id_moneda`,`start_date`,`end_date`,`months`,`days` ,`option_date`,`discount_months`,`movein_date` ,`agent_months`,`garantie_months` ,`del` ,`adddate`,`add_userId`,
        `getclientFurnizName`(`id_client`) AS `s_client`,
        `get_buildingName`(`id_building`) AS `s_building`,
        `get_currencyName`(`id_moneda`) AS `moneda`,	service_charge,
        `get_contractAjustareID`(`id`,'$dd') AS `id_ajustare` from `contracts` where 1=1 $sGenWhere  ORDER BY  $sidx $sord LIMIT $start , $limit;";



        $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
        // die( $SQL);
        // constructing a JSON
        $responce = new StdClass;
        $responce->page = $page;
        $responce->total = $total_pages;
        $responce->records = $count;
        $i = 0;
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $responce->rows[$i]['id'] = $row['id'];
            $responce->rows[$i]['cell'] = array(
                $row['id'],
                $row['name'],
                $row['s_client'],
                $row['s_building'],
                $row['m2_leased'],
                $row['parking_leased'],
                $row['m2_alte_leased'],
                $row['chirie_surface'],
                $row['chirie_parcare'],
                $row['chirie_alte'],
                $row['moneda'],
                $row['service_charge'],
                $row['start_date'],
                $row['end_date'],
                $row['months'],
                $row['days'],
                $row['option_date'],
                $row['movein_date'],
                $row['discount_months'],
                $row['agent_months'],
                $row['garantie_months'],
                $row['id_ajustare'],
                $row['del'],
                $row['id_building']
            );
            $i++;
        }
        // return the formated data
        echo json_encode($responce);
    }

    // //pentru update
    // if ( $method == 'POST' ) {
    //     $id = $_REQUEST[ 'id' ];
    //     $oper = $_REQUEST[ 'oper' ];
    //     // die;

    //     // edit

    //     if ( ( $oper == 'edit' ) or ( $oper == 'add' ) ) {
    //         $ldataArray = $_REQUEST;
    //       if ($oper == 'add') { $ldataArray['add_userId']=$userid;}
    //       $ldataArray['months']=months_diff( $ldataArray['start_date'], $ldataArray['end_date']);
    //       $ldataArray['days']=daysBetween( $ldataArray['start_date'], $ldataArray['end_date']);

    //         // echo "<pre>";
    //         // print_r($ldataArray);
    //         // die();
    //         // echo insert_update_fld( $local_edit_table, build_array_with_id( $ldataArray ), 'id' );
    //         // insert_h_l_byID($table, $data, $tableL, $dataL, $idintableL)
    //         $ldataArray2['chirie_surface']= $ldataArray['chirie_surface'];
    //         $ldataArray2['chirie_parcare']= $ldataArray['chirie_parcare'];
    //         $ldataArray2['chirie_alte']= $ldataArray['chirie_alte'];
    //         $ldataArray2['start_date']= $ldataArray['start_date'];

    //         $ldataArray2['id']= $ldataArray['id_ajustare'];
    //         // $ldataArray2['']= $ldataArray[''];
    //         unset($ldataArray['id_ajustare']);

    //         echo insert_h_l_byID($local_edit_table,$ldataArray,"contract_ajustare",$ldataArray2,"id_contract");
    //     }

    //     if ( $oper == 'del' ) {
    //         $id = $_REQUEST[ 'id' ];
    //         del_id ( $local_edit_table, $_REQUEST[ 'id' ], 'id' );
    //         echo '{"success":1}';
    //     }
    //     // del

    // }
    //post

}
// t = 1
//return details
if ($t == 2) {

    // echo "<pre>";
    // print_r($_REQUEST);
    // die();
    // get contract days
    //calculate days from start to 
    // modificari/indexari
    //cheltuilei contract
    //cheltuilei cladire
    //incasari
    //utilities
    $iDays = $_REQUEST['days'];
    $dStartDate = $_REQUEST['start_date'];
    $dEndDate = $_REQUEST['end_date'];
    $dCalcDate = $_REQUEST['currDate'];
    $iNewDays = daysBetween($_REQUEST['start_date'], $_REQUEST['currDate']);

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

    if (!$db) {
        die('Connection Error: ' . mysqli_connect_error());
    }
    mysqli_select_db($db, $database) or die('Error conecting to db.');
    $SQL = "select * from contract_ajustare where del=0 and id_contract={$_REQUEST['id_contract']}  ORDER By start_date DESC,add_date DESC ;";
    $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
    // die( $SQL);
    // constructing a JSON
    $i = 0;
    $responce = '<table class="table table-condensedd">';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($row['ajustareProc'] == 0) {
            $responce .= "<tr><td class='alnright' colspan='4'>Modificare</td>
                <td><b> Chirie:</b>" . round($row['chirie_surface'], 2) .
                "<br/><b>Chirie Parcare:</b>" . round($row['chirie_parcare'], 2) .
                "<br><b>Chirie Alte suprafete:</b>" . round($row['chirie_alte'], 2) . "</td><td>" . $row['start_date'] . "</td></tr>";
        } else {
            //indexare
            $responce .= "<tr><td class='alnright'>Indexare<b> " . round($row['ajustareProc'], 2) . "% </b></td>
                <td> <b>Chirie:</b>;" . round($row['chirie_surface'], 2) .
                "<br/><b>Chirie Parcare:</b>" . round($row['chirie_parcare'], 2) .
                "<br><b>Chirie Alte suprafete:</b>" . round($row['chirie_alte'], 2) . "</td><td> TO:</td><td>
                <td> <b>Chirie:</b>" . round($row['chirie_surface'], 2) .
                "<br/><b>Chirie Parcare:</b>" . round($row['chirie_parcare'], 2) .
                "<br><b>Chirie Alte suprafete:</b>" . round($row['chirie_alte'], 2) .
                "</td><td>" . $row['start_date'] . "</td></tr>";
        }
    }
    $responce .= "</table>";

    // cheltuiala pe contract
    //distribution=4 e pentru cheltuiala pe contract
    $aPrev = array();
    $responce .= '<h2>Cheltuieli Contract</h2>';
    $SQL = "select * from  q_cheltuiala where del=0 and distribution=4 and id_contract={$_REQUEST['id_contract']}  ORDER BY id_prevision DESC, id DESC ;";
    $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
    // die( $SQL);
    // constructing a JSON
    $i = 0;
    $responce .= '<table class="table table-condensedd">
           <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">&nbsp;</th>
      <th scope="col">Furnizor</th>
      <th scope="col">Cheltuiala</th>
      <th scope="col">Tip Celtuiala</th>
      <th scope="col">Suma</th>
      <th scope="col">TVA</th>
      <th scope="col">Factura/Data</th>
      <th scope="col">Suma pana la ' . $dCalcDate . '</th>
    </tr>
  </thead>';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {

        $newSuma = round(($row['suma'] / $iDays) * $iNewDays, 2);
        //    $EurSuma=round(($row['suma']*$row['exchange']),4);
        $newSuma = formatSuma($newSuma, $row['moneda'], $row['exchange']);
        $iiSuma = formatSuma($row['suma'], $row['moneda'], $row['exchange']);
        if ($row['id_prevision'] > 0) {
            $aPrev[$row['id_prevision']] .= "
    <tr>
    <th scope='row'>{$row['id']}</th>
    <td>|-</td>
    <td>{$row['furnizor']}</td>
    <td>{$row['title']}</td>
    <td>{$row['tip']}</td>
    <td>{$iiSuma}</td>
    <td>{$row['tva']}</td>
    <td>" . $row['ref'] . '/' . $row['data_cheltuiala'] . "</td>
    <td>{$newSuma}</td>
  </tr>";
        } else {
            if ($row['prevision'] == 1) {
                $responce .= "
    <tr>
    <th scope='row'>{$row['id']}</th>
    <td>+</td>
    <td>{$row['furnizor']}</td>
    <td>{$row['title']}</td>
    <td>{$row['tip']}</td>
    <td>{$iiSuma}</td>
    <td>{$row['tva']}</td>
    <td>PREV</td>
    <td>-</td>
  </tr>";
                $responce .= $aPrev[$row['id']];

                //     echo "<pre>";
                // print_r($aPrev);
                // echo($aPrev[$row['id']]);
                // die($row['id']);
            } else {


                $responce .= "
                <tr>
                <th scope='row'>{$row['id']}</th>
                <td>&nbsp;</td>
                <td>{$row['furnizor']}</td>
                <td>{$row['title']}</td>
                <td>{$row['tip']}</td>
                <td>{$iiSuma}</td>
                <td>{$row['tva']}</td>
                <td>" . $row['ref'] . '<br>' . $row['data_cheltuiala'] . "</td>
                <td>{$newSuma}</td>
              </tr>";
            }
        }
    }

    $responce .= "</table>";


    //distribution<4 e pentru cheltuiala pe contract
    // data de inceput a contractului trebuie sa fie intre datele cheltuielii
    // sfarsitul contractului este mai mare decat inceputul cheltuielii '$dStartDate' between data_start and data_end 

    $aPrev = array();
    $d1 = 0;
    $d2 = 0;
    $d3 = 0;
    getBuildingSurf($_REQUEST['id_building'], $d1, $d2, $d3);
    $responce .= '<h2>Cheltuieli Cladire</h2>';
    $SQL = "select * from  q_cheltuiala where del=0 and distribution<4 and id_building={$_REQUEST['id_building']}
            and '$dEndDate' >= data_start  ORDER BY id_prevision DESC, id DESC ;";
    $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
    // die( $SQL);
    // constructing a JSON
    $i = 0;
    $responce .= '<table class="table table-condensedd">
           <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">&nbsp;</th>
      <th scope="col">Furnizor</th>
      <th scope="col">Cheltuiala</th>
      <th scope="col">Tip Celtuiala</th>
      <th scope="col">Suma</th>
      <th scope="col">TVA</th>
      <th scope="col">Factura/Data</th>
      <th scope="col">Zile Che/C</th>
      <th scope="col">Suma pana la ' . $dCalcDate . '</th>
      <th scope="col">Suma T </th>
    </tr>
  </thead>';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        $newSuma = '-';
        if ($row['perioada_days']>0){
        $d = $row['distribution'];
        //:"0:Nu;1:cladire si M2;2:cladire si parcare;3:cladire si alte suprafete;4:contract"}},
        // calculate how many days from cheltuiala are actualy in the contract
        //calculate max from start contract and start cheltuiala
        // calculate min from end contract and end cheltuiala
        // calculate days between them
        $maxD = maxDate($row['data_start'], $dStartDate);
        $minD = minDate($row['data_end'], $dEndDate);
        $minDD = minDate($row['data_end'], $_REQUEST['currDate']);

        // echo($row['data_start'].'<>'.$dStartDate.'<BR>');
        // die($maxD.'    '.$minD);
        $iDaysC = daysBetween($maxD, $minD);
        $iDaysCsel = daysBetween($maxD, $minDD);
        $EurSuma = round(($row['suma'] * $row['exchange']), 4);
        // die($row['suma'].'*'.$row['exchange']);
        switch ($d) {
            case 2: //cladire si parcare
                // die($row['perioada_days'] . '/' . $d2);
                $newSuma = round((($row['suma'] / $row['perioada_days'] / $d2) * ($iDaysCsel * $_REQUEST['d2'])), 4);
                $newSumaT = round((($row['suma'] / $row['perioada_days'] / $d2) * ($iDaysC * $_REQUEST['d2'])), 4);
                // die($row['suma'].' / '.$row['perioada_days'].' / '.$d2 .' * '.$iDaysCsel.' * '.$_REQUEST['d2']);
                // echo($row['suma']."/".$row['perioada_days']."/".$d1 ." *".$iNewDays." *".$_REQUEST['d1']); die();
                break;
            case 1:
                // die($row['perioada_days'] . '/' . $d1);
                $newSuma = round((($row['suma'] / $row['perioada_days'] / $d1) * ($iDaysCsel * $_REQUEST['d1'])), 4);
                $newSumaT = round((($row['suma'] / $row['perioada_days'] / $d1) * ($iDaysC * $_REQUEST['d1'])), 4);
                // die($row['suma'].' / '.$row['perioada_days'].' / '.$d1 .' * '.$iDaysCsel.' * '.$_REQUEST['d1']);
                //   echo($row['suma']."/".$row['perioada_days']."/".$d2 ." *".$iNewDays." *".$_REQUEST['d2']); die();
                break;
            case 3:
                $newSuma = round((($row['suma'] / $row['perioada_days'] / $d3) * ($iDaysCsel * $_REQUEST['d3'])), 4);
                $newSumaT = round((($row['suma'] / $row['perioada_days'] / $d3) * ($iDaysC * $_REQUEST['d3'])), 4);
                break;
            default:
                echo "Looking forward to the Weekend";
        }
        $newSuma = formatSuma($newSuma, $row['moneda'], $row['exchange']);
        $newSumaT = formatSuma($newSumaT, $row['moneda'], $row['exchange']);
        $iiSuma = formatSuma($row['suma'], $row['moneda'], $row['exchange']);


        if ($row['id_prevision'] > 0) {
            $idPrevi = $row['id_prevision'];
            if (!isset($aPrev[$idPrevi])) {
                $aPrev[$idPrevi] = '';
            }
            $aPrev[$idPrevi] .= "
    <tr>
    <th scope='row'>{$row['id']}</th>
    <td>|-</td>
    <td>{$row['furnizor']}</td>
    <td>{$row['title']}</td>
    <td>{$row['tip']}</td>
    <td>{$iiSuma}</td>
    <td>{$row['tva']}</td>
    <td>{$iDaysC}</td>
    <td>" . $row['ref'] . '<br>' . $row['data_cheltuiala'] . "</td>
    <td>{$newSuma}</td>
    <td>{$newSumaT}</td>
  </tr>";
        } else {
            if ($row['prevision'] == 1) {
                $responce .= "
    <tr>
    <th scope='row'>{$row['id']}</th>
    <td>+</td>
    <td>{$row['furnizor']}</td>
    <td>{$row['title']}</td>
    <td>{$row['tip']}</td>
    <td>{$iiSuma}</td>
    <td>{$row['tva']}</td>
    <td>PREV</td>
    <td>-</td>
    <td>-</td>
  </tr>";
                $responce .= $aPrev[$row['id']];
                $responce .= "<tr><td></td></tr>";
                //     echo "<pre>";
                // print_r($aPrev);
                // echo($aPrev[$row['id']]);
                // die($row['id']);
            } else {


                $responce .= "
                <tr>
                <th scope='row'>{$row['id']}</th>
                <td>&nbsp;</td>
                <td>{$row['furnizor']}</td>
                <td>{$row['title']}</td>
                <td>{$row['tip']}</td>
                <td>{$iiSuma}</td>
                <td>{$row['tva']}</td>
                <td>" . $row['ref'] . '<br>' . $row['data_cheltuiala'] . "</td>
                <td>{$iDaysC}</td>
                <td>{$newSuma}</td>
                <td>{$newSumaT}</td>
              </tr>";
            }
        }
    }
}

    $responce .= "</table>";



    echo ($responce);
}

function formatSuma($isuma, $smoneda, $iexchange)
{
    $EurSuma = round(($isuma * $iexchange), 4);
    return "{$isuma} <b>{$smoneda}</b><br><b>&euro;</b>{$EurSuma}";
}
