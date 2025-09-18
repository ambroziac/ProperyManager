<?php
/**
* @author ambrozie
* @copyright 2024
*/

function curPageURL() {
    return 'http://'.$_SERVER[ 'HTTP_HOST' ].$_SERVER[ 'REQUEST_URI' ];
}

function runQueryAffected( $SQLi ) {
    global $dbhost, $dbuser, $dbpassword, $database;
    $conn = new mysqli( $dbhost, $dbuser, $dbpassword, $database );
    if ( $conn->connect_error ) {
        header( 'HTTP/1.0 404 Error : Database connection failed: ' . $conn->connect_error, E_USER_ERROR );
        die();
    }
    $rez = 0;
    $rs = $conn->query( $SQLi );
    if ( $rs === false ) {
        header( 'HTTP/1.0 404 Error :Wrong SQL: ' . $SQLi . ' Error: ' . $conn->error, E_USER_ERROR );
        die( $conn->error );
    } else {
        $rez = $conn->affected_rows;
        ;
    }
    $conn->close();
    return $rez;
}

function get_ip_address() {
    foreach ( array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR' ) as $key ) {
        if ( array_key_exists( $key, $_SERVER ) === true ) {
            foreach ( explode( ',', $_SERVER[ $key ] ) as $ip ) {
                if ( filter_var( $ip, FILTER_VALIDATE_IP ) !== false ) {
                    return $ip;
                }
            }
        }
    }
}

function get_tpl( $tpl ) {
    global $tpl_path,$defaultModuleTemplate;
    $tpl_ret =  $tpl;
    if (file_exists($tpl_ret) === false) { 
        $tpl_ret=$defaultModuleTemplate.$tpl_ret;

    }
    $fh = fopen( $tpl_ret, 'r' ) or die( "Can't open file".$tpl_ret);
    $tpl_r = fread( $fh, filesize( $tpl_ret ) );
    fclose( $fh );
    saveForm();
    return ( $tpl_r );
}

function saveForm() { 
    global $_SESSION;
    $currentFile = $_SERVER[ 'SCRIPT_NAME' ];
    $parts = Explode( '/', $currentFile );
    $currentFile = $parts[ count( $parts ) - 2 ];
    $nosaveform = array( 'start','LLM', 'main.' );
    if ( in_array( substr( $currentFile, 0, 5 ), $nosaveform ) ) {
    

    } else {
            // die("save".$currentFile);

        $_SESSION[ 'form' ] = $currentFile;
        saveSession();
    }
}

function islogin() {
    global $_REQUEST,$_SESSION;
      $rez = 0;
    if ( isset( $_SESSION[ 'userid' ] ) ) {
        if ( $_SESSION[ 'userid' ]>0 ) {
            $rez = 1;
        }
    }
    return $rez;
}

function saveSession(): void
{
    global $dbhost, $dbuser, $dbpassword, $database, $_SESSION;

    // Validate session user ID
    if (!isset($_SESSION['userid']) || !is_numeric($_SESSION['userid'])) {
        throw new InvalidArgumentException("Invalid session user ID.");
    }

    $iduser = (int) $_SESSION['userid']; // Ensure it's an integer
    $ssession = serialize($_SESSION);
    $ssession = htmlentities($ssession, ENT_QUOTES);
    $sstamp = getstampdatetime();

    // Use mysqli with proper error handling
    $db = new mysqli($dbhost, $dbuser, $dbpassword, $database);

    if ($db->connect_error) {
        throw new RuntimeException("Database Connection Error: " . $db->connect_error);
    }

    try {
        // Use prepared statements to prevent SQL injection
        $stmt = $db->prepare("DELETE FROM llm_session WHERE id_user = ?");
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $stmt->close();

        $stmt = $db->prepare("INSERT INTO llm_session (id_user, session, stamp) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $iduser, $ssession, $sstamp);
        $stmt->execute();
        $stmt->close();

    } catch (Exception $e) {
      //  throw new RuntimeException("Database Error: " . $e->getMessage());
    } finally {
        $db->close();
    }
}


function readSession(): array
{
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $_SESSION;

    // Validate session user ID
    if (!isset($_SESSION['userid']) || !is_numeric($_SESSION['userid'])) {
        throw new InvalidArgumentException("Invalid session user ID.");
    }

    $iduser = (int) $_SESSION['userid']; // Ensure it's an integer

    // Use mysqli with exception handling
    $db = new mysqli($dbhost, $dbuser_ro, $dbpassword_ro, $database);

    if ($db->connect_error) {
        throw new RuntimeException("Database Connection Error: " . $db->connect_error);
    }

    try {
        // Use prepared statements to prevent SQL injection
        $stmt = $db->prepare("SELECT session FROM llm_session WHERE id_user = ?");
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $result = $stmt->get_result();

        $rez = [];

        if ($row = $result->fetch_assoc()) {
            $arrayString = html_entity_decode($row['session'], ENT_QUOTES);
            $rez = unserialize($arrayString);
            if ($rez === false && $arrayString !== 'b:0;') {
                throw new RuntimeException("Failed to unserialize session data.");
            }
        }

        $stmt->close();

    } catch (Exception $e) {
        throw new RuntimeException("Database Error: " . $e->getMessage());
    } finally {
        $db->close();
    }

    return is_array($rez) ? $rez : [];
}


/**
* fonction return date time stamp ready to insert in mysql table
*/

function getstampdatetime() {
    //y-m-d hh:mm:ss
    return date( 'Y-m-d : H:i:s', time() );
}

//get template associated in menu_items table

function get_tpl_db(string $stpl): string
{
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions, $urlactionsNew;

    // Initialize variables to prevent undefined index errors
    $tpl = $ltitlu = $ldesc = $idmenu = '';

    // Establish a database connection using object-oriented MySQLi
    $db = new mysqli($dbhost, $dbuser_ro, $dbpassword_ro, $database);

    if ($db->connect_error) {
        throw new RuntimeException("Database Connection Error: " . $db->connect_error);
    }

    try {
        // Use a prepared statement to prevent SQL injection
        $stmt = $db->prepare("SELECT template, titlu, `desc`, id FROM llm_menu_items WHERE php = ? LIMIT 1");
        $stmt->bind_param("s", $stpl);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $tpl    = $row['template'] ?? '';
            $ltitlu = $row['titlu'] ?? '';
            $ldesc  = $row['desc'] ?? '';
            $idmenu = $row['id'] ?? '';
        }

        $stmt->close();
    } catch (Exception $e) {
        throw new RuntimeException("Database Query Error: " . $e->getMessage());
    } finally {
        $db->close();
    }

    // Load the template
    $ltpl = get_tpl($tpl);

    // Replace placeholders efficiently using an associative array
    $replacements = [
        '{title}'      => $titleTmp,
        '{titlu}'      => $ltitlu,
        '{desc}'       => $ldesc,
        '{idmenu}'     => $idmenu,
        '{utlactions}' => $urlactions,
        '{utlactions2}'=> $urlactionsNew,
        '{rights}'     => $urlactions
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $ltpl);
}


function get_tpl_module(string $stpl): string
{
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions, $urlactionsNew;

    // Initialize variables to prevent undefined index errors
    $smodule = $ltitlu = $ldesc = $idmenu = '';

    // Use mysqli object-oriented approach with exception handling
    $db = new mysqli($dbhost, $dbuser_ro, $dbpassword_ro, $database);

    if ($db->connect_error) {
        throw new RuntimeException("Database Connection Error: " . $db->connect_error);
    }

    try {
        // Use prepared statement to prevent SQL injection
        $stmt = $db->prepare("SELECT php, titlu, `desc`, id FROM llm_menu_items WHERE php = ? LIMIT 1");
        $stmt->bind_param("s", $stpl);
        $stmt->execute();
        $result = $stmt->get_result();
//         var_dump( $stpl);
// var_dump($result);die();
        if ($row = $result->fetch_assoc()) {
            $smodule = $row['php'] ?? '';
            $ltitlu = $row['titlu'] ?? '';
            $ldesc = $row['desc'] ?? '';
            $idmenu = $row['id'] ?? '';
        }

        $stmt->close();
    } catch (Exception $e) {
        throw new RuntimeException("Database Error: " . $e->getMessage());
    } finally {
        $db->close();
    }

    // Load template
    $ltpl = get_tpl("module.htm");

    // Replace placeholders using an array for efficiency
    $replacements = [
        '{title}'      => $titleTmp,
        '{titlu}'      => $ltitlu,
        '{desc}'       => $ldesc,
        '{idmenu}'     => $idmenu,
        '{utlactions}' => $urlactions,
        '{utlactions2}'=> $urlactionsNew,
        '{urlphp}'     => $smodule,
        '{rights}'     => $urlactions
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $ltpl);
}




function get_tpl_db_auto(): string
{
    global $userid, $ERPclient, $ERPversion, $supportEmail;

    // Validate access
    if (!getAccess()) {
        $ipAddress = get_ip_address();
        $hostName = gethostbyaddr($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN');
        $userId = $_SESSION['userid'] ?? 'UNKNOWN';

        echo 'Access to this application is restricted.<br/>If you are authorized to use the application, please send an email to ambrozie@gmail.com with your details. IP: ' . $ipAddress;

        // Send an alert email with access attempt details
        $sbody = "<b>IP:</b> $ipAddress";
        $sbody .= "<br><b>Host:</b> $hostName";
        $sbody .= "<br><b>User name:</b> " . getUserName($userId);

        // sendERPEmail($supportEmail, 'IMPORTANT: Unauthorized Access Attempt', $sbody);

        exit;
    }

    // Get the current script file name
    $currentFile = basename($_SERVER['SCRIPT_NAME']);
    $ltpl_local = get_tpl_db($currentFile);

    // Replace template placeholders
    $replacements = [
        '{client}' => $ERPclient,
        '{ver}'    => $ERPversion,
        '{sid}'    => generate_random_string(),
        '{userid}' => $userid
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $ltpl_local);
}

function generate_random_string(int $length = 8): string 
{
    return substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);
}

function get_tpl_module_auto(): string
{
    global $userid, $ERPclient, $ERPversion, $supportEmail;

    // Check access permissions
    if (!getAccess()) {
        $ipAddress = get_ip_address();
        $remoteHost = gethostbyaddr($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN');
        $userId = $_SESSION['userid'] ?? 'UNKNOWN';

        echo "Accesul la aceasta aplicatie este restrictionat<br/> 
              Daca sunteti indreptatiti sa folositi aplicatia, trimiteti email la ambrozie@gmail.com $ipAddress";

        // Prepare log message
        $sbody = "<b>IP:</b> $ipAddress";
        $sbody .= "<br><b>Host:</b> " . gethostbyname($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN');
        $sbody .= "<br><b>Computer Name:</b> $remoteHost";
        $sbody .= "<br><b>User Name:</b> " . getUserName($userId);

        // Uncomment to send an email alert
        // sendERPEmail($supportEmail, 'IMPORTANT: Unauthorized Access Attempt', $sbody);

        exit;
    }

    // Extract current file name
    $currentFile = $_SERVER[ 'SCRIPT_NAME' ];
    $parts = Explode( '/', $currentFile );
    $currentFile = $parts[ count( $parts ) - 2 ];
    $ltpl_local = get_tpl_module($currentFile);

    // Replace placeholders using an associative array for efficiency
    $replacements = [
        '{client}' => $ERPclient,
        '{ver}'    => $ERPversion,
        '{sid}'    => generate_random_string(),
        '{userid}' => $userid
    ];

    return str_replace(array_keys($replacements), array_values($replacements), $ltpl_local);
}


// firewall checks
function getAccess(): bool
{
    global $dbhost, $dbuser_ro, $dbpassword_ro, $database;

    // Extract IP address parts
    $sip = explode('.', get_ip_address());
    if (count($sip) !== 4) {
        throw new InvalidArgumentException('Invalid IP address format');
    }

    $sip2 = $sip[0] . '.' . $sip[1];
    $sip3 = $sip[0] . '.' . $sip[1] . '.' . $sip[2];
    $sip4 = $sip[0] . '.' . $sip[1] . '.' . $sip[2] . '.' . $sip[3];

    // Default to false
    $accessGranted = false;

    try {
        // Establish PDO connection
        $dsn = "mysql:host=$dbhost;dbname=$database;charset=utf8";
        $pdo = new PDO($dsn, $dbuser_ro, $dbpassword_ro);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare the SQL query
        $sql = "
            SELECT * FROM llm_q_fwips WHERE c = 1 AND ip = :sip1
            UNION
            SELECT * FROM llm_q_fwips WHERE c = 2 AND ip = :sip2
            UNION
            SELECT * FROM llm_q_fwips WHERE c = 3 AND ip = :sip3
            UNION
            SELECT * FROM llm_q_fwips WHERE c = 4 AND ip = :sip4
        ";

        // Prepare statement
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':sip1', $sip[0], PDO::PARAM_STR);
        $stmt->bindParam(':sip2', $sip2, PDO::PARAM_STR);
        $stmt->bindParam(':sip3', $sip3, PDO::PARAM_STR);
        $stmt->bindParam(':sip4', $sip4, PDO::PARAM_STR);

        // Execute the statement
        $stmt->execute();

        // Check if any rows are found
        if ($stmt->rowCount() > 0) {
            $accessGranted = true;
        }

    } catch (PDOException $e) {
        // Handle potential errors during database connection or query execution
        throw new RuntimeException('Database error: ' . $e->getMessage());
    }

    return $accessGranted;
}

// function getAccess() {
//     global $dbhost, $dbuser_ro, $dbpassword_ro, $database, $titleTmp, $urlactions;
//     //$sip = split( '[/.-]', get_ip_address() );
//     $sip = explode( '.', get_ip_address() );
//     $sip2 = $sip[ 0 ] . '.' . $sip[ 1 ];
//     $sip3 = $sip[ 0 ] . '.' . $sip[ 1 ] . '.' . $sip[ 2 ];
//     $sip4 = $sip[ 0 ] . '.' . $sip[ 1 ] . '.' . $sip[ 2 ] . '.' . $sip[ 3 ];
//     $rez = false;
//     $db = mysqli_connect( $dbhost, $dbuser_ro, $dbpassword_ro ) or die( 'Connection Error: ' .  mysqli_error( $db ) );
//     mysqli_select_db( $db, $database ) or die( 'Error conecting to db.' );
//     $SQL = "SELECT * from llm_q_fwips where c=1 and ip ='$sip[0]'
//     union select * from llm_q_fwips where c=2 and ip ='$sip2'
//     union select * from llm_q_fwips where c=3 and ip ='$sip3'
//     union select * from llm_q_fwips where c=4 and ip ='$sip4'";
//     $result = mysqli_query( $db, $SQL ) or die( 'Couldn t execute query.' .  mysqli_error( $db ) );
//     if ( mysqli_num_rows( $result ) > 0 )
//     $rez = true;

//     return ( $rez );
// }



function months_diff($date1, $date2)
{
    $begin = new DateTime( $date1 );
    $end = new DateTime( $date2 );
    $end = $end->modify( '+1 month' );

    $interval = DateInterval::createFromDateString('1 month');

    $period = new DatePeriod($begin, $interval, $end);
    $counter = 0;
    foreach($period as $dt) {
        $counter++;
    }

    return $counter-1;
}
function days_diff($start, $end) {
    $start_ts = strtotime($start);
    $end_ts = strtotime($end);
    $diff = $end_ts - $start_ts;
    return round($diff / 86400);
}
/**
 * Number of days between two dates.
 *
 * @param date $dt1    First date
 * @param date $dt2    Second date
 * @return int
 */
// function daysBetween($dt1, $dt2) {
//     return date_diff(
//         date_create($dt2),  
//         date_create($dt1)
//     )->format('%a');
// }

function daysBetween(string $dt1, string $dt2): int
{
    try {
        $date1 = new DateTime($dt1);
        $date2 = new DateTime($dt2);

        $interval = $date1->diff($date2);

        return (int) $interval->format('%a');
    } catch (Exception $e) {
        // Handle potential date parsing errors
        throw new InvalidArgumentException("Invalid date format provided: " . $e->getMessage());
    }
}

function getFacturaType(int $param) {
    return match ($param) {
        1 => 'Service charge',
        2 => 'Utilitati',
        3 => 'Ajustari',
        4 => 'Garantie',
        0=> 'Chirie',
    };
}

function formatContractDetails(string $input): string {
    // Split the input string by "/"
    $parts = explode('/', $input);
    
    // Define the labels
    $labels = ['Contract', 'Nume Contract', 'Client', 'Cladire'];

    // Initialize an empty output string
    $output = '';

    // Loop through each part and label
    foreach ($parts as $index => $part) {
        $label = $labels[$index] ?? 'Unknown';  // Fallback label if extra parts
        $output .= "<strong>{$label}:</strong> {$part}<br>";
    }

    return $output;
}

function formatInvoiceDetails(?string $input): string {
    if (is_null($input)) {
        // Handle the null case, e.g., return an empty string or a default message
        return '';
    }
    // Split the input string by "/"
    $parts = explode('/', $input);
    $output = " $parts[0] / $parts[1] <br/><strong>Suma:</strong>&nbsp;".formatCurrencySimple($parts[3],$parts[2]).
    "<br/><strong>TVA:</strong>&nbsp;".formatCurrencySimple($parts[4],$parts[2]).
"<br/><strong>Suma totala:</strong>&nbsp;".formatCurrencySimple($parts[5],$parts[2]);

    return $output;
}


function formatCurrencySimple(float $amount, string $currencySymbol = 'RON'): string {
    return  number_format($amount, 2, ',', ' ').' '.$currencySymbol ;
}



function add_days($date, $days) {
    $end = new datetime( $date);
    return  $end->modify( "+$days days" )->format('Y-m-d');
}

function addDay($date,$days){

    $date = strtotime("+".$days." days", strtotime($date));
    return  date("Y-m-d", $date);

}

function dateReformat($date){
    $d = explode("-", $date);
    return $d[2]."-".$d[1]."-".$d[0];   
}


function isContain($haystack, $needle){
$rez=false;
    if (strpos($haystack, $needle) !== false) {
    $rez= 'true';
}
return $rez;
}
?>
