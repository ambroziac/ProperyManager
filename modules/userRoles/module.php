<?php

/**
 * @author ambrozie
 * @copyright 2011
 */

include("config/dbconfig.php");
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['t'])) {$t=$_REQUEST['t'];} else {$t =0;}
if (isset($_REQUEST['erp'])) {$erp=$_REQUEST['erp'];} else {$erp =0;}
if (isset($_REQUEST['userid'])) {$userid=$_REQUEST['userid'];} else {$userid =0;}
$localtable='utilizatori';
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
 //$_SESSION['userid']=0;


//$t = $_REQUEST['t'];
// show reminder index
if ($t==0){
 // get master template
 $ltpl_master=get_tpl($tpl_main);
 // get local template

$ltpl_local=get_tpl_db_auto(); 
 
 // generate exist
 $ltpl_master=str_replace("{title}","..",$ltpl_master);
 $ltpl_master=str_replace("{body}",$ltpl_local,$ltpl_master);
 


 if ($erp==1) {echo $ltpl_local;}
 else { echo $ltpl_master;}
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
$db = mysqli_connect($dbhost, $dbuser, $dbpassword)
or die("Connection Error: " . mysqli_error($db ));
mysqli_select_db($db ,$database) or die("Error conecting to db.");

// calculate the number of rows for the query. We need this to paging the result
$result = mysqli_query($db ,"SELECT COUNT(*) AS count FROM utilizatori where del=0 $sGenWhere ");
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

// the actual query for the grid data
//$SQL = "SELECT id ,name,text,zi,luna FROM reminder where del=0  ORDER BY  $sidx $sord LIMIT $start , $limit";

//if ($userid==0) {$where_usr="";}
//else {$where_usr=" and userid='$userid'";}


$SQL = "select 
    *
 from utilizatori 
  where del = 0 $where_usr $sGenWhere
  ORDER BY  $sidx $sord LIMIT $start , $limit";


$result = mysqli_query($db ,$SQL ) or die("Couldn t execute query.".mysqli_error($db ));

// constructing a JSON
$responce->page = $page;
$responce->total = $total_pages;
$responce->records = $count;
$i=0;
while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
//print_r($row);// die;
//echo ($row['id']);

    $responce->rows[$i]['id']=$row['ID'];
//    $responce->rows[$i]['cell']=array($row['ID'],$row['Nume'],$row['Prenume'],$row['CNP'],$row['SerialNR'],$row['parola'],    $row['level'],$row['grp']);
      $responce->rows[$i]['cell']=array($row['ID'],$row['Nume'],$row['Prenume'],$row['mobil'],$row['telefon'],$row['fax'],$row['email'],$row['adm'],$row['del'],$row['stamp'],$row['signature']);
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
//print_r( $_REQUEST); die;


if ($oper=='edit')
{
        $ldataArray=$_REQUEST;
        $SQLi = build_sql_insert($localtable, $ldataArray);
        $SQLu = build_sql_update_id($localtable, $ldataArray);
        echo insert_update_id($localtable, build_array_with_id( $ldataArray));
}// edit

if ($oper=='add')
{
        $ldataArray=$_REQUEST;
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





if ($t==3) {
// combo user data
	//print_r($_REQUEST);
		$db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
$SQL = "SELECT id, CONCAT(nume,' ',ifnull(Prenume,'-')) as usr from utilizatori where inactiv=0 order by nume ASC;";
$result = mysqli_query($db , $SQL ) or die("Couldn t execute query.".mysqli_error($db ));
$srez='';
while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
// poate trebuie json
	$srez=$srez."<option value='".$row['id']."'>".$row['usr']."</option> ";
}
$srez="<select>".$srez ."</select>";
echo $srez;
} // end t3


if ($t==4) // alte 1 adauga tot
{   // adauga toti userii
$idreminder= $_REQUEST['idreminder'];
		$db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
        
        $SQL = "SELECT ID FROM utilizatori";
        $result = mysqli_query($db , $SQL ) or die("Couldn t execute query.".mysqli_error($db ));
	while($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
	    $iduser=$row['ID'];
        $ssql="insert into reminder_aloc (id_user,id_reminder) values ($iduser,$idreminder)";
		echo $ssql;
		mysqli_query($db ,$ssql);
       }
  } //alte 1




if ($t == 6) { // parinte (toate id-urile cu parinte 0)
    echo getCombo("select * from grupuri_utilizatori", "id", "Nume");

} // end t4


if ($t == 7)
{
 //
 $id = $_REQUEST['id'];
		$db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
        $SQL = "select 
        (select id_user from q_role_user where  q_role_user.id_role_h = q_role_h.id and id_user=$id ) as id_user,
        q_role_h.id,
        nume,
        dsc
        from q_role_h";                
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
		$db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
		mysqli_select_db($db ,$database) or die("Error conecting to db.");
        $SQL ="select id,
               denumire as nume,
               (select id_utilizator from flote_utilizatori where
                flote_utilizatori.id_flota = flote.id and del = 0 and id_utilizator=$id limit 0,1) as id_user
        from flote"       ; 
                 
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
	<label for=\"usr$iid\">".$row['nume']."</label><br />"    ;      
        }

echo "		<script type=\"text/javascript\">
        $(\"#flotalist :checkbox\").click(countCheckedFlota);
		</script>";
}



if ($t == 8)
{
     $id = $_REQUEST['user_id'];
     if (isset($_REQUEST['role'])) {
            $role=$_REQUEST['role'];
            $suseri=$role;$tbl='role_user';$fld='id_user,id_role_h'; $dfld='id_user';
     } else {$role =0;}
     if (isset($_REQUEST['flota'])) {
        $flota=$_REQUEST['flota'];
        $suseri=$flota; $tbl='flote_utilizatori'; $fld='id_utilizator,id_flota';$dfld='id_utilizator'; } else {$flota =0;}
     
echo $flota;
     // split
     $auseri = explode(" ", $suseri);
     // delete all alocated users
     // add new one
     
		$db = mysqli_connect($dbhost, $dbuser, $dbpassword)	or die("Connection Error: " . mysqli_error($db ));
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