MunkiReport reporting module
==============

Reports on the status of MunkiReport on the client

Table Schema
-----
* version - int - Server Version packed as major.minor.patch (commit/build suffixes ignored)
* baseurl - varchar(255) - URL of the MunkiReport instance
* passphrase - varchar(255) - Passphrase used by client
* reportitems - varchar(1024) - List of installed modules
* start_time - big int - Timestamp of when previous MunkiReport run started
* end_time - big int - Timestamp of when previous MunkiReport run ended
* log - text - Log of previous MunkiReport run
* log_warning - text - Warnings from previous MunkiReport run
* log_error - text -  Errors from previous MunkiReport run
* error_count- int - Count of errors from previous MunkiReport run
* warning_count- int - Count of warnings from previous MunkiReport run
* upload_size - varchar(255) - Size of cache files uploaded from previous MunkiReport run
* log_size - big int - Size of MunkiReport log file in bytes
* warning_log_size - big int - Size of MunkiReport warning log in bytes
* error_log_size - big int - Size of MunkiReport error log in bytes
* packageversion - varchar(255) - Version of MunkiReport PKG installed on client
* installdate - big int - When MunkiReport was installed on client
* packagefilename - varchar(255) - Name of PKG used to install MunkiReport on client
* python_version - varchar(255) - Python version used by the MunkiReport client
* python_path - varchar(255) - Path to the Python interpreter used by the MunkiReport client
* prefs - text - JSON dump of MunkiReport client preferences (Passphrase redacted in UI)
