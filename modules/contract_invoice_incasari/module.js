// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
// create_filter_del($("#filters")); 
// create_datepickerMMYY( $("#filters"), 3,"Luna:") ;
$("#filters").append("<div id='customers'></div>");
create_customers_F( $("#customers"));
create_filter_Button($("#filters")); 


var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:450, 
    autowidth: true, 
    datatype: "local",
    colNames:['#','Client','ref','Data Plata',"Suma (RON)",'Factura NO','Suma Factura', 'Termen Plata','Termen Plata Data','Del'],
    colModel:[
        {name:'id',index:'id', width:80,search: false,  hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'id_client',index:'id_client',search: false ,formoptions:{ label: "Client"},formatter: "text", editable:true,  editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } },formoptions: {colpos: 2, rowpos: 1,}}, 


        {name:'ref',index:'ref',search: false,formoptions:{ label: "Ref"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: false },
        {name:'data',index:'data',search: false,hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name:'suma',index:'suma',search: false,formoptions:{ label: "Total "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'invoice_no',index:'invoice_no', search: true,width:200, align:"center",editable:true,formoptions:{ label: "ref/factura"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:false}},
        {name: 'suma_t_ro', index: 'suma_t_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name:'termen_plata', index: 'termen_plata',search: true, hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "integer", editoptions:{defaultValue: 30}},
        {name:'termen_plata_date',index:'termen_plata_date',search: true,hidden:false, width:100, align:"center",editable:true, editrules: { required: false} ,template:llmDatePickerSearch },
        {name:'dell',index:'dell',search: false, hidden:true,width:50,template: "booleanCheckboxFa" },
            
       ]
      ,
    pager: '#panel',
    scroll:1, loadonce:false,// aci trece in modu de imi place mie fara paginare
    rowNum:400,
    viewrecords: true,
    viewrecords: true,
   sortorder: "desc",
    sortname: 'id',
	loadonce:false,
   	mtype: "GET",
	gridview: true,
    shrinkToFit: false,
    hidegrid:false,
    iconSet: "fontAwesome",
    guiStyle: "bootstrap4",
    beforeSelectRow: function(rowid) { 
              block =$('#list').getCell(rowid, 'suma_ro').trim().length;
      // you can use getCell or getRowData to examine the contain of
      // the selected row to decide whether the row is editable or not
      if (block<=4 ) {
          // eneble the "Edit" button in the navigator
          $("#edit_" + this.id).removeClass('ui-state-disabled');
          $("#del_" + this.id).removeClass('ui-state-disabled');
      } else {
          // unselect previous selected row
          // disable the "Edit" and "Del" button in the navigator
          $("#edit_" + this.id).addClass('ui-state-disabled');
          $("#del_" + this.id).addClass('ui-state-disabled');
      }
      return true; // allow selection or unselection
  },
  loadComplete: function() {
      // just one example how to mark some rows as non-editable is to add
      // some class like 'not-editable-row' which we test in beforeSelectRow
      //$("tr.jqgrow:even",this).addClass('not-editable-row');
  },
  rowattr: function (rd) {
    // if (rd.aprobat ==0) { return  {"class": "yellowRowClass"};}
     if (rd.suma_ro >0) { return {"class": "greenRowClass"};}
    //  if (rd.aprobat ==="2") { return {"class": "redRowClass"};}
 }
 

}).jqGrid('navGrid','#panel',
    {
        edit:true, 
        add:false, 
        del:false,
        view:false,
        search: false,
        deltext:"Anuleaza",
        deltitle: "Anuleaza cheltuiala",
        edittext:"Facturare Service Charge",
        edittitle: "Facturare Service Charge",
        addtext:"Adauga",
        addtitle: "Adauga cheltuiala"
    },
    { //edit
        editCaption: "Factureaza Service Charge", 
        edittext: "Factureaza Service Charge", 
        viewPagerButtons:false,
        closeOnEscape: true, 
        closeAfterEdit: true, 
        savekey: [true, 13], 
        width: "800", 
        reloadAfterSubmit: true, 
        bottominfo: "Fields marked with"+mandatorySuffix+" are required", 
        top: "60", 
        left: "5", 
        right: "5"
    },
    { //add
        addCaption: "Add", 
        addtext: "Add", 
        closeOnEscape: true, 
        closeAfterEdit: true, 
        clearAfterAdd:true,
        closeAfterAdd:true,
        savekey: [true, 13], 
        width: "500", 
        reloadAfterSubmit: true, 
        bottominfo: "Fields marked with"+mandatorySuffix+" are required", 
        top: "60", 
        left: "5", 
        right: "5"
        // ,
        // onclickSubmit: function (response, postdata) {
        //     AddPost(postdata);
        // }
    },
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

function onchange() {
      
      var dateRef= $("#dataPickMMYY").val(); 
     
      $("#list").jqGrid('setGridParam',{datatype:'json'});
  jQuery("#list").jqGrid('setGridParam',{url:surl+"&month="+dateRef});
  jQuery("#list").trigger("unloadGrid");
  jQuery("#list").trigger("reloadGrid");
  jQuery("#list").jqGrid('setGridParam',{editurl:surl+"&month="+dateRef});
  
};


  $("#list").jqGrid('navButtonAdd','#panel',{caption:"Export",title:"Export",buttonicon:"ui-icon-extlink",
  	onClickButton:function(){
          GridexportExcel2 ($("#list"));
  	} 
  });



  $(window).bind("resize", function () {
    $("#list").jqGrid("setGridWidth",   $("#list").closest(".container-fluid").width());
}).triggerHandler("resize");

$(document).ready(function() {
    $(document).on('focus', ':input', function() {
      $(this).attr('autocomplete', 'off');
    });
  });