<?
use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $APPLICATION;

if (!empty($arBlockParams['ITEMS']['CONDITIONS']))
{
    $arFilterItemsIDS = $arFilterSectionsIDS = Array();
    $obSolution = new CSolution(SITE_ID);
    $arParams['USE_FILTER'] = "N";
    $arParams['IBLOCK_ID'] = CSolution::$options['CATALOG_IBLOCKID'];
    $arParams['FILTER_NAME'] = 'arrFilter' . $arBlockParams['ID'];
    $GLOBALS[$arParams['FILTER_NAME']] = $obSolution->getFilterFromConditions($arBlockParams['ITEMS']['CONDITIONS']);
    CLocations::setFilter($arParams);

    if ($arBlockParams['FILTER']['VALUE_XML_ID'] == "Y")
    {
        $arParams['USE_FILTER'] = 'Y';

        $arSearchElements = CCache::CIBlockElement_GetList(Array(), array_merge($GLOBALS[$arParams['FILTER_NAME']], Array(
                    "IBLOCK_ID" => CSolution::$options['CATALOG_IBLOCKID']
        )));

        foreach ($arSearchElements as $arItem)
        {
            $arFilterItemsIDS[] = $arItem['ID'];
            if (!in_array($arItem['IBLOCK_SECTION_ID'], $arFilterSectionsIDS))
                $arFilterSectionsIDS[] = $arItem['IBLOCK_SECTION_ID'];
        }

        $GLOBALS[$arParams['FILTER_NAME']]['=ID'] = $arFilterItemsIDS;
    }

}
elseif (!empty($arBlockParams['ITEMS']))
{
    $arParams['FILTER_NAME'] = 'arrFilter' . $arBlockParams['ID'];
    $GLOBALS[$arParams['FILTER_NAME']]['=ID'] = Array ();
    foreach ($arBlockParams['ITEMS'] as $arItem)
    {
        if (!empty($arItem['VALUE']))
        {
            $GLOBALS[$arParams['FILTER_NAME']]['=ID'] = $arItem['VALUE'];
        }
    }
    
    
}
?>

<? if (!empty($arBlockParams['TITLE'])): ?>
<div class="h2"><?=$arBlockParams['TITLE']?></div>
<? endif; ?>

<? if (!empty($arBlockParams['DESCRIPTION'])): ?>
<div class="text-before-items">
    <?=$arBlockParams['DESCRIPTION']?>
</div>
<? endif; ?>

<?
if (!empty($GLOBALS[$arParams['FILTER_NAME']]))
{
    
    $APPLICATION->IncludeFile(SITE_DIR . "include/components/catalog_section_products.php", Array (
        "FILTER_NAME" => $arParams['FILTER_NAME'],
        "TEMPLATE" => "main",
    ), Array (
        "SHOW_BORDER" => true,
        "NAME" => "Лендинг: Товары"
    ));
    
}