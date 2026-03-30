<?
$bAjaxMode = ($_REQUEST['is_ajax_mode'] == 'y') ? true : false;
if ($bAjaxMode)
{
    require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
    
    if (! \Bitrix\Main\Loader::includeModule('nextype.prime') )
        die(GetMessage('NOT_MODULE_INSTALLED'));
}

use Nextype\Prime\CSolution;

CSolution::getInstance(SITE_ID);


$APPLICATION->IncludeComponent("bitrix:system.auth.form", "popup", Array(
     "REGISTER_URL" => SITE_DIR . "auth/",
     "FORGOT_PASSWORD_URL" => SITE_DIR . "auth/",
     "PROFILE_URL" => SITE_DIR . "personal/",
     "SHOW_ERRORS" => "Y" 
     )
);

if ($bAjaxMode)
{
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
}
?>

