// We use a document ready jquery function.
var lastsel;
var mid;
var lid;
var lurl=urlphp;
// var lurl='user-rol.php';
var mygrid = jQuery("#lreminder").jqGrid({
    url:lurl+'?t=1',
	editurl:lurl+'?t=1',
	height:450, width: 800,
    datatype: "json",
    colNames:['ID' ,'Username','Pass' ,'Email' ,'Phone','Time stamp','Status',"Deleted" ],
    colModel:[
        {name:'id',index:'id', width:15, hidden:true,editable:true, search: false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }},
        {name:'user',index:'user', width:100, align:"right",editable:true,summaryType:'count', summaryTpl : '{0} Total'},
        {name:'pass',index:'Pass',width:100, sortable:false,editable: true, edittype: 'password'},
        {name:'email',index:'email', width:110,editable:true,hidden:false},
        {name:'phone',index:'phone', width:55,editable:true,hidden:false},
        {name:'tstamp',index:'tstamp',width:100, sortable:false,editable: false},
        {name:'status',index:'status', width:55,editable:true, search: false,hidden:false,edittype:"checkbox",editoptions:{value:"1:0"},dataInit: function(element) { $(element).attr("readonly", "readonly"); }},
        {name:'del',index:'del', width:55,editable:true, search: false,hidden:false,edittype:"checkbox",editoptions:{value:"1:0"},dataInit: function(element) { $(element).attr("readonly", "readonly"); }}
         
    ],
    pager: '#preminder',
    scroll:1, loadonce:true,// aci trece in modu de imi place mie fara paginare
   rowNum:5000, rowTotal: 20000,
   shrinkToFit: false,
    viewrecords: true,
    viewrecords: true,
    sortorder: "asc",
    sortname: 'id', 
    loadonce:false,
    mtype: "GET",
    gridview: true,
    caption: "Users",
    hidegrid:false,
       emptyrecords: "Nu sunt inregistrari",
		loadtext: "Incarca...",
		pgtext : "Pagina {0} din {1}",
     onSelectRow: function(ids) { 
            if(ids == null) { 
                ids=0; }
                lid=ids;
               
                $.post(lurl+'?t=7&id='+ids, function(data) {
                        $('#rolelist').html(data);
                            });
                $.post(lurl+'?t=77&id='+ids, function(data) {
                        $('#companylist').html(data);
                            });               
  mid=ids;

    } //function        
});
//alert(userid);
jQuery("#lreminder").jqGrid('navGrid','#preminder',{del:true,add:true,edit:true, view:true,search:false}, //butoane
	  {reloadAfterSubmit:true, jqModal:true,viewPagerButtons:false, width: 400, closeOnEscape:true, closeAfterEdit:true,editCaption: "Edit Utilizator"}, // edit
	  {reloadAfterSubmit:true, jqModal:true,viewPagerButtons:false, width: 400, closeOnEscape:true, clearAfterAdd:true,closeAfterAdd:true, addCaption: "Adauga Utilizator"},  //add
	  {reloadAfterSubmit:true,jqModal:true, closeOnEscape:true,viewPagerButtons:false}, //del
	  {jqModal:true,closeOnEscape:true},  //search
	  {jqModal:true,closeOnEscape:true} // view options
);

jQuery("#lreminder").jqGrid('navButtonAdd',"#preminder",{caption:"Bara cautare",title:"Ascunde bara cautare", buttonicon :'ui-icon-pin-s',
	onClickButton:function(){
		mygrid[0].toggleToolbar()
	} 
});
jQuery("#lreminder").jqGrid('navButtonAdd',"#preminder",{caption:"Clear",title:"Clear Search",buttonicon :'ui-icon-refresh',
	onClickButton:function(){
		mygrid[0].clearToolbar()
	} 
});
jQuery("#lreminder").jqGrid('filterToolbar');




function countChecked() {
  //alert('role');
  //  alert('c');
  var n = $("input:checked").length;
  var narray = $("input:checked");
  var a='';
  $("#div").text(n  + " useri alocati!");
  $.each($("#rolelist input:checked"), function(i, l) {
     valoare=$(this).val();
     $("#div").append(valoare+'<br>');
     a=a+' '+valoare;
   });


  $.post(lurl+'?t=8&user_id='+lid,{'role': a }, function(data) {
        $('#div').html(data);
            });   
}


function countCheckedCompany() {
  var n = $("input:checked").length;
  var narray = $("input:checked");
  var a='';
  $("#div").text(n  + " useri alocati!");
  $.each($("#companylist input:checked"), function(i, l) {
     valoare=$(this).val();
     $("#div").append(valoare+'<br>');
     a=a+' '+valoare;
     
   });

  $.post(lurl+'?t=8&user_id='+lid,{'company': a }, function(data) {
        $('#div').html(data);
            });   
}

