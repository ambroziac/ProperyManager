<?php

/**
* @author ambrozie
* @copyright 2024
*/

include ( '../../config/config.php' );
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['t'])) {$t=$_REQUEST['t'];} else {$t =0;}
if (isset($_REQUEST['erp'])) {$erp=$_REQUEST['erp'];} else {$erp =0;}
if (isset($_REQUEST['userid'])) {$userid=$_REQUEST['userid'];} else {$userid =0;}
$localtable='users';
if(!isset($_SESSION)) { session_start();}
// store session data

if ($userid==0){
    if(isset($_SESSION['userid'])) {
        $userid=$_SESSION['userid'];
    }
}
else {
    $_SESSION['userid']=$userid;
}

// initial state
if ( $t == 0 ) {
    $ltpl_local = get_tpl_module_auto();
    echo $ltpl_local;
}

if ($t==1){
if ($method=="GET") {

$page = $_REQUEST['page'];
$limit = $_REQUEST['rows'];
$sidx = $_REQUEST['sidx'];
$sord = $_REQUEST['sord'];  
$search = $_REQUEST['_search'];
$aparam=$_REQUEST;

unset($aparam['t']);
unset($aparam['_search']);
unset($aparam['nd']);
unset($aparam['rows']);
unset($aparam['page']);
unset($aparam['sidx']);
unset($aparam['sord']);
unset($aparam['totalrows']);

$sGenWhere= build_sql_whereLike($aparam);
if (strlen($sGenWhere)>0) {$sGenWhere=' and '.$sGenWhere;}
//connect
if(!$sidx) $sidx =1;
$db = mysqli_connect($dbhost, $dbuser, $dbpassword);

if (!$db) {
    die('Connection Error: ' . mysqli_connect_error());
}
mysqli_select_db($db ,$database) or die("Error conecting to db.");

// calculate the number of rows for the query. We need this to paging the result
$result = mysqli_query($db ,"SELECT COUNT(*) AS count FROM users where del=0 $sGenWhere ");
$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
$count = $row['count'];

// calculation of total pages for the query
if( $count >0 ) {
	$total_pages = ceil($count/$limit);
} else {
	$total_pages = 0;
}

if ($page > $total_pages) $page=$total_pages;
$start = $limit*$page - $limit; // do not put $limit*($page - 1)
if($start <0) $start = 0;


$where_usr=$where_usr??'';
$SQL = "select  * from users 
  where del = 0 $where_usr $sGenWhere
  ORDER BY  $sidx $sord LIMIT $start , $limit";


$result = mysqli_query($db ,$SQL ) or die("Couldn t execute query.".mysqli_error($db ));

// constructing a JSON
$responce = new StdClass;
$responce->page = $page;
$responce->total = $total_pages;
$responce->records = $count;
$i=0;
while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
//print_r($row);// die;
//echo ($row['id']);

    $responce->rows[$i]['id']=$row['id'];
      $responce->rows[$i]['cell']=array($row['id'],$row['user'],$row['pass'],$row['email'],$row['phone'],$row['tstamp'],$row['status'],$row['del']);
//    $responce->rows[$i]['cell']=$row;
    $i++;
}
// return the formated data
//echo $json->encode($responce);
echo json_encode($responce);
}

//pentru update
if ($method=="POST"){
$id = $_REQUEST['id'];
$oper = $_REQUEST['oper'];
// print_r( $_REQUEST); die;


if ($oper=='edit')
{
        $ldataArray=$_REQUEST;
        $ldataArray['pass']= password_hash( trim($_REQUEST['pass']),PASSWORD_BCRYPT);// PASSWORD_DEFAULT  );
        // echo($ldataArray['pass']);
        $SQLi = build_sql_insert($localtable, $ldataArray);
        $SQLu = build_sql_update_id($localtable, $ldataArray);
        // echo $SQLi;
        // echo $SQLu;
        echo insert_update_id($localtable, build_array_with_id( $ldataArray));
}// edit
;
if ($oper=='add')
{
        $ldataArray=$_REQUEST;
        $ldataArray['pass']= password_hash( trim($_REQUEST['pass']),PASSWORD_BCRYPT);
        $SQLi = build_sql_insert($localtable, $ldataArray);
        $SQLu = build_sql_update_id($localtable, $ldataArray);
    echo insert_update_id($localtable, build_array_with_id( $ldataArray));
        //    echo $SQLi;
}// add


if ($oper=='del')
{
    $id = $_REQUEST['id'];
   del_id ($localtable,$id,'ID');
   echo '{"success":1}';
}// del

}//post
} // t=1


if ($t == 7)
{
 //
 $id = $_REQUEST['id'];
		// $db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
        $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

if (!$db) {
    die('Connection Error: ' . mysqli_connect_error());
}
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
        $SQL = "select 
        (select id_user from llm_q_role_user where  llm_q_role_user.id_role_h = llm_q_role_h.id and id_user=$id ) as id_user,
        llm_q_role_h.id,
        nume,
        dsc
        from llm_q_role_h";                
        $result = mysqli_query($db , $SQL ) or die("Couldn t execute query.".mysqli_error($db ));
        while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
	       $check='';
           if ($row['id_user']==$id ){
	           // check
               $check="checked=\"checked\"";
	       }
		   $iid=$row['id'];
           
           if ($userid==0){
            $ldisabled="DISABLED";
           } 
           else
            $ldisabled="";
     echo "<input $ldisabled type=\"checkbox\" name=\"usr$iid\" value=\"$iid\"  $check/>
	<label for=\"usr$iid\">".$row['nume']."</label><br />"    ;      
        }

echo "		<script type=\"text/javascript\">
        $(\"#rolelist :checkbox\").click(countChecked);
		</script>";
}

if ($t == 77)
{
 //
 $id = $_REQUEST['id'];
       $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

if (!$db) {
    die('Connection Error: ' . mysqli_connect_error());
}
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
        $SQL ="select id,
        name,
        (select user_id from llm_user_company where
         llm_user_company.company_id = list_companies.id and del = 0 and user_id=$id limit 0,1) as id_user
 from list_companies"       ;
                 
        $result = mysqli_query( $db ,$SQL ) or die("Couldn t execute query.".mysqli_error($db ));
        while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
	       $check='';
           if ($row['id_user']==$id ){
	           // check
               $check="checked=\"checked\"";
	       }
		   $iid=$row['id'];
           
           if ($userid==0){
            $ldisabled="DISABLED";
           } 
           else
            $ldisabled="";
     echo "<input $ldisabled type=\"checkbox\" name=\"usr$iid\" value=\"$iid\"  $check/>
	<label for=\"usr$iid\">".$row['name']."</label><br />"    ;      
        }

echo "		<script type=\"text/javascript\">
        $(\"#companylist :checkbox\").click(countCheckedCompany);
		</script>";
}



if ($t == 8)
{
     $id = $_REQUEST['user_id'];
     if (isset($_REQUEST['role'])) {
            $role=$_REQUEST['role'];
            $suseri=$role;$tbl='role_user';$fld='id_user,id_role_h'; $dfld='id_user';
     } else {$role =0;}
     if (isset($_REQUEST['company'])) {
        $scompany=$_REQUEST['company'];
        $suseri=$scompany; $tbl='llm_user_company'; $fld='user_id,company_id';$dfld='user_id'; } else {$scompany =0;}
     
echo $scompany;
     // split
     $auseri = explode(" ", $suseri);
     // delete all alocated users
     // add new one
    
        $db = mysqli_connect($dbhost, $dbuser, $dbpassword);

if (!$db) {
    die('Connection Error: ' . mysqli_connect_error());
}
		mysqli_select_db($db ,$database) or die("Error conecting to db.");

        $ssql="delete from $tbl where $dfld=$id";
		echo $ssql;
		mysqli_query($db ,$ssql); 
   // print_r($auseri);
    for ($i = 0; $i < count($auseri); $i++) {
      $nume=($auseri[$i]);   
     // echo $nume;
      if (strlen(trim($nume))!=0){
        $ssql="insert into $tbl ($fld) values ($id,$nume)";
        
		echo $ssql;
		mysqli_query($db ,$ssql); }     
        }   
        

}
?>