<?php

/**
 * @author ambrozie
 * @copyright 2024
 */

include('../../config/config.php');
$local_edit_table = 'approvals';
$local_view_table = 'q_che_aprobat';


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

        if (isset($_REQUEST['aprobat'])) {
            switch ($_REQUEST['aprobat']) {
                case 1:
                    $_REQUEST['aprobat'] = 0;
                    break;
                case 2:
                    $_REQUEST['aprobat'] = 1;
                    break;
                case 3:
                    $_REQUEST['aprobat'] = 2;
                    break;
                case 4:
                    unset($_REQUEST['aprobat']);
                    break;
            }
        }
        // create query from filters
        $sGenWhere = build_where_search($_REQUEST);
        if (strlen($sGenWhere) > 0) {
            $sGenWhere = ' where ' . $sGenWhere;
        }

        //connect
        if (!$sidx) $sidx = 1;
        $db = mysqli_connect($dbhost, $dbuser_ro, $dbpassword_ro);
        if (!$db) {
            die('Connection Error: ' . mysqli_connect_error());
        }
        mysqli_select_db($db, $database) or die('Error conecting to db.');

        // calculate the number of rows for the query. We need this to paging the result
        $result = mysqli_query($db, "SELECT COUNT(*) AS count FROM $local_view_table $sGenWhere ");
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
        $SQL = "select * from $local_view_table $sGenWhere  ORDER BY  $sidx $sord LIMIT $start , $limit;";
        $result = mysqli_query($db, $SQL) or die('Couldn t execute query.' . mysqli_error($db));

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
                $row['aprobat'],
                $row['note'],
                $row['furnizor'],
                $row['title'],
                $row['tip'],
                $row['building'],
                $row['contract'],
                $row['suma'],
                $row['tva'],
                $row['moneda'],
                $row['exchange'],
                $row['prevision'],
                $row['ref'],
                $row['data_cheltuiala'],
                $row['data_start'] . ' - ' . $row['data_end'],
                $row['perioada_days'],
                $row['termen_plata_zile'],
                $row['termen_plata_data'],
                $row['linkPrevision'],
                $row['del']
            );
            $i++;
        }
        // return the formated data
        echo json_encode($responce);
    }

    //pentru update
    if ($method == 'POST') {
        $id = $_REQUEST['id'];
        $oper = $_REQUEST['oper'];
        // die;
        $_REQUEST['tip_cheltuiala'] = $_REQUEST['tip_cheltuiala'] ?? 0;
        if ($_REQUEST['tip_cheltuiala'] == 9) {
            unset($_REQUEST['id_building']);
        } else {
            unset($_REQUEST['id_contract']);
        }

        // edit
        if ($oper == 'add') {
            die("not approved");
        }
        if (($oper == 'edit')) {
            $ldataArray = $_REQUEST;

            // echo "<pre>";
            // print_r($ldataArray);
            // die();
            $tipA = getApprovalAType($ldataArray['id']);
            $ldataArray['user_permission'] = getApprovalPermission($userid);
            $ldataArray['id_user_approve'] = $userid;

            if ($ldataArray['user_permission'] >= $tipA) {
                echo insert_update_fld($local_edit_table, build_array_with_id($ldataArray), 'id');
            } else {
                header("HTTP/1.0 404 Error Not enough permissions ");
                die;
            }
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
