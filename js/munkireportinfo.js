var munkireportinfoVersion = function(col, row){    
    var cell = $('td:eq('+col+')', row),
        value = cell.text()
    cell.text(mr.integerToVersion(value))
}

var munkireportinfoTruncate = function(col, row){
    var cell = $('td:eq('+col+')', row),
        value = cell.text()
    if (value) {
        var displayText = value.length > 300 ? value.substring(0, 300) + '…' : value
        cell.html('<span title="' + $('<div>').text(value).html() + '">' + $('<div>').text(displayText).html() + '</span>')
    }
}

var munkireportinfoWarningsFilter = function(col, d){
    if (d.search.value == 'munkireportinfo_warning') {
        d.columns[col].search.value = '%_%';
        d.search.value = '';
    }
}

var munkireportinfoErrorsFilter = function(col, d){
    if (d.search.value == 'munkireportinfo_error') {
        d.columns[col].search.value = '%_%';
        d.search.value = '';
    }
}