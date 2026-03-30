<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");?>
<? if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module'); 

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;

$containerID = "form-" . randString(6);

function getRegionsBySection($sectionID, $arRegions)
{
    $arResult = Array ();
    if (!empty($arRegions))
    {
        foreach ($arRegions as $arRegion)
        {
            if ($arRegion['IBLOCK_SECTION_ID'] == $sectionID)
            {
                $link = SITE_DIR . "include/components/set_region.php?id=" . $arRegion['ID'] . '&r=' . $_REQUEST['r'];
                if (CSolution::$options['LOCATIONS_ON_SUBDOMAIN'] == 'Y')
                    $link = CLocations::getSubdomainLink($arRegion['PROPERTIES']['SUBDOMAIN']['VALUE']) . $_REQUEST['r'];

                $arResult[] = Array(
                    'LINK' => $link,
                    'NAME' => $arRegion['NAME']
                );
            }
        }
    }
    
    return $arResult;
}

function getSubsectionsBySection($parentID, $arSections)
{
    $arResult = Array ();
    if (!empty($arSections))
    {
        foreach ($arSections as $arSection)
        {
            if ($arSection['IBLOCK_SECTION_ID'] == $parentID)
            {
                $arResult[] = $arSection;
            }
        }
    }
    
    return $arResult;
}

$obSolution = CSolution::getInstance(SITE_ID);
$arRegions = CCache::CIBlockElement_GetList(Array ('SORT' => 'ASC'), Array ('IBLOCK_ID' => CSolution::$options['LOCATIONS_IBLOCKID'], 'ACTIVE' => "Y"), true);
$arRegionsSections = CCache::CIBlockSection_GetList(Array('LEFT_MARGIN' => 'ASC'), Array ('IBLOCK_ID' => CSolution::$options['LOCATIONS_IBLOCKID'], 'GLOBAL_ACTIVE' => 'Y', 'ACTIVE' => "Y"), false, Array ('ID', 'NAME', 'LEFT_MARGIN', 'IBLOCK_ID', 'DEPTH_LEVEL', 'IBLOCK_SECTION_ID'));

$maxDepth = 1;
$arLabels = Array (
    0 => "Регион",
    1 => "Город"
);
if (!empty($arRegionsSections))
{
    foreach ($arRegionsSections as $arSection)
    {
        if ($arSection['DEPTH_LEVEL'] > $maxDepth)
            $maxDepth = $arSection['DEPTH_LEVEL'];
    }
}

if ($maxDepth == 2)
    $arLabels = Array (
        0 => "Страна",
        1 => "Регион",
        2 => "Город"
    );

if (!empty($_REQUEST['SECTION_DEPTH']) && is_array($_REQUEST['SECTION_DEPTH']))
{
    $currentSections = $_REQUEST['SECTION_DEPTH'];
}


?>

<div class="popup-content w-480">
    <div class="popup-title">
        <div class="h3">Выбор города</div>
        <a href="javascript:void(0)" class="close icon icon-close-line" onclick="$('.popup').jqmHide(); return false;"></a>
    </div>

    <form id="<?=$containerID?>" action="<?=$APPLICATION->GetCurPageParam()?>" method="post" onsubmit="return false;">
        <? if ($_REQUEST['is_ajax'] == "y") $APPLICATION->RestartBuffer(); ?>
        <input type="hidden" name="is_ajax" value="y" />
    <?
    $bLastSection = false;
    $counterDepth = 0;
    do {
        //$bLastSection = true;
        
            $arItems = Array ();
            $arItems = getSubsectionsBySection(intval($currentSections[$counterDepth]), $arRegionsSections);
            if (empty($arItems))
            {
                $bLastSection = true;
                $parentID = ($counterDepth > 1) ? intval($currentSections[$counterDepth]) : $currentSections[1];
                  
                $arItems = getRegionsBySection($parentID, $arRegions);
            }

        ?>
        
        <div class="form-group light">
            <select <?if (!$bLastSection): ?>name="SECTION_DEPTH[<?=$counterDepth + 1?>]"<?else:?>data-region="Y"<?endif; ?> class="form-control form-select">
                <option value="">(не выбрано)</option>
                <? foreach ($arItems as $arItem): ?>
                <option <?=isset($arItem['ID']) && $currentSections[$counterDepth + 1] == $arItem['ID'] ? 'selected="selected"' : ''?> value="<?=isset($arItem['LINK']) ? $arItem['LINK'] : $arItem['ID']?>"><?=$arItem['NAME']?></option>
                <? endforeach; ?>
            </select>
            <label><?=$arLabels[$counterDepth]?></label>
        </div>
        
        <?
        $counterDepth++;
    }
    while (!$bLastSection && $counterDepth <= count($currentSections));
    ?>
        <? if ($_REQUEST['is_ajax'] == "y") exit(); ?>
    </form>
    
    <script>
    $("body").on('change', '#<?=$containerID?> select', function () {
        if ($(this).attr('data-region') === undefined) {
            $.ajax({
                url: $('#<?=$containerID?>').attr('action'),
                data: $('#<?=$containerID?>').serialize(),
                success: function (html) {
                    $('#<?=$containerID?>').html(html);
                }
            });
        } else {
            window.location.href = $(this).val();
        }
    });
    </script>
    
</div>

<? require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php"); ?>