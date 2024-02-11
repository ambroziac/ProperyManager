// We use a document ready jquery function.
var lastsel;
var lastsel2;
var mid;
var surl=urlphp+'?t=1';
var surl2=urlphp+'?t=2';
var delcond='';
var anulcond='';
var datai='';

jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:450, width: 800,
    datatype: "json",
    colNames:['id',"Nume","Descriere","del" ],
    colModel:[
        {name:'id',index:'id', width:15, hidden:true,editable:true, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'nume',index:'nume', width:70, align:"right",editable:true,formoptions:{  elmprefix:"(*)"}, editoptions:{size:"50",maxlength:"20"}},
        {name:'dsc',index:'dsc',hidden:false,width:200, sortable:false,editable: true,edittype:"textarea", editoptions:{rows:"2",cols:"50"} , editrules:{ edithidden:true} },
        {name:'del',index:'del', width:15, hidden:true} ],
    pager: '#panel',
    scroll:1, loadonce:true,// aci trece in modu de imi place mie fara paginare
   rowNum:400,
    viewrecords: true,
//    rowList:[10,20,30],
      //viewrecords defines the view the total records from the query in the pager
    //bar. The related tag is: records in xml or json definitions.
    viewrecords: true,
   sortorder: "asc",
    sortname: 'id', 
	loadonce:false,
   	mtype: "GET",
	gridview: true,
    caption: "Nomenclator - Roluri",
    hidegrid:false,
    subGrid: true,
	subGridRowExpanded: function(subgrid_id, row_id) {
		// we pass two parameters
		// subgrid_id is a id of the div tag created whitin a table data
		// the id of this elemenet is a combination of the "sg_" + id of the row
		// the row_id is the id of the row
		// If we wan to pass additinal parameters to the url we can use
		// a method getRowData(row_id) - which returns associative array in type name-value
		// here we can easy construct the flowing
		var subgrid_table_id, pager_id;
		subgrid_table_id = subgrid_id+"_t";
		pager_id = "p_"+subgrid_table_id;
		$("#"+subgrid_id).html("<table id='"+subgrid_table_id+"' class='scroll'></table><div id='"+pager_id+"' class='scroll'></div>");
		jQuery("#"+subgrid_table_id).jqGrid({
			url:surl2+"&id_role_h="+row_id ,
            editurl:surl2+"&id_role_h="+row_id,
			datatype: "json",
			colNames: ['Role ID','Menu','[1]','[2]','[3]','[4]','[5]','[6]','[7]','[8]','[9]'],
			colModel: [
				{name:"id_role_h",index:"id_role_h", width:15, hidden:true,editable:false},
				{name:"id_menu_item",index:"id_menu_item",hidden:false, width:200, align:"center",editable:true, edittype: "select", formoptions:{  elmprefix:"(*)"},editoptions: {dataUrl: urlactions+"?model=combo&t=menu" }, editrules: { required: true} },
				{name:"opt1",index:"opt1",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt2",index:"opt2",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt3",index:"opt3",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt4",index:"opt4",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt5",index:"opt5",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt6",index:"opt6",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt7",index:"opt7",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt8",index:"opt8",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
				{name:"opt9",index:"opt9",width:45,align:'center',editable:true,edittype:"checkbox",editoptions:{value:"1:0"}},
			],
		   	rowNum:20,
		   	pager: pager_id,
		   	sortname: 'id_menu_item',
		    sortorder: "asc",
		    height: '300',

//	onSelectRow: function(id){
//		if(id && id!==lastsel2){
//			jQuery("#"+subgrid_table_id).jqGrid('saveRow',lastsel2);
////			jQuery("#"+subgrid_table_id).jqGrid('editRow',id,true);
//			lastsel2=id;
//		} else {
//		  // save record
//          alert ('save');
//          //jQuery("#"+subgrid_table_id).jqGrid('saveRow',"rowid", false);
//		}
//        }            
		});
		jQuery("#"+subgrid_table_id).jqGrid('navGrid',"#"+pager_id,{edit:true,add:true,del:true})
	},
	subGridRowColapsed: function(subgrid_id, row_id) {
		// this function is called before removing the data
		//var subgrid_table_id;
		//subgrid_table_id = subgrid_id+"_t";
		//jQuery("#"+subgrid_table_id).remove();
	}    
  
});



jQuery("#list").jqGrid('navGrid','#panel',{del:true,add:true,edit:true, view:true,search:false}, //butoane
	  {reloadAfterSubmit:false,checkOnSubmit:true, jqModal:true,viewPagerButtons:false,  closeOnEscape:true, closeAfterEdit:true,editCaption: "Edit", bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500}, // edit
	  {reloadAfterSubmit:true, jqModal:true,viewPagerButtons:false, closeOnEscape:true, width: 400,clearAfterAdd:true,closeAfterAdd:true, viewPagerButtons:false,addCaption: "Edit", bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500 }  , //add
	  {reloadAfterSubmit:true,jqModal:true, closeOnEscape:true,closeAfterEdit:true,viewPagerButtons:false}, //del
	  {jqModal:true,closeOnEscape:true},  //search
	  {jqModal:true,closeOnEscape:true, width: 500} // view options
);



jQuery("#vandute").change( 
function() { 
     iradio= $("input[@name='vandute']:checked").val() ;
    alert( surl+"&vandut="+iradio);
     
  jQuery("#list").jqGrid('setGridParam',{url: surl+"&vandut="+iradio});
// jQuery("#list").jqGrid('setCaption',"Situatie Restante  Perioada "+datas+" >> "+datae+" tip="+tip+" categ="+raport+" moneda="+moneda);
  //jQuery("#list").jqGrid('setCaption',"Situatie Restante "+tip.toUpperCase()+" Perioada "+datas+" >> "+datae);
  jQuery("#list").trigger("unloadGrid");
  jQuery("#list").trigger("reloadGrid");     
 });


function booleanformatter (cellvalue, options, rowObject)
{
    if (cellvalue==1) {var str='Da';}
    else  {var str='Nu';}
    
return str
}

function loadpicture(loc,url,tip) {
    $(loc).html('No Image!!!');
        var img = $("<img  width='100%'/>").attr('src', url)
            .load(function(response, status, xhr) {
             
                  if (status == "error") {
                    $(loc).html('broken image!');
                } else {
                    $(loc).html(img);
                    $("#print-"+tip).html(  '<span>  <a class="action_print" href="'+url+'">Print image</a> </span>') ;
                    $('a.action_print').button({  icons: {    primary: "ui-icon-print"  }}).bind('click', PrintIt);
                }
            });


}


function getImg(tip,nr){
    
 $.post('camioane.php', {t:33, nr: nr, tip:tip}, function(data) {  
    //alert(data);

    loadpicture("#img-"+tip,data,tip);
     });
 
 return 'ok';
  }

 function PrintIt() {
			var win = window.open('', 'Image', 'resizable=yes,...');
			if (win.document) {
				win.document.writeln('<img src="'+ $(this).attr('href') +'" alt="image" />');
				win.document.close();
				win.focus();
				win.print();
			}
 
			return false;
		}

