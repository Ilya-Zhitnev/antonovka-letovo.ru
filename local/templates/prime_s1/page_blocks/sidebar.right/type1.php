<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>

<?

$APPLICATION->IncludeComponent(
        "bitrix:menu", "sidebar_menu", Array(
    "ROOT_MENU_TYPE" => "left",
    "MAX_LEVEL" => "3",
    "CHILD_MENU_TYPE" => "left",
    "USE_EXT" => "Y",
    "ALLOW_MULTI_SELECT" => "N",
    "MENU_CACHE_TYPE" => "A",
    "MENU_CACHE_TIME" => "360000000",
    "MENU_CACHE_USE_GROUPS" => "N",
    "MENU_CACHE_GET_VARS" => ""
        )
);
?>

<? $APPLICATION->ShowViewContent('SmartFilter'); ?>

<? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/sidebar/consultation.php'); ?>

<? CSolution::ShowBanners('sidebar'); ?>