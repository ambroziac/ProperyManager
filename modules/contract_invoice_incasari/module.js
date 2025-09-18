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
//, template:"llmDatePick" },
//        {name:'invoice_date',index:'invoice_date',search: false,hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },

var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:250, 
caption:"Facturi",
    autowidth: true, 
    datatype: "local",
    colNames:['#','Client','Invoice No','Invoice Date',"Suma (RON)",'Suma TVA','Suma Total','Rest de plata', 'Termen Plata','TVA','Nota'],
    colModel:[
        {name:'id',index:'id', width:80,search: false,  hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'sclient',index:'sclient',search: false ,formoptions:{ label: "Client"},formatter: "text", editable:true,  editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } },formoptions: {colpos: 2, rowpos: 1,}}, 
        {name:'invoice_no',index:'invoice_no',search: false,formoptions:{ label: "Ref"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: false },
        {name:'invoice_date',index:'invoice_date',search: false,hidden:false, template:"llmDatePick" },
        {name:'suma_ro',index:'suma_ro',search: false,formoptions:{ label: "Total "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'tva_val_ro',index:'tva_val_ro', search: true,width:200, align:"center",editable:true,formoptions:{ label: "ref/factura"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:false}},
        {name: 'suma_t_ro', index: 'suma_t_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name: 'rest', index: 'rest', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name:'termen_plata', index: 'termen_plata',search: true, hidden: false, width: 100, align: "right"},
        {name:'tva',index:'tva',search: true,hidden:false, width:100, align:"center",editable:true, editrules: { required: false} ,template:llmDatePickerSearch },
        {name:'notes',index:' notes',width:400,template: "llmInvoiceNotes" },
            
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
 },
  onSelectRow: function (ids) {
    if (ids == null) {
        // $("#obs").html("");
    } else {
        id_factura = jQuery("#list_d").jqGrid('getCell', ids, 'invoice_no');
        jQuery("#list_d").jqGrid('setGridParam', {url: surl + "&id_factura=" + ids, page: 1}).trigger("reloadGrid");
        
        jQuery("#list_d").jqGrid('setGridParam', {editurl: surl + "&id_factura=" + ids});
        jQuery("#list_d").jqGrid('setCaption', " Incasari: " + ids);                      
    }
    mid = ids;}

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
      
    var id_customer=$("#customers select").val();
     
      $("#list").jqGrid('setGridParam',{datatype:'json'});
  jQuery("#list").jqGrid('setGridParam',{url:surl+"&id_customer="+id_customer});
  jQuery("#list").trigger("unloadGrid");
  jQuery("#list").trigger("reloadGrid");
  jQuery("#list").jqGrid('setGridParam',{editurl:surl+"&id_customer="+id_customer});
 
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

console.log(llmMonedaDisabled);

  jQuery("#list_d").jqGrid({
    url: surl + "&id=0",
    editurl: surl, 
    shrinkToFit: false,
    height: 400, width: 900,
    datatype: "local",
    colNames: ['#', 'Nr', 'Data', 'Suma', 'Moneda',"id_factura","Obs","del" ],
    colModel: [
        {name: 'id', index: 'id', width: 15, hidden: true, editable: true, editrules: {required: false, edithidden: true}, editoptions: {dataInit: function (element) {
                    $(element).attr("readonly", "readonly");
                }}, search: false},
        {name: 'ref', index: 'ref', width: 70, hidden: false, editable: true, editrules: {required: false, edithidden: true},  search: true},
        {name: 'date', index: 'date', hidden: false, width: 80, editable: true,align: "right", template:"llmDatePick" },
        {name: 'suma', index: 'suma', width: 70, align: "right", editable: true},
        {name: 'id_moneda', index: 'id_moneda', width: 30, hidden: false, sortable: false, editable: true, template:"llmMonedaDisabled"},
        {name: 'id_factura', index: 'id_factura', width: 170, align: "right", editable: false},
        {name: 'obs', index: 'obs', width: 70, align: "right", editable: true},
        {name:'del',index:'del',search: false, hidden:true,width:50,template: "booleanCheckboxFa" },
        ],
    pager: '#panel_d',
    scroll:1, loadonce:false,// aci trece in modu de imi place mie fara paginare
    rowNum:400,
    viewrecords: true,
   sortorder: "desc",
    sortname: 'id',
  loadonce:false,
     mtype: "GET",
  gridview: true,
    shrinkToFit: false,
    hidegrid:false,
    iconSet: "fontAwesome",
    guiStyle: "bootstrap4"  
});

jQuery("#list_d").jqGrid('navGrid', '#panel_d', {del: true, add: true, edit: true, view: true, search: false}, //butoane
    {reloadAfterSubmit: false, checkOnSubmit: true, jqModal: true, viewPagerButtons: false, closeOnEscape: true, closeAfterEdit: true, editCaption: "Editare Incasare", bottominfo: "Campurile marcate cu (*) sunt obligatorii", width: 500}, // edit
    {reloadAfterSubmit: true, jqModal: true, viewPagerButtons: false, caption: "Adauga", closeOnEscape: true, width: 400, clearAfterAdd: true, closeAfterAdd: true, viewPagerButtons: false, addCaption: "Adauga Incasare", bottominfo: "Campurile marcate cu (*) sunt obligatorii", width: 500}, //add
    {reloadAfterSubmit: true, jqModal: true, closeOnEscape: true, viewPagerButtons: false}, //del
    {jqModal: true, closeOnEscape: true}, //search
    {jqModal: true, closeOnEscape: true, width: 500} // view options
);
