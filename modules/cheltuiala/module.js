// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
create_filter_anulat($("#filters")); 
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
            $("id_contract").val("0").change();
            }
            if (data==4) {
                // per contract
                $("#tr_id_contract").show();
                $("id_building").val("0").change();
            }
        }
    }).done(function () {
        // hideStatusBox();
        $("#load_list").hide();
        // console.log("HIDE");
    });
}

function previsionat(id) {
        if (id==0) {
        // ne previsioant
        $("#tr_ref").show();
        $("#tr_data_cheltuiala").show();
        $("#tr_data_start").show();
        $("#tr_data_end").show();
        $("#tr_perioada_days").show();
        $("#tr_termen_plata_zile").show();
        $("#tr_termen_plata_data").show();
        $("#tr_id_prevision").show();

        }
        if (id==1) {
        // previsionat
        $("#tr_ref").hide();
        $("#tr_data_cheltuiala").hide();
        $("#tr_data_start").hide();
        $("#tr_data_end").hide();
        $("#tr_perioada_days").hide();
        $("#tr_termen_plata_zile").hide();
        $("#tr_termen_plata_data").hide();
        $("#tr_id_prevision").hide();       
        }
        
   
}

var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:450, 
    autowidth: true, 
    datatype: "json",
    colNames:['#','##',"Furnizor","Cheltuiala","Tip Cheltuiala","Cladire","Contract","Suma","TVA","Moneda","Exchange rate","Previsionat","Ref/factura",
    "Data factura","Perioada","Perioada zile","Termen Plata (zile)","Termen Plata data","Legatura<br> previzionat","Anulata" ],
    colModel:[
        {name:'id',index:'id', width:50, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'aprobat',index:'aprobat', width:50, hidden:true,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'id_furnizor',index:'id_furnizor',search: true,hidden: false, editable: true,  editrules: {required: true}, template:llmFurnizor},
        {name:'title',index:'title', search: true,width:200, align:"center",editable:true,formoptions:{ label: "Cheltuiala"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'tip_cheltuiala',index:'tip_cheltuiala',search: true,formoptions:{ label: "Tip Cheltuiala"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select", editrules: {required: true},  editoptions: {dataUrl: urlactions + "?model=combosel&t=tipCheltuiala&def=1",
        dataInit: function (elem) { 
                        setTimeout(function () {
                            var vv = $(elem).val(); 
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
                        }]}},
        {name:'id_building',index:'id_building',search: true, hidden: false, editable: true, editrules: {required: false},template:llmBuilding},
        {name:'id_contract',index:'id_contract',search: true, hidden: false,  editable: true, editrules: {required: false},template:llmContract},
        {name:'suma', index: 'suma', search: true,hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name:'id_tva',index:'id_tva',search: false, hidden: false, editable: true, editrules: {required: true},template:llmVAT},
        {name:'id_moneda',index:'id_moneda',search: true,hidden: false,editable: true, editrules: {required: true},template:llmMoneda},
        {name:'exchange', index: 'exchange',search: false,hidden: false, width: 80, align: "left", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}, editoptions:{defaultValue: 1}},
        {name:'prevision',index:'prevision',search: false,formoptions:{ label: "Previsionat"+mandatorySuffix}, hidden: false,editable:true,template:llmDaNu, editrules: {required: true}, editoptions:{value:"0:Nu;1:Da",
        dataInit: function (elem) {
                        setTimeout(function () {
                            var vv = $(elem).val(); //console.log(vv);
                            previsionat(vv);
                        }, 500);
                        },
        dataEvents: [{
                        type: 'change',
                            fn: function (e) {
                                var v = parseInt($(e.target).val(), 10);
                                previsionat(v);
                            }
                        }]}},
        {name:'ref',index:'ref', search: true,width:200, align:"center",editable:true,formoptions:{ label: "ref/factura"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:false}},
        {name:'data_cheltuiala',index:'data_cheltuiala',search: true,hidden:false, width:100, align:"center",editable:true, editrules: { required: false} ,template:llmDatePickerSearch },
        {name:'data_end',index:'data_end',search: false,hidden:false, editable:true,  editrules: { required: false},template:llmPerioada },
        {name:'perioada_days', index: 'perioada_days',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "integer",editrules:{required:false, edithidden:true}},
        {name:'termen_plata_zile', index: 'termen_plata_zile',search: true, hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "integer", editoptions:{defaultValue: 30}},
        {name:'termen_plata_data',index:'termen_plata_data',search: false,hidden:false,editable:false,editrules:{required:false, edithidden:true},template:llmDatePick},
        {name:'id_prevision',index:'id_prevision',search: false,formoptions:{ label: "Legatura previzionat"+mandatorySuffix}, hidden: false, width: 200, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=prevision&def=1"}, editrules: {required: false}},

       {name:'dell',index:'dell', search: false,hidden:false,width:50,template: "booleanCheckboxFa" }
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
    guiStyle: "bootstrap4",
 rowattr: function (rd) {
   // if (rd.aprobat ==0) { return  {"class": "yellowRowClass"};}
    if (rd.aprobat ==1) { return {"class": "greenRowClass"};}
    if (rd.aprobat ==="2") { return {"class": "redRowClass"};}

    // if (rd.aprobat === "1") { 
    //     return {"class": "myAltRowClass"};
    // }
}

}).jqGrid('navGrid','#panel',
    {
        edit:true, 
        add:true, 
        del:true,
        view:false,
        search: false,
        deltext:"Anuleaza",
        deltitle: "Anuleaza cheltuiala",
        edittext:"Modifica",
        edittitle: "Editeaza cheltuiala",
        addtext:"Adauga",
        addtitle: "Adauga cheltuiala"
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
      {reloadAfterSubmit:true,jqModal:true, closeOnEscape:true,viewPagerButtons:false,
        caption: "Anuleaza",
        msg: "Anuleaza Cheltuiala?", bSubmit: "Anuleaza"}, //del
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

$("#list").jqGrid('filterToolbar', {stringResult: false, searchOnEnter: true,   ignoreCase: true});

jQuery("#list").jqGrid('navButtonAdd', "#panel", {caption: "Bara Cautare", title: "Ascunde bara cautare", buttonicon: 'ui-icon-pin-s',
 onClickButton: function () {
     mygrid[0].toggleToolbar()
 }
});
jQuery("#list").jqGrid('navButtonAdd', "#panel", {caption: "Clear Cautare", title: "Clear Search", buttonicon: 'ui-icon-refresh',
 onClickButton: function () {
     mygrid[0].clearToolbar()
 }
});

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