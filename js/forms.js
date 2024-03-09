
mandatorySuffix="&nbsp;<span class='mystar' style='color:red'>*</span>";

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

function create_datepicker(myObj, def) {
    // creaza un datapicker
    // daca def este
    // 1 for current date
    // 2 for first date
    // 3 for first date of the month
    myObj.datepicker({dateFormat: 'yy-mm-dd'
        , dayNamesMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'], dayNamesShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thr', 'Fri', 'Sat'], monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'], monthNamesShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        showButtonPanel: true, currentText: 'This Month', closeText: 'Close'});
    myObj.width(80);
    if (def == 1) {
        // pune data curenta
        myObj.val(function () {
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
        myObj.val("1980-01-01");
    }
    if (def == 3) {
        myObj.val(function () {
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
