// We use a document ready jquery function.
var lastsel;
var mid;
var surl=urlphp+'?t=1';
create_filter_Lable($("#filters")); 
// create_datepicker($("#filters"),1,'data contract valabil') ;   
create_datepickerMMYY( $("#filters"), 3,"Luna:") ; 

create_filter_Button($("#filters")); 
jQuery("#list").jqGrid({
    url:surl,
	editurl: surl,
	height:350, 
    autowidth: true, 
    autoencode:false,
    datatype: "json",
    colNames:['#',"Contract","Client","Building","Chirie","SC", "Utilitati","Ajustari","Garantie" ],
    colModel:[
        {name:'id',index:'id', width:80, hidden:false,editable:false }, 
        {name:'contract',index:'contract', width:100, align:"left"},
        {name:'client',index:'client',width:100,  align:"center"},
        {name:'building',index:'building',width:100,  align:"center"},
        {name:'chirie',index:'chirie',width:200,hidden:false, align:"left",},
        {name:'sc',index:'sc',width:200,hidden:false, align:"left",},
        {name:'util',index:'util',width:200,hidden:false, align:"left",},
        {name:'ajustari',index:'ajustari',width:200,hidden:false, align:"left",},
        {name:'garantie',index:'garantie',width:200,hidden:false, align:"left",}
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
      var dateRef= $("#dataPickMMYY").val(); 
     
      $("#list").jqGrid('setGridParam',{datatype:'json'});
  jQuery("#list").jqGrid('setGridParam',{url:surl+"&month="+dateRef});

//       var tip= $("#del").val();
//    // alert(tip);
//   jQuery("#list").jqGrid('setGridParam',{url:surl+"&del="+tip});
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