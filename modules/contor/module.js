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
        let rowA = $("#tr_id_contractApa");
        let rowE = $("#tr_id_contractEle");
        rowA.css("display", "table-row");
        rowE.css("display", "none");
        rowA.css("visibility", "visible").find("td").css("visibility", "visible");
        rowE.css("visibility", "hidden").find("td").css("visibility", "hidden");
        
        
        }
        if (id==1) {
        let rowE = $("#tr_id_contractApa");
        let rowA = $("#tr_id_contractEle");
        rowA.css("visibility", "visible").find("td").css("visibility", "visible");
        rowE.css("visibility", "hidden").find("td").css("visibility", "hidden");
        rowA.css("display", "table-row");
        rowE.css("display", "none");

    }
        
   
}

var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:450, 
    autowidth: true, 
    datatype: "json",
    colNames:['#',"Tip Cheltuiala","Contract A","Contract E","Contract","Contor","Perioada","Perioada zile","Anulata" ],
    colModel:[
        {name:'id',index:'id', width:50, hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'tip',index:'tip', search: true,width:200, align:"left",editable:true,formoptions:{ label: "Tip"+mandatorySuffix}, editrules:{required:true},width: 100, align: "right", edittype: "select", formatter:'select',  editoptions:{value:"0:Apa;1:electricitate",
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
        {name:'id_contractApa',index:'id_contractApa',search: true,hidden: true, editable: true,  editrules: {required: true}, template:llmContractApa},
        {name:'id_contractEle',index:'id_contractEle',search: true,hidden: true, editable: true,  editrules: {required: true}, template:llmContractEle},
        {name:'contract',index:'contract',search: true,hidden: false, editable: false, width: 280, align: "left"},

        {name:'contor', index: 'contor', search: true,hidden: false, width: 80, align: "right", sorttype: "integer",editable:true, formatter: "number",formoptions:{ label: "Contor"+mandatorySuffix},editrules: {required: true}},

        {name:'data_end',index:'data_end',search: false,hidden:false, editable:true,  editrules: { required: false},template:llmPerioada },
        {name:'perioada_days', index: 'perioada_days',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "integer",editrules:{required:false, edithidden:true}},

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
    guiStyle: "bootstrap4"

}).jqGrid('navGrid','#panel',
    {
        edit:true, 
        add:true, 
        del:true,
        view:false,
        search: false,
        deltext:"Anuleaza",
        deltitle: "Anuleaza masuratoare",
        edittext:"Modifica",
        edittitle: "Editeaza masuratoare",
        addtext:"Adauga",
        addtitle: "Adauga masuratoare"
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
        msg: "Anuleaza masuratoare?", bSubmit: "Anuleaza"}, //del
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