<?
#iblockCode:nt_prime_projects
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
    $GLOBALS['APPLICATION']->IncludeComponent(
            "bitrix:main.include", "", array(
        "PATH" => SITE_DIR . "include/components/news_list_projects.php",
        "AREA_FILE_SHOW" => "file",
        "AREA_FILE_SUFFIX" => "",
        "AREA_FILE_RECURSIVE" => "Y",
        "EDIT_TEMPLATE" => "standard.php",
        "FILTER_NAME" => $filterName,
        "TEMPLATE" => "projects_landing_section_1",
            ), false
    );
}  
?>
