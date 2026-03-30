<?
use Nextype\Prime\CSolution;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module');

CSolution::getInstance(SITE_ID);

$path = trim(strip_tags($_REQUEST['path']));
if (!$path)
    die('Empty block path');

$params = !empty($_REQUEST['params']) && @unserialize($_REQUEST['params']) ? @unserialize($_REQUEST['params']) : Array ();

$APPLICATION->ShowAjaxHead();

CSolution::IncludeFile($path, $params, Array ("SHOW_BORDER" => false));



require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");



