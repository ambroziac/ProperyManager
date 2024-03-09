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
	height:450, 
    autowidth: true, 
    datatype: "json",
    colNames:['id','Nume Firma','Cod Fiscal','Nr inregistrate Fiscala','Cont Banca','Banca','Adresa','Persoana Contact','Telefon Contact','Email Contact','Client/<br>furnizor','Observatii','Grup',"Deleted" ],
    colModel:[
        {name:'id',index:'id', width:15, hidden:true,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'name',index:'name', width:200, align:"center",editable:true,formoptions:{ label: "Nume Firma"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'codFiscal',index:'codFiscal', width:200, align:"center",editable:true,formoptions:{ label: "Cod Fiscal"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'NrInregFiscala',index:'NrInregFiscala', width:200, align:"center",editable:true,formoptions:{ label: "Nr Inregistrare Fiscala"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'ContBank',index:'ContBank', width:200, align:"center",editable:true,formoptions:{ label: "Cont Bancar"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'banca',index:'banca', width:200, align:"center",editable:true,formoptions:{ label: "Banca"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'AdresaClient',index:'AdresaClient',formoptions:{ label: "Adresa"+mandatorySuffix}, width:300, align:"center",editable:true,edittype: "textarea", editoptions:{size:"50",maxlength:"255"},editrules:{required:true}},
        {name:'PersoanaContact',index:'PersoanaContact', width:200, align:"center",editable:true, editoptions:{size:"50",maxlength:"25"}},
        {name:'TelefonContact',index:'TelefonContact', width:200, align:"center",editable:true, editoptions:{size:"50",maxlength:"25"}},
        {name:'EmailContact',index:'EmailContact', width:200, align:"center",editable:true, editoptions:{size:"50",maxlength:"25"}},
        {name:'tip',index:'tip', hidden:false,width:100, align:"left",formoptions:{ label: "Client sau funizor"+mandatorySuffix},editable:true,edittype:'select', formatter:'select', editoptions:{value:"client:Client;furnizor:Furnizor;clientfurnizor:Client&Furnizor"},editrules:{required:true}},
        {name:'observatii',index:'observatii', width:300, align:"center",editable:true,edittype: "textarea", editoptions:{size:"50",maxlength:"255"}},
        {name:'group',index:'group', hidden:false,width:100, align:"left",editable:true,edittype:'select', formatter:'select', editoptions:{value:"0:NO;1:YES"},editrules:{required:true}},
        {name:'del',index:'del', hidden:false,width:50,template: "booleanCheckboxFa" }
      ],
    pager: '#panel',
    scroll:1, loadonce:false,// aci trece in modu de imi place mie fara paginare
    rowNum:400,
    viewrecords: true,
    viewrecords: true,
   sortorder: "asc",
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
        edit:true, 
        add:true, 
        del:true,
        view:true,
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