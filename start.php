<?php

/**
 * @author ambrozie
 * @copyright 2024
 */

include ("config/config.php");

// determini ce ie get pentru select si get pentru update
$method = $_SERVER['REQUEST_METHOD'];
if (isset($_REQUEST['t'])) {
    $t = $_REQUEST['t'];
} else {
    $t = 0;
}

if(!isset($_SESSION)) { session_start();}
if (isset($_REQUEST['erp'])) {$erp=$_REQUEST['erp'];} else {$erp =0;}
   $b_login=false;
   //if  (!session_is_registered('userid')) 
   if( !isset($_SESSION['userid']) )  {header( "refresh: 1; url=$loginpage" );   }
//$t = $_REQUEST['t'];
// show reminder indexl

if ($erp==1) {
    echo "<h1> welcome1</h1>";
    die;
}

   
//Logout
if ($t==1){
if(!isset($_SESSION)) { session_start();}
   unset($_SESSION['usr']);
   unset($_SESSION['login']);
   $usr ='-';
   $pass ='-';
            $_SESSION['login'] = 0;
            $_SESSION['usr'] = '-';
            $_SESSION['grp'] = '-';
            $_SESSION['userid']=0;   
            $_SESSION['id_company']=1;
    session_unset();
    session_destroy();
    $_SESSION = array();
    // if(!isset($_SESSION)) { session_start();} // reset session array
    session_destroy();
  echo "User logout..."; 
  header( "refresh: 1; url=$LoginPage" );
}

// die("cool");
//start
if ($t == 0) {
   

 // get local template
 
 $ltpl_local=get_tpl_db_auto();

    $ltpl_master=$ltpl_local;

   if (islogin()) { 
    //daca este logat
    // pun in main
    // echo $ltpl_master;
    // echo gen_menu_h() ; die();

    // die(gen_menu_vt());
    $ltpl_master = str_replace("{main}", gen_home_screen(), $ltpl_master);
    $ltpl_master = str_replace("{logout}", $logoutlink, $ltpl_master);

//    $ltpl_master = str_replace("{lmenu}", gen_menu_left(), $ltpl_master);
//    $ltpl_master = str_replace("{usermenu}", gen_menu_user(), $ltpl_master);
    $ltpl_master = str_replace("{username}", gen_userName(), $ltpl_master);
    // $ltpl_master = str_replace("{avatar}", get_avatar(), $ltpl_master);
    $ltpl_master = str_replace("{hmenu}", gen_menu_h(), $ltpl_master);
    $ltpl_master = str_replace("{vtmenu}", gen_menu_vt(), $ltpl_master);
    // $ltpl_master = str_replace("{company}", get_company(), $ltpl_master);
    $ltpl_master = str_replace("{logo}", $sLogo , $ltpl_master);
    // $ltpl_master = str_replace("{css}", $lcss , $ltpl_master);
   
    $ltpl_master = str_replace("{copyright}", $sCopyright , $ltpl_master);

    
//     echo $ltpl_master;
// die("dsd");
// print "<pre>"; print_r($_SESSION); die;
    
   if(isset($_SESSION['form'])) {
    // reload the last module
//        $cumce="<script> jquery(\"#main\").load( \"".$_SESSION['form']."\" sphp+\"?erp=1\", function() {
//        
//    });</script>";
//               $cumce="<script> jquery(\"#main\").load( \"".$_SESSION['form']."?erp=1\", function() {  });</script>";
//         
        $cumce="<script> openmodule('modules/". trim( $_SESSION['form'])."/module.php',1) ;</script>";
   
        $ltpl_master = str_replace("{form}",$cumce, $ltpl_master);
        
    }
    
    
   }
   else {
    //daca nu este logat
    // trimit un cod care sa faca login
    // fereastra sa se afiseze
    //si cu login verific daca este useru
//    $ltpl_local=get_tpl($loginTPL); 
//    $ltpl_master = str_replace("{main}", $ltpl_local, $ltpl_master);
//    $ltpl_master = str_replace("{lmenu}", '', $ltpl_master);
//    $ltpl_master = str_replace("{username}", '', $ltpl_master);
//    $ltpl_master = str_replace("{usermenu}", '', $ltpl_master);
//    $ltpl_master = str_replace("{fav_menu}", '', $ltpl_master);
//    
    $ltpl_master="Logout ...";
    header("Location: $logoutlink");
   }
    
    echo $ltpl_master;
    
}




    
//menu left
if ($t == 2) {
   echo gen_menu_left();
}

if ($t == 3) {
  echo gen_home_screen();
}

if ($t == 4) {
 echo gen_userName();
}

if ($t == 6) {
 echo gen_menu_user();
}

function gen_userName(){
   return (''.$_SESSION['UserName']);
    
    // $Snume=isset($_SESSION['given_name'])
    //             ? $_SESSION['given_name']
    //             : explode('@', $_SESSION['preferred_username'])[0];
    // return (''.$Snume);
}

function get_avatar(){
global  $defaultAvatar;
    if (is_null($_SESSION['avatar'])) {return $defaultAvatar; }
    else  return ('data:image/jpeg;base64,'.$_SESSION['avatar']);

}

function gen_home_screen(){
    return('Home Screen');
}

function gen_menu_user(){

$menu='

<button id="btnhome">Home</button>
<button id="btnmail">&nbsp;</button>
<button id="btnnotice">About</button>
<button id="btnhelp">Help</button>
<button id="btnsettings">&nbsp;</button>
<button id="btnlogout">Logout</button>
<script>
icons_usermenu();
  </script> 
';
            
               
return ($menu);
}


// generate favorites menu
if ($t == 8) {
    echo gen_menu_fav();
    }



function gen_menu_fav(){
    global $dbhost, $dbuser, $dbpassword,$database,$titleTmp,$FavMenuTPL;    
    if(!isset($_SESSION)) { session_start();}
    $userid=$_SESSION['userid'];
    if (isset($_REQUEST['idmenu'])) {$idmenu=$_REQUEST['idmenu'];} else {$idmenu ='-';}
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .mysqli_error($db));
    // select the database
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    // select pt datele totale
    $SQLs = "SELECT * from q_favorites where id_user=$userid; ";
//echo $SQLs;
    $result = mysqli_query($db,$SQLs);         
    $rez='';
//echo $SQLs;
//echo mysqli_error() ;
//echo mysqli_num_rows($result);
    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
//echo $row['titlu'];
        $ltmp = str_replace("{id}", $row['id'], $FavMenuTPL);
        $ltmp = str_replace("{name}", $row['titlu'], $ltmp);
        $ltmp = str_replace("{php}", $row['php'], $ltmp);
        $rez.=$ltmp;
//echo $FavMenuTPL;
    }

mysqli_close($db);
return ($rez);
    
}


// add/remove favorites
if ($t == 7) {
    if(!isset($_SESSION)) { session_start();}
    $userid=$_SESSION['userid'];
    if (isset($_REQUEST['idmenu'])) {$idmenu=$_REQUEST['idmenu'];} else {$idmenu ='-';}
    $db = mysqli_connect($dbhost, $dbuser, $dbpassword) or die("Connection Error: " .mysqli_error($db));
    // select the database
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    // select pt datele totale
    $SQLs = "SELECT * from favorites where id_menu=$idmenu and id_user=$userid; ";
    $SQLi= "insert into favorites (id_menu,id_user) values ($idmenu , $userid);";
    $SQLd= "delete from favorites where id_menu=$idmenu and id_user=$userid; ";
        //echo $SQL; die;

//echo $SQLs;
$result = mysqli_query($db,$SQLs); 

//echo mysqli_error() ;
//echo mysqli_num_rows($result);
        
if (mysqli_affected_rows($db)>0) {
    $result = mysqli_query($db,$SQLd);
    $rez='remove';
} else {
    $result = mysqli_query($db,$SQLi);
    $rez='add';
}    
mysqli_close($db);
echo $rez;
    
}


if ($t==11) {
//    print_r($_REQUEST);
if(!isset($_SESSION)) { session_start();}
    $_SESSION['id_company']=$_REQUEST['comp'];
 //   header( "Location: $startpage" ) ;
//  print_r($_SESSION);
    
}




function get_company(){
    if(!isset($_SESSION)) { session_start();}
    if ( !isset($_SESSION['id_company'])) {$_SESSION['id_company']=1;}
    
    $s=getComboDef("SELECT id, denumire from f_company where del=0; ","id","denumire",$_SESSION['id_company'],'comp');
  return $s;
    
}




function gen_menu_h(){
   $iduser=$_SESSION['userid'] ;
    global $dbhost, $dbuser_ro, $dbpassword_ro,$database,$titleTmp;

      $SQL = "SELECT * from llm_q_menu_user_group where idmenucat>0 and id_user=$iduser order by  idmenucat ASC ,tip  ASC, id ASC ";
    
//echo $SQL; die;
    
    $db = mysqli_connect($dbhost, $dbuser_ro, $dbpassword_ro) or die("Connection Error: " .
        mysqli_error($db));
    // select the database
    mysqli_select_db($db,$database) or die("Error conecting to db.");
    
    $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
$icat=0;
$rez='';
$rezt='';
$icount=0;
$lastmenu='';
$ltip=-1;
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        if (($row["tip"]!=$ltip) or ($icat!=$row['idmenucat'])){
            if ($ltip==-1){
              $reztt='';
            }
            else {
                if ($ltip==0) {$rezt.='<div class="main-nav-dd-column"><h3> Date  </h3><ul>'.$reztt.'</ul></div>';  }
                if ($ltip==1) {$rezt.='<div class="main-nav-dd-column"><h3> Rapoarte  </h3><ul>'.$reztt.'</ul></div>';  }
               
                $reztt='';
            }
        }
  if ($icat!=$row['idmenucat']){
    if (strlen($rezt)>0)      
            {
               // $rez=$rez.'<li><span>'.$lastmenu.'</span><div class="ldd_submenu">'.$rezt."</div></li>";
                $rez=$rez.  '  <li class="main-nav-item"> <a href="#" class="main-nav-tab">'.$lastmenu.'</a><div class="main-nav-dd">'.$rezt.'</div></li>';

                $icount++;
     
            $rezt='';
            }
            
            $lastmenu=$row['meniu'];
            $icat=$row['idmenucat'];
                 $ltip=-1;
    }
    
    $reztt=$reztt.'<li><a onclick="return openmodule(\'modules/'.$row['php'].'/module.php\');" href="#" > '.$row['titlu'].'</a></li>';
   
    
    $ltip=$row["tip"];
    $icat=$row['idmenucat'];
    $lastmenu=$row['meniu'];
   
    $icount++;  
  

}



if (strlen($reztt)>0){
                if ($ltip==0) {$rezt.='<div class="main-nav-dd-column"><h3> Date  </h3><ul>'.$reztt.'</ul></div>';  }
                if ($ltip==1) {$rezt.='<div class="main-nav-dd-column"><h3> Rapoarte  </h3><ul>'.$reztt.'</ul></div>';  }
            }
if (strlen($rezt)>0){

            //    $rez=$rez.'<li class="subitems"><a href="#" title="'.$lastmenu.'">'.$lastmenu.'</a><ul id="submenu">'.$rezt.'</ul></li>';
           //     $rez=$rez.'<li><span>'.$lastmenu.'</span><div class="ldd_submenu">'.$rezt."</div></li>";
                $rez=$rez.  '  <li class="main-nav-item"> <a href="#" class="main-nav-tab">'.$lastmenu.'</a><div class="main-nav-dd">'.$rezt.'</div></li>';

//      $rez=$rez.'<li><a href="#" title="Dashboard">'.$lastmenu.'</a><ul>'.$rezt.'</ul></li>';
//    $rez='<ul class="items">'.$rez.'</ul>';
   
}

$stt= '        <script type="text/javascript">
        </script>';
$stt= '<script type="text/javascript">

$(function() {
    var $mainNav = $("#main-nav"),
    navWidth = $mainNav.width();
    
    $mainNav.children(".main-nav-item").hover(function(ev) {
        var $this = $(this),
        $dd = $this.find(".main-nav-dd");
        
        // get the left position of this tab
        var leftPos = $this.find(".main-nav-tab").position().left;
        
        // get the width of the dropdown
        var ddWidth = $dd.width(),
        leftMax = navWidth - ddWidth;
        
        // position the dropdown
        $dd.css("left", Math.min(leftPos, leftMax) );
        
        // show the dropdown
        $this.addClass("main-nav-item-active");
    }, function(ev) {

        // hide the dropdown
        $(this).removeClass("main-nav-item-active");
    });
});

</script>';

//$stt.= "<div id='accordion'> <h3><a href='#'>HOME</a></h3> $rez</div>";

$stt= "<div id='hmenu'><ul id=\"main-nav\">
<li class=\"main-nav-item\"> <a href=\"#\" class=\"main-nav-tab\" onclick=\"return openmodule('dash.php');\"><span class=\"ui-icon ui-icon-home\"></span></a> </li>

$rez
    </ul>
        </div>".$stt;

//echo $rez; die; <a onclick="return openmodule('dash.php');" href="#">
//die;
mysqli_close($db);
return ($stt);
}  



function gen_menu_vt(){
    $iduser=$_SESSION['userid'] ;
     global $dbhost, $dbuser_ro, $dbpassword_ro,$database,$titleTmp;
 
       $SQL = "SELECT * from llm_q_menu_user_group where idmenucat>0 and id_user=$iduser order by  idmenucat ASC ,tip  ASC, id ASC ";
     
 //echo $SQL; die;
     
     $db = mysqli_connect($dbhost, $dbuser_ro, $dbpassword_ro) or die("Connection Error: " .
         mysqli_error($db));
     // select the database
     mysqli_select_db($db,$database) or die("Error conecting to db.");
     
     $result = mysqli_query($db,$SQL) or die("Couldn t execute query." . mysqli_error($db));
 $icat=0;
 $rez='';
 $rezt='';
 $icount=0;
 $lastmenu='';
 $ltip=-1;
         while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
         if (($row["tip"]!=$ltip) or ($icat!=$row['idmenucat'])){
             if ($ltip==-1){
               $reztt='';
             }
             else {
                 if ($ltip==0) {$rezt.='<h6 class="collapse-header">Date:</h6>'."\r\n".$reztt.'';  }
                 if ($ltip==1) {$rezt.='<div class="collapse-divider"></div>
                    <h6 class="collapse-header">Other Pages:</h6>'."\r\n".$reztt.'';  }
                
                 $reztt='';
             }
         }

   if ($icat!=$row['idmenucat']){
     if (strlen($rezt)>0)      
             {
                //main menu
                $rez=$rez.  ' 
                <li class="nav-item">
                       <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages'. $icount.'"
                       aria-expanded="true" aria-controls="collapsePages'. $icount.'">
                       <i class="fas fa-fw fa-cog"></i>
                       <span>'.$lastmenu.'</span></a>
                       <div id="collapsePages'. $icount.'" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                           <div class="bg-white py-2 collapse-inner rounded">
                       '."\r\n".$rezt.'
                           </div>
                       </div>
               </li>';
                       // $rez=$rez.'<li><span>'.$lastmenu.'</span><div class="ldd_submenu">'.$rezt."</div></li>";
                //  $rez=$rez.  '  <li class="main-nav-item"> <a href="#" class="main-nav-tab">'.$lastmenu.'</a><div class="main-nav-dd">'.$rezt.'</div></li>';
 
                 $icount++;
      
             $rezt='';
             }
             
             $lastmenu=$row['meniu'];
             $icat=$row['idmenucat'];
                  $ltip=-1;
     }
     //submenu
     $reztt=$reztt.'<a class="collapse-item"  onclick="return openmodule(\'modules/'.$row['php'].'/module.php\');" href="#" > '.$row['titlu'].'</a>'."\r\n";
    
     
     $ltip=$row["tip"];
     $icat=$row['idmenucat'];
     $lastmenu=$row['meniu'];
    
     $icount++;  
   
 
 }
 
 
 
 if (strlen($reztt)>0){
    if ($ltip==0) {$rezt.='<h6 class="collapse-header">Date:</h6>'."\r\n".$reztt.'';  }
    if ($ltip==1) {$rezt.='<div class="collapse-divider"></div>
       <h6 class="collapse-header">Other Pages:</h6>'."\r\n".$reztt.'';  }
             }
 if (strlen($rezt)>0){
 
             //    $rez=$rez.'<li class="subitems"><a href="#" title="'.$lastmenu.'">'.$lastmenu.'</a><ul id="submenu">'.$rezt.'</ul></li>';
            //     $rez=$rez.'<li><span>'.$lastmenu.'</span><div class="ldd_submenu">'.$rezt."</div></li>";
                //  $rez=$rez.  '<a class="collapse-item" href="#" class="main-nav-tab">'.$lastmenu.'</a>'.$rezt.'';
                $rez=$rez.  ' 
                <li class="nav-item">
                       <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages'. $icount.'"
                       aria-expanded="true" aria-controls="collapsePages'. $icount.'">
                       <i class="fas fa-fw fa-cog"></i>
                       <span>'.$lastmenu.'</span></a>
                       <div id="collapsePages'. $icount.'" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                           <div class="bg-white py-2 collapse-inner rounded">
                       '."\r\n".$rezt.'
                           </div>
                       </div>
               </li>';
 
 //      $rez=$rez.'<li><a href="#" title="Dashboard">'.$lastmenu.'</a><ul>'.$rezt.'</ul></li>';
 //    $rez='<ul class="items">'.$rez.'</ul>';
    
 }
 
//  $stt= '        <script type="text/javascript">
//          </script>';
 //$stt.= "<div id='accordion'> <h3><a href='#'>HOME</a></h3> $rez</div>";
 
 $stt= $rez; 
//  .'   
//     <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
//  <div class="bg-white py-2 collapse-inner rounded">
// '.$stt.'</div>
// </div>';
 
 //echo $rez; die; <a onclick="return openmodule('dash.php');" href="#">
 //die;
 mysqli_close($db);
 return ($stt);
 }  
?>