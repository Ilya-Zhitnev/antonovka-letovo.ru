<?php

require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if (!\Bitrix\Main\Loader::includeModule('catalog'))
    die;

if (!\Bitrix\Main\Loader::includeModule('nextype.prime'))
    die(GetMessage('NOT_MODULE_INSTALLED'));

use Nextype\Prime\CSolution;

CSolution::getInstance(SITE_ID);

$productID = intval($_REQUEST['id']);
$qty = floatval($_REQUEST['qty']) > 0 ? floatval($_REQUEST['qty']) : 1;

$arParentProduct = CCatalogSku::GetProductInfo($productID);
if (!empty($arParentProduct['ID']))
{
    $arParentProduct = CIBlockElement::GetByID($arParentProduct['ID'])->fetch();
    
    $basketId = Add2BasketByProductID($productID, $qty, Array(
        Array (
            'NAME' => '',
            'CODE' => 'PARENT_SKU',
            'VALUE' => $arParentProduct['NAME']
        )
    ));
    
    echo $basketId ? 'Y' : 'N';
}
else
{
    echo (Add2BasketByProductID($productID, $qty)) ? 'Y' : 'N';
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");