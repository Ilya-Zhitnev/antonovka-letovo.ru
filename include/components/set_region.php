<?
use Nextype\Prime\CLocations;
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module'); 

$pathUrl = !empty($_REQUEST['r']) ? urldecode($_REQUEST['r']) : SITE_DIR;

if (intval($_REQUEST['id']) > 0)
{
    $result = CLocations::setRegion(intval($_REQUEST['id']));
    if (is_string($result))
    {
        $protocol = (CMain::IsHTTPS()) ? "https://" : "http://";
        LocalRedirect($protocol . $result . $pathUrl);
    }
}

LocalRedirect($pathUrl);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?>