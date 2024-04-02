// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
// create_filter_del($("#filters")); 


create_datepicker($("#filters"),1,'data contract valabil') ;    
create_filter_Button($("#filters")); 

var mygrid = jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:150, 
    autowidth: true, 
    datatype: "json",
    colNames:['#','Contract Name','Client','Cladire','Surface<br> Inchiriata/m<sup>2</sup>','Parcare <br>Inchiriata/buc','Alte suprafete<br>Inchiriate','Chrie m<sup>2</sup>','Chirie <br>Parcare',
            'Chirie m<sup>2</sup> <br>alte suprafete',"Moneda",'Service<br>Charge','Data start','Data end','Perioada<br>(luni)','Perioada<br>(zile)', 'Optiune iesire','Move In Date','Luni gratis','Comision<br> agent',
            'Garantie<br> (Luni)',"Id Ajustare","Anulat","#" ],
    colModel:[
        {name:'id',index:'id', width:50,search: true,  hidden:false,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'name',index:'name', width:200, align:"center",search: true,editable:true,formoptions:{ label: "Nume contract"+mandatorySuffix}, editoptions:{size:"50",maxlength:"25"},editrules:{required:true}},
        {name:'id_client',index:'id_client',search: true,formoptions:{ label: "Client"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=client&def=1"}, editrules: {required: true}},
        {name:'id_building',index:'id_building',search: true,formoptions:{ label: "Cladire"+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=building&def=1"}, editrules: {required: true}},
        {name: 'm2_leased', index: 'm2_leased', search: false,hidden: false, width: 100, align: "right", sorttype: "integer",editable:true, formatter: "number"},
        {name: 'parking_leased', index: 'parking_leased',search: false, hidden: false, width: 100, align: "right", sorttype: "integer", editable:true,formatter: "number",editrules: {required: true}},
        {name: 'm2_alte_leased', index: 'm2_alte_leased',search: false, hidden: false, width: 100, align: "right", sorttype: "integer", editable:true,formatter: "number",editrules: {required: true}},

        {name: 'chirie_surface', index: 'chirie_surface',search: false, hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'chirie_parcare', index: 'chirie_parcare', search: false,hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name: 'chirie_alte', index: 'chirie_alte',search: false, hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},
        {name:'id_moneda',index:'id_moneda',search: false,formoptions:{ label: "Moneda "+mandatorySuffix}, hidden: false, width: 100, align: "right", editable: true, edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=moneda&def=1"}, editrules: {required: true}},
        {name: 'service_charge', index: 'service_charge',search: false, hidden: false, width: 80, align: "right", sorttype: "float",editable:true, formatter: "number",editrules: {required: true}},

        {name:'start_date',index:'start_date',search: true,hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name:'end_date',index:'end_date',search: false,hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name: 'months', index: 'months',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "number",editrules:{required:false, edithidden:true}},
        {name: 'days', index: 'days',search: false, hidden: false, width: 80, align: "right", sorttype: "integer", formatter: "number",editrules:{required:false, edithidden:true}},
        {name:'option_date',index:'option_date',search: false,hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name:'movein_date',index:'movein_date',search: false,hidden:false, width:100, align:"center",editable:true, editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},   editrules: { required: true} },
        {name: 'discount_months', index: 'discount_months', search: false,hidden: false, width: 80, align: "right",editable:true, sorttype: "integer", formatter: "number",editrules: {required: true}},
        {name: 'agent_months', index: 'agent_months', search: false,hidden: false, width: 80, align: "right", editable:true,editable:true,sorttype: "integer", formatter: "number",editrules: {required: true}},
        {name: 'garantie_months', index: 'garantie_months',search: false, hidden: false, width: 80, align: "right",editable:true, sorttype: "integer", formatter: "number",editrules: {required: true}},
        {name:'id_ajustare',index:'id_ajustare',search: false, width:100, hidden:true,editable:true, editrules:{required:false, edithidden:false}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 

       {name:'dell',index:'dell',search: false, hidden:false,width:50,template: "booleanCheckboxFa" },
       {name:'id_cBuilding',index:'id_cBuilding', width:50,search: true,  hidden:true,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}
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
    onSelectRow:function(id){
        var gsr = jQuery("#list").jqGrid('getGridParam', 'selrow');
        if (gsr) {console.log('22');
            var exp_nr = $('#list').getCell(gsr, 'id');
            var iDays = $('#list').getCell(gsr, 'days');
            var dstart = $('#list').getCell(gsr, 'start_date');
            var dend = $('#list').getCell(gsr, 'end_date');
            var idBuilding = $('#list').getCell(gsr, 'id_cBuilding');
            var id1 = $('#list').getCell(gsr, 'm2_leased');
            var id2 = $('#list').getCell(gsr, 'parking_leased');
            var id3 = $('#list').getCell(gsr, 'm2_alte_leased');
            
            var dtDate= $("#dataPick").val();

            console.log(exp_nr+id);
            $('#details').html("Hi");
            $.post('modules/raport_contracte/module.php', {t:2, id_contract:id,days:iDays,end_date:dend,start_date:dstart,currDate:dtDate,id_building:idBuilding,d1:id1,d2:id2,d3:id3}, function(data) {  
              //    $('#detalii').append(data);
                  $('#details').html(data);
                });

        }
    },

}).jqGrid('navGrid','#panel',
    {
        edit:false, 
        add:false, 
        del:false,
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
      var tip= $("#dataPick").val();
  jQuery("#list").jqGrid('setGridParam',{url:surl+"&del=1&ladata="+tip});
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