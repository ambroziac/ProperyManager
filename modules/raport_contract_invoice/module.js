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
	height:350, 
    autowidth: true, 
    datatype: "json",
    colNames:['#',"Contract","Luna AN","Tip","Suma de<br> facturat","Moneda<br> contract","TVA","Exchange","Valoare TVA<BR>(RON)","Suma facturata<br> (RON)","Suma +TVA<br> (RON)","Notes","Deleted" ],
    colModel:[
        {name:'id',index:'id', width:100, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'contract',index:'contract', width:200, align:"center",editable:true,formoptions:{ label: "Nume contract"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'ref_date',index:'ref_date',hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name:'tip',index:'tip', hidden:false,width:100, align:"left",editable:true,edittype:'select', formatter:'select', editoptions:{value:"0:Chirie;1:Service Charge;2:Utilitati;3:Ajustari;4:Garantie"}},
        {name:'suma', index: 'suma', hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "number"},
        {name:'moneda',index:'moneda',search: false,formoptions:{ label: "Moneda "+mandatorySuffix}, hidden: false, width: 80, align: "right", editable: true, editrules: {required: true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } },formoptions: {colpos: 2, rowpos: 5,}}, 
        {name:'id_tva',index:'id_tva',search: false, hidden: false, editable: true, editrules: {required: true},template:llmVAT},
        {name:'exchange', index: 'exchange', search: false,hidden: false, width: 100, align: "right", formatter: "currency",formoptions:{ label: "Exchange >RO;"+mandatorySuffix}, editable:true, editrules:{edithidden:true,required: true}},
        {name:'tva_val_ro', index: 'tva_val_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name:'suma_ro', index: 'suma_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name:'suma_t_ro', index: 'suma_t_ro', search: false,hidden: false, width: 100, align: "right", formatter: "currency", editable:false},
        {name:'notes',index:'notes', search: false,width:300, align:"left",editable:true,formoptions:{ label: "Nota"},editoptions: {rows:"16",cols:"250"},editrules:{required:true},edittype:"textarea", wrap:"on", editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }},
       
        {name:'del',index:'del', hidden:false,width:50,template: "booleanCheckboxFa" }
      ],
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
    guiStyle: "bootstrap4"

}).jqGrid('navGrid','#panel',
    {
        edit:false, 
        add:false, 
        del:true,
        view:false,
        search: false
    },
    { //edit
        editCaption: "Edit", 
        edittext: "Edit", 
        viewPagerButtons:false,
        closeOnEscape: true, 
        closeAfterEdit: true, 
        savekey: [true, 13], 
        width: "500", 
        reloadAfterSubmit: true, 
        bottominfo: "Fields marked with"+mandatorySuffix+" are required", 
        top: "60", 
        left: "5", 
        right: "5"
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


  $(window).bind("resize", function () {
    $("#list").jqGrid("setGridWidth",   $("#list").closest(".container-fluid").width());
}).triggerHandler("resize");