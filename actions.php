<?php

/**
* @author ambrozie
* @copyright 2024
*/
include( 'config/config.php' );
$method = $_SERVER[ 'REQUEST_METHOD' ];
if ( isset( $_REQUEST[ 't' ] ) ) {
    $t = $_REQUEST[ 't' ];
} else {
    $t = 0;
}
if ( isset( $_REQUEST[ 'model' ] ) ) {
    $model = $_REQUEST[ 'model' ];
} else {
    $model = '';
}

if ( isset( $_REQUEST[ 'userid' ] ) ) {
    $userid = $_REQUEST[ 'userid' ];
} else {
    $userid = 0;
}

if ( isset( $_REQUEST[ 'def' ] ) ) {
    $def = $_REQUEST[ 'def' ];
} else {
    $def = 0;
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

if ( $model == 'combo' ) {

    if ( $t == 'menu' ) {
        echo getCombo( 'SELECT id,titlu from llm_menu_items where del=0;', 'id', 'titlu' );
    }

}
if ( $model == 'combosel' ) {

    if ( $t == 'menu_category' ) {
        echo getCombo( 'SELECT id,title from  llm_menu_cat where del=0 order by pos;', 'id', 'title' );
    }

    //unitsType
    if ( $t == 'unitsType' ) {
        echo getCombo( 'SELECT id,name from   list_unit_types where del=0 ;', 'id', 'name' );
    }
    //building
    if ( $t == 'building' ) {
        echo getCombo( 'SELECT id,title from buildings where del=0 ;', 'id', 'title' );
    }
    //buildingType
    if ( $t == 'buildingType' ) {
        echo getCombo( 'SELECT id,name from list_building_types where del=0 ;', 'id', 'name' );
    }
    //CompanyName
    if ( $t == 'company' ) {
        echo getCombo( 'SELECT id,name from list_companies where del=0 ;', 'id', 'name' );
    }

    //client
    if ( $t == 'client' ) {
        echo getCombo( 'SELECT id,name from q_clienti where del=0 ;', 'id', 'name' );
    }
    //client with invoices
    if ( $t == 'clientI' ) {
        echo getCombo( 'select DISTINCT id_client, client from q_sel_clientInvoice;', 'id_client', 'client' );
    }
    

    //furnizor
    if ( $t == 'furnizor' ) {
        echo getCombo( 'SELECT id,name from q_furnizori where del=0 ;', 'id', 'name' );
    }
    //furnizorGroup
    if ( $t == 'furnizorG' ) {
        echo getCombo( 'SELECT id,name from q_furnizori where del=0 and `group`=1 ;', 'id', 'name' );
    }
    //tip cheltuiala
    if ( $t == 'tipCheltuiala' ) {
        echo getCombo( 'SELECT id,name from  list_expense_type where del=0 ', 'id', 'name' );
    }
    //contract EXended
    // if ( $t == 'contractEX' ) {
    //     echo getCombo( " select id,concat(id,'/',name,'/',s_client,'/',s_building) as name from q_contracts where del=0", 'id', 'name' );
    // }

    if ( $t == 'contractEX' ) {
        switch ( $def ) {
            case 1:
            echo getCombo( " select id,concat(id,'/',name,'/',s_client,'/',s_building) as name from q_contracts where del=0", 'id', 'name' );
            break;
            case 2:
            echo getCombo( " select id,concat(id,'/',name,'/',s_client,'/',s_building) as name from q_contracts where del=0 and apa_contor=1 ", 'id', 'name' );
            break;
            case 3:
            echo getCombo( " select id,concat(id,'/',name,'/',s_client,'/',s_building) as name from q_contracts where del=0 and electric_contor=1 ", 'id', 'name' );
            break;

        }
    }
    //moneda
    if ( $t == 'moneda' ) {
        echo getCombo( 'SELECT id,currency from  list_currencies where del=0 ', 'id', 'currency' );
    }
    //tva
    if ( $t == 'tva' ) {
        echo getCombo( 'SELECT id,name from  list_tva where del=0 ', 'id', 'name' );
    }
    //cheltuieli previsioane
    if ( $t == 'prevision' ) {
        echo getComboNimic( 'SELECT id,title from  q_cheltuiala where del=0 and prevision=1', 'id', 'title' );
    }
}

if ( $model == 'getval' ) {
    $id = $_REQUEST[ 'id' ];
    if ( $t == 'codTipCheltuiala' ) {
        //
        echo getFieldVal( 'select distribution as cond from list_expense_type  where id=' . $id, 'cond' );
    }
}

?>