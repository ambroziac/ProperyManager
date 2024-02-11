<?php

/**
 * @author ambrozie
 * @copyright 2024
 */
include("config/dbconfig.php");
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['t'])) {
    $t = $_REQUEST['t'];
} else {
    $t = 0;
}
if (isset($_REQUEST['model'])) {
    $model = $_REQUEST['model'];
} else {
    $model = '';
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

if(!isset($_SESSION)) { session_start();}
// store session data
if ($userid == 0) {
    if (isset($_SESSION['userid'])) {
        $userid = $_SESSION['userid'];
    }
} else {
    $_SESSION['userid'] = $userid;
}

if ($model == 'test') {
    // if session expire on this function return 0 others the userid
    if(!isset($_SESSION)) { session_start();}
    //if  (!session_is_registered('userid')) 
    if (!isset($_SESSION['userid'])) {
        echo "0";
    } else {
        echo $_SESSION['userid'];
    }
}



if ($model == 'autoc') {

    if ($t == 'soferi1') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            // combo user data
            //print_r($_REQUEST);
            $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " . mysqli_error($db));
            mysqli_select_db($db,$database) or die("Error conecting to db.");
            $ac_term = "%" . $iid . "%";

            $SQL = "SELECT angajati.id, nume, id_flota, Denumire FROM angajati  join flote on id_flota=flote.id  and nume like '$ac_term' order by id_flota, nume;";
//            die($SQL);
            $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
            $srez = '';
            $return_arr = array();
            while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
// poate trebuie json
                $row_array['id'] = $row['id'];
                $row_array['value'] = $row['nume'];
                $row_array['category'] = $row['Denumire'];

                array_push($return_arr, $row_array);
            }
            echo json_encode($return_arr);
        }
    } // end soferi

    if ($t == 'soferi') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];

//            echo get_autocomplete_table_cat("SELECT angajati.id, nume, id_flota, Denumire FROM angajati  join flote on id_flota=flote.id ", $iid, 'id', 'nume', 'Denumire');
            echo get_autocomplete_table("SELECT id, np as nume FROM f_q_personal where id_profesie=1 and del=0 and id_status=1 ", $iid, 'id', 'nume');
        }
    }
if ($t == 'soferiData') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        if (isset($_REQUEST['term'])) {
            $iid =strtoupper ( $_REQUEST['term']);
            $squery = "select * from (select UPPER(concat(f_personal.nume,' ',ifnull(f_personal.prenume,''))) AS np,get_pers_status_data(id,$sdata) AS id_status from f_personal where id_profesie=1 and del=0) as t where id_status=1  ";
//die($squery);
            echo get_autocomplete_table($squery, $iid, 'id', 'np');
//            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=1 ", $iid, 'id', 'nr');
        }
    }
    
    
    
    
    
    if ($t == 'captractorWSold') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            $squery = "select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type=1 and del=0) as t where sold=0  ";
//die($squery);
            echo get_autocomplete_table($squery, $iid, 'id', 'nr');
//            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=1 ", $iid, 'id', 'nr');
        }
    }
    if ($t == 'semiremorcaWSold') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            $squery = "select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type=2 and del=0) as t where sold=0  ";

            echo get_autocomplete_table($squery, $iid, 'id', 'nr');
//            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=1 ", $iid, 'id', 'nr');
        }
    }
    if ($t == 'alteautoWSold') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            $squery = "select id, nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type>2 and del=0) as t where sold=0  ";

            echo get_autocomplete_table($squery, $iid, 'id', 'nr');
//            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=1 ", $iid, 'id', 'nr');
        }
    }

    if ($t == 'captractor') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=1 ", $iid, 'id', 'nr');
        }
    }

    if ($t == 'semiremorca') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            echo get_autocomplete_table("SELECT id, nr FROM f_q_auto where sold=0 and del=0 and id_auto_type1=2 ", $iid, 'id', 'nr');

//            echo get_autocomplete_table("SELECT id, nr_inmatriculare FROM semiremorci ", $iid, 'id', 'nr');
        }
    }
    if ($t == 'auto') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];

            //  echo get_autocomplete_table("SELECT id, nr_inmatriculare FROM semiremorci ",$iid,'id','nr_inmatriculare');
            echo get_autocomplete_table("select CONCAT(id  , '-' , s) as id, nr_auto from all_auto ", $iid, 'id', 'nr_auto');
            echo get_autocomplete_table_cat("SELECT angajati.id, nume, id_flota, Denumire FROM angajati  join flote on id_flota=flote.id ", $iid, 'id', 'nume', 'Denumire');
        }
    }
    if ($t == 'autocat') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];

            //  echo get_autocomplete_table("SELECT id, nr_inmatriculare FROM semiremorci ",$iid,'id','nr_inmatriculare');
            //echo get_autocomplete_table("select CONCAT(id  , '-' , s) as id, nr_auto from all_auto ",$iid,'id','nr_auto');
            echo get_autocomplete_table_cat("select CONCAT(id  , '-' , s) as id, nr_auto, sursa from all_auto_2 ", $iid, 'id', 'nr_auto', 'sursa');
        }
    }

    if ($t == 'dest') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];

            //  echo get_autocomplete_table("SELECT id, nr_inmatriculare FROM semiremorci ",$iid,'id','nr_inmatriculare');
            //echo get_autocomplete_table("select CONCAT(id  , '-' , s) as id, nr_auto from all_auto ",$iid,'id','nr_auto');
            // echo get_autocomplete_table_cat("select CONCAT(id  , '-' , s) as id, nr_auto, sursa from all_auto_2 ",$iid,'id','nr_auto','sursa');
            echo get_autocomplete_table("select distinct locatie from f_contract_dest_tarife ", $iid, "id", "locatie");
        }
    }
    if ($t == 'sursa') {
        if (isset($_REQUEST['term'])) {
            $iid = $_REQUEST['term'];
            echo get_autocomplete_table("select distinct sursa from f_contract_dest_tarife ", $iid, "id", "sursa");
        }
    }
}

if ($model == 'accordion') {
    if ($t = 'invoicenotes') {
        echo getAccordioninvoicenotes();
    }
}



if ($model == 'combo') {

    if ($t == 'menu') { // 
        echo getCombo("SELECT id,titlu from menu_items ;", "id", "titlu");
    }

    if ($t == 'che_auto') { // 
        echo getCombo("select * from f_cheltuiala_tip where alocare='auto'", "id", "nume", 'che_auto');
    }
    if ($t == 'hist_type') { // 
        echo getCombo("select * from f_hist_type ", "id", "name", 'hist_type');
    }
    if ($t == 'auto_type') { // 
        echo getCombo("select * from f_auto_type ", "id", "name", 'auto_type');
    }
    if ($t == 'auto_type2') { // 
        echo getCombo("select * from f_auto_type2 ", "id", "name", 'auto_type2');
    }

    if ($t == 'moneda') {
        echo getCombo("select id,moneda from f_nom_moneda ", 'id', 'moneda');
    }


    if ($t == 'modplata') {
        echo getCombo("select id,modplata from f_nom_modplata ", 'id', 'modplata');
    }

    if ($t == 'flota') {
        echo getCombo("SELECT id, denumire from f_flote where del=0 and virtuala=0; ", "id", "denumire");
    }
    if ($t == 'client_contract') {
        echo getCombo("SELECT id_client, Nume_scurt from f_clienti_comenzi ;", "id_client", "Nume_scurt");
    }

    if ($t == 'client') {
        echo getCombo("SELECT ID, Nume from clienti where tip ='client' order by Nume ASC;", "ID", "Nume");
    }

    if ($t == 'profesii') {
        echo getCombo("SELECT id,dsc from f_personal_profesii where del=0 order by dsc ASC;", "id", "dsc");
    }
    if ($t == 'personal_properties') {
        echo getCombo("SELECT id,dsc from f_personal_properties where del=0 order by dsc ASC;", "id", "dsc");
    }
} // combo



if ($model == 'combosel') {
    if (isset($_REQUEST['def'])) {
        $def = $_REQUEST['def'];
    } else {
        $def = '';
    }
    if (isset($_REQUEST['cond'])) {$cond = $_REQUEST['cond'];} else {$cond = '';}
    if (isset($_REQUEST['cond2'])) {$cond2 = $_REQUEST['cond2'];} else {$cond2 = '';}
    
    // $cond2 = $_REQUEST['cond2'];

    if ($t == 'menu') { // 
        echo getCombo("SELECT id,php from menu_items ;", "id", "php");
    }

    if ($t == 'che_auto') { // 
        echo getCombo("select * from f_cheltuiala_tip where alocare='auto'", "id", "nume", 'che_auto');
    }

    if ($t == 'che_auto_nimic') { // 
        echo getComboDef2("select * from f_cheltuiala_tip where alocare='auto'", "id", "nume", $def);
    }

    if ($t == 'auto_nimic') { // 
        echo getComboDef2("select * from f_q_auto where del=0", "id", "nr", $def);
    }


    if ($t == 'hist_type') { // 
        echo getCombo("select * from f_hist_type ", "id", "name", 'hist_type');
    }
    if ($t == 'auto_type') { // 
        echo getCombo("select * from f_auto_type ", "id", "name", 'auto_type');
    }
    if ($t == 'auto_type2') { // 
        echo getCombo("select * from f_auto_type2 ", "id", "name", 'auto_type2');
    }

    if ($t == 'moneda') {
        echo getComboDef("select id,moneda from f_nom_moneda ", 'id', 'moneda', $def);
    }
    if ($t == 'company') {
        echo getComboDef("select id,denumire from f_company ", 'id', 'denumire', $def);
    }
    if ($t == 'invoicenote') {
        echo getComboDef("SELECT * , concat('Nota:',id) as name FROM `f_invoicenote` where f_invoicenote.del = 0 and ready=0 and
                        (f_invoicenote.id_user = $userid or public = 1) and id_invoice=0", 'id', 'name', $def);
    }

    if ($t == 'temp') {
        echo getComboDef("select id,dsc from f_nom_temp where del=0 order by id ", 'dsc', 'dsc', $def);
    }
    if ($t == 'tipcursa') {
        echo getComboDef("select id,dsc from f_nom_tipCursa where del=0 order by id ", 'dsc', 'dsc', $def);
    }

    if ($t == 'moneda2') {
        echo getComboDef2("select id,moneda from f_nom_moneda ", 'id', 'moneda', $def);
    }

    if ($t == 'modplata') {
        echo getComboDef("select id,modplata from f_nom_modplata where del=0 ", 'id', 'modplata', $def);
    }
    if ($t == 'tva') {
        echo getComboDef("select id,dsc from f_nom_tva where del=0 ", 'id', 'dsc', $def);
    }
    if ($t == 'tva2') {
        echo getComboDef("select id,dsc from f_nom_tva ", 'id', 'dsc', "", $def);
    }
    if ($t == 'nota') { // tipche
        echo getComboDef("select id,name from f_nom_tip_cheltuiala where del=0 ", 'id', 'name', $def);
    }
    if ($t == 'tipchet') { // tipche only transport
        echo getComboDef("select id,name,transport_type from f_nom_tip_cheltuiala where del=0 and transport_type>0", 'id', 'name', $def, $cond, 'transport_type');
    }

    if ($t == 'termenplata') {
        echo getComboDef("select id,dsc from f_nom_termenplata ", 'id', 'dsc', $def);
    }
    if ($t == 'termenplata2') {
        echo getComboDef("select id,dsc from f_nom_termenplata ", 'id', 'dsc', '', $def);
    }
    if ($t == 'cat_cheltuiala') {
        echo getComboDef("select id,dsc from f_nom_categorie_cheltuiala ", 'id', 'dsc', $def);
    }
    if ($t == 'instrumenteplata') {
        echo getComboDef("select id,dsc from f_nom_instrumenteplata ", 'id', 'dsc', $def);
    }

    if ($t == 'flota') {
        echo getComboDef("SELECT id, denumire from f_flote where del=0  and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'flotaChelt') { // 
        echo getComboDef("SELECT id, denumire from f_flote where del=0 and supportCheltuieli=1  and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'flotaVenit') { // 
        echo getComboDef("SELECT id, denumire from f_flote where del=0 and supportVenituri=1  and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'flotaCurse') { // 
//        die("$cond $def");
        echo getComboDef("SELECT id, denumire from f_flote where del=0 and supportCurse=1  and virtuala=0; ", "id", "denumire", $def,$cond);
    }
    if ($t == 'flotaClienti') { // 
        echo getComboDef("SELECT id, denumire from f_flote where del=0 and supportClienti=1  and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'flotaAuto') { // 
        echo getComboDef("SELECT id, denumire from f_flote where del=0 and supportAuto=1  and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'flotac') { // all flote dar selectata flota clientului
        echo getComboDef("select * from (SELECT id, denumire,get_flota_client($def,\"2222-01-01\")-id as t from f_flote where del=0 and virtuala=0) as tt; ", "id", "denumire", 0, $cond, 't');
    }

    if ($t == 'myflota') {
        echo getComboDef2("SELECT f_flote.id, denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0   and f_flote.virtuala=0 and flote_utilizatori.del=0;", "id", "denumire", $def);
//       echo getRadioBtn("SELECT f_flote.id, denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0 and flote_utilizatori.del=0;", "id", "denumire", $nimic);
    }
    if ($t == 'myflotaVirt') {
        // echo getComboDef2("SELECT f_flote.id, denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0  and flote_utilizatori.del=0;", "id", "denumire", $def);
        echo getComboDef2("SELECT f_flote.id, concat((if(virtuala=1,'*','')), denumire) as denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0  and flote_utilizatori.del=0 order by denumire ASC;", "id", "denumire", $def);
    }
    if ($t == 'myflotaVirt2') {
        // echo getComboDef2("SELECT f_flote.id, denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0  and flote_utilizatori.del=0;", "id", "denumire", $def);
        echo getComboDef("SELECT f_flote.id, concat((if(virtuala=1,'*','')), denumire) as denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0  and flote_utilizatori.del=0 order by denumire ASC;", "id", "denumire", $def);
    }

    if ($t == 'client_propr') {
        echo getComboDef("SELECT id, dsc from f_client_propr where del=0; ", "id", "dsc", $def);
    }
    if ($t == 'flotanimic') {
        echo getComboDef2("SELECT id, denumire from f_flote where del=0 and virtuala=0; ", "id", "denumire", $def);
    }
    if ($t == 'sofer') {
        //  echo getComboDef("SELECT angajati.id, nume FROM angajati where sofer=1 order by nume ASC ","id","nume",$def);
        echo getComboDef("SELECT id,np  FROM f_q_personal where id_profesie=1 order by np ASC ", "id", "np", $def);
    }
    if ($t == 'soferNimic') {
        //  echo getComboDef("SELECT angajati.id, nume FROM angajati where sofer=1 order by nume ASC ","id","nume",$def);
        echo getComboDefNimic("SELECT id,np  FROM f_q_personal where id_profesie=1 order by np ASC ", "id", "np", $def);
    }
    if ($t == 'targets') { // 
        echo getComboDef("SELECT id, dsc from f_nom_targets where del=0 ; ", "id", "dsc", $def);
    }
    if ($t == 'targets2') { // 
        echo getComboDef2("SELECT id, dsc from f_nom_targets where del=0 ; ", "id", "dsc", $def);
    }
    

    if ($t == 'camion') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        $squery = "select id, concat(nr,' ',id_model,' ',id) as nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type=1 and del=0) as t where sold=0 order by nr ASC ";
        echo getComboDefNimic($squery, "id", "nr", $def);
        //  echo getComboDef("SELECT angajati.id, nume FROM angajati where sofer=1 order by nume ASC ","id","nume",$def);
//        echo getComboDefNimic("select id, concat(nr,'-',IF(sold = 1, 'Vandut-', ''),id_model) as nr   from  f_q_auto where id_auto_type1=1 order by sold ASC, nr ASC", "id", "nr", $def);
    }
    if ($t == 'semiremorca') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        $squery = "select id, concat(nr,' ',id_model,' ',id) as nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type=2 and del=0) as t where sold=0 order by nr ASC ";
        echo getComboDefNimic($squery, "id", "nr", $def);
//echo getComboDefNimic("select id, concat(nr,'-',IF(sold = 1, 'Vandut-', ''),id_model) as nr   from  f_q_auto where id_auto_type1=2 order by sold ASC, nr ASC", "id", "nr", $def);
    }
    if ($t == 'autoalte') {
        $sdata = 'CURRENT_DATE';
        if (isset($_REQUEST['data']) and strlen(trim($_REQUEST['data']) > 4)) {
            $sdata = "'" . $_REQUEST['data'] . "'";
        }
        $squery = "select id, concat(nr,' ',id_model,' ',id) as nr from (select `id` ,`vin`,`get_auto_model`(`id_model`) AS `id_model`,`get_last_hist`(`id`) AS `id_hist_type`,`get_nr_auto`(`id`) AS `nr`,get_autoSoldOnDate(id,$sdata) AS `sold` from `f_auto` where id_auto_type>2 and del=0) as t where sold=0 order by nr ASC ";
        echo getComboDefNimic($squery, "id", "nr", $def);
//       echo getComboDefNimic("select id, concat(nr,'-',IF(sold = 1, 'Vandut-', ''),id_model) as nr   from  f_q_auto where id_auto_type1>=3 order by sold ASC, nr ASC", "id", "nr", $def);
    }
    if ($t == 'sofer_cp') { // atat soferii cat si cei care sunt centre de cost
        echo getComboDef2("SELECT id,np  FROM f_q_personal where id_profesie=1 or cp=1 order by np ASC ", "id", "np", $def);
    }
    if ($t == 'sofercp') { // atat soferii cat si cei care sunt centre de cost
        echo getComboDef("SELECT id,np  FROM f_q_personal where id_profesie=1 or cp=1 order by np ASC ", "id", "np", $def);
    }
    if ($t == 'sofercpangajat') { // atat soferii cat si cei care sunt centre de cost
        echo getComboDef("SELECT id,np  FROM f_q_personal where (id_profesie=1 or cp=1) and id_status=1 order by np ASC ", "id", "np", $def);
    }
    if ($t == 'profesii') { // atat soferii cat si cei care sunt centre de cost
        echo getComboDef("SELECT dsc  FROM f_personal_profesii where del=0 order by dsc ASC ", "id", "dsc", $def);
    }
    if ($t == 'scopplata') {
        echo getComboDef("SELECT id, nume from f_nom_scopplata where del=0; ", "nume", "nume", $def);
    }
    if ($t == 'contractbyclient') {
        echo getCombo("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and id_client=$cond and datae>=now() ", "id", "nume");
    }

    if ($t == 'contractbyclientdef') {
        echo getComboDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and id_client=$cond and datae>=now() ", "id", "nume", $def, 'id_contract');
        //    echo getJSONDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and id_client=$cond and datae>=now() ","id","nume",$def,'id_contract');
    }

    if ($t == 'contractbyclientAll') {
        echo getComboDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0  and datae>=now() ", "id", "nume", $def, 'id_contract');
        //    echo getJSONDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and id_client=$cond and datae>=now() ","id","nume",$def,'id_contract');
    }

    if ($t == 'contractbyclientdefault') {
        echo getComboDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and  datae>=now() ", "id", "nume", $def, 'id_contract');
        //    echo getJSONDefNimic("SELECT id, CONCAT('[',id,'] ',f_contract.desc) as nume from f_contract where del=0 and id_client=$cond and datae>=now() ","id","nume",$def,'id_contract');
    }

    if ($t == 'contractsource') { // 
        echo getComboDef2var('select DISTINCT sursa from f_contract_dest_tarife where sursa is not null and del=0 and id_contract=' . $cond, 'select DISTINCT locatie as sursa from f_contract_dest_tarife where locatie is not null and del=0 order by locatie ASC ', "sursa", "sursa", $def);
        //   echo  getFieldValNoNoting2Var('select DISTINCT sursa from f_contract_dest_tarife where sursa is not null and id_contract='.$id,'select DISTINCT sursa from f_contract_dest_tarife where sursa is not null ','sursa');
    }

    if ($t == 'contractdest') { // 
        // echo $cond.'##'.$cond2; die();
        echo getComboDef2var('select DISTINCT locatie as sursa from f_contract_dest_tarife where sursa is not null and del=0  and id_contract=' . $cond . ' and sursa="' . $cond2 . '"  order by locatie ASC', 'select DISTINCT locatie as sursa from f_contract_dest_tarife where locatie is not null and del=0  order by locatie ASC ', "sursa", "sursa", $def);
        //   echo  getFieldValNoNoting2Var('select DISTINCT sursa from f_contract_dest_tarife where sursa is not null and del=0 and id_contract='.$id. ' order by locatie ASC ','select DISTINCT sursa from f_contract_dest_tarife where sursa is not null order by locatie ASC ','sursa');
    }

    if ($t == 'contractDestIntermediare') { // 
//        die('select DISTINCT locatie as sursa from f_contract_dest_tarife where  del=0  and id_contract=' . $cond . ' and sursa="' . $cond2 . '" order by locatie ASC ');
        echo getComboDef2var('select DISTINCT locatie as sursa from f_contract_dest_tarife where  del=0  and id_contract=' . $cond . ' order by locatie ASC ', 'select DISTINCT locatie as sursa from f_contract_dest_tarife where del=0  order by locatie ASC ', "sursa", "sursa", $def);
    }


    if ($t == 'tip_marfa') { //
        echo getComboDef('select id,den from f_nom_clienti_tip_marfa order by den ASC ', "id", "den", $def);
        //   echo  getFieldValNoNoting2Var('select DISTINCT sursa from f_contract_dest_tarife where sursa is not null and id_contract='.$id,'select DISTINCT sursa from f_contract_dest_tarife where sursa is not null ','sursa');
    }

    if ($t == 'reservedInvoices') {

        echo getComboDef2("SELECT id,concat(nr,' ',data_factura) as nr,reserved from f_factura where del=0 and reserved=1 and  id_client=$cond order by nr;", "id", "nr", '');
    }


    if ($t == 'client_contract') {
        echo getCombo("SELECT id_client, Nume_scurt from f_clienti_comenzi ;", "id_client", "Nume_scurt");
    }

    if ($t == 'client') {
        echo getComboDef("SELECT ID, Nume from clienti where tip ='client' order by Nume ASC;", "ID", "Nume", $def);
    }
    if ($t == 'clientMeu') {
        echo getComboDef("SELECT ID, Nume from f_q_clienti where isinFlotaUser(ID,$userid) <>0  and del=0 order by Nume ASC ;", "ID", "Nume", $def);
//        echo getComboDef("SELECT ID, Nume from f_q_clienti where   flota_client in (select id_flota from flote_utilizatori where id_utilizator=$userid) and del=0 order by Nume ASC ;", "ID", "Nume", $def);
    }
    if ($t == 'client2') {
        echo getComboDef2("SELECT ID, Nume from clienti where tip ='client' order by Nume ASC;", "ID", "Nume", $def);
    }
    if ($t == 'client2tot') {
        echo getComboDef2("SELECT ID, Nume from clienti where tip ='client' order by Nume ASC;", "ID", "Nume", "");
    }
    if ($t == 'contractpraguri') {
        echo getComboDef2("SELECT id, `desc` from f_contract where `typeContract` >0  order by `datas` ASC", "id", "desc", "1");
    }
    if ($t == 'contractpragurireg') {
        echo getComboDef2("SELECT id, `desc` from f_contract where `regularizare` >0  order by `datas` ASC", "id", "desc", "1");
    }//                        if ($t=='furnizor') {
//                            echo getComboDef("SELECT ID, Nume from clienti where tip ='furnizor' order by Nume ASC;" ,"ID","Nume",$def);
//                        }

    if ($t == 'furnizor') {
        echo getComboDef("SELECT ID, Nume from f_q_furnizor where del=0 order by Nume ASC;", "ID", "Nume", $def);
    }

    if ($t == 'furnizor2') {
        echo getComboDef2("SELECT ID, Nume from f_q_furnizor order by Nume ASC;", "ID", "Nume", $def);
    }

    if ($t == 'intermediereFurnizori') {
        echo getComboDef2("select *, concat(name,if(del=1,' (sters)','')) as dName from (
select i_id_furnizor as id, clienti.Nume as name, clienti.del from
(select distinct i_id_furnizor from f_curse where del=0 and i_id_furnizor>0) as t left join clienti on i_id_furnizor=clienti.ID )
as tt order by name", "id", "dName", $def);
// echo getComboDef2("SELECT ID, Nume from f_q_furnizor order by Nume ASC;", "ID", "Nume", $def);
    }



    if ($t == 'destinatiiContract') {
        echo getCombo("select distinct locatie from f_contract_dest_tarife where not ISNULL(locatie) order by locatie", "locatie", "locatie");
    }

    if ($t == 'company') {
        echo getComboDef("SELECT id, denumire from f_company where del=0; ", "id", "denumire", $def);
    }

    if ($t == 'bocec') {
        echo getComboDef("select id,dsc from f_nom_bocec ", 'id', 'dsc', $def);
    }
} // combosel


if ($model == 'getval') {
    $id = $_REQUEST['id'];
    if ($t == 'condContract') { // 
        echo getFieldVal('select CONCAT(auto_suma,"-", auto_moneda,"-", auto_km,"-", listadestinatii) as cond from f_contract  where id=' . $id, 'cond');
    }
    if ($t == 'source') { // 
        echo getFieldValNoNoting('select DISTINCT sursa from f_contract_dest_tarife where sursa is not null and id_contract=' . $id, 'select DISTINCT sursa from f_contract_dest_tarife where sursa is not null ', 'sursa');
    }
}



if ($model == 'combo_select') {

    if ($t == 'che_auto') { // 
        echo getComboSelect("select * from f_cheltuiala_tip where alocare='auto'", "id", "nume");
    }

    if ($t == 'che_flota') { // 
        echo getComboSelect("select * from f_cheltuiala_tip where alocare='flota'", "id", "nume");
    }
    if ($t == 'soferi') { // 
        echo getComboSelect("SELECT id,np  FROM f_q_personal where id_profesie=1 or cp=1 order by np ASC ", "id", "np");
    }

    if ($t == 'profesii') { // 
        echo getComboDef2("select id,dsc from f_personal_profesii  where del=0 order by dsc", "id", "dsc");
    }
    if ($t == 'proper_status') { // 
        echo getComboDef2("select id,dsc from f_personal_properties  where del=0 and status>=1 order by dsc", "id", "dsc");
    }

    if ($t == 'auto') { // 
//echo getComboSelect("select CONCAT(id  , '-' , s) as id, nr_auto, sursa from all_auto_2 order by nr_auto ASC " ,"id","nr_auto");
        echo getComboSelect("select id, nr, vin  from f_q_auto where !ISNULL(nr)  order by nr ASC ", "id", "nr");
    }

    if ($t == 'autoWithSoldInfo') { // 
//echo getComboSelect("select CONCAT(id  , '-' , s) as id, nr_auto, sursa from all_auto_2 order by nr_auto ASC " ,"id","nr_auto");
        echo getComboSelect("select id, nr, vin, CONCAT(nr , if(sold=1,' Vanduta(acum)','')) as nr2   from f_q_auto where !ISNULL(nr)  order by sold ASC, nr ASC ", "id", "nr2");
    }


    if ($t == 'hist_type') { // 
        echo getComboSelect("select * from f_hist_type ", "id", "name");
    }

    if ($t == 'auto_cat') { // 
        echo getComboSelect("select * from f_auto_type ", "id", "name");
    }
    if ($t == 'flota') { // 
        echo getComboSelect("SELECT id, denumire from f_flote where del=0 and virtuala=0; ", "id", "denumire");
        // pentru si nimic     getComboData
    }
    if ($t == 'flotaAuto') { // 
        echo getComboSelect("SELECT id, denumire from f_flote where del=0 and virtuala=0 and supportAuto=1; ", "id", "denumire");
        // pentru si nimic     getComboData
    }
    if ($t == 'company') {
        echo getComboSelect("SELECT id, denumire from f_company where del=0; ", "id", "denumire");
    }
    if ($t == 'client') {
        echo getComboSelect("SELECT ID, Nume from clienti where tip ='client' order by Nume ASC;", "ID", "Nume");
    }
}

if ($model == 'combo') {
    if ($t == 'myClients') { // 
        $datas = $_REQUEST['datas'];
        $datae = $_REQUEST['datae'];
        $sid_user = $userid;
        $sidcomp = $_REQUEST['idcomp'];

        $SQL = "select id_client, id_id_client
                    from `f_q_curse`
                    where del = 0 and
                          id_company = $sidcomp and
                          load_time >= '$datas 00:00' and
                          load_time <= '$datae 23:59' and
                          (flota_camion in (select id_flota from flote_utilizatori where del = 0
                           and id_utilizator = $sid_user) OR
                          flota_client in (select id_flota from flote_utilizatori where del = 0 and
                           id_utilizator = $sid_user))
                            order by id_id_client";
        $SQL2 = "select  id_id_client, concat(id_client,'[',s,']') as id_client from (SELECT distinct id_client, id_id_client, count(*) as s from ($SQL) as t group by id_id_client) as tt";
        //   echo $SQL2; die;
//             echo getComboSelect($SQL2 ,"id_id_client","id_client"); 
        echo getComboData($SQL2, "id_id_client", "id_client");
    }
}





if ($model == 'radiobtn') {
    if ($t == 'flota') { // 
        //$def=$_REQUEST['nimic'];  
        if (isset($_REQUEST['nimic'])) {
            $nimic = $_REQUEST['nimic'];
        } else {
            $nimic = 0;
        }
        echo getRadioBtn("SELECT id, denumire from f_flote where del=0 and virtuala=0; ", "id", "denumire", $nimic);
    }

    if ($t == 'myflota') { // 
        if (isset($_REQUEST['nimic'])) {
            $nimic = $_REQUEST['nimic'];
        } else {
            $nimic = 0;
        }
        echo getRadioBtn("SELECT f_flote.id, denumire from f_flote join flote_utilizatori on f_flote.id=id_flota where id_utilizator=$userid and f_flote.del=0 and flote_utilizatori.del=0  and virtuala=0;", "id", "denumire", $nimic);
    }

    if ($t == 'myContracts') { // 
        $datas = $_REQUEST['datas'];
        $datae = $_REQUEST['datae'];
        $sid_user = $userid;
        $sidcomp = $_REQUEST['idcomp'];

        $SQL = "select id_contract, id_id_contract
            from `f_q_curse`
            where del = 0 and
                  id_company = $sidcomp and
                  load_time >= '$datas 00:00' and
                  load_time <= '$datae 23:59' and
                  (flota_camion in (select id_flota from flote_utilizatori where del = 0
                   and id_utilizator = $sid_user) OR
                  flota_client in (select id_flota from flote_utilizatori where del = 0 and
                   id_utilizator = $sid_user))
                   and id_id_contract>0 order by id_id_contract";
        $SQL2 = "select id_id_contract, concat(id_contract,'[',s,']') as id_contract from (SELECT distinct id_contract,id_id_contract, count(*) as s from ($SQL) as t group by id_id_contract) as tt";
        //   echo $SQL2; die;
        echo getRadioBtn($SQL2, "id_id_contract", "id_contract");
    }


    if ($t == 'myClients') { // 
        $datas = $_REQUEST['datas'];
        $datae = $_REQUEST['datae'];
        $sid_user = $userid;
        $sidcomp = $_REQUEST['idcomp'];

        $SQL = "select id_client, id_id_client
            from `f_q_curse`
            where del = 0 and
                  id_company = $sidcomp and
                  load_time >= '$datas 00:00' and
                  load_time <= '$datae 23:59' and
                  (flota_camion in (select id_flota from flote_utilizatori where del = 0
                   and id_utilizator = $sid_user) OR
                  flota_client in (select id_flota from flote_utilizatori where del = 0 and
                   id_utilizator = $sid_user))
                    order by id_id_client";
        $SQL2 = "select  id_id_client, concat(id_client,'[',s,']') as id_client from (SELECT distinct id_client, id_id_client, count(*) as s from ($SQL) as t group by id_id_client) as tt";
        //   echo $SQL2; die;
        echo getRadioBtn($SQL2, "id_id_client", "id_client");
    }
}


if ($model == 'get') {
    if ($t == 'getVin') { // 
        if (isset($_REQUEST['vin'])) {
            $svin = $_REQUEST['vin'];
            $param = explode("-", $svin);
            // print_r($param);
            echo getVIN($param[0], $param[1]); // s=1 camioane s=2 semiremorci
        } else {
            echo 'error';
        }
    }
    if ($t == 'getautodet') { // 
        if (isset($_REQUEST['vin'])) {
            $svin = $_REQUEST['vin'];
            $param = explode("-", $svin);
            // print_r($param);
            $stype = 'Semiremorca sau inchiriata';
            if ($param[1] == 1) {
                $stype = 'captractor';
            }

            echo $stype . '(' . getVIN($param[0], $param[1]) . ')'; // s=1 camioane s=2 semiremorci
        } else {
            echo 'error';
        }
    }

    if ($t == 'getautoVIN') { // 
        if (isset($_REQUEST['vin'])) {
            $svin = $_REQUEST['vin'];
            //$param=explode("-",$svin);
            // print_r($param);

            echo $stype . '(' . getVINnou($svin) . ')'; // s=1 camioane s=2 semiremorci
        } else {
            echo 'error';
        }
    }
}


if ($model == 'form') {
    if ($t == 'bank') { // GET PRINT FORM with address select
        $rez = '';
        $id = $_REQUEST['id'];


        $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
                or die("Connection Error: " . mysqli_error($db));
        mysqli_select_db($db,$database) or die("Error conecting to db.");
        $ssql = "select * , get_moneda(id_moneda) as m from f_company_bank where id_company=$id";
        $result = mysqli_query($db,$ssql);
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $rez = $rez . '<input type="checkbox" name="banka[]" value="' . $row['id'] . '" /> ' . $row['m'] . ' - ' . $row['iban'] . ' - ' . $row['bank'] . '<br />';
        }

        //echo  "<form><fieldset>".$rez."</fieldset></form>";
        echo $rez;
    }

    if ($t == 'bankCurr') { // get banks but think about currency
        $rez = '';
        $id = $_REQUEST['id'];
        $iInvoice = (int) $_REQUEST['invoice'];
        $curr = getInvoiceCurrency($iInvoice);
//          die("test".$iInvoice.$curr);
        $eCond = "";
        if ($curr > 1) {
            // add condition
            $eCond = " or id_moneda = $curr";
        }

//        die($eCond);
        $db = mysqli_connect($dbhost, $dbuser, $dbpassword)
                or die("Connection Error: " . mysqli_error($db));
        mysqli_select_db($db,$database) or die("Error conecting to db.");
        $ssql = "select * , get_moneda(id_moneda) as m from f_company_bank where id_company=$id and (id_moneda=1 $eCond) order by id_moneda ASC";
//        die($ssql);
        $result = mysqli_query($db,$ssql);
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $rez = $rez . '<input type="checkbox" name="banka[]" value="' . $row['id'] . '" /> ' . $row['m'] . ' - ' . $row['iban'] . ' - ' . $row['bank'] . '<br />';
        }
        //echo  "<form><fieldset>".$rez."</fieldset></form>";
        echo $rez;
    }
}

function getAccordioninvoicenotes() {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " . mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $userid = $_SESSION['userid'];
    $SQL = "SELECT f_invoicenote.ID as id ,f_invoicenote_l.id_h,f_invoicenote_l.id_cursa,f_invoicenote_l.amount FROM `f_invoicenote` left join f_invoicenote_l on f_invoicenote.id=f_invoicenote_l.id_h where f_invoicenote.del=0 and ( f_invoicenote_l.del=0 or isnull(f_invoicenote_l.del)) and       (f_invoicenote.id_user=$userid or public=1)";
    $SQL = "SELECT f_invoicenote.ID as id,
       `f_curse`.id as id_cursa,
       nr_comanda,
       f_curse.`data`,
       `suma_c`,
       suma_v,
       suma,
       v_id_user,
       v_stamp,
       v_obs,
       load_loc,international,
       get_end_cursa_loc(f_curse.id) as unload_loc,
       get_moneda(f_curse.`id_moneda`) AS moneda
FROM `f_invoicenote`
     left join f_curse on f_invoicenote.id = f_curse.`exp_nr`
where f_invoicenote.del = 0 and
      (f_curse.del = 0 or
      isnull(f_curse.del)) and
      (f_invoicenote.id_user = $userid or
      public = 1) and id_invoice=0  order by f_invoicenote.ID";


    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
    $lastid = 0;
    $rez = '';
    $rez_suffix = '</table></div>';
    $rez_h = "<table  id='hor-minimalist-b'><tr><th>Cursa</th><th>Comanda/Data</th><th>Incarcare/descarcare</th><th>Suma<br />Facturata</th><td>&nbsp;</th></tr>";
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if ($lastid != $row['id']) {
            $rez_prefix = ($lastid == 0) ? '' : $rez_suffix;
            $rez = $rez . $rez_prefix . "<h3> Nota:{$row['id']} [<p style='font-size:8px; display: inline;'>" . getClientInvoiceNote($row['id'], 2) . "&nbsp;</p><b>" . getCurrencyInvoiceNote($row['id'], 2) . "</b>&nbsp;" . getInternationalInvoiceNote($row['id'], 2) . "]" .
                    '<span class="action-button ui-state-default ui-corner-all">
                    <a id="' . $row['id'] . '"class="ui-icon ui-icon-trash btpad" href="javascript:delnote(' . $row['id'] . ');">Sterge</a>
				</span>' . "</h3><div style='padding-left: 0px;padding-right: 0px;padding-top: 0px'> " . $rez_h;


            $lastid = $row['id'];
        }
        // null

        $rez_line = (is_null($row['id_cursa'])) ? '<tr><td colspan=6>none</td></tr>' : "<tr><td>{$row['id_cursa']}</td><td>{$row['nr_comanda']}-{$row['data']}</td><td>{$row['load_loc']}-{$row['unload_loc']}</td><td>{$row['suma_v']}&nbsp;{$row['moneda']}</td> "
                . "<td><span class='ui-icon-trash'></span>
                    <a id=\"{$row['id_cursa']}\" class=\"ui-icon ui-icon-trash btpad\" href=\"javascript:delnoteL({$row['id_cursa']});\">Sterge</a>
				</span></td></tr>";
        $rez = $rez . $rez_line;
    }

    return $rez;
}

function get_autocomplete_table_cat($sSql, $termen, $fid, $fname, $fcateg) {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " . mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ac_term = "%" . $termen . "%";

    $SQL = "$sSql where $fname like '$ac_term' order by $fcateg, $fname;";
//    die($SQL);
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
    $srez = '';
    $return_arr = array();
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        // poate trebuie json
        $row_array['id'] = $row[$fid];
        $row_array['value'] = $row[$fname];
        $row_array['category'] = $row[$fcateg];

        array_push($return_arr, $row_array);
    }
    return json_encode($return_arr);
}

require_once('Encoding.php'); 
use \ForceUTF8\Encoding; 
function get_autocomplete_table($sSql, $termen, $fid, $fname) {
    global $dbhost, $dbuser, $dbpassword, $database, $titleTmp, $urlactions;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " . mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ac_term = "%" . $termen . "%";
    $sWhere = (strpos($sSql, "where") > 2) ? " and " : " where ";
    $SQL = "$sSql $sWhere $fname like '$ac_term' order by  $fname;";
//die ($SQL);
//      echo $SQL;
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
    $srez = '';
    $return_arr = array();
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        // poate trebuie json
        $row_array['id'] = $row[$fid];
        $row_array['value'] = $row[$fname];

        array_push($return_arr, $row_array);
    }
//    print_r($return_arr);
//    array_walk($return_arr, 'clean_formatting');
    $return_arr2=$return_arr;
    array_walk_recursive($return_arr2,'clean_array');
//    array_cleaner($return_arr2);
//    $return_arr2=array_map('clean_formatting',$return_arr );
//    echo "<br/>new1<br/>";
//    print_r($return_arr2);
//    echo "<br/>new1<br/>";
//    echo json_encode($return_arr);
//    echo "<br/>new1<br/>";
    return json_encode($return_arr2);
    
}




?>