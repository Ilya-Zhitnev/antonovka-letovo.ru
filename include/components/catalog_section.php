<?
use Nextype\Prime\CSolution;
use Nextype\Prime\CCache;
use Nextype\Prime\CLocations;

$bAjaxMode = ($_REQUEST['is_ajax_mode'] == 'y' || $_REQUEST['ajax_basket'] == 'Y') ? true : false;
if ($bAjaxMode)
{
    require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
    
    if (!CModule::IncludeModule('nextype.prime'))
        die('Module nextype.prime not installed');
}

$arComponentParams = (!empty($_REQUEST['ajax_component_params'])) ? unserialize(urldecode($_REQUEST['ajax_component_params'])) : $arComponentParamsTmp;
$sComponentTemplate = (!empty($sComponentTemplateTmp)) ? $sComponentTemplateTmp : 'main';
$sComponentTemplate = (!empty($_REQUEST['ajax_component_template'])) ? urldecode($_REQUEST['ajax_component_template']) : $sComponentTemplate;

if (!empty($_REQUEST['ajax_component_filter']))
    $GLOBALS[$arComponentParams['FILTER_NAME']] = (!empty($_REQUEST['ajax_component_filter'])) ? unserialize(urldecode($_REQUEST['ajax_component_filter'])) : Array ();

CSolution::getInstance(SITE_ID);
CLocations::setFilter($arComponentParams);

$APPLICATION->IncludeComponent(
        "bitrix:catalog.section", $sComponentTemplate, $arComponentParams, false, array("HIDE_ICONS" => "Y")
);
if ($bAjaxMode)
{
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
}
?>