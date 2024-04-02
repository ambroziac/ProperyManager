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
    colNames:['#',"Furnizor","Tip Cheltuiala","Serviciu","Cost","Perioada","Suma/Luna (aprox)","Moneda","TVA","Cota","Contact Name",
    "Contact email","Contact Tel","Note","Anulata" ],
    colModel:[
        {name:'id',index:'id', width:50, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'id_furnizor',index:'id_furnizor',search: false,hidden: false, editable: true,  editrules: {required: true}, template:llmFurnizor},
        {name:'id_tip_cheltuiala',index:'id_tip_cheltuiala',search: true,formoptions:{ label: "Tip Cheltuiala"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select", editrules: {required: true},  editoptions: {dataUrl: urlactions + "?model=combosel&t=tipCheltuiala&def=1"}},
        {name:'serviciu',index:'serviciu', search: true,width:200, align:"center",editable:true,formoptions:{ label: "Serviciu"+mandatorySuffix}, editoptions:{size:"50",maxlength:"250"},editrules:{required:true}},
        {name:'cost',index:'cost', search: true,width:200, align:"center",editable:true,formoptions:{ label: "Detalii cost"+mandatorySuffix}, editoptions:{size:"50",maxlength:"250"},editrules:{required:true}},
        {name:'data_end',index:'data_end',search: false,hidden:false, editable:true,  editrules: { required: false},template:llmPerioada },
        {name:'suma', index: 'suma', search: true,hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name:'id_moneda',index:'id_moneda',search: true,hidden: false,editable: true, editrules: {required: true},template:llmMoneda},
        {name:'id_tva',index:'id_tva',search: false, hidden: false, editable: true, editrules: {required: true},template:llmVAT},
        {name:'cota', index: 'cota', search: false,hidden: true, width: 80, align: "right", sorttype: "float",editable:false, formatter: "number",editrules: {required: true}},
        {name:'contact_name',index:'contact_name', search: true,width:200, align:"center",editable:true,formoptions:{ label: "contact_name"+mandatorySuffix}, editoptions:{size:"50",maxlength:"250"},editrules:{required:false}},
        {name:'contact_email',index:'contact_email', search: true,width:200, align:"center",editable:true,formoptions:{ label: "contact_email"+mandatorySuffix}, editoptions:{size:"50",maxlength:"250"},editrules:{required:false,email:true}},
        {name:'contact_phone',index:'contact_phone', search: true,width:200, align:"center",editable:true,formoptions:{ label: "contact_phone"+mandatorySuffix}, editoptions:{size:"50",maxlength:"250"},editrules:{required:false}},
        {name:'notes',index:'notes', search: true,width:200, align:"center",editable:true,formoptions:{ label: "Nota"+mandatorySuffix},editoptions: {rows:"2",cols:"50"},editrules:{required:true},edittype:"textarea", wrap:"on"},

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
        deltitle: "Anuleaza Contract",
        edittext:"Modifica",
        edittitle: "Editeaza Contract",
        addtext:"Adauga",
        addtitle: "Adauga Contract"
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
        top: "35", 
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
        top: "35", 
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