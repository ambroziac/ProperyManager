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
	height:250, width: 1000,
    datatype: "json",
    colNames:['id','Expense',"Deleted" ],
    colModel:[
        {name:'id',index:'id', width:15, hidden:true,editable:false, editrules:{required:false, edithidden:true}, editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }}, 
        {name:'name',index:'name', width:200, align:"center",editable:true,formoptions:{  elmprefix:"(*)"}, editoptions:{size:"50",maxlength:"25"}},
        // {name:'distribution',index:'distribution', hidden:false,width:100, align:"left",editable:true,edittype:'select', formatter:'select', editoptions:{value:"0:Nu;1:Property Units 1;2:Property Units 2;3:..."}},
        {name:'del',index:'del', hidden:false,template: "booleanCheckboxFa" }
      ],
    pager: '#panel',
    scroll:1, loadonce:false,// aci trece in modu de imi place mie fara paginare
   rowNum:400,
    viewrecords: true,
//    rowList:[10,20,30],
      //viewrecords defines the view the total records from the query in the pager
    //bar. The related tag is: records in xml or json definitions.
    viewrecords: true,
   sortorder: "asc",
    sortname: 'id',
	loadonce:false,
   	mtype: "GET",
	gridview: true,
    shrinkToFit: false,
    hidegrid:false,
    iconSet: "fontAwesome"

});


// jQuery("#list").jqGrid('navGrid','#panel',{del:true,add:true,edit:true, view:true,search:false}, //butoane
// 	  {reloadAfterSubmit:false,checkOnSubmit:true, jqModal:true,viewPagerButtons:false,  closeOnEscape:true, closeAfterEdit:true, bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500}, // edit
// 	  {reloadAfterSubmit:true, jqModal:true,viewPagerButtons:false, closeOnEscape:true, width: 400,clearAfterAdd:true,closeAfterAdd:true, viewPagerButtons:false, bottominfo:"Campurile marcate cu (*) sunt obligatorii" , width: 500 }  , //add
// 	  {reloadAfterSubmit:false,jqModal:true, closeOnEscape:true,viewPagerButtons:false}, //del
// 	  {jqModal:true,closeOnEscape:true},  //search
// 	  {jqModal:true,closeOnEscape:true, width: 500} // view options
// );

jQuery("#list").jqGrid('navGrid','#panel',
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
        bottominfo: "Fields marked with (*) are required", 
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
        bottominfo: "Fields marked with (*) are required", 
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