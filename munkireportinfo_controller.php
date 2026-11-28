<?php 

/**
 * Munkireportinfo module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Munkireportinfo_controller extends Module_controller
{
    /**
     * Default method
     *
     * @author tuxudo
     **/
    public function index()
    {
        echo "You've loaded the munkireportinfo module!";
    }

    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }
    
    /**
     * Get MunkiReport Protocol Statistics
     *
     * @author erikng, tweaked by tuxudo
     **/
    public function get_protocol_stats()
    {
        jsonView(
            Munkireportinfo_model::selectRaw("COUNT(CASE WHEN baseurl  LIKE 'http://%' THEN 1 END) AS http")
            ->selectRaw("COUNT(CASE WHEN baseurl LIKE 'https://%' THEN 1 END) AS https")
            ->filter()
            ->first()
            ->toLabelCount()
        );
    }

    /**
     * Get MunkiReport versions
     * Taken from munkireport controller
     *
     **/
    public function get_versions()
    {
        $version_data = Munkireportinfo_model::selectRaw('version, count(*) AS count')
         ->filter()
         ->groupBy('version')
         ->orderBy('count', 'desc')
         ->get()
         ->toArray();

        $new_version_data = array();
        foreach ($version_data as $item) {

            $osvers = substr(("000000".$item['version']), -6);
            $result = str_replace('.0', '.', implode('.', str_split($osvers, 2)));

            // Remote leading zeros
            if ($result[0] == "0"){
                $result = ltrim($result, '0');
            }

            $item["version"] = $result;
            array_push($new_version_data, $item);
        }

       jsonView(
        $new_version_data
       );
    }
    
    /**
     * Get MunkiReport PKG versions
     *
     * @author tuxudo
     **/
    public function get_pkg_versions()
    {
        jsonView( 
            Munkireportinfo_model::selectRaw('packageversion, count(*) AS count')
             ->filter()
             ->groupBy('packageversion')
             ->orderBy('packageversion', 'desc')
             ->get()
             ->toArray()
        );
    }
    
    /**
     * Get statistics
     * Taken from munkireport controller  
     *
     * @param integer $hours Number of hours to get stats from
     **/
    public function get_stats($hours = 24)
    {
       $timestamp = time() - 60 * 60 * (int) (24 * 7);
       jsonView(
           Munkireportinfo_model::selectRaw('sum(error_count > 0) as error, sum(warning_count > 0) as warning')
               ->filter()
               ->where('munkireportinfo.start_time', '>', $timestamp)
               ->first()
               ->toLabelcount()
       );
    }

    public function get_errors($max = 5)
    {
       $timestamp = time() - 60 * 60 * (int) (24 * 7);
       jsonView(
           Munkireportinfo_model::selectRaw('log_error, COUNT(*) as count')
             ->where('error_count', '>', 0)
             ->where('start_time', '>', $timestamp)
             ->filter()
             ->groupBy('log_error')
             ->orderBy('count', 'desc')
             ->limit($max)
             ->get()
             ->toArray()
       );
    }

    public function get_warnings($max = 5)
    {
       $timestamp = time() - 60 * 60 * (int) (24 * 7);

       jsonView(
             Munkireportinfo_model::selectRaw('log_warning, COUNT(*) as count')
               ->where('warning_count', '>', 0)
               ->where('start_time', '>', $timestamp)
               ->filter()
               ->groupBy('log_warning')
               ->orderBy('count', 'desc')
               ->limit($max)
               ->get()
               ->toArray()
         );
    }

    /**
     * Retrieve data in json format
     *
     * Note: passphrase is returned redacted only — it is the client check-in secret.
     * It remains stored by the processor; never expose the real value via UI APIs.
     **/
    public function get_data($serial_number)
    {
        $rows = Munkireportinfo_model::selectRaw('version, packageversion, packagefilename, installdate, python_version, python_path, baseurl, passphrase, start_time, end_time, upload_size, error_count, warning_count, log_warning, log_error, reportitems, log_size, warning_log_size, error_log_size, log')
            ->where('munkireportinfo.serial_number', $serial_number)
            ->filter()
            ->get()
            ->toArray();

        foreach ($rows as &$row) {
            if (array_key_exists('passphrase', $row)) {
                $row['passphrase'] = ($row['passphrase'] === null || $row['passphrase'] === '')
                    ? $row['passphrase']
                    : '[redacted]';
            }
        }
        unset($row);

        jsonView($rows);
    }

    /**
     * Retrieve preferences data for display in modal
     *
     **/
    public function get_prefs($serial_number = '')
    {
        try {
            // Remove non-alphanumeric characters
            $serial_number = preg_replace("/[^A-Za-z0-9_\-]/", '', $serial_number);
            
            if (empty($serial_number)) {
                echo "No Preferences Data";
                return;
            }

            $record = Munkireportinfo_model::where('munkireportinfo.serial_number', $serial_number)
                ->filter()
                ->first();

            // Check if we have data
            if ($record && isset($record->prefs) && $record->prefs) {
                $prefs_json = $record->prefs;
                // Decode JSON and format for display
                $prefs_array = json_decode($prefs_json, true);
                if ($prefs_array) {
                    // Redact check-in secret if present in client prefs dump
                    foreach (['Passphrase', 'passphrase'] as $secret_key) {
                        if (array_key_exists($secret_key, $prefs_array)) {
                            $prefs_array[$secret_key] = '[redacted]';
                        }
                    }
                    // Format as pretty JSON for display
                    $formatted = json_encode($prefs_array, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    echo $formatted;
                } else {
                    echo "No Preferences Data";
                }
            } else {
                echo "No Preferences Data";
            }
        } catch (Exception $e) {
            echo "No Preferences Data";
        }
    }
} // END class Munkireportinfo_model
