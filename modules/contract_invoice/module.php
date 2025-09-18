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
    if ($method === 'GET') {
        // Fetch request parameters safely
        $page = $_REQUEST['page'] ?? 1;
        $limit = $_REQUEST['rows'] ?? 10;
        $sidx = $_REQUEST['sidx'] ?? 'id';
        $sord = $_REQUEST['sord'] ?? 'DESC';
        $sm = date('Y-m-d');
    
        // Month filter handling
        if (!empty($_REQUEST['month'])) {
            $sm = dateReformat("01-" . $_REQUEST['month']);
            $mmFilter = "start_date <= :sm AND end_date >= :sm";
           unset( $_REQUEST['month']);
        } else {
            $mmFilter = "1=1"; // Default condition
        }
    
        // Create query from filters
        // $sGenWhere = build_where_search($_REQUEST);
        // $sGenWhere = !empty($sGenWhere) ? " AND $sGenWhere" : "";
        $sGenWhere = $mmFilter;
        if (strlen($sGenWhere) > 0) {
            $sGenWhere = ' and ' . $sGenWhere;
        }
        
        try {
            // Database connection with PDO
            $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
            $pdo = new PDO($dsn, $dbuser, $dbpassword, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
    
            // Get total count for pagination
            $countQuery = "SELECT COUNT(*) AS count FROM $local_view_table WHERE $mmFilter $sGenWhere";
            $stmt = $pdo->prepare($countQuery);
            $stmt->execute([':sm' => $sm]);
            $count = $stmt->fetchColumn();
    
            // Calculate total pages
            $total_pages = ($count > 0) ? ceil($count / $limit) : 0;
            if ($page > $total_pages) $page = $total_pages;
            $start = max(0, ($page - 1) * $limit);
    
            // Fetch data
            $SQL = "SELECT 
                        contracts.id, contracts.name, contracts.id_client, contracts.id_building, 
                        m2_leased, parking_leased, m2_alte_leased, contracts.id_moneda, start_date, 
                        end_date, contracts.months, days, option_date, discount_months, movein_date, 
                        agent_months, garantie_months, contracts.del,
                        getclientFurnizName(contracts.id_client) AS s_client,
                        get_buildingName(id_building) AS s_building,
                        get_currencyName(contracts.id_moneda) AS moneda,
                        get_contractAjustareID(contracts.id, :sm) AS id_ajustare,
                        get_chirieSurface(contracts.id, :sm) AS chirie_surface,
                        get_chirieParcare(contracts.id, :sm) AS chirie_parcare,
                        get_chirieAlte(contracts.id, :sm) AS chirie_alte,
                        get_serviceCharge(contracts.id, :sm) AS service_charge,
                        count_invoice(contracts.id, 0) AS invoices,contract_invoice.id as id_invoice,id_tva,exchange,id_tva,
                        suma_ro, suma_t_ro, invoice_no, invoice_date, termen_plata, termen_plata_date, tva_val_ro
                    FROM contracts
                    LEFT JOIN contract_invoice ON (contracts.id = contract_invoice.id_contract)
                    AND (:sm = contract_invoice.ref_date) AND (tip = 0) and  contract_invoice.del=0 
                    WHERE  1=1 $sGenWhere
                    ORDER BY $sidx $sord 
                    LIMIT :start, :limit";
    
            $stmt = $pdo->prepare($SQL);
            $stmt->bindValue(':sm', $sm, PDO::PARAM_STR);
            $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            // Construct response
            $responce = new stdClass();
            $responce->page = $page;
            $responce->total = $total_pages;
            $responce->records = $count;
            $responce->rows = [];
    
            while ($row = $stmt->fetch()) {
                $row['id_invoice']=$row['id_invoice']??0;
                $row['exchange']=$row['exchange']??1;
                $responce->rows[] = [
                    'id' => $row['id'],
                    'cell' => [
                        $row['id'], $row['name'], $row['s_client'], $row['s_building'],
                        round($row['m2_leased'] * $row['chirie_surface'], 2),
                        round($row['parking_leased'] * $row['chirie_parcare'], 2),
                        round($row['m2_alte_leased'] * $row['chirie_alte'], 2),
                        $row['moneda'], $row['service_charge'], $row['months'],
                        $row['invoices'], $row['option_date'], $row['movein_date'],
                        $row['discount_months'], $row['agent_months'], $row['garantie_months'],
                        $row['del'],
                        "Chirie spatiu: {$row['m2_leased']} * {$row['chirie_surface']} = " . ($row['m2_leased'] * $row['chirie_surface']) . "\n"
                        . "Parcare: {$row['parking_leased']} * {$row['chirie_parcare']} = " . ($row['parking_leased'] * $row['chirie_parcare']) . "\n"
                        . "Alte spatii: {$row['m2_alte_leased']} * {$row['chirie_alte']} = " . ($row['m2_alte_leased'] * $row['chirie_alte']),
                        round($row['m2_leased'] * $row['chirie_surface'], 2) 
                        + round($row['parking_leased'] * $row['chirie_parcare'], 2) 
                        + round($row['m2_alte_leased'] * $row['chirie_alte'], 2),
                        $row['tva_val_ro'], $row['id_tva'],  $row['exchange'], $row['suma_t_ro'],
                        $row['invoice_no'], $row['invoice_date'],
                        $row['termen_plata'], $row['id_client'],$row['id_invoice']
                    ]
                ];
            }
    
            // Return JSON response
            echo json_encode($responce, JSON_THROW_ON_ERROR);
        } catch (PDOException $e) {
            die(json_encode(["error" => "Database error: " . $e->getMessage()], JSON_THROW_ON_ERROR));
        }
    }
    
    // if ($method == 'GET1') {

    //     $page = $_REQUEST['page'];
    //     $limit = $_REQUEST['rows'];
    //     $sidx = $_REQUEST['sidx'];
    //     $sord = $_REQUEST['sord'];
    //     // month filter
    //     $sm = date('Y-m-d');
    //     if (isset($_REQUEST['month'])) {
    //         $sm = dateReformat("01-" . $_REQUEST['month']);
    //         $mmFilter = "start_date <='{$sm}' and end_date>='{$sm}'";
    //         unset($_REQUEST['month']);
    //     }

    //     // create query from filters
    //     $sGenWhere = build_where_search($_REQUEST);
    //     $sGenWhere = $mmFilter;
    //     if (strlen($sGenWhere) > 0) {
    //         $sGenWhere = ' and ' . $sGenWhere;
    //     }

    //     //connect
    //     if (!$sidx) $sidx = 1;
    //     $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
    //         or die('Connection Error: ' . mysqli_error($db));
    //     mysqli_select_db($db, $database) or die('Error conecting to db.');

    //     // calculate the number of rows for the query. We need this to paging the result
    //     $result = mysqli_query($db, "SELECT COUNT(*) AS count FROM $local_view_table where 1=1 $sGenWhere ");
    //     $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    //     $count = $row['count'];

    //     // calculation of total pages for the query
    //     if ($count > 0) {
    //         $total_pages = ceil($count / $limit);
    //     } else {
    //         $total_pages = 0;
    //     }

    //     if ($page > $total_pages) $page = $total_pages;
    //     $start = $limit * $page - $limit;
    //     // do not put $limit*( $page - 1 )
    //     if ($start < 0) $start = 0;

    //     // the actual query for the grid data

    //     $SQL = "select contracts.`id` ,contracts.`name`,contracts.`id_client`,contracts.`id_building`,`m2_leased`,`parking_leased`,`m2_alte_leased`,
    //     contracts.`id_moneda` ,`start_date` ,`end_date`,contracts.`months` ,`days`,`option_date`,`discount_months`,`movein_date` ,`agent_months`,`garantie_months`,contracts.`del`,
    //     `getclientFurnizName`(contracts.`id_client`) AS `s_client`,
    //     `get_buildingName`(`id_building`) AS `s_building`,
    //     `get_currencyName`(contracts.`id_moneda`) AS `moneda`,
    //     `get_contractAjustareID`(contracts.`id`,'{$sm}') AS `id_ajustare`,
    //     `get_chirieSurface`(contracts.`id`,'{$sm}') AS `chirie_surface`,
    //     `get_chirieParcare`(contracts.`id`,'{$sm}') AS `chirie_parcare`,
    //     `get_chirieAlte`(contracts.`id`,'{$sm}') AS `chirie_alte`,
    //     `get_serviceCharge`(contracts.`id`,'{$sm}') AS `service_charge` , count_invoice(contracts.id,0) as invoices,
    //     suma_ro,suma_t_ro,invoice_no,invoice_date,	termen_plata,	termen_plata_date,tva_val_ro
    //      from `contracts` left join contract_invoice on (contracts.id=contract_invoice.id_contract) and ('{$sm}'=contract_invoice.ref_date) and (tip=0) where 1=1 $sGenWhere order by contracts.id DESC   LIMIT $start , $limit;";  //die( $SQL );
    //     $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
    //     // die($SQL);

    //     // constructing a JSON
    //     $responce = new StdClass;
    //     $responce->page = $page;
    //     $responce->total = $total_pages;
    //     $responce->records = $count;
    //     $i = 0;
    //     while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
    //         $responce->rows[$i]['id'] = $row['id'];
    //         $responce->rows[$i]['cell'] = array(
    //             $row['id'],
    //             $row['name'],
    //             $row['s_client'],
    //             $row['s_building'],
    //             round($row['m2_leased'] * $row['chirie_surface'], 2),
    //             round($row['parking_leased'] * $row['chirie_parcare'], 2),
    //             round($row['m2_alte_leased'] * $row['chirie_alte'], 2),
    //             $row['moneda'],
    //             $row['service_charge'],
    //             $row['months'],
    //             $row['invoices'],
    //             $row['option_date'],
    //             $row['movein_date'],
    //             $row['discount_months'],
    //             $row['agent_months'],
    //             $row['garantie_months'],
    //             $row['del'],
    //             "Chirie spatiu : " . $row['m2_leased'] . '*' . $row['chirie_surface'] . '=' . $row['m2_leased'] * $row['chirie_surface'] . "\n Parcare : " . $row['parking_leased'] . '*' . $row['chirie_parcare'] . '=' . $row['parking_leased'] * $row['chirie_parcare'] . "\n Alte spatii : " . $row['m2_alte_leased'] . '*' . $row['chirie_alte'] . '=' . $row['m2_alte_leased'] * $row['chirie_alte'],
    //             (round($row['m2_leased'] * $row['chirie_surface'], 2) + round($row['parking_leased'] * $row['chirie_parcare'], 2) + round($row['m2_alte_leased'] * $row['chirie_alte'], 2)),
    //             $row['tva_val_ro'],
    //             "4.9",
    //             $row['suma_t_ro'],
    //             $row['invoice_no'],
    //             $row['invoice_date'],
    //             $row['termen_plata'],
    //             $row['id_client']
    //         );
    //         $i++;
    //     }
    //     // return the formated data
    //     echo json_encode($responce);
    // }

    //pentru update
    if ($method == 'POST') {
        $id = $_REQUEST['id'];
        $oper = $_REQUEST['oper'];
        // die;

        // edit

        if (($oper == 'edit') or ($oper == 'add')) {

            $sm = date('Y-m-d');
            if (isset($_REQUEST['month'])) {
                $sm = dateReformat("01-" . $_REQUEST['month']);
                $mmFilter = "start_date <='{$sm}' and end_date>='{$sm}'";
            }
            $_REQUEST['id_invoice']=$_REQUEST['id_invoice']??0;
            if ($_REQUEST['id_invoice']!=0) {$ldataArray['id'] = $_REQUEST['id_invoice'];}
            // $ldataArray = $_REQUEST;
            $ldataArray['id_contract'] = $_REQUEST['id'];
            $ldataArray['ref_date'] = $sm;
            $ldataArray['tip'] = 0;
            $ldataArray['suma'] = $_REQUEST['suma'];
            $ldataArray['exchange'] = $_REQUEST['exchange'];
            $ldataArray['notes'] = $_REQUEST['notes'];
            $ldataArray['id_tva'] = $_REQUEST['id_tva'];
            $ldataArray['id_client'] = $_REQUEST['id_id_client'];
            $ldataArray['id_moneda'] = $_REQUEST['id_moneda'];
            
            // get tva cota
            $iCotaVat = getVatProc($_REQUEST['id_tva']) / 100;
            // calculate val tva
            $ldataArray['tva_val'] = round($ldataArray['suma'] * $iCotaVat, 2);
            // calculate suma_t
            $ldataArray['suma_t'] = $ldataArray['suma'] + $ldataArray['tva_val'];
            // calculate suma_ro
            $ldataArray['suma_ro'] = round($ldataArray['suma'] * $ldataArray['exchange'], 2);
            // calculate val_tva ro
            $ldataArray['tva_val_ro'] = round($ldataArray['suma_ro'] * $iCotaVat, 2);
            // caltulate suma_t_ro
            $ldataArray['suma_t_ro'] = $ldataArray['suma_ro'] + $ldataArray['tva_val_ro'];
            $ldataArray['invoice_no'] = $_REQUEST['invoice_no'];
            $ldataArray['invoice_date'] = $_REQUEST['invoice_date'];
            $ldataArray['termen_plata'] = $_REQUEST['termen_plata'];
            $ldataArray['termen_plata_date'] = addDay($ldataArray['invoice_date'], $ldataArray['termen_plata']);


            echo insert_update_fld('contract_invoice', build_array_with_id($ldataArray), 'id');
        }

        if ($oper == 'del') {
            $id = $_REQUEST['id_invoice'];
            del_id("contract_invoice", $id, 'id');
            echo '{"success":1}';
        }
        // del

    }
    //post

}
// t = 1
/// detail grid
