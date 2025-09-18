<?php

/**
* @author ambrozie
* @copyright 2024
*/

include ( '../../config/config.php' );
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
$localtable = 'llm_role_h';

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

// initial state
if ( $t == 0 ) {
    $ltpl_local = get_tpl_module_auto();
    echo $ltpl_local;
}

// getdata
if ( $t == 1 ) {

    if ( $method == 'GET' ) {

        $page = $_REQUEST[ 'page' ];
        $limit = $_REQUEST[ 'rows' ];
        $sidx = $_REQUEST[ 'sidx' ];
        $sord = $_REQUEST[ 'sord' ];

        $wherecond = '';
        $awhere = array();

        if ( isset( $_REQUEST[ 'del' ] ) ) {
            $bdel = $_REQUEST[ 'del' ];
        } else {
            $bdel = 'off';
        }
        if ( $bdel == 'on' ) {
            unset ( $awhere[ 'del' ] );
        } else {
            $awhere[ 'del' ] = '0';
        }
        $wherecond = build_sql_where( $awhere );
        if ( strlen( $wherecond )>0 ) {
            $wherecond = ' where '.$wherecond;
        }
        //connect
        if ( !$sidx ) $sidx = 1;
        $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro)
        or die( 'Connection Error: ' . mysqli_error( $db ) );
        mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

        // calculate the number of rows for the query. We need this to paging the result
        $result = mysqli_query( $db, "SELECT COUNT(*) AS count FROM $localtable $wherecond" );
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
        $SQL = "SELECT *
 FROM $localtable $wherecond ORDER BY  $sidx $sord LIMIT $start , $limit";

        $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.'.mysqli_error( $db ) );

        // constructing a JSON
        $responce = new stdClass();
        $responce->page = $page;
        $responce->total = $total_pages;
        $responce->records = $count;
        $i = 0;
        while( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
            //print_r( $row );
            // die;
            //echo ( $row[ 'id' ] );

            $responce->rows[ $i ][ 'id' ] = $row[ 'id' ];
            $responce->rows[ $i ][ 'cell' ] = array(
                $row[ 'id' ], $row[ 'nume' ], $row[ 'dsc' ], $row[ 'del' ]
            );
            $i++;
        }
        echo json_encode( $responce );
    }

    //pentru update
    if ( $method == 'POST' ) {
        $id = $_REQUEST[ 'id' ];
        $oper = $_REQUEST[ 'oper' ];
        // print_r( $_REQUEST );
        // die;

        if ( $oper == 'edit' ) {
            $ldataArray = $_REQUEST;
            $SQLi = build_sql_insert( $localtable, $ldataArray );
            $SQLu = build_sql_update_id( $localtable, $ldataArray );
            echo insert_update_id( $localtable, build_array_with_id( $ldataArray ) );

        }
        // edit

        if ( $oper == 'add' ) {
            $ldataArray = $_REQUEST;

            $SQLi = build_sql_insert( $localtable, $ldataArray );
            $SQLu = build_sql_update_id( $localtable, $ldataArray );
            echo insert_update_id( $localtable, build_array_with_id( $ldataArray ) );
            die( 'ddddd' );
            //    echo $SQLi;
        }
        // add

        if ( $oper == 'del' ) {
            $id = $_REQUEST[ 'id' ];
            echo del_id ( $localtable, $id );
        }
        // del

    }
    //post

}
/// detail grid

if ( $t == 2 ) {
    $localtable = 'role_def';

    if ( $method == 'GET' ) {

        $page = $_REQUEST[ 'page' ];
        $limit = $_REQUEST[ 'rows' ];
        $sidx = $_REQUEST[ 'sidx' ];
        $sord = $_REQUEST[ 'sord' ];

        $wherecond = '';
        $awhere = array();

        if ( isset( $_REQUEST[ 'id_role_h' ] ) ) {
            $awhere[ 'id_role_h' ] = $_REQUEST[ 'id_role_h' ];
        }
        ;

        if ( isset( $_REQUEST[ 'del' ] ) ) {
            $bdel = $_REQUEST[ 'del' ];
        } else {
            $bdel = 'off';
        }
        if ( $bdel == 'on' ) {
            unset ( $awhere[ 'del' ] );
        } else {
            $awhere[ 'del' ] = '0';
        }
        $wherecond = build_sql_where( $awhere );
        if ( strlen( $wherecond )>0 ) {
            $wherecond = ' where '.$wherecond;
        }

        //connect
        if ( !$sidx ) $sidx = 1;
        $db = mysqli_connect( $dbhost, $dbuser, $dbpassword )
        or die( 'Connection Error: ' . mysqli_error( $db ) );
        mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

        // calculate the number of rows for the query. We need this to paging the result
        $result = mysqli_query( $db, "SELECT COUNT(*) AS count FROM $localtable $wherecond" );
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
        $SQL = "SELECT $localtable.*, (select titlu from llm_menu_items where llm_menu_items.id=$localtable.id_menu_item) as nume
 FROM $localtable $wherecond ORDER BY  $sidx $sord LIMIT $start , $limit";

        //echo $SQL;
        $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.'.mysqli_error( $db ) );

        // constructing a JSON
        $responce = new stdClass();
        $responce->page = $page;
        $responce->total = $total_pages;
        $responce->records = $count;
        $i = 0;
        while( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
            $responce->rows[ $i ][ 'id' ] = $row[ 'id' ];
            $responce->rows[ $i ][ 'cell' ] = array(
                $row[ 'id_role_h' ], $row[ 'nume' ], $row[ 'opt1' ], $row[ 'opt2' ], $row[ 'opt3' ], $row[ 'opt4' ], $row[ 'opt5' ], $row[ 'opt6' ], $row[ 'opt7' ], $row[ 'opt8' ], $row[ 'opt9' ]
            );
            $i++;
        }
        echo json_encode( $responce );
    }

    //update
    if ( $method == 'POST' ) {
        $id = $_REQUEST[ 'id' ];
        $oper = $_REQUEST[ 'oper' ];
        $ldataArray = $_REQUEST;
        if ( $oper == 'edit' ) {
            $SQLi = build_sql_insert( $localtable, $ldataArray );
            $SQLu = build_sql_update_id( $localtable, $ldataArray );
            echo insert_update_id( $localtable, build_array_with_id( $ldataArray ) );

        }
        // edit
        if ( $oper == 'add' ) {
            $SQLi = build_sql_insert( $localtable, $ldataArray );
            $SQLu = build_sql_update_id( $localtable, $ldataArray );
            echo insert_update_id( $localtable, build_array_with_id( $ldataArray ) );
            echo $SQLi;
            die();
        }
        // add
        if ( $oper == 'del' ) {
            $id = $_REQUEST[ 'id' ];
            echo del_id ( $localtable, $id );
        }
        // del

    }
    //post

}
/// detail grid
?>