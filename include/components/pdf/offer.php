<?
if (file_exists($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/nextype.prime/classes/mpdf/mpdf.php"))
    include_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/nextype.prime/classes/mpdf/mpdf.php");
elseif ($_SERVER['DOCUMENT_ROOT'] . "/local/modules/nextype.prime/classes/mpdf/mpdf.php")
    include_once($_SERVER['DOCUMENT_ROOT'] . "/local/modules/nextype.prime/classes/mpdf/mpdf.php");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");

use Nextype\Prime\CSolution;
use Nextype\Prime\CBasket;

if (!CModule::IncludeModule("nextype.prime"))
    die();

if (!isset($_REQUEST['section']) || intval($_REQUEST['section']) <= 0)
    die();

$arResult = Array ();
$arParams = Array (
    'SECTION_ID' => intval($_REQUEST['section']),
    'CURRENCY' => !empty($_REQUEST['currency']) ? strip_tags($_REQUEST['currency']) : 'RUB',
    'USE_CATALOG' => isset($_REQUEST['catalog']) && ($_REQUEST['catalog'] == 'Y' || $_REQUEST['catalog'] == 'N') ? $_REQUEST['catalog'] : 'N'
);
$instance = CSolution::getInstance(SITE_ID);
$arSiteLogo = $instance::getSiteLogo();

if (isset($arSiteLogo['SRC']) && !empty($arSiteLogo['SRC']))
{
    $ext = end(explode(".", $arSiteLogo['SRC']));
    if (in_array($ext, Array ('png', 'jpg', 'jpeg')))
    {
        $arSiteLogo['SRC'] = $_SERVER['DOCUMENT_ROOT'] . $arSiteLogo['SRC'];
        $arResult['SITE_LOGO'] = $arSiteLogo;
    }
    
}
elseif (!isset($arSiteLogo['SRC']) || !empty($arSiteLogo['SRC']))
{
    $arResult['SITE_LOGO'] = Array (
        'SRC' => $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/images/logo.jpg'
    );
}

if ($instance::$options['LOCATIONS_ENABLED'] == "Y")
    $arPhones = $GLOBALS['arCurrentRegion']['PROPERTIES']['ALL_PHONES']['VALUE'];
else
    $arPhones = !empty(CSolution::$options['CONTACT_PHONES']) ? unserialize(CSolution::$options['CONTACT_PHONES']) : Array();

$arResult['COMPANY'] = Array (
    'PHONES' => $arPhones,
    'EMAIL' => $instance::ShowEmail(),
    'ADDRESS' => $instance::ShowAddress()
);


$arResult['BASKET'] = CBasket::getList(intval($_REQUEST['section']), $arParams);

ob_start();
include(__DIR__ . "/offer_template.php");
$html = ob_get_contents();
ob_end_clean();

if (LANG_CHARSET == 'windows-1251')
    $html = iconv('windows-1251', 'utf-8', $html);

$mpdf = new mPDF('utf-8', 'A4', PDF_FONT_SIZE, PDF_FONT);
$mpdf->charset_in = 'utf-8';
$mpdf->WriteHTML($html, 2);
$mpdf->Output('mpdf.pdf', 'I');


