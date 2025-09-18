
var mandatorySuffix="&nbsp;<span class='mystar' style='color:red'>*</span>";
var llmContract= {formoptions:{ label: "Contract"+mandatorySuffix},  width: 200, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=contractEX&def=1"}};
var llmContractApa= {formoptions:{ label: "Contract"+mandatorySuffix},  width: 200, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=contractEX&def=2"}};
var llmContractEle= {formoptions:{ label: "Contract"+mandatorySuffix},  width: 200, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=contractEX&def=3"}};

var llmFurnizor={formoptions:{ label: "Furnizor"+mandatorySuffix}, width: 120, align: "right", edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=furnizor&def=1"}};
var llmBuilding={formoptions:{ label: "Cladire"+mandatorySuffix},  width: 100, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=building&def=1"}};
var llmVAT={formoptions:{ label: "TVA "+mandatorySuffix}, width: 100, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=tva&def=1"}};
var llmMoneda={formoptions:{ label: "Moneda "+mandatorySuffix},  width: 80, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=moneda&def=1"}};
// var llmMonedaDisabled={formoptions:{ label: "Moneda "+mandatorySuffix},  width: 80, align: "right",  edittype: "select",  editoptions: {dataUrl: urlactions + "?model=combosel&t=moneda&def=1"}, dataInit: function (element) {$(element).prop("disabled", true);}};
var llmMonedaDisabled={formoptions:{ label: "Moneda "+mandatorySuffix},  width: 80, edittype: "select", editrules: {required: false, edithidden: true}, editoptions: {dataUrl: urlactions + "?model=combosel&t=moneda&def=1" , dataInit: function (element) {$(element).prop("disabled", true);}}};

var llmDaNu={  width: 100, align: "right", edittype: "select",  formatter:'select', editoptions:{value:"0:Nu;1:Da"}};
var llmDatePick={ width:100, align:"center",editoptions: { size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}}};
var llmApproval={width: 100, align: "right",edittype:'select', formatter:'select', editoptions:{value:"0:Pending;1:Aprobat;2:Reject"},
cellattr: function(rowId, val, rawObject) {
    if (val==0) { return " bgcolor= 'yellow'";}
    if (val==1) { return " bgcolor= 'lightgreen'";}
    if (val==2) { return " bgcolor= 'lightcoral'";}
}};
var llmPerioada={ width:200, align:"center",formoptions:{ label: "Perioada"+mandatorySuffix}, editoptions: { edithidden:false, size: 20, maxlengh: 20,          
    dataInit : function (elem) {
       $(elem).daterangepicker({ 
           locale: {
               format: 'YYYY-MM-DD'
             },
           dateFormat:'YYYY-MM-DD', 
            onClose: function(event) {
                // $('#list').trigger("reloadGrid",[{page:1}]);
            }
       });
}  
   }, };

var llmDatePickerSearch={ width:100, align:"center", editoptions: { edithidden:false, size: 20, maxlengh: 20, dataInit: function(element) {$(element).datepicker({dateFormat:'yy-mm-dd'})}},
   searchoptions: {
       sopt: ['eq'],
       dataInit: function (elem) {
           $(elem).datepicker({
               dateFormat:'yy-mm-dd',
               changeYear: true,
               changeMonth: true,
               onSelect: function (dateText, inst) {
                   setTimeout(function () {
                      mygrid[0].triggerToolbar();
                   }, 50);
               }
           });
       }
   }};


   var llmInvoiceNotes= { search: false,width:400, align:"left",editable:true,formoptions:{ label: "Nota"},editoptions: {rows:"16",cols:"250"},editrules:{required:true},edittype:"textarea", wrap:"on", editoptions:{ dataInit: function(element) { $(element).attr("readonly", "readonly"); } }};


function create_daterange(myObj) {
    myObj.daterangepicker({dateFormat: 'yy-mm-dd', closeOnSelect: true, arrows: false,
        presets: {specificDate: 'O zi', allDatesBefore: 'Inainte de data', allDatesAfter: 'Dupa data', dateRange: 'Perioada'}
        , presetRanges: [{text: 'Azi', dateStart: 'Today', dateEnd: 'Today'},
            {text: 'Ultimele 2 zile', dateStart: '-1 days', dateEnd: 'Today'},
            {text: 'Ultimele 3 zile', dateStart: '-2 days', dateEnd: 'Today'},
            {text: 'Ultimele 7 zile', dateStart: '-7 days', dateEnd: 'Today'},
            {text: 'De la inceputul saptamanii', dateStart: 'mon', dateEnd: 'Today'},
            {text: 'De la inceputul lunii', dateStart: '1', dateEnd: 'Today'},
            {text: 'De la inceputul anului', dateStart: '1 jan', dateEnd: 'Today'}]
        , rangeStartTitle: 'Data inceput',
        rangeEndTitle: 'Data sfarsit',
        nextLinkText: 'Urmatoarea zi',
        prevLinkText: 'O zi in urma',
        doneButtonText: 'Inchide', rangeSplitter: '-',
        onClose: function () {
            onchange();
        },
        onChange: function () {
            onchange();
        }}
    ).val(function () {
        var currentTime = new Date();
        var month = parseInt(currentTime.getMonth() + 1);
        month = month <= 9 ? "0" + month : month;
        var day = currentTime.getDate();
        day = day <= 9 ? "0" + day : day;
        var year = currentTime.getFullYear();
        return year + "-" + month + "-" + day;
    });

}

function createDaterange(myObj, fctOnclose, fctOnChange) {
    lt = "Luna trecuta [<b>" + Date.parse('1 month ago').toString('MMMM') + "</b>]";
    lt2 = "Doua luni in urma [<b>" + Date.parse('2 month ago').toString('MMMM') + "</b>]";
    myObj.daterangepicker({dateFormat: 'yy-mm-dd', closeOnSelect: true, arrows: false,
        presets: {specificDate: 'O zi', allDatesBefore: 'Inainte de data', allDatesAfter: 'Dupa data', dateRange: 'Perioada'}
        , presetRanges: [{text: 'Azi', dateStart: 'Today', dateEnd: 'Today'},
            {text: 'Ultimele 2 zile', dateStart: '-1 days', dateEnd: 'Today'},
            {text: 'Ultimele 3 zile', dateStart: '-2 days', dateEnd: 'Today'},
            {text: 'Ultimele 7 zile', dateStart: '-7 days', dateEnd: 'Today'},
            {text: 'De la inceputul saptamanii', dateStart: 'mon', dateEnd: 'Today'},
            {text: 'De la inceputul lunii', dateStart: '1', dateEnd: 'Today'},
            {text: 'De la inceputul anului', dateStart: '1 jan', dateEnd: 'Today'},
            {text: lt, dateStart: function () {
                    return Date.parse('1 month ago').moveToFirstDayOfMonth();
                }, dateEnd: function () {
                    return Date.parse('1 month ago').moveToLastDayOfMonth();
                }},
            {text: lt2, dateStart: function () {
                    return Date.parse('2 month ago').moveToFirstDayOfMonth();
                }, dateEnd: function () {
                    return Date.parse('2 month ago').moveToLastDayOfMonth();
                }},
            {text: 'Saptamana trecuta', dateStart: function () {
                    return Date.parse('-7 days').last().monday();
                }, dateEnd: function () {
                    return Date.parse('last sunday');
                }},
        ]
        , rangeStartTitle: 'Data inceput',
        rangeEndTitle: 'Data sfarsit',
        nextLinkText: 'Urmatoarea zi',
        prevLinkText: 'O zi in urma',
        doneButtonText: 'Inchide', rangeSplitter: '-',
        onClose: fctOnclose,
        onChange: fctOnChange}
    ).val(function () {
        var currentTime = new Date();
        var month = parseInt(currentTime.getMonth() + 1);
        month = month <= 9 ? "0" + month : month;
        var day = currentTime.getDate();
        day = day <= 9 ? "0" + day : day;
        var year = currentTime.getFullYear();
        return year + "-" + month + "-" + day;
    }).css("width", "170");

}

function create_datepicker(myObj, def,slabel) {
    // creaza un datapicker
    // daca def este
    // 1 for current date
    // 2 for first date
    // 3 for first date of the month

    myObj.append(' <label for="dataPick">'+slabel+'</label><br>  <input class="form-control selectDel" id="dataPick" type="text" /> '); 
    $("#dataPick").datepicker({dateFormat: 'yy-mm-dd'
        , dayNamesMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'], dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thr', 'Fri', 'Sat'], monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'], monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        showButtonPanel: true, currentText: 'This Month', closeText: 'Close'});
        $("#dataPick").width(80);
    if (def == 1) {
        // pune data curenta
        $("#dataPick").val(function () {
            var currentTime = new Date();
            var month = parseInt(currentTime.getMonth() + 1);
            month = month <= 9 ? "0" + month : month;
            var day = currentTime.getDate();
            day = day <= 9 ? "0" + day : day;
            var year = currentTime.getFullYear();
            return year + "-" + month + "-" + day;
        });
    }
    if (def == 2) {
        // pune data cea mai veche
        $("#dataPick").val("1980-01-01");
    }
    if (def == 3) {
        $("#dataPick").val(function () {
            var currentTime = new Date();
            var month = parseInt(currentTime.getMonth() + 1);
            month = month <= 9 ? "0" + month : month;
            var day = currentTime.getDate();
            day = day <= 9 ? "0" + day : day;
            var year = currentTime.getFullYear();
            return year + "-" + month + "-01";
        });
    }

}

function create_datepickerMMYY(myObj, def,slabel) {
    // creaza un datapicker
    // daca def este
    // 1 for current date
    // 2 for first date
    // 3 for first date of the month
    var today=new Date();

    myObj.append(' <label class="selectDel" for="dataPickMMYY">'+slabel+'</label><br>  <input class="form-control selectDel date-pickerMMYY" id="dataPickMMYY" type="text" /> '); 
    $("#dataPickMMYY").datepicker({ dateFormat: 'mm-yy',maxDate: "+1y"
        , dayNamesMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'], dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thr', 'Fri', 'Sat']
        , monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
        , monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        showButtonPanel: true, currentText: 'Luna curenta', closeText: 'OK'})
        
    .datepicker("option", "changeMonth", true)
    .datepicker("option", "changeYear", true)
    .datepicker("option", "showButtonPanel", true)
    .datepicker("option", "onClose", function(e){
         var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
         var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
         $(this).datepicker("setDate",new Date(year,month,1));
});
        
        $("#dataPickMMYY").width(80);
        // $("#dataPickMMYY").val($.datepicker.formatDate('MM yy', new Date(year, month, 1)));
        $(".date-pickerMMYY").focus(function () {
            $(".ui-datepicker-calendar").hide();
            $("#ui-datepicker-div").position({
                my: "center top",
                at: "center bottom",
                of: $(this)
            });
        });

       
    if (def == 1) {
        // pune data curenta
        $("#dataPickMMYY").datepicker("setDate", new Date(today.getFullYear(), today.getMonth(), today.getDay())) ;
    }
    // if (def == 2) {
    //     // pune data cea mai veche
    //     $("#dataPick").val("1980-01-01");
    // }
    if (def == 3) {
        $("#dataPickMMYY").datepicker("setDate", new Date(today.getFullYear(), today.getMonth(),1)) ;
    }

}

function create_year(myObj) {
    for (i = new Date().getFullYear(); i > 2000; i--)
    {
        myObj.append($('<option />').val(i).html(i));
    }

}

function create_year_nimic(myObj) {
    myObj.append($('<option />').val(0).html('-nimic-'));

    for (i = new Date().getFullYear(); i > 2000; i--)
    {
        myObj.append($('<option />').val(i).html(i));
    }
}


function create_filter_del(myObj){
    myObj.append('\
        <select id="del" class="form-control selectDel">\
          <option selected="selected" value="1">only Active</option>\
          <option value="2">only Deleted</option>\
          <option value="3">All</option>\
        </select>\
'
    );   
}

function create_H1_text(myObj,text){
    myObj.append('<h1>'+text+'</h1>');   
}
function create_H2_text(myObj,text){
    myObj.append('<h2>'+text+'</h2>');   
}
function create_H3_text(myObj,text){
    myObj.append('<h3>'+text+'</h3>');   
}

function create_filter_anulat(myObj){
    myObj.append('\
        <select id="del" class="form-control selectDel">\
          <option selected="selected" value="1">doar neanulate</option>\
          <option value="2">doar anulate</option>\
          <option value="3">toate</option>\
        </select>\
'
    );   
}

function create_filter_Lable(myObj){
    myObj.append('\
    <strong class="ui-jqgrid-sortable">Filters:</strong>');
}

function create_filter_Button(myObj){
    myObj.append('\
        <input type="button" id="afisare" value="Apply" src="#" class="fm-button btn btn-outline-secondary fm-button-icon-left active"/>\
        '
    );   
    insert_filter_button_js(myObj);
}

function insert_filter_button_js(myObj){
var txt = '\
jQuery("#afisare").button({\
      icons: {\
        primary: "ui-icon-refresh"\
      }\
    }).click(function(e) {\
        e.preventDefault();  \
        onchange();\
    });\
';
var scr = document.createElement("script");
scr.type= "text/javascript";

// We have to use .text for IE, .textContent for standards compliance.
if ("textContent" in scr)
    scr.textContent = txt;
else
    scr.text = txt;

// Finally, insert the script element into the div
myObj.append(scr);
}

// create select with customers with invoices
function create_customers_F(myObj) {
    $.post(urlactions, {model: 'combosel', t: 'clientI'}, function (data) {
        myObj.append(data);
        return 'true';
    });
}