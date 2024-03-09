// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
create_filter_del($("#filters")); 
create_filter_Button($("#filters")); 


function getConditionCheltuiala(id) {
    // console.log("conditions");
    $("#tr_id_building").hide();
    $("#tr_id_contract").hide();
    $("#tr_data_start").hide();
    $("#tr_data_end").hide();

    $("#load_list").show();
    $("#load_list").css("z-index", 1000);
    var ulsvar = urlactions + "?model=getval&t=codTipCheltuiala&id=" + id;
    $.ajax({
        url: ulsvar,
        async: false,
        mType: 'POST',
        success: function (data) {
            //"0:Nu;1:cladire si M2;2:cladire si parcare;3:cladire si alte suprafete;4:contract"
            if (data==1 || data==2 || data==3) {
            // per cladire
            $("#tr_data_start").show();
            $("#tr_data_end").show();
            $("#tr_id_building").show();
            }
            if (data==4) {
                // per contract
                $("#tr_id_contract").show();
            }
        }
    }).done(function () {
        // hideStatusBox();
        $("#load_list").hide();
        // console.log("HIDE");
    });
}


jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:150, 
    autowidth: true, 
    datatype: "json",
    colNames:['NR',"Furnizor","Cheltuiala","Tip Cheltuiala","Cladire","Contract","Suma","TVA","Moneda","Exchange rate","Ref/factura",
    "Data cheltuiala","Inceput perioada","Sfarsit Perioada","Perioada zile","Termen Plata (zile)","Termen Plata data","Deleted" ],
    colModel:[
        {name:'id',index:'id', width:50, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'id_furnizor',index:'id_furnizor',formoptions:{ label: "Furnizor"+mandatorySuffix}, hidden: false, width: 120, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=furnizor&def=1"}, editrules: {required: true}},
        {name:'title',index:'title', width:200, align:"center",editable:true,formoptions:{ label: "Cheltuiala"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'tip_cheltuiala',index:'tip_cheltuiala',formoptions:{ label: "Tip Cheltuiala"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select", editrules: {required: true},  editoptions: {dataUrl: urlactions + "?model=combosel&t=tipCheltuiala&def=1",
        dataInit: function (elem) {
                        setTimeout(function () {
                            var vv = $(elem).val(); console.log(vv);
                            getConditionCheltuiala(vv);
                        }, 500);
                        },
        dataEvents: [{
                        type: 'change',
                            fn: function (e) {
                                var v = parseInt($(e.target).val(), 10);
                                getConditionCheltuiala(v);
                                // console.log('datachange');
                            }
                        }],}},
        {name:'id_building',index:'id_building',formoptions:{ label: "Cladire"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=building&def=1"}, editrules: {required: false}},
        {name:'id_contract',index:'id_contract',formoptions:{ label: "Contract"+mandatorySuffix}, hidden: false, width: 200, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=contractEX&def=1"}, editrules: {required: false}},
        {name:'suma', index: 'suma', hidden: false, width: 80, align: "left", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name:'id_tva',index:'id_tva',formoptions:{ label: "TVA "+mandatorySuffix}, hidden: false, width: 120, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=tva&def=1"}, editrules: {required: true}},
        {name:'id_moneda',index:'id_moneda',formoptions:{ label: "Moneda "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=moneda&def=1"}, editrules: {required: true}},
        {name:'exchange', index: 'exchange', hidden: false, width: 80, align: "left", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}, editoptions:{defaultValue: 1}},
        {name:'ref',index:'ref', width:200, align:"center",editable:true,formoptions:{ label: "ref/factura"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'data_cheltuiala',index:'data_cheltuiala',hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name:'data_start',index:'data_start',hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:true, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: false} },
        {name:'data_end',index:'data_end',hidden:false, width:100, align:"center",editable:true,formoptions:{ label: "Perioada"+mandatorySuffix}, editoptions: { edithidden:false, size: 20, maxlengh: 20, 
           
             dataInit : function (elem) {
                $(elem).daterangepicker({ 
                    locale: {
                        format: 'YYYY-MM-DD'
                      },
                    dateFormat:'YYYY-MM-DD', 
                     onClose: function(event) {
                          $('#list').trigger("reloadGrid",[{page:1}]);
                     }
                });
        }  
            },   editrules: { required: false} },
        {name:'perioada_days', index: 'perioada_days', hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "number",editrules:{required:false, edithidden:true}},
        {name:'termen_plata_zile', index: 'termen_plata_zile', hidden: false, width: 100, align: "left", sorttype: "integer",editable:true, formatter: "number", editoptions:{defaultValue: 30}},
        {name:'termen_plata_data',index:'termen_plata_data',hidden:false, width:100, align:"center",editable:false, editoptions: { edithidden:true, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},editrules:{required:false, edithidden:true}},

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
		
$(document).ready(function() {
    $(document).on('focus', ':input', function() {
      $(this).attr('autocomplete', 'off');
    });
  });