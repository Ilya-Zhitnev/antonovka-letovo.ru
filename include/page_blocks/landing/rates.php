<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$filterName = 'arrFilter' . $arBlockParams['ID'];
if (!empty($arBlockParams['ITEMS']) && is_array($arBlockParams['ITEMS']))
{
    $GLOBALS[$filterName]['ID'] = Array ();
    foreach ($arBlockParams['ITEMS'] as $arItem)
    {
        if (!empty($arItem['VALUE']))
        {
            $GLOBALS[$filterName]['ID'][] = $arItem['VALUE'];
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
if (!empty($GLOBALS[$filterName]['ID']))
{
    $GLOBALS['APPLICATION']->IncludeFile(SITE_DIR . "include/components/catalog_section_rates.php", Array (
        "FILTER_NAME" => $filterName,
        "TEMPLATE" => "rates_landing_section_1",
    ), Array (
        "SHOW_BORDER" => true,
        "NAME" => "Лендинг: Тарифы"
    ));
}
