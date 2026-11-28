
<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/munkireportinfo/mrinfo" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/munkireportinfo/munkireportinfo_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<div id="prefs_btn" style="font-size: large; float: right; margin-right: 10px;">
    <a href="javascript:void(0);" id="view-prefs-btn" title="View Preferences">
        <i class="btn btn-default tab-btn fa fa-cog"></i>
    </a>
</div>
<h2><i class="fa fa-info-circle"></i> <span data-i18n="munkireportinfo.clienttabtitle"></span></h2>
<p class="help-block text-muted" data-i18n="munkireportinfo.previous_run_note"></p>
<div id="munkireportinfo-content"></div>

<div id="munkireportinfo-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>

<script>
$(document).on('appReady', function(){
	// Attach click handler for preferences button
	$('#view-prefs-btn').on('click', function(e){
		e.preventDefault();
		view_prefs(serialNumber);
	});

	var previousRunFields = {
		start_time: 1,
		end_time: 1,
		log: 1,
		log_warning: 1,
		log_error: 1,
		upload_size: 1,
		error_count: 1,
		warning_count: 1
	};

	// Always show counts, even when 0 (loose == would treat 0 as empty).
	// Keep empty warning/error text rows hidden, as before.
	var alwaysShowFields = {
		error_count: 1,
		warning_count: 1
	};

	function escapeAttr(value){
		return String(value)
			.replace(/&/g, '&amp;')
			.replace(/"/g, '&quot;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;');
	}

	function fieldHeader(prop){
		var label = i18n.t('munkireportinfo.' + prop);
		if (!previousRunFields[prop]) {
			return label;
		}
		var tip = escapeAttr(i18n.t('munkireportinfo.tooltips.previous_run'));
		return '<span data-toggle="tooltip" data-placement="top" title="' + tip + '">' + label + '</span>';
	}

	$.getJSON(appUrl + '/module/munkireportinfo/get_data/' + serialNumber, function(data){
        // Check if we have data
        if(!data[0].version && data[0].version !== null && data[0].version !== 0){
            $('#munkireportinfo-msg').text(i18n.t('no_data'));
            $('#munkireportinfo-header').removeClass('hide');

        } else {

            // Hide
            $('#munkireportinfo-msg').text('');
            $('#munkireportinfo-view').removeClass('hide');

            var skipThese = ['id','serial_number'];
            $.each(data, function(i,d){

                // Generate rows from data
                var rows = ''
                for (var prop in d){
                    // Skip skipThese
                    if(skipThese.indexOf(prop) == -1){
                        var isEmpty = (d[prop] === '' || d[prop] === null);
                        // Do nothing for empty values to blank them, except always-show fields
                        if (isEmpty && !alwaysShowFields[prop]){
                            rows = rows

                        // Format date
                        } else if((prop == "start_time" || prop == "end_time") && d[prop] > 0){
                            var date = new Date(d[prop] * 1000);
                            rows = rows + '<tr><th>'+fieldHeader(prop)+'</th><td><span title="'+moment(date).fromNow()+'">'+moment(date).format('dddd, MMMM D, YYYY h:mm:ss A')+'</span></td></tr>';
                        } else if(prop == "installdate" && d[prop] > 0){
                            var date = new Date(d[prop] * 1000);
                            rows = rows + '<tr><th>'+fieldHeader(prop)+'</th><td><span title="'+moment(date).fromNow()+'">'+moment(date).format('llll')+'</span></td></tr>';

                        // Format version
                        } else if(prop == "version"){
                            rows = rows + '<tr><th style="min-width:180px;">'+fieldHeader(prop)+'</th><td>'+mr.integerToVersion(d[prop])+'</td></tr>';

                        // Format log (empty warning/error text rows stay hidden above)
                        } else if(prop == "log" || prop == "log_warning" || prop == "log_error"){
                            var logText = (d[prop] === null || d[prop] === undefined) ? '' : String(d[prop]);
                            rows = rows + '<tr><th>'+fieldHeader(prop)+'</th><td>'+logText.replace(/\n/g, "<br>").replace(/\\/g, "")+'</td></tr>';
                            
                        // Format bytes
                        } else if(prop == "log_size" || prop == "warning_log_size" || prop == "error_log_size"){
                            rows = rows + '<tr><th>'+fieldHeader(prop)+'</th><td>'+fileSize(d[prop], 2)+'</td></tr>';

                        // Else, build out rows from entries
                        } else {
                            var cell = (d[prop] === null || d[prop] === undefined) ? '' : d[prop];
                            rows = rows + '<tr><th>'+fieldHeader(prop)+'</th><td>'+cell+'</td></tr>';
                        }
                    }
                }

                $('#munkireportinfo-content')
                    .append($('<div style="max-width:1000px;">')
                        .append($('<table>')
                            .addClass('table table-striped table-condensed')
                            .append($('<tbody>')
                                .append(rows))))
            })

            var $scope = $('#munkireportinfo-content');
            $scope.find('[data-toggle="tooltip"]').tooltip({
                placement: 'top',
                container: 'body'
            });
        }
	});

    // Get preferences data via API and display in modal
    function view_prefs(serial_number){
        $.get(appUrl + '/module/munkireportinfo/get_prefs/'+serial_number, function(data, status){

            // Create large modal
            $('#myModal .modal-dialog').addClass('modal-lg');
            $('#myModal .modal-title')
                .empty()
                .text(i18n.t('munkireportinfo.preferences'));  // Use .text() to prevent XSS
            // Escape HTML then replace newlines with <br>
            var tempDiv = document.createElement('div');
            tempDiv.textContent = data;
            var escapedData = tempDiv.innerHTML.replace(/\n/g, '<br>');
            $('#myModal .modal-body')
                .empty()
                .html('<div style="white-space: pre-wrap; font-family: monospace;">' + escapedData + '</div>');

            $('#myModal button.ok').text(i18n.t("dialog.close"));

            // Set ok button
            $('#myModal button.ok')
                .off()
                .click(function(){$('#myModal').modal('hide')});

            $('#myModal').modal('show');
        });
    }
});
</script>
