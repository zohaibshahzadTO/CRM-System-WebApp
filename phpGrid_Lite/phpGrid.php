<?php                                             
// Configurar error reporting baseado no ambiente
if (getenv('DOCKER_ENV') === 'true' || file_exists('/.dockerenv')) {
    // Em produção/Docker, ocultar notices mas manter erros importantes
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once(dirname(__FILE__) .'/conf.php');  
require_once(dirname(__FILE__) .'/callbackstr.php');  
require_once(dirname(__FILE__) .'/server/classes/cls_db.php');  
require_once(dirname(__FILE__) .'/server/classes/cls_dataarray.php');  
require_once(dirname(__FILE__) .'/server/classes/cls_datagrid.php');  
require_once(dirname(__FILE__) .'/server/classes/cls_util.php');  
require_once(dirname(__FILE__) .'/server/classes/cls_control.php');  
require_once(dirname(__FILE__) .'/vendor/adodb/adodb-php/adodb.inc.php');  

// fix missing DOCUMENT_ROOT in IIS
if(!isset($_SERVER['DOCUMENT_ROOT'])){ if(isset($_SERVER['SCRIPT_FILENAME'])){
		$_SERVER['DOCUMENT_ROOT'] = str_replace( '\\', '/', substr($_SERVER['SCRIPT_FILENAME'], 0, 0-strlen($_SERVER['PHP_SELF'])));
}; };
if(!isset($_SERVER['DOCUMENT_ROOT'])){ if(isset($_SERVER['PATH_TRANSLATED'])){
		$_SERVER['DOCUMENT_ROOT'] = str_replace( '\\', '/', substr(str_replace('\\\\', '\\', $_SERVER['PATH_TRANSLATED']), 0, 0-strlen($_SERVER['PHP_SELF'])));
}; };

if (!defined('GRID_SESSION_KEY')) define('GRID_SESSION_KEY', '_oPHPGRID');
if (!defined('JQGRID_ROWID_KEY')) define('JQGRID_ROWID_KEY', 'id');
if (!defined('CHECKBOX')) define("CHECKBOX", "checkbox");
if (!defined('SELECT')) define("SELECT", "select");
if (!defined('MULTISELECT')) define("MULTISELECT", "multiselect");  
if (!defined('FPDF_FONTPATH')) define('FPDF_FONTPATH',dirname(__FILE__).'/server/pdftable/font/');
if (!defined('PK_DELIMITER')) define('PK_DELIMITER', '---');     // must be 3 characters
?>