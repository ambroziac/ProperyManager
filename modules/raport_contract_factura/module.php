<?php

/**
 * @author ambrozie
 * @copyright 2024
 */

include('../../config/config.php');
$local_edit_table = 'contract_invoice';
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

        if (isset($_REQUEST['del'])) {
            $tdel = $_REQUEST['del'];
        } else {
            $tdel = '1';
        }
        // del conditions
        $delcond = 'where del=0';
        if ($tdel == '2') {
            $delcond = 'where del=1';
        }

        // Month filter handling
        if (!empty($_REQUEST['month'])) {
            $sm = dateReformat("01-" . $_REQUEST['month']);
            $mmFilter = "start_date <= :sm AND end_date >= :sm";
           unset( $_REQUEST['month']);
        } else {
            $mmFilter = "1=1"; // Default condition
        }

        if ($tdel == '3') {
            $delcond = '';
        }






        try {
            // Database connection with PDO
            $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
            $pdo = new PDO($dsn, $dbuser, $dbpassword, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
    
            // Get total count for pagination
            $countQuery = "SELECT COUNT(*) AS count FROM $local_view_table WHERE $mmFilter ";
            $stmt = $pdo->prepare($countQuery);
            $stmt->execute([':sm' => $sm]);
            $count = $stmt->fetchColumn();
    
            // Calculate total pages
            $total_pages = ($count > 0) ? ceil($count / $limit) : 0;
            if ($page > $total_pages) $page = $total_pages;
            $start = max(0, ($page - 1) * $limit);
            // Fetch data
            $SQL = "
           SELECT *,get_invoice_details(id,:sm,0) as chirie,get_invoice_details(id,:sm,1) as sc,get_invoice_details(id,:sm,2) as util,get_invoice_details(id,:sm,3) as ajustari,get_invoice_details(id,:sm,4) as garantie   FROM `q_contracts` 
  WHERE  $mmFilter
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
                $responce->rows[] = [
                    'id' => $row['id'],
                    'cell' => [
                        $row['id'], $row['name'],$row['s_client'],$row['s_building'],
                        formatInvoiceDetails($row['chirie']),$row['sc'],$row['util'],$row['ajustari'],$row['garantie']
                    ]
                ];
            }
    
            // Return JSON response
            echo json_encode($responce, JSON_THROW_ON_ERROR);
        } catch (PDOException $e) {
            die(json_encode(["error" => "Database error: " . $e->getMessage()], JSON_THROW_ON_ERROR));
        }












        // //connect
        // if (!$sidx) $sidx = 1;
        // $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

        // if (!$db) {
        //     die('Connection Error: ' . mysqli_connect_error());
        // }
        // mysqli_select_db($db, $database) or die('Error conecting to db.');

        // // calculate the number of rows for the query. We need this to paging the result
        // $result = mysqli_query($db, "SELECT COUNT(*) AS count FROM $local_view_table where $mmFilter ");
        // $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        // $count = $row['count'];

        // // calculation of total pages for the query
        // if ($count > 0) {
        //     $total_pages = ceil($count / $limit);
        // } else {
        //     $total_pages = 0;
        // }

        // if ($page > $total_pages) $page = $total_pages;
        // $start = $limit * $page - $limit;
        // // do not put $limit*( $page - 1 )
        // if ($start < 0) $start = 0;

        // // the actual query for the grid data
        // $SQL = "select * from $local_view_table where $mmFilter  ORDER BY  $sidx $sord LIMIT $start , $limit;";
        // $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));
        // // die($SQL);
        // // constructing a JSON
        // $responce = new StdClass;
        // $responce->page = $page;
        // $responce->total = $total_pages;
        // $responce->records = $count;
        // $i = 0;
        // while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        //     $row['fmoneda']=$row['fmoneda']??'';
        //     $responce->rows[$i]['id'] = $row['id'];
        //     $responce->rows[$i]['cell'] = array(
        //         $row['id'],
        //         $row['invoice_no'] . '<br/>' . $row['invoice_date'],
        //         getFacturaType($row['tip']),
        //         formatContractDetails($row['contract']),
        //         $row['tva'],
        //          '<b>Suma:</b>&nbsp;' . formatCurrencySimple($row['suma'],$row['fmoneda']) . '<br><b>TVA:&nbsp;</b>' . formatCurrencySimple($row['tva_val'],$row['fmoneda']) . '<br><b>Total:</b>&nbsp;' . formatCurrencySimple($row['suma_t'],$row['fmoneda']),
        //         "<b>Curs(RON):</b>&nbsp;" . $row['exchange'] . '<br><b>Suma:</b>&nbsp;' . formatCurrencySimple($row['suma_ro']) . '<br><b>TVA:</b>&nbsp;' . formatCurrencySimple($row['tva_val_ro']) . '<br><b>Total:</b>&nbsp;' . formatCurrencySimple($row['suma_t_ro']),
        //         $row['termen_plata'] . " zile <br><b>Data:</b>" . $row['termen_plata_date'],
        //         $row['notes'],
        //         $row['del']
        //     );
        //     $i++;
        // }
        // // return the formated data
        // echo json_encode($responce);
    }

    //pentru update<b>
    if ($method == 'POST') {
        $id = $_REQUEST['id'];
        $oper = $_REQUEST['oper'];
        // die;

        // edit

        if (($oper == 'edit') or ($oper == 'add')) {
            $ldataArray = $_REQUEST;

            // echo "<pre>";
            // print_r($ldataArray);
            // die();
            echo insert_update_fld($local_edit_table, build_array_with_id($ldataArray), 'id');
        }

        if ($oper == 'del') {
            $id = $_REQUEST['id'];
            del_id($local_edit_table, $_REQUEST['id'], 'id');
            echo '{"success":1}';
        }
        // del

    }
    //post

}
// t = 1
/// detail grid
