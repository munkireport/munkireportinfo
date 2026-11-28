<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Munkireportinfo_model::class, function (Faker\Generator $faker) {
    $starttime = $faker->dateTimeThisMonth();
    $endtime = $faker->dateTimeBetween($starttime, 'now');
    $hasWarning = $faker->boolean(10);
    $hasError = $faker->boolean(10);
    $pkgVersion = '5.8.2.4354.' . $faker->numberBetween(1, 20);

    return [
        'version' => $faker->numerify('#####.#'),
        'baseurl' => 'https://mr.example.invalid/',
        'passphrase' => 'demo',
        'reportitems' => 'munkireport, disk_report, network, power, security, managedinstalls',
        'start_time' => $starttime->format('U'),
        'end_time' => $endtime->format('U'),
        'log' => '/Library/Managed Installs/Logs/ManagedSoftwareUpdate.log',
        'log_warning' => $hasWarning ? 'Could not process item Firefox for install' : null,
        'log_error' => $hasError ? 'Could not reach server' : null,
        'error_count' => $hasError ? 1 : 0,
        'warning_count' => $hasWarning ? 1 : 0,
        'upload_size' => $faker->numberBetween(50, 900) . 'KB',
        'log_size' => $faker->numberBetween(200, 200000),
        'warning_log_size' => $faker->numberBetween(10, 100000),
        'error_log_size' => $faker->numberBetween(10, 100000),
        'packageversion' => $pkgVersion,
        'installdate' => $starttime->format('U'),
        'packagefilename' => 'munkireport-' . $pkgVersion . '.pkg',
        'python_version' => $faker->randomElement(['3.12.7', '3.11.9', '3.10.13']),
        'python_path' => '/usr/local/munkireport/munkireport-python3',
        'prefs' => json_encode(['BaseUrl' => 'https://mr.example.invalid/', 'Passphrase' => 'demo']),
    ];
});
