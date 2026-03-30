<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module'); 

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;

\Bitrix\Main\Localization\Loc::loadMessages($_SERVER['DOCUMENT_ROOT'] .  SITE_TEMPLATE_PATH . "/header.php");

CSolution::getInstance(SITE_ID);
if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
{  
    $arRegion = CLocations::getCurrentRegion();
}


$arSocials = Array (
    'SOCIALS_VK', 'SOCIALS_FACEBOOK', 'SOCIALS_TWITTER', 'SOCIALS_YOUTUBE', 'SOCIALS_INSTAGRAM', 'SOCIALS_OK'
);
$arSocialItems = Array ();
foreach ($arSocials as $key)
{
    if (isset(CSolution::$options[$key]) && !empty(CSolution::$options[$key]))
    {
        $arSocialItems[] = Array (
            'CLASS' => strtolower(str_replace("SOCIALS_", "", $key)),
            'LINK' => CSolution::$options[$key]
        );
    }
}
?>
<div class="full-main-menu-container <?=CSolution::$options['HEADER_FULLSCREEN_MENU_TYPE']?> <?=CSolution::$options['HEADER_FULLSCREEN_MENU_COLOR']?>">
    <a href="javascript:void(0)" onclick="$('.popup').jqmHide(); $('body').removeClass('overflow');" class="close font-text-button"><?=GetMessage('HEADER_CLOSE_BTN')?> <i class="icon icon-close-line"></i></a>
<?
include(__DIR__ . "/full_main_menu/". CSolution::$options['HEADER_FULLSCREEN_MENU_TYPE'] .".php");
?>
</div>
<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php"); ?>