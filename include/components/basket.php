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


$APPLICATION->IncludeComponent("bitrix:sale.basket.basket.line", "header", Array(
        "HIDE_ON_BASKET_PAGES" => "N",
        "PATH_TO_BASKET" => SITE_DIR . "basket/",
        "PATH_TO_ORDER" => SITE_DIR . "order/",
        "PATH_TO_PERSONAL" => SITE_DIR . "personal/",
        "PATH_TO_PROFILE" => SITE_DIR . "personal/",
        "PATH_TO_REGISTER" => SITE_DIR."auth/",
        "SHOW_PRODUCTS" => "Y",
        "PATH_TO_CATALOG" => SITE_DIR . "catalog/",
    ), false, Array (
        'HIDE_ICONS' => 'Y'
    )
);

if ($bAjaxMode)
{
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
}
?>

