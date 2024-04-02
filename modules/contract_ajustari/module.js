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
	height:150, 
    autowidth: true, 
    datatype: "json",
    colNames:['#',"Title","Contract","Start Date","Original Chirie surface","Original Chirie Parcare","Original Chirie <br> Alte surface","Ajustare %","N Chirie surface","N Chirie parcare","N Chirie Alte surface","Original Service charge","N service charge" ,"Data adaugare","Deleted" ],
    colModel:[
        {name:'id',index:'id', width:100, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'id_contract',index:'id_contract', width:200, align:"center",editable:true,formoptions:{ label: "Nume contract"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'title',index:'title', width:200, align:"center",editable:true,formoptions:{ label: "Nume contract"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'date',index:'date',hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        
        {name: 'old_chirie_surface', index: 'old_chirie_surface', hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "number"},
        {name: 'old_chirie_parcare', index: 'old_chirie_parcare', hidden: false, width: 100, align: "right", sorttype: "integer", editable:true,formatter: "number",editrules: {required: true}},
        {name: 'old_chirie_alte', index: 'old_chirie_alte', hidden: false, width: 100, align: "right", sorttype: "integer", editable:true,formatter: "number",editrules: {required: true}},
        {name: 'ajustareProc', index: 'ajustareProc', hidden: false, width: 100, align: "right", sorttype: "integer", editable:true,formatter: "number",editrules: {required: true}},
        {name: 'chirie_surface', index: 'chirie_surface', hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'chirie_parcare', index: 'chirie_parcare', hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'chirie_alte', index: 'chirie_alte', hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'old_service_charge', index: 'old_service_charge', hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'service_charge', index: 'service_charge', hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},

        {name:'add_date',index:'add_date',hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
       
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