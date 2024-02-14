// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
create_filter_del($("#filters")); 
create_filter_Button($("#filters")); 


jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:250, width: 1000,
    datatype: "json",
    colNames:['id','Module folder','Menu',"Title", "Type","Deleted" ],
    colModel:[
        {name:'id',index:'id', width:15, hidden:false,editable:true, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'php',index:'php', width:200, align:"right",editable:true,formoptions:{  elmprefix:"(*)"}, editoptions:{size:"50",maxlength:"25"}},
        {name: 'idmenucat', index: 'idmenucat', hidden: false, width: 100, align: "right", editable: true, edittype: "select", formoptions: {elmprefix: "(*)"}, editoptions: {dataUrl: urlactions + "?model=combosel&t=menu_category&def=1"}, editrules: {required: true}},
        {name:'titlu',index:'titlu', width:200, align:"center",editable:true,formoptions:{  elmprefix:"(*)"}, editoptions:{size:"50",maxlength:"25"}},
        {name:'tip',index:'tip', width:200, align:"center",editable:true,formoptions:{  elmprefix:"(*)"}, editoptions:{size:"50",maxlength:"25"}},

        {name:'del',index:'del', hidden:false,width:70, align:"right",editable:false, edittype:'checkbox', editoptions: { value:"Da:Nu" },formatter:booleanformatter}
      ],
    pager: '#panel',
    scroll:1, loadonce:false,// aci trece in modu de imi place mie fara paginare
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
    shrinkToFit: false,
    hidegrid:false

});


jQuery("#list").jqGrid('navGrid','#panel',{del:true,add:true,edit:true, view:true,search:false}, //butoane
	  {reloadAfterSubmit:true,checkOnSubmit:true, jqModal:true,viewPagerButtons:false,  closeOnEscape:true, closeAfterEdit:true, bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500}, // edit
	  {reloadAfterSubmit:true, jqModal:true,viewPagerButtons:false, closeOnEscape:true, width: 400,clearAfterAdd:true,closeAfterAdd:true, viewPagerButtons:false, bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500 }  , //add
	  {reloadAfterSubmit:true,jqModal:true, closeOnEscape:true,viewPagerButtons:false}, //del
	  {jqModal:true,closeOnEscape:true},  //search
	  {jqModal:true,closeOnEscape:true, width: 500} // view options
);



function booleanformatter (cellvalue, options, rowObject)
{
    if (cellvalue==1) {var str='Da';}
    else  {var str='Nu';}
    
return str
}

// onchange required for filter button
function onchange() {
      //var tip = $("input[name='del']:checked").val();
      var tip= $("#del").val();
   // alert(tip);
  jQuery("#list").jqGrid('setGridParam',{url:surl+"&del="+tip});
  jQuery("#list").trigger("unloadGrid");
  jQuery("#list").trigger("reloadGrid");
};


  $("#list").jqGrid('navButtonAdd','#panel',{caption:"Export",title:"Export",buttonicon:"ui-icon-extlink",
  	onClickButton:function(){
          GridexportExcel2 ($("#list"));
  	} 
  });