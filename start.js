//getCompany('compa');

function openmodule1(sphp){
 //   alert(""+sphp);
     $("#load_list").show(); $("#load_list").css("z-index", 1000);
     $("#main").animate({marginTop: '500px' },10, function() {
            $("#main").hide();
        });
     
  
    $("#main").load(""+sphp+"?erp=1", function() {
          $("#load_list").hide('slow');
          
          $("#main").show().animate({marginTop: '10px' },100); 
    }).hide();
    
}

function openmoduleAnimat(sphp){
 //   alert(""+sphp);
     $("#load_list").show(); $("#load_list").css("z-index", 1000);
     $("#main").animate({marginTop: '500px' },10, function() {
            $("#main").hide();
        });
     
 $.post(""+sphp+"?erp=1", {}, function(data) {  
    $('#main').html(data);
    //alert('gata');
          $("#load_list").hide('slow');
          
          $("#main").show().animate({marginTop: '10px' },50); 
     });     
     
}


function openmodule(sphp,sfort=0){
  //  alert(""+sphp);
     $("#load_list").show(); $("#load_list").css("z-index", 1000);
                      $("#loading").dialog({ modal: true , dialogClass: 'no-close loading-step'});
                     $("#loading").dialog( "enable" );

                    
    
 $.post(""+sphp+"?erp=1", {}, function(data) {  
            $('#main').html(data);
        // alert('gata');
          $("#load_list").hide('slow');
           $("#loading").dialog( "close" );
          //  $('.nav-item').attr("aria-expanded","false");
          // alert($('.nav-item').attr("aria-aria-controls")) ;
          // $('.nav-link').attr("aria-expanded","false");
          // $('.nav-link').trigger("click");
          // $('navbar-nav').find('.nav-link').trigger("click");
          // $('[aria-expanded=true]').addClass("collapsed").attr("aria-expanded","false");
          // $('[aria-expanded=true]').trigger("click");
         if (sfort==0) {
         // $('.sidebar').find('[aria-expanded=true]').trigger("click");
         }  
          

           
     });     
     
}



// function changeCompany(vvar){
//    // alert("cucu"+vvar);
//  sphp="start.php";
//  $.post(sphp , {t:11, comp:vvar}, function(data) {  
//     $('#main').html("Company changed");
//             location.reload();
//      });     
     
// }



function logout(){
  //  login.php?t=1
/*
     $.post("start.php",{t: 1 }, function(data) {
                 $('#menu').html('');
                 $('#center').html(data);
                 $('#logindlg').html('');
                 $('#corner').html('');
                 $('#menu_fav').html('');
       });  
       
 */
      window.location.href = "index1.php?t=1";
}

function add_remove_fav(id){
    
    $.post("start.php",{t: 7,idmenu: id }, function(data) {
     //alert(data);
     
     $('#menu_fav').load('start.php?t=8');
 
      });    
}

function icons_usermenu(){
   
$("#btnhome").button({
  icons: {
    primary: "ui-icon-home"
  }
}).click(function(e) {
    alert("home!");

      // settimeout(,1000);
  });
$("#btnmail").button({
  icons: {
    primary: "ui-icon-mail-open"
  }
}).click(function(e) {
    alert("mail!");

      // settimeout(,1000);
  });
 
$("#btnhelp").button({
  icons: {
    primary: "ui-icon-help"
  }
}).click(function(e) {
    alert("help!");

      // settimeout(,1000);
  });

$("#btnnotice").button({
  icons: {
    primary: "ui-icon-notice"
  }
}).click(function(e) {
    alert("notice!");

      // settimeout(,1000);
  });

$("#btnlogout").button({
  icons: {
    primary: "ui-icon-power"
  }
}).click(function(e) {
    logout();
});

$("#btnsettings").button({
  icons: {
    primary: "ui-icon-gear"
  }
}).click(function(e) {
    alert("settings!");

      // settimeout(,1000);
  });
 
}

