<?php
return [
    'sqlserver' => [
        'driver'   => 'sqlsrv',
        'host'     => '192.168.8.2',
        'database' => 'ts_zakcret_ae',
        'username' => 'sa',
        'password' => 'zakcretsa!',
		'charset' => 'utf8',
        'options'  => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    ],
    'mysql' => [
        'driver'   => 'mysql',
        'host'     => 'localhost',
        'database' => 'district75_test',
        'username' => 'root',
        'password' => '4499',
        'charset'  => 'utf8',
        'collation'=> 'utf8_unicode_ci',
        'prefix'   => '',
        'port'   => '3306'
    ],
   /* 'oracle' => [
        'driver'   => 'oci',
        'host'     => 'localhost',
        'database' => 'ORCL',
        'username' => 'your_user',
        'password' => 'your_password',
        'charset'  => 'AL32UTF8'
    ]*/
    'oracle' => [
        'driver'    => 'oci8',
        'tns'       => 'ABERON',           // This is your TNS alias
        'username'  => 'ABERONWMS',
        'password'  => 'ABERONWMS',
        'charset'   => 'AL32UTF8',
    ],
	
	'sqlserver_openquery' => [
		'driver'    => 'sqlsrv',
		'host'      => '192.168.8.8',
		'database'  => 'DWPROD',
		'username'  => 'sa',
		'password'  => 'Z@kcre+',
		'charset'   => 'utf8',
		'options'   => [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		],
],


];



