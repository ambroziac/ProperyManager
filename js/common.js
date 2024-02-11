//
// $.widget( "custom.catcomplete", $.ui.autocomplete, {
//		_renderMenu: function( ul, items ) {
//			var self = this,
//				currentCategory = "";
//			$.each( items, function( index, item ) {
//				if ( item.category != currentCategory ) {
//					ul.append( "<li class='ui-autocomplete-category'>" + item.category + "</li>" );
//					currentCategory = item.category;
//				}
//				self._renderItem( ul, item );
//			});
//		}
//	});
//        

$.widget("custom.catcomplete", $.ui.autocomplete, {
    _renderMenu: function (ul, items) {
        var that = this,
                currentCategory = "";
        $.each(items, function (index, item) {
            if (item.category != currentCategory) {
                ul.append("<li class='ui-autocomplete-category'>" + item.category + "</li>");
                currentCategory = item.category;
            }
            that._renderItemData(ul, item);
        });
    }
});

currencyFormat = '{decimalSeparator:".", thousandsSeparator: ",", decimalPlaces: 2}';



paramButtonGrid = {
    viewPagerButtons: false,
    recreateForm: true,
    width: 500,
    closeAfterAdd: true,
    closeAfterEdit: true,
    beforeSubmit: function (postdata, formid) {
        showSave();
        return [true, ' ok'];
    },
    afterSubmit: function (response, postdata) {
        ;
        hideStatusBox();
        return [true, "message", '']
    },
    errorTextFormat: function (data) {
        showError();
        setTimeout(hideStatusBox(), 1000);
        return '<span class="ui-icon ui-icon-alert" style="float: left; margin-right: .3em;"></span>' + "<strong>Erori:<strong></br><span> " + data.statusText + "</span>";
    }
};

function showSave() {
    $("#save").dialog({
        modal: true, dialogClass: 'save-step'
    });
    $("#save h1").html("Salveaza...");
    $("#save").dialog("enable");
}

function showError() {
    $("#save").dialog({
        modal: true, dialogClass: 'loading-step'
    });
    $("#save h1").html("Eroare...");
    $("#save").dialog("enable");
}

function showLoad() {
    $("#save").dialog({
        modal: true, dialogClass: 'loading-step'
    });
    $("#save h1").html("Loading...");
    $("#save").dialog("enable");
}

function hideStatusBox() {
    $("#save").dialog("close");
}


function online() {
    $.post(urlactions, {model: 'test'}, function (data) {
        if (data == 0) {
            window.location.reload();
        }
    });
    return 'ok';
}

function getCheltuieliAuto(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'che_auto'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}

function select2(sdiv,func) {
sdiv.select2({
    width: '200px',
    ajax: {
        url: urlactionsS + '?model=select2&func='+func,
        dataType: 'json',
        delay: 20,
        data: function (params) {
            return {
                term: params.term // search term
            };
        },
        processResults: function (data) {
            // parse the results into the format expected by Select2.
            // since we are using custom formatting functions we do not need to
            // alter the remote JSON data
            return {
                results: data
            };
        },
        cache: true
    },
    minimumInputLength: 2
});
}

function getCheltuieliAutoTot(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'che_auto_nimic'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}

function getCheltuieliFlota(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'che_flota'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}


function getFlota(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'flota'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getFlotaAuto(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'flotaAuto'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getFlotanimic(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'flotanimic', cond: 'flotanimic'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getmyFlotanimic(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'myflota', cond: 'myflota'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getmyFlotanimicVirt(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'myflotaVirt', cond: 'myflotaVirt'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getTargets(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'targets2', cond: 'targets2'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}


function getSoferi(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'soferi'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getSoferiCP(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'sofer_cp', cond: 'sofer_cp'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getCompany(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'company'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}


function getFlotaBtnToate(sdiv) {
    $.post(urlactions, {model: 'radiobtn', t: 'flota', nimic: 'Toate Flotele'}, function (data) {
        $('#' + sdiv).append(data);
        $('#' + sdiv).buttonset();
        //  $('#'+sdiv+' input[type=radio]').live('change', function() { alert('wtf'); });
        return 'true';
    });
}

function getFlotaBtn(sdiv) {
    $.post(urlactions, {model: 'radiobtn', t: 'flota'}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}

function getMyFlotaBtn(sdiv) {
    $.post(urlactions, {model: 'radiobtn', t: 'myflota', nimic: "Toate"}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}

function getMyFlotaBtn(sdiv) {
    $.post(urlactions, {model: 'radiobtn', t: 'myflota', nimic: "Toate"}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}



function getMyContractBtn(sdiv, sdatas, sdatae, sidcomp) {
    $.post(urlactions, {model: 'radiobtn', t: 'myContracts', datas: sdatas, datae: sdatae, idcomp: sidcomp}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}

function getMyClientBtn(sdiv, sdatas, sdatae, sidcomp) {
    $.post(urlactions, {model: 'radiobtn', t: 'myClients', datas: sdatas, datae: sdatae, idcomp: sidcomp}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}
function getMyClientCombo(sdiv, sdatas, sdatae, sidcomp) {
    $.post(urlactions, {model: 'combo', t: 'myClients', datas: sdatas, datae: sdatae, idcomp: sidcomp}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}

function getMyFlotaBtnOnly(sdiv) {
    $.post(urlactions, {model: 'radiobtn', t: 'myflota', nimic: "0"}, function (data) {
        //$('#'+sdiv).append(data);
        $('#' + sdiv).html(data);
        $('#' + sdiv).buttonset();
        $('#' + sdiv + ' input[type=radio]')[0].checked = true;
        $('#' + sdiv).buttonset("refresh");
        return 'true';
    });
}


function getAuto(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'auto'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getAutoWithSoldInfo(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'autoWithSoldInfo'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getAutoTot(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'auto_nimic'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getClienti2(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'client'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getClienti(sdiv, def) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'client2', cond: 'client', def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getFlotaC(sdiv, def,ldiv) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'flotac', cond: ldiv, def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getFlotaVenit(sdiv, def,ldiv) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'flotaVenit', cond: ldiv, def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getFlotaCurse(sdiv, def,ldiv) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'flotaCurse', cond: ldiv, def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getTipCheT(sdiv, def,ldiv) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'tipchet', cond: ldiv, def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getReservedInvoices(sdiv, iClient, def) {
    def = typeof def !== 'undefined' ? def : 0;
    iClient = typeof def !== 'undefined' ? iClient : 0;
    $.post(urlactions, {model: 'combosel', t: 'reservedInvoices', cond: iClient, def: def}, function (data) {
        $('#' + sdiv).html(data);
        return 'true';
    });
}
function getClientiWithToti(sdiv, def) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'client2tot', cond: 'client', def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getContractPraguri(sdiv, def, callback) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'contractpraguri', cond: 'client', def: def}, function (data) {
        $('#' + sdiv).append(data);
        if (typeof callback !== 'undefined') {
            callback;
        }
        return 'true';
    });
}

function getContractRegularizare(sdiv, def, callback) {
    def = typeof def !== 'undefined' ? def : 0;
    $.post(urlactions, {model: 'combosel', t: 'contractpragurireg', cond: 'client', def: def}, function (data) {
        $('#' + sdiv).append(data);
        if (typeof callback !== 'undefined') {
            callback;
        }
        return 'true';
    });
}

function getTermenPlata(sdiv, def) {
    def = typeof def !== 'undefined' ? def : 1;
    $.post(urlactions, {model: 'combosel', t: 'termenplata2', def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}
function getVAT(sdiv, def) { //"?model=combosel&t=tva&def=1"
    def = typeof def !== 'undefined' ? def : 1;
    $.post(urlactions, {model: 'combosel', t: 'tva2', def: def}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}



function getFurnizori(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'furnizor2', cond: 'furnizor'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}

function getIntermediereFurnizori(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'intermediereFurnizori', cond: 'furnizor'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}


function getAutoStatus(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'hist_type'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}
function getAutoCat(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'auto_cat'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}

function getVIN(txt) {
    a = "inexistent" + txt;
    $.post(urlactions, {model: 'get', t: 'getVin', vin: txt}, function (data) {
        a = data;
        alert(a);
    });
    return a;
}

function getVINfc(txt, fc) {
    a = "inexistent" + txt;
    $.post(urlactions, {model: 'get', t: 'getautoVIN', vin: txt}, function (data) {
        a = data;
        //eval(fc);
        fc(a);
    });
    return a;
}

// get invoice notes
function getInvoiceNotes(sdiv, callback) {
    $.post(urlactions, {model: 'accordion', t: 'invoicenotes'}, function (data) {
        $('#' + sdiv).html(data).accordion('destroy').accordion({
            heightStyle: "content",
            active: parseInt(window.activeInv)
        });
        callback();
    });

    return 'ok';
}

//grit cell formater
function tipLoadUnload(cellvalue, options, rowObject)
{
    var cellvalue = JSON.parse(cellvalue);
    //alert (cellvalue.pos);
    if (cellvalue.type == 1) {
        var typeC = "Descarcare";
        var ico='minus';
    }
    else {
        var typeC = "Incarcare";
        var ico='plus'
    }
    str = 'Eroare';
    fin='';
    if (cellvalue.pos >= 80) {
        fin='Finala';
    }
    str = '<span class="ui-icon  ui-icon-circle-'+ico+'">&nbsp;</span>' + typeC + ' ' +fin+'';
    return str;
}

function booleanformatter(cellvalue, options, rowObject)
{
    //  alert (cellvalue);
    if (cellvalue == 1) {
        var str = 'Da';
    }
    else {
        var str = 'Nu';
    }
    return str;
}

function typeContractFormatter(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case '0':
            var str = "Fara praguri";
            break;
        case '1':
            var str = "Praguri/Luna";
            break;
        case '2':
            var str = "Praguri/zi";
            break;
        case '3':
            var str = "Praguri/saptamana";
            break;
        case '4':
            var str = "Praguri/sapt/luna";
            break;
        default:
            var str = "Eroare";
    }
    return str;
}

function typeContractUnFormatter(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case "Fara praguri":
            var str = 0;
            break;
        case "Praguri/Luna":
            var str = 1;
            break;
        case "Praguri/zi":
            var str = 2;
            break;
        case "Praguri/saptamana":
            var str = 3;
            break;
        case "Praguri/sapt/luna":
            var str = 4;
            break;
        default:
            var str = "0";
    }
    return str;
}


function formatterDateFactura(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case '0':
            var str = "Comenzi";
            break;
        case '1':
            var str = "Contract";
            break;
        case '2':
            var str = "error";
            break;
        default:
            var str = "error";
    }
    return str;
}

function unformatterDateFactura(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case "Comenzi":
            var str = 0;
            break;
        case "Contract":
            var str = 1;
            break;
        default:
            var str = "0";
    }
    return str;
}

function formatterCombitur(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case '0':
            var str = "Nu";
            break;
        case '1':
            var str = "Combitu";
            break;
        case '2':
            var str = "Max Km";
            break;
        case '3':
            var str = "Combitur sau Max Km";
            break;
        case '4':
            var str = "Combitur sau Destinatie Finala";
            break;
        default:
            var str = "error";
    }
    return str;
}

function unformatterCombitur(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case "Nu":
            var str = 0;
            break;
        case "Combitur":
            var str = 1;
            break;
        case "Max Km":
            var str = 2;
            break;
        case "Combitur sau Max Km":
            var str = 3;
            break;
        case "Combitur sau Destinatie Finala":
            var str = 4;
            break;
        default:
            var str = "0";
    }
    return str;
}



function formatterRegularizare(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case '0':
            var str = "Nu";
            break;
        case '1':
            var str = "% la tarif";
            break;
        case '2':
            var str = "Tarif";
            break;
        case '3':
            var str = "Praguri tarif";
            break;
            default:
            var str = "error";
    }
    return str;
}

function unformatterRegularizare(cellvalue, options, rowObject)
{
    switch (cellvalue) {
        case "Nu":
            var str = 0;
            break;
        case "% la tarif":
            var str = 1;
            break;
        case "Tarif":
            var str = 2;
            break;
        case "Praguri tarif":
            var str = 3;
            break;
        default:
            var str = "0";
    }
    return str;
}



function Monthformatter(cellvalue, options, rowObject)
{
    var luni = new Array("", "Ianuarie", "Februarie", "Martie", "Aprilie", "Mai", "Iunie", "Iulie", "August", "Septembrie", "Octombrie", "Noiembrie", "Decembrie");
    var rez = luni[cellvalue];
    return rez;
}

function Monthnametointeger(val)
{
    var luni = new Array("", "Ianuarie", "Februarie", "Martie", "Aprilie", "Mai", "Iunie", "Iulie", "August", "Septembrie", "Octombrie", "Noiembrie", "Decembrie");
    var rez = luni.indexOf(val);
    return rez;
}

function booleanUNformatter(cellvalue, options, rowObject)
{
    //  alert (cellvalue);
    if (cellvalue == 'Da') {
        var str = '1';
    }
    else {
        var str = '0';
    }
    return str;
}

function blacklistUNformatter(cellvalue, options, rowObject)
{
    //  alert (cellvalue);
    if (cellvalue == 'Black List') {
        var str = '1';
    }
    else {
        var str = '0';
    }
    return str;
}
function blacklistformatter(cellvalue, options, rowObject)
{
    //  alert (cellvalue);
    if (cellvalue == '1') {
        var str = 'Black List';
    }
    else {
        var str = '';
    }
    return str;
}



function getProfesii(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'profesii'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}
function getProperStatus(sdiv) {
    $.post(urlactions, {model: 'combo_select', t: 'proper_status'}, function (data) {
        $('#' + sdiv).append(data);
    });
    return 'ok';
}


function getCurrentDate() {
    var currentTime = new Date();
    var month = parseInt(currentTime.getMonth() + 1);
    month = month <= 9 ? "0" + month : month;
    var day = currentTime.getDate();
    day = day <= 9 ? "0" + day : day;
    var year = currentTime.getFullYear();
    return year + "-" + month + "-" + day;
}

function getCurrentDateTime() {
    var currentTime = new Date();
    var month = parseInt(currentTime.getMonth() + 1);
    month = month <= 9 ? "0" + month : month;
    var day = currentTime.getDate();
    day = day <= 9 ? "0" + day : day;
    var year = currentTime.getFullYear();
    var curr_hour = currentTime.getHours();
    var curr_min = currentTime.getMinutes();

    var ora = curr_hour + ":" + curr_min;

    return year + "-" + month + "-" + day + " " + ora;
}



function getBankList(sdiv, iid, it, tid) {
    $.post(urlactions, {model: 'form', t: 'bank', id: iid}, function (data) {
        $('#' + sdiv).html('<form action="factura.php" id="print" target="_blank"><fieldset><input type="hidden" name="t" value="' + it + '"><input type="hidden" name="id" value="' + tid + '">' + data + "</fieldset></form>");
    });
    return 'ok';
}

function getBankListCurr(sdiv, iid, it, tid) {
    $.post(urlactions, {model: 'form', t: 'bankCurr', id: iid, invoice: tid}, function (data) {
        $('#' + sdiv).html('<form action="factura.php" id="print" target="_blank"><fieldset><input type="hidden" name="t" value="' + it + '"><input type="hidden" name="id" value="' + tid + '">' + data + "</fieldset></form>");
    });
    return 'ok';
}

function getMoneda(sdiv) {
    $.post(urlactions, {model: 'combosel', t: 'moneda2', cond: 'monezi'}, function (data) {
        $('#' + sdiv).append(data);
        return 'true';
    });
}


/*
 grid functions
 */

function grid_unedit_all_columns(myGrid) {
    a_coloane = myGrid.jqGrid('getGridParam', 'colModel');
    i_a_count = a_coloane.length;
    for (i = 1; i <= i_a_count - 1; i++)
    {
        x = myGrid.getGridParam("colModel")[i].name;
        myGrid.jqGrid('getColProp', x).editable = false;
    }
}


function grid_edit_array_columns(myGrid, larray) {
    larray.forEach(function (i, idx) {
        x = myGrid.getGridParam("colModel")[i].name;
        myGrid.jqGrid('getColProp', x).editable = true;
    });
}

function Ngrid_edit_array_columns(myGrid, larray) {
    larray.forEach(function (i, idx) {
        x = i;
        myGrid.jqGrid('getColProp', x).editable = true;
    });
}

function columnsEditBlock(myGrid, arr) {
    for (var i = 0, len = arr.length; i < len; i++) {
    myGrid.jqGrid('getColProp', arr[i]).editable = false;
    }
}

function arr_diff(A, B) {
    return A.filter(function (a) {
        return B.indexOf(a) == -1;
    });
}
function readonlyFields(larray, block) {
//    alert();
    if (block > 0) {
        toastr.info("O parte din campuri sunt restrictionate pentru editare dupa ce cursa a fost adaugata pe nota", 'Important');
//                            readonlyFields(blockColumns);
        larray.forEach(function (i, idx) {
            try {
                $("#tr_" + i).hide();
                $("#" + i).prop("disabled", true)
                        .addClass("ui-state-disabled")
                        .closest(".DataTD")
                        .prev(".CaptionTD")
                        .prop("disabled", true)
                        .addClass("ui-state-disabled");

            }
            catch (err) {
                alert(i);
            }
        });
    }
}




function Ngrid_hide_array_columns(myGrid, larray) {
    larray.forEach(function (i, idx) {
        x = i;
        //myGrid.jqGrid('getColProp',x).hidden = true;
        myGrid.jqGrid('hideCol', x)

    });
}

function Ngrid_unhide_array_columns(myGrid, larray) {
    larray.forEach(function (i, idx) {
        x = i;
        //myGrid.jqGrid('getColProp',x).hidden = true;
        myGrid.jqGrid('showCol', x)

    });
}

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


function expire_datecolor(sdata) {
//var x=new Date();
//x.setFullYear(sdata.substr(0,4),sdata.substr(5,2),sdata.substr(8,2));
//var x= new Date(sdata);
    if (sdata===null) sdata="";
    var myDateArray = sdata.split("-");
    var x = new Date(myDateArray[0], myDateArray[1] - 1, myDateArray[2]);
    var today = new Date();
    var res = '';
    var dayss = 0;
    dayss = days_between(today, x);
    //alert (sdata+'--'+today+x+dayss);
    if (dayss <= 30) {
        res = ' style="background:yellow; color:black" ';
    }
    if (dayss <= 1) {
        res = ' style="background:red; color:white" '
    }
    return res;
}


function expire_datecolor3(sdata) {
//var x=new Date();
//x.setFullYear(sdata.substr(0,4),sdata.substr(5,2),sdata.substr(8,2));
//var x= new Date(sdata);

    if (sdata===null) sdata="1900-01-01";
    var myDateArray = sdata.split("-");
    var x = new Date(myDateArray[0], myDateArray[1] -1, myDateArray[2]);
    var today = new Date();
    var res = '';
    var dayss = 0;

    dayss = days_between(today, x)+1;
//console.log(sdata+"--"+x+"---"+today+">>"+dayss);
    //alert (sdata+'--'+today+x+dayss);
    //alert (dayss+'--'+sdata+'--'+today+'--'+x);
    if (dayss <= 3) {
        res = ' style="background:yellow; color:black" ';
    }
    if (dayss <= 0) {
        res = ' style="background:red; color:white" ';
    }
    return res;
}

function GridexportExcel($id) {
    var keys = [], ii = 0, rows = "";
    var ids = $id.getDataIDs();  // Get All IDs
    a_coloane = $id.jqGrid('getGridParam', 'colModel');
    var row = $id.getRowData(ids[0]);     // Get First row to get the labels
    for (var k in a_coloane) {
        keys[ii++] = k;    // capture col names
        k = $id.getGridParam("colNames")[k];
        // alert(k);
        rows = rows + k + "\t";     // output each Column as tab delimited
    }
    rows = rows + "\n";   // Output header with end of line
    for (i = 0; i < ids.length; i++) {
        row = $id.getRowData(ids[i]); // get each row
        for (j = 0; j < keys.length; j++) {
            a = $id.jqGrid('getCell', i, $id.getGridParam("colModel")[j].name);
            rows = rows + a + "\t"; // output each Row as tab delimited
        }
        rows = rows + "\n";  // output each row with end of line
    }
    rows = rows + "\n";  // end of line at the end

    var form = "<form name='csvexportform' action='csvexport.php' method='post'>";
    form = form + "<input type='hidden' name='csvBuffer' value='" + rows + "'>";
    form = form + "</form><script>document.csvexportform.submit();</sc" + "ript>";
    OpenWindow = window.open('', '');
    OpenWindow.document.write(form);
    OpenWindow.document.close();
}

function GridexportExcel2($id) { 

    var keys = [], ii = 0, rows = "";
    var ids = $id.getDataIDs();  // Get All IDs
    var row = $id.getRowData(ids[0]);     // Get First row to get the labels

    a_coloane = $id.jqGrid('getGridParam', 'colModel');
    for (var k in row) {
        keys[ii++] = k;    // capture col names
        //  rows=rows+k+"\t";     // output each Column as tab delimited
    }

    for (var k in a_coloane) {
        //keys[ii++]=k;    // capture col names
        k = $id.getGridParam("colNames")[k];
        // alert(k);
        rows = rows + k + "\t";     // output each Column as tab delimited
    }

    rows = rows + "\n";   // Output header with end of line
    for (i = 0; i < ids.length; i++) {
        row = $id.getRowData(ids[i]); // get each row
        for (j = 0; j < keys.length; j++)
            rows = rows + row[keys[j]] + "\t"; // output each Row as tab delimited
        rows = rows + "\n";  // output each row with end of line
    }
    rows = rows + "\n";  // end of line at the end
    var form = "<form name='csvexportform' action='csvexport.php' method='post'>";
    form = form + "<input type='hidden' name='csvBuffer' value='" + rows + "'>";
    form = form + "</form><script>document.csvexportform.submit();</sc" + "ript>";
    OpenWindow = window.open('', '');
    OpenWindow.document.write(form);
    OpenWindow.document.close();
}


function gen_UID() {
    var ibasemili = new Date('2012-01-01').getTime();
    var milliseconds = new Date().getTime();
    milliseconds = milliseconds - ibasemili;
    milliseconds = Math.round(milliseconds / 120);
    var idstr = String.fromCharCode(Math.floor((Math.random() * 25) + 65));
    return (milliseconds + idstr);
}

function createBTN_exportExcel($grid) {
    var spager = $grid.jqGrid('getGridParam', 'pager');
    $grid.jqGrid('navButtonAdd', spager, {caption: "Exporta Excel", title: "Exporta", buttonicon: "ui-icon-extlink",
        onClickButton: function () {
            var postdata = $grid.jqGrid('getGridParam', 'postData');
            var ssurl = $grid.jqGrid('getGridParam', 'url');
            var stitle = $grid.jqGrid('getGridParam', 'caption');
            //alert(ssurl);
            window.location.href = ssurl + "&export=1&title=" + stitle + "&sidx=" + postdata.sidx + "&sord=" + postdata.sord;
        }
    });
}

function ActivateGridFilters($grid) {
    var spager = $grid.jqGrid('getGridParam', 'pager');
    $grid.jqGrid('filterToolbar', {searchOnEnter: true});
    $grid.jqGrid('navButtonAdd', spager, {caption: "Rest filters ", title: "Reset filters", buttonicon: "ui-icon-closethick",
            onClickButton: function () {
                online();
                $grid[0].clearToolbar();
                return false;
            }
        });
}




// Datetime picker control type in this case is a spinner
// there are some issues with focus on but i thins is usable
var DateTimePickerControl = {
    create: function (tp_inst, obj, unit, val, min, max, step) {
        $('<input class="ui-timepicker-input" value="' + val + '" style="width:50% ">')
                .appendTo(obj)
                .spinner({
                    min: min,
                    max: max,
                    step: step,
                    change: function (e, ui) { // key events
                        // don't call if api was used and not key press
                        if (e.originalEvent !== undefined)
                            tp_inst._onTimeChange();
                        tp_inst._onSelectHandler();
                    },
                    spin: function (e, ui) { // spin events
                        tp_inst.control.value(tp_inst, obj, unit, ui.value);
                        tp_inst._onTimeChange();
                        tp_inst._onSelectHandler();
                    }
                });
        return obj;
    },
    options: function (tp_inst, obj, unit, opts, val) {
        if (typeof (opts) == 'string' && val !== undefined)
            return obj.find('.ui-timepicker-input').spinner(opts, val);
        return obj.find('.ui-timepicker-input').spinner(opts);
    },
    value: function (tp_inst, obj, unit, val) {
        if (val !== undefined)
            return obj.find('.ui-timepicker-input').spinner('value', val);
        return obj.find('.ui-timepicker-input').spinner('value');
    }
};

function isNumber(n) {
    return !isNaN(parseFloat(n)) && isFinite(n);
}