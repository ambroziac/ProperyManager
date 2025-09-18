<?php

/**
* @author ambrozie
* @copyright 2024
*/

// function getCombo( $ssql, $sid = 'id', $snume = 'nume', $idname = '' ) {
//     global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

//     $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
//     mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

//     $result = mysqli_query( $db, $ssql ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
//     $srez = "";
//     while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
//         $srez = $srez . "<option value='" . $row[ $sid ] . "'>" . $row[ $snume ] . '</option> ';
//     }
//     $srez = '<select >' . $srez . '</select>';
//     mysqli_close( $db );
//     return $srez;
// }

function getCombo(string $ssql, string $sid = 'id', string $snume = 'nume', string $idname = ''): string {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;
    $srez = "";

    try {
        // Database connection parameters (ensure these are properly defined)
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch as associative array
        ]);

        // Execute query
        $stmt = $pdo->query($ssql);
        
        while ($row = $stmt->fetch()) {
            $srez .= "<option value='" . htmlspecialchars($row[$sid]) . "'>" . htmlspecialchars($row[$snume]) . "</option> ";
        }

        $selectId = $idname ? "id='$idname'" : "";
        $srez = "<select $selectId>$srez</select>";

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }

    return $srez;
}


// function getComboNimic( $ssql, $sid = 'id', $snume = 'nume', $idname = '' ) {
//     global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

//     $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
//     mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );

//     $result = mysqli_query( $db, $ssql ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
//     $srez = "<option value='0'>-nimic-</option> ";
//     while ( $row = mysqli_fetch_array( $result, MYSQLI_BOTH ) ) {
//         $srez = $srez . "<option value='" . $row[ $sid ] . "'>" . $row[ $snume ] . '</option> ';
//     }
//     $srez = '<select >' . $srez . '</select>';
//     mysqli_close( $db );
//     return $srez;
// }
function getComboNimic(string $ssql, string $sid = 'id', string $snume = 'nume', string $idname = ''): string {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;
    
    $srez = "<option value='0'>-nimic-</option> ";

    try {
        // Database connection with PDO
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch as associative array
        ]);

        // Execute query
        $stmt = $pdo->query($ssql);
        
        while ($row = $stmt->fetch()) {
            $srez .= "<option value='" . htmlspecialchars($row[$sid]) . "'>" . htmlspecialchars($row[$snume]) . "</option> ";
        }

        $selectId = $idname ? "id='$idname'" : "";
        $srez = "<select $selectId>$srez</select>";

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }

    return $srez;
}



function getFieldVal(string $ssql, string $sfield): string {
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;
    $srez = "";

    try {
        // Database connection parameters (ensure these are properly defined)
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch as associative array
        ]);

        // Execute the query
        $stmt = $pdo->query($ssql);
        
        while ($row = $stmt->fetch()) {
            $srez .= ($srez ? '-' : '') . ($row[$sfield] ?? '');
        }

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }

    return $srez;
}

$ops = array(
    'eq'=>'=', //equal
    'ne'=>'<>',//not equal
    'lt'=>'<', //less than
    'le'=>'<=',//less than or equal
    'gt'=>'>', //greater than
    'ge'=>'>=',//greater than or equal
    'bw'=>'LIKE', //begins with
    'bn'=>'NOT LIKE', //doesn't begin with
    'in'=>'LIKE', //is in
    'ni'=>'NOT LIKE', //is not in
    'ew'=>'LIKE', //ends with
    'en'=>'NOT LIKE', //doesn't end with
    'cn'=>'LIKE', // contains
    'nc'=>'NOT LIKE'  //doesn't contain
);
function getWhereClause($col, $oper, $val){
    global $ops;
    if($oper == 'bw' || $oper == 'bn') $val .= '%';
    if($oper == 'ew' || $oper == 'en' ) $val = '%'.$val;
    if($oper == 'cn' || $oper == 'nc' || $oper == 'in' || $oper == 'ni') $val = '%'.$val.'%';
    return " WHERE $col {$ops[$oper]} '$val' ";

}
function getWhere(&$GET){
$where = ""; //if there is no search request sent by jqgrid, $where should be empty
$searchField = isset($GET['searchField']) ? $GET['searchField'] : false;
$searchOper = isset($GET['searchOper']) ? $GET['searchOper']: false;
$searchString = isset($GET['searchString']) ? $GET['searchString'] : false;
if ($GET['_search'] == 'true') {
    $return = getWhereClause($searchField,$searchOper,$searchString);
}   
}


function build_where_search(&$data) { 
    unset($data['t']);
    unset($data['_search']);
    unset($data['nd']);
    unset($data['rows']);
    unset($data['page']);
    unset($data['sidx']);
    unset($data['sord']);
    unset($data['totalrows']);
    unset($data['filters']);
    unset($data['dell']);
    // if (isset($data['Del'])) {
    //     $data['del']=$data['Del'];
    //     unset($data['Del']);
    // }

    if ( isset( $data[ 'del' ] ) ) {
        switch ($data[ 'del' ] ) {
            case 1:
                $data[ 'del' ] =0;
              break;
              case 2:
                $data[ 'del' ] =1;
              break;
              case 3:
                unset($data[ 'del' ]);
              break;
          }
        } else {
            $data[ 'del' ] =0;
        }

    $Astring = array("title", "name", "caption","currency","tbl","phrase","ip","stamp","cost");
    $Sstrings=implode(' ', $Astring);
    $cols = array();
    foreach ($data as $key => $val) {

        // if ((substr($key, 0, 3) == 'id_') or ( substr($key, 0, 4) == 'data') or ( strpos($key, "total") !== false ) or ( strpos($key, "suma") !== false )) {
            if (stripos($Sstrings, $key)!== false)  {
                
                $vv = "%" . trim($val) . "%";
                $cols[] = "$key like \"" . $vv . "\"";
        } else {
            $cols[] = "$key = '$val'";
        }
    }
    $sql = implode(' and ', $cols);
    return($sql);
}

?>