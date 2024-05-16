// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
// create_filter_del($("#filters")); 
create_datepickerMMYY( $("#filters"), 3,"Luna:") ;
create_filter_Button($("#filters")); 


var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:450, 
    autowidth: true, 
    datatype: "local",
    colNames:['NR','Contract Name','Client','Cladire','Chirie',' Chirie Parcare','Chirie alte s',"Moneda",'Service</br>Charge',
    'Perioada<br>(luni)','Facturate', 'Optiune iesire','Move In Date','Luni gratis','Comision<br> agent',
            'Garantie<br> (Luni)',"Deleted","Nota","Total","Val TVA<br>RON","Exchange", "Suma Total<br>Facturata RON","Factura No","Data Factura","Termen Plata" ],
    colModel:[
        {name:'id',index:'id', width:80,search: false,  hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'name',index:'name', width:200, align:"center",search: false,editable:true,formoptions:{ label: "Nume contract"}, editoptions:{size:"50",maxlength:"25",dataInit: function(element) { $(element).attr("readonly", "readonly"); }},editrules:{required:true}},
        {name:'id_client',index:'id_client',search: false ,formoptions:{ label: "Client"},formatter: "text", editable:true,  editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } },formoptions: {colpos: 2, rowpos: 1,}}, 
        {name:'id_building',index:'id_building',search: false,formoptions:{ label: "Cladire"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: false },
       
        {name: 'm2_leased', index: 'm2_leased', search: false,hidden: false, width: 100, align: "right", formatter: "text", editable:false},
        {name: 'parking_leased', index: 'parking_leased', search: false,hidden: false, width: 100, align: "right", formatter: "text", editable:false},
        {name: 'm2_alte_leased', index: 'm2_alte_leased', search: false,hidden: false, width: 100, align: "right", formatter: "text", editable:false},

        {name:'id_moneda',index:'id_moneda',search: false,formoptions:{ label: "Moneda "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } },formoptions: {colpos: 2, rowpos: 5,}}, 
        {name: 'service_charge', index: 'service_charge',search: false, hidden: false,formoptions:{ label: "Service Charge &euro;"+mandatorySuffix}, width: 80, align: "right", sorttype: "float",editable:false, formatter: "number",editrules: {required: true}},

        {name: 'months', index: 'months',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "integer",editrules:{required:false, edithidden:true}},
        {name: 'invoices', index: 'invoices',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", editrules:{required:false, edithidden:true}},
        
        {name:'option_date',index:'option_date',search: false,hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:false, size: 20, maxlengh: 20, },   editrules: { required: true} },
        {name:'movein_date',index:'movein_date',search: false,hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:false, size: 20, maxlengh: 20,},   editrules: { required: true} },
        {name: 'discount_months', index: 'discount_months', search: false,hidden: false, width: 80, align: "right",editable:false, sorttype: "integer", formatter: "integer",editrules: {required: true}},
        {name: 'agent_months', index: 'agent_months', search: false,hidden: false, width: 80, align: "right", editable:false,sorttype: "integer", formatter: "integer",editrules: {required: true}},
        {name: 'garantie_months', index: 'garantie_months',search: false, hidden: false, width: 80, align: "right",editable:false, sorttype: "integer", formatter: "integer",editrules: {required: true}},
       
       {name:'dell',index:'dell',search: false, hidden:true,width:50,template: "booleanCheckboxFa" },
       {name:'notes',index:'notes', search: false,width:300, align:"left",editable:true,formoptions:{ label: "Nota"},editoptions: {rows:"16",cols:"250"},editrules:{required:true},edittype:"textarea", wrap:"on", editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }},
       {name:'suma',index:'suma',search: false,formoptions:{ label: "Total "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
       {name:'id_tva',index:'id_tva',search: false, hidden: false, editable: true, editrules: {required: true},template:llmVAT},
       {name: 'exchange', index: 'exchange', search: false,hidden: true, width: 100, align: "right", formatter: "currency",formoptions:{ label: "Exchange >RO;"+mandatorySuffix}, editable:true, editrules:{edithidden:true,required: true}},
       {name: 'suma_ro', index: 'suma_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
       
       {name:'invoice_no',index:'invoice_no', search: true,width:200, align:"center",editable:true,formoptions:{ label: "ref/factura"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:false}},
       {name:'invoice_date',index:'invoice_date',search: true,hidden:false, width:100, align:"center",editable:true, editrules: { required: false} ,template:llmDatePickerSearch },
       {name:'termen_plata', index: 'termen_plata',search: true, hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "integer", editoptions:{defaultValue: 30}},
       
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
        edittext:"Facturare chirie",
        edittitle: "Facturare chirie",
        addtext:"Adauga",
        addtitle: "Adauga cheltuiala"
    },
    { //edit
        editCaption: "Factureaza chirie", 
        edittext: "Factureaza chirie", 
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
      //   ,
      //   onClickButton: function () {
      //     // block when invoiced
      //     var gsr = jQuery("#list").jqGrid('getGridParam', 'selrow');
      //     try {
      //       block = $('#list').getCell(gsr, 'suma_ro').trim().length;
      //   } catch (e) {
      //   }
      //   if (gsr) {
      //     console.log(block);
      //   } else {
      //     alert("Selecteaza un rand")
      // }

      //   },

      //   beforeShowForm: function (formId) {
      //     var gsr = jQuery("#list").jqGrid('getGridParam', 'selrow');
      //     try {
      //       block = $('#list').getCell(gsr, 'suma_ro').trim().length;
      //   } catch (e) {
      //   }
      //   if (gsr) {
      //     console.log(block);
      //   } else {
      //     alert("Selecteaza un rand")
      // }
      // if (block>4) {
      //   alert ("facturat");
       
      // } else {
      //     return [true, "message", ''];
      // }
      // },
        // ,
        // onclickSubmit: function (response, postdata) {
        //     //call edit button
        //     EditPost(postdata);
        // }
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

//     function EditPost(params) {
//         //Here you need to define ajax call for update records to server
//         console.log(params);
//     }

//     function AddPost(params) {
//         //Here you need to define ajax call for insert records to server
//         console.log(params);
// }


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

//   jQuery("#list").jqGrid('filterToolbar'); 
//   $("#list").jqGrid('filterToolbar', {stringResult: false, searchOnEnter: true,   ignoreCase: true});

//  jQuery("#list").jqGrid('navButtonAdd', "#panel", {caption: "Bara Cautare", title: "Ascunde bara cautare", buttonicon: 'ui-icon-pin-s',
//   onClickButton: function () {
//       mygrid[0].toggleToolbar()
//   }
// });
// jQuery("#list").jqGrid('navButtonAdd', "#panel", {caption: "Clear Cautare", title: "Clear Search", buttonicon: 'ui-icon-refresh',
//   onClickButton: function () {
//       mygrid[0].clearToolbar()
//   }
// });

  $(window).bind("resize", function () {
    $("#list").jqGrid("setGridWidth",   $("#list").closest(".container-fluid").width());
}).triggerHandler("resize");

$(document).ready(function() {
    $(document).on('focus', ':input', function() {
      $(this).attr('autocomplete', 'off');
    });
  });