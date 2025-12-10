<?php
// Configuração para ambiente Docker
if (getenv('DOCKER_ENV') === 'true' || file_exists('/.dockerenv')) {
    define('PHPGRID_DB_HOSTNAME', 'db'); // nome do serviço no docker-compose
    define('PHPGRID_DB_USERNAME', 'crm_user');     // database user name
    define('PHPGRID_DB_PASSWORD', 'crm_password'); // database password
    define('PHPGRID_DB_NAME', 'custom_crm'); // database name
    define('PHPGRID_DB_TYPE', 'mysqli');  // database type
    define('PHPGRID_DB_CHARSET','utf8mb4'); // ex: utf8(for mysql),AL32UTF8 (for oracle), leave blank to use the default charset
} elseif (stripos($_SERVER['SCRIPT_NAME'], 'apps/phpgrid-custom-crm')) {
    define('PHPGRID_DB_HOSTNAME', '127.0.0.1'); // database host name
    define('PHPGRID_DB_USERNAME', 'root');     // database user name
    define('PHPGRID_DB_PASSWORD', ''); // database password
    define('PHPGRID_DB_NAME', 'phpgrid_custom_crm'); // database name
    define('PHPGRID_DB_TYPE', 'mysqli');  // database type
    define('PHPGRID_DB_CHARSET','utf8mb4'); // ex: utf8(for mysql),AL32UTF8 (for oracle), leave blank to use the default charset
} else {
	//* mysql example
	define('PHPGRID_DB_HOSTNAME','localhost'); // database host name
	define('PHPGRID_DB_USERNAME', 'root');     // database user name
	define('PHPGRID_DB_PASSWORD', ''); // database password
	define('PHPGRID_DB_NAME', 'custom_crm'); // database name
	define('PHPGRID_DB_TYPE', 'mysqli');  // database type
	define('PHPGRID_DB_CHARSET','utf8mb4'); // ex: utf8(for mysql),AL32UTF8 (for oracle), leave blank to use the default charset
}

// *** You should only define SERVER_ROOT manually when use Apache alias directive or IIS virtual directory ***
define('SERVER_ROOT', str_replace(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])),'', str_replace('\\', '/',dirname(__FILE__))));
define('THEME', 'start');
define('FRAMEWORK', '');	// indicating framework integrating - not used yet
define('CDN', false);        // use Cloud CDN by default. False to use the local libraries
define('DEBUG', false); // *** MUST SET TO FALSE WHEN DEPLOYED IN PRODUCTION ***
define('UPLOADEXT', 'gif,png,jpg,jpeg');
define('UPLOADDIR', '/Applications/MAMP/localhost/phpGridx/examples/SampleImages/');

/******** DO NOT MODIFY ***********/
require_once('phpGrid.php');
/**********************************/
