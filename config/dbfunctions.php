<?php

function build_sql_where($data) {
    $cols = array();
    foreach ($data as $key => $val) {
        $cols[] = "$key = '$val'";
    }
    $sql = implode(' and ', $cols);

    return($sql);
}

function build_sql_insert($table, $data) {
    unset($data['t']);
    unset($data['oper']);
    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (" . implode(', ', $key) . ") "
            . "VALUES ('" . implode("', '", $val) . "')";

    return($sql);
}

function build_sql_update($table, $data, $where) {
    unset($data['t']);
    unset($data['oper']);
    $cols = array();
    foreach ($data as $key => $val) {
        $key=trim($key);
        $cols[] = "`$key` = '$val'";
    }
    $sql = "UPDATE $table SET " . implode(', ', $cols) . " WHERE $where";

    return($sql);
}
function build_sql_update_id($table, $data) {
    $where = 'id=' . $data['id'];
    unset($data['id']);
    return (build_sql_update($table, $data, $where));
}

function build_array_with_id($data) {
    // id sofer
    // //if (in_array("sofer", $data)) { echo "Got Irix"; }   
    // if (isset($data['sofer'])) {
    //     $data['id_sofer'] = return_id('angajati', 'nume', $data['sofer']);
    // }
    // // id camion
    // if (isset($data['nr_camion'])) {
    //     $data['id_camion'] = return_id('(select * from f_q_auto where sold=0 and del=0 and tip="autotractor" ) as t ', 'nr', $data['nr_camion']);
    // }
    // // id semiremorca
    // if (isset($data['nr_semiremorca'])) {
    //     $data['id_semiremorca'] = return_id('(select * from f_q_auto where sold=0 and del=0 and tip="semiremorca" ) as t ', 'nr', $data['nr_semiremorca']);
    // }

    return ($data);
}

/**
 *  Function do DEL
 **/
function del_id($localtable, $iid, $idfld = 'id') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $ssql = "update $localtable SET del = (del ^ 1) where $idfld='$iid'";
    writeLog($localtable, $ssql);
//	UPDATE llm_menu_items SET del = (del ^ 1) where id=45
    mysqli_query($db,$ssql);
    mysqli_close($db);
    return ( $ssql);
}

/**
 *  Function make update or insert in specific table base ID
 */
function insert_update_id($table, $data) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_id($table, $data);
    $lsqlU = build_sql_update_id($table, $data);
    $lsqlS = build_sql_select_id($table, $data);

    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
    if ($data['id'] != '' and $data['id'] != '_empty' ) {
        $result = mysqli_query($db,$lsqlS);
        //if (mysqli_affected_rows()==0) {
        if (mysqli_num_rows($result) == 0) {
            $result = mysqli_query($db,$lsqlI);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
                die;
            }
            $r = mysqli_insert_id($db);
            writeLog($table, $lsqlI);

            //echo $lsqlI;
        } else {
            $result = mysqli_query($db,$lsqlU);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlU BECAUSE: " .  mysqli_error($db));
                die;
            }
            writeLog($table, $lsqlU);
            $r = $data['id'];
        }
    } else {
        $result = mysqli_query($db,$lsqlI);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        $r = mysqli_insert_id($db);
        writeLog($table, $lsqlI);
    }
    // echo $lsqlI;
    return $r;
}

function build_sql_insert_id($table, $data) {
    unset($data['t']);
    unset($data['oper']);
    if (isset($data['id'])) {
        if ($data['id'] != 'NULL')
            unset($data['id']);
    }
//    unset ($data['id']);

    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (" . implode(', ', $key) . ") "
            . "VALUES ('" . implode("', '", $val) . "')";

    $sql = str_replace("'LAST_INSERT_ID()'", "LAST_INSERT_ID()", $sql);
    $sql = str_replace("'NULL'", "NULL", $sql);

    return($sql);
}

function build_sql_select_id($table, $data) {
    return ("select id from $table where id=" . $data['id']);
}

function writeLog($stable, $ssql) {
    //  echo 'writlog'."\n";
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION, $_SERVER;
    $dblog = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($dblog));
    mysqli_select_db($dblog,$database) or die("Error conecting to db.");
    $iduser = $_SESSION['userid'];
    //  echo 'log'."\n";
    $ssql = htmlentities($ssql, ENT_QUOTES);
    if (isset($_SESSION['form'])) {
        $sform = $_SESSION['form'];
    } else
        $sform = '-';
    $sip = $_SERVER['REMOTE_ADDR'];
    $sip2 = get_ip_address();
    $SQL = "insert into llm_log (tbl,phrase,id_user,form,ip,ip2) values('$stable','$ssql',$iduser,'$sform','$sip','$sip2')";
    // echo 'log sql '.$SQL."\n";
    mysqli_query($dblog,$SQL);
    //   echo 'log query'."\n";
    //  mysqli_close($dblog);
    $rez=true;
    return $rez;
//    echo 'log'."\n";
}




function insert_update_fld($table, $data, $fld = 'id') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_fld($table, $data, $fld);
    $lsqlU = build_sql_update_fld($table, $data, $fld);
    $lsqlS = build_sql_select_fld($table, $data, $fld);
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
    if ($data['id'] != '') {
        $result = mysqli_query($db,$lsqlS);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        //if (mysqli_affected_rows()==0) {
        if (mysqli_num_rows($result) == 0) {
            $result = mysqli_query($db,$lsqlI);
            writeLog($table, $lsqlI);
            $r = 'I';
            // echo $lsqlI;
        } else {
            $result = mysqli_query($db,$lsqlU);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
                die;
            }
            writeLog($table, $lsqlU);
            $r = 'U';
        }
    } else {
        $result = mysqli_query($db,$lsqlI);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        writeLog($table, $lsqlI);
        $r = 'I';
    }
//echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    mysqli_close($db);
    return ("{success: $r}");
}


function build_sql_insert_fld($table, $data, $fld) {
    unset($data['t']);
    unset($data['oper']);
    unset($data['id']);
    unset($data[$fld]);


    $key = array_keys($data);
    $val = array_values($data);
    $sql = "INSERT INTO $table (`" . implode('`, `', $key) . "`) "
            . "VALUES ('" . implode("', '", $val) . "')";
    // extrag ' for last id'
    $sql = str_replace("'LAST_INSERT_ID()'", "LAST_INSERT_ID()", $sql);
    $sql = str_replace("'NULL'", "NULL", $sql);

    return($sql);
}

// function build_sql_update_fld($table, $data, $fld) {
//     $where = "$fld='" . $data[$fld] . "'";
//     unset($data['id']);
//     return (build_sql_update($table, $data, $where));
// }

function build_sql_update_fld(string $table, array $data, string $fld): string 
{
    $where = sprintf("%s='%s'", $fld, $data[$fld] ?? '');

    // Check if 'id' exists before unsetting
    if (array_key_exists('id', $data)) {
        unset($data['id']);
    }

    return build_sql_update($table, $data, $where);
}
function build_sql_select_fld($table, $data, $fld = 'id') {
    return ("select id from $table where $fld='" . $data[$fld] . "'");
}

function build_sql_whereLike($data) {
    $cols = array();
    foreach ($data as $key => $val) {
        if ((substr($key, 0, 3) == 'id_') or ( substr($key, 0, 4) == 'data') or ( strpos($key, "total") !== false ) or ( strpos($key, "suma") !== false )) {
            $cols[] = "$key = '$val'";
        } else {
            $vv = "%" . trim($val) . "%";
            $cols[] = "$key like \"" . $vv . "\"";
        }
    }
    $sql = implode(' and ', $cols);

    return($sql);
}


function insert_h_l_byID($table, $data, $tableL, $dataL, $idintableL) { // autodata2 este campul din a doua tabela in care se pune id-ul
    global $dbhost, $dbuser, $dbpassword, $database;
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

//*** Start Transaction ***//  
    mysqli_query($db,'SET AUTOCOMMIT=0') or die( mysqli_error($db));
    mysqli_query($db,'START TRANSACTION') or die( mysqli_error($db));
    // $data['id'] = 'NULL';
    // $lsqlI = build_sql_insert_id($table, $data);

    $lastid=insert_update_fld_ID( $db,$table, build_array_with_id( $data ), 'id' );
    
//echo $lsqlI;
    // $result = mysqli_query($db,$lsqlI);
    // $lastid = mysqli_insert_id($db);

    $dataL[$idintableL] = $lastid;
    //$dataL[$idintableL]='LAST_INSERT_ID()';

    // writeLog($table, $lsqlI);
    $lsqlI = build_sql_insert_id($tableL, $dataL);

    $lastid=insert_update_fld_ID( $db,$tableL, build_array_with_id( $dataL ), 'id' );
//echo $lsqlI;

    // $result = mysqli_query($db,$lsqlI);

    $r = ">" . mysqli_errno($db) .  mysqli_error($db);
    if (mysqli_errno($db) == 0) {
        $r = '';
    }
    // echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    writeLog($tableL, $lsqlI);
    mysqli_query($db,'COMMIT') or die( mysqli_error($db));
    mysqli_query($db,'SET AUTOCOMMIT=1') or die( mysqli_error($db));

    mysqli_close($db);
    // return ("{success: $r}");
    return $r;
}


function insert_update_fld_ID(&$db,$table, $data, $fld = 'id') {
    global $dbhost, $dbuser, $dbpassword, $database;
    $lsqlI = build_sql_insert_fld($table, $data, $fld);
    $lsqlU = build_sql_update_fld($table, $data, $fld);
    $lsqlS = build_sql_select_fld($table, $data, $fld);
    // $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    $r = '';
    if ($data['id'] != '') {
        $result = mysqli_query($db,$lsqlS);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        //if (mysqli_affected_rows()==0) {
        if (mysqli_num_rows($result) == 0) {
            $result = mysqli_query($db,$lsqlI);
            writeLog($table, $lsqlI);
            $r = mysqli_insert_id($db);
            //echo $lsqlI;
        } else {
            $result = mysqli_query($db,$lsqlU);
            if (!$result) {
                header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
                die;
            }
            writeLog($table, $lsqlU);
            $r = $data['id'] ;
        }
    } else {
        $result = mysqli_query($db,$lsqlI);
        if (!$result) {
            header("HTTP/1.0 404 Error $lsqlI BECAUSE: " .  mysqli_error($db));
            die;
        }
        writeLog($table, $lsqlI);
        $r = mysqli_insert_id($db);
    }
//echo $lsqlS."||".$lsqlI."||".$lsqlU."||".$data['id'];
    // mysqli_close($db);
    return $r;
}

// get cladire surfaces
function getBuildingSurf($id,&$d1,&$d2,&$d3) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;
    $db = mysqli_connect($dbhost, $dbuser_ro, $dbpassword_ro) or die("Connection Error: " .  mysqli_error($db));
    mysqli_select_db($db,$database) or die("Error conecting to db.");

    $sql = " select * from  buildings where id=$id limit 0,1";

    $result = mysqli_query($db,$sql) or die("Couldn t execute query." .  mysqli_error($db));
    $srez = '';
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
         $d1=$row['m2'];
         $d2=$row['parcari'];
         $d3=$row['m2_alte'];
    }
    mysqli_close($db);
    return $srez;
}

// Get cheltuiala approval type using PDO
function getApprovalType($id) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    try {
        // Establish PDO connection
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Prepare SQL query with parameter binding
        $sql = "SELECT approval_type FROM list_expense_type WHERE id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetch();
        return $result ? $result['approval_type'] : 0;

    } catch (PDOException $e) {
        // Handle error gracefully
        die("Database error: " . $e->getMessage());
    }
}


// Get approval approval type using PDO
function getApprovalAType($id) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    try {
        // Establish PDO connection
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Prepare SQL query with parameter binding
        $sql = "SELECT tip_approval FROM approvals WHERE id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetch();
        return $result ? $result['tip_approval'] : 0;

    } catch (PDOException $e) {
        // Handle error gracefully
        die("Database error: " . $e->getMessage());
    }
}


// Get approval permission using PDO
function getApprovalPermission($id) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    try {
        // Establish PDO connection
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Prepare SQL query with parameter binding
        $sql = "SELECT opt1, opt2 FROM llm_q_user_menu WHERE id_user = :id AND id_menu_item = 65 LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Initialize default result
        $srez = 0;

        // Fetch result and determine permission
        if ($row = $stmt->fetch()) {
            if ($row['opt1'] == 1) {
                $srez = 1;
            }
            if ($row['opt2'] == 1) {
                $srez = 2;
            }
        }

        return $srez;

    } catch (PDOException $e) {
        // Handle database errors gracefully
        die("Database error: " . $e->getMessage());
    }
}



function maxDate($s1,$s2){
    $d1 = new DateTime($s1);
    $d2 = new DateTime($s2);
    return  max($d1, $d2)->format('Y-m-d');
}
function minDate($s1,$s2){
    $d1 = new DateTime($s1);
    $d2 = new DateTime($s2);
    return  min($d1, $d2)->format('Y-m-d');
}


// Get VAT percentage using PDO
function getVatProc($id) {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    try {
        // Establish PDO connection
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // Prepare and execute query with parameter binding
        $sql = "SELECT cota FROM list_tva WHERE id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch the VAT percentage
        $row = $stmt->fetch();
        return $row ? $row['cota'] : 0;

    } catch (PDOException $e) {
        // Handle errors gracefully
        die("Database error: " . $e->getMessage());
    }
}

?>