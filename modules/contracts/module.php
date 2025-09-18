<?php

/**
* @author ambrozie
* @copyright 2024
*/

include ( '../../config/config.php' );
$local_edit_table = 'contracts';
$local_view_table = 'q_contracts';


$method = $_SERVER[ 'REQUEST_METHOD' ];
if ( isset( $_REQUEST[ 't' ] ) ) {
    $t = $_REQUEST[ 't' ];
} else {
    $t = 0;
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


//$t = $_REQUEST[ 't' ];
// show reminder index
if ( $t == 0 ) {
    $ltpl_local = get_tpl_module_auto();
    echo $ltpl_local;

}

if ( $t == 1 ) {
    if ( $method == 'GET' ) {

        $page = $_REQUEST['page'];
        $limit = $_REQUEST['rows'];
        $sidx = $_REQUEST['sidx'];
        $sord = $_REQUEST['sord'];
// create query from filters
        $sGenWhere = build_where_search($_REQUEST);
        if (strlen($sGenWhere) > 0) {
            $sGenWhere = ' and ' . $sGenWhere;
        }

        //connect
        if ( !$sidx ) $sidx = 1;
        $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

        if (!$db) {
            die('Connection Error: ' . mysqli_connect_error());
        }
        mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

        // calculate the number of rows for the query. We need this to paging the result
        $result = mysqli_query( $db, "SELECT COUNT(*) AS count FROM $local_view_table where 1=1 $sGenWhere " );
        $row = mysqli_fetch_array( $result, MYSQLI_ASSOC );
        $count = $row[ 'count' ];

        // calculation of total pages for the query
        if ( $count >0 ) {
            $total_pages = ceil( $count/$limit );
        } else {
            $total_pages = 0;
        }

        if ( $page > $total_pages ) $page = $total_pages;
        $start = $limit*$page - $limit;
        // do not put $limit*( $page - 1 )
        if ( $start <0 ) $start = 0;

        // the actual query for the grid data
        $SQL = "select * from $local_view_table where 1=1 $sGenWhere  ORDER BY  $sidx $sord LIMIT $start , $limit;";
        $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.'.mysqli_error( $db ) );

        // constructing a JSON
        $responce = new StdClass;
        $responce->page = $page;
        $responce->total = $total_pages;
        $responce->records = $count;
        $i = 0;
        while( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
            $responce->rows[ $i ][ 'id' ] = $row[ 'id' ];
            $responce->rows[ $i ][ 'cell' ] = array( $row[ 'id' ], $row[ 'name' ],  $row[ 's_client'],  $row[ 's_building']  , $row[ 'm2_leased' ], $row[ 'parking_leased' ], $row[ 'm2_alte_leased' ], 
            $row[ 'chirie_surface' ], $row[ 'chirie_parcare' ], $row[ 'chirie_alte'], $row[ 'moneda'],$row[ 'service_charge'],
             $row[ 'start_date' ], $row[ 'end_date' ],
             $row[ 'months' ], $row[ 'option_date' ],  $row[ 'movein_date' ] , $row[ 'discount_months' ] ,$row[ 'agent_months' ] ,  $row[ 'garantie_months' ],  $row[ 'electric_contor' ], $row[ 'apa_contor' ],
             $row[ 'id_ajustare' ]  ,  $row[ 'del' ]);
            $i++;
        }
        // return the formated data
        echo json_encode( $responce );
    }

    //pentru update
    if ( $method == 'POST' ) {
        $id = $_REQUEST[ 'id' ];
        $oper = $_REQUEST[ 'oper' ];
        // die;

        // edit

        if ( ( $oper == 'edit' ) or ( $oper == 'add' ) ) {
            $ldataArray = $_REQUEST;
          if ($oper == 'add') { $ldataArray['add_userId']=$userid;}
          $ldataArray['months']=months_diff( $ldataArray['start_date'], $ldataArray['end_date']);
          $ldataArray['days']=daysBetween( $ldataArray['start_date'], $ldataArray['end_date']);
          
            // echo "<pre>";
            // print_r($ldataArray);
            // die();
            // echo insert_update_fld( $local_edit_table, build_array_with_id( $ldataArray ), 'id' );
            // insert_h_l_byID($table, $data, $tableL, $dataL, $idintableL)
            $ldataArray2['chirie_surface']= $ldataArray['chirie_surface'];
            $ldataArray2['chirie_parcare']= $ldataArray['chirie_parcare'];
            $ldataArray2['chirie_alte']= $ldataArray['chirie_alte'];
            $ldataArray2['start_date']= $ldataArray['start_date'];
            $ldataArray2['service_charge']= $ldataArray['service_charge'];

            $ldataArray2['id']= $ldataArray['id_ajustare'];
            // $ldataArray2['']= $ldataArray[''];
            unset($ldataArray['id_ajustare']);
          
            echo insert_h_l_byID($local_edit_table,$ldataArray,"contract_ajustare",$ldataArray2,"id_contract");
        }

        if ( $oper == 'del' ) {
            $id = $_REQUEST[ 'id' ];
            del_id ( $local_edit_table, $_REQUEST[ 'id' ], 'id' );
            echo '{"success":1}';
        }
        // del

    }
    //post

}
// t = 1
/// detail grid

?>