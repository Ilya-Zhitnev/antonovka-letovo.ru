<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;

CSolution::getInstance(SITE_ID);

if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
{  
    $arRegion = CLocations::getCurrentRegion();
    $arRegions = CCache::CIBlockElement_GetList(Array ('SORT' => 'ASC'), Array ('IBLOCK_ID' => CSolution::$options['LOCATIONS_IBLOCKID'], 'ACTIVE' => "Y"), true);
?>
    <? if (CSolution::$options['LOCATIONS_LIST_TEMPLATE'] == "list"): ?>
    <div class="location">
        <a href="javascript:void(0)" data-dropdown-links="select-region" class="current"><i class="icon-map-pin-line"></i><span><?=$arRegion['NAME']?></span><i class="icon-arrow-drop-down-fill"></i></a>
        
        <div class="locations-list-popup" data-dropdown-links-id="select-region">
            <div class="title">
                <div class="h3"><?=GetMessage('HEADER_LOCATIONS_LIST_TITLE')?></div>
                <div class="count"><?=GetMessage('HEADER_LOCATIONS_LIST_COUNT', Array ("#COUNT#" => count($arRegions)))?></div>
                <a href="javascript:void(0)" class="close icon icon-close-line"></a>
            </div>
            <div class="search">
                <input type="search" placeholder="<?=GetMessage('HEADER_LOCATIONS_LIST_SEARCH_PLACEHOLDER')?>" />
                <button type="button" class="icon icon-search-line"></button>
                
            </div>
            <div class="items-container">
                <div class="search-result">
                    <div class="scrollbar-inner">
                        <div class="items"></div>
                    </div>
                </div>
                <div class="items">
                <?
                $arJsData = Array ();
                foreach ($arRegions as $arItem):
                    $link = SITE_DIR . "include/components/set_region.php?id=" . $arItem['ID'] . '&r=' . $APPLICATION->GetCurPageParam();
                    if (CSolution::$options['LOCATIONS_ON_SUBDOMAIN'] == 'Y')
                        $link = CLocations::getSubdomainLink($arItem['PROPERTIES']['SUBDOMAIN']['VALUE']) . $APPLICATION->GetCurPageParam();
                    
                    $arJsData[$arItem['NAME']] = $link;
                    
                    if (empty($arItem['PROPERTIES']['IS_FAVORITE']['VALUE']))
                        continue;
                ?>
                <a class="item" href="<?=$link?>"><?=$arItem['NAME']?></a>
                <? endforeach; ?>
                </div>
            </div>
            <script>
                $(document).ready(function () {
                    var arLocations = <?=CUtil::PhpToJSObject($arJsData)?>;

                    function searchLocation() {
                        var result = $('.locations-list-popup .search-result'),
                            searchValue = $('.locations-list-popup .search input').val().toLowerCase();
                    
                        if (result.length > 0 && !$.isEmptyObject(arLocations)) {
                            result.find('.items').empty();
                            
                            if (searchValue.length > 1) {
                                result.addClass('open');
                                
                                $.each(arLocations, function (value, url) {
                                    var bFind = value.toLowerCase().indexOf(searchValue);
                                    if (bFind !== -1) {
                                        var text = value.substr(0, bFind) + '<b>' + value.substr(bFind, searchValue.length) + '</b>' + value.substr(bFind + searchValue.length, value.length);
                                        result.find('.items').append($('<a href="'+url+'" class="item">'+text+'</a>'));
                                    }
                                    
                                });
                                
                            } else {
                                result.removeClass('open');
                            }
                        }
                    }
                    
                    
                    $("body").on('change', '.locations-list-popup .search input', function (event) {
                        event.preventDefault();
                        searchLocation();
                        return false;
                    });
                    
                    $("body").on('click', '.locations-list-popup .close', function (event) {
                        $('.locations-list-popup, [data-dropdown-links="select-region"]').removeClass('open');
                    });
                    
                });
            </script>
            
       
        </div>
    </div>
    <? elseif (CSolution::$options['LOCATIONS_LIST_TEMPLATE'] == "wizard"): ?>
    <div class="location">
        <a href="javascript:void(0)" data-select-region="wizard" class="current"><i class="icon-map-pin-line"></i><span><?=$arRegion['NAME']?></span><i class="icon-arrow-drop-down-fill"></i></a>
    </div>
    <script>
        $(document).ready(function () {
            $("body").on('click', '[data-select-region="wizard"]', function (event) {
                event.preventDefault();	
                $('.popup').jqmHide();
                jqmPopup('locations-wizard', 'include/ajax/locations_wizard.php?r=<?=$GLOBALS['APPLICATION']->GetCurPageParam()?><?=isset($_REQUEST['clear_cache']) && $_REQUEST['clear_cache'] == 'Y' ? "&clear_cache=Y" : ""?>', true);
                return false;
            });
        });
    </script>
    <? elseif (CSolution::$options['LOCATIONS_LIST_TEMPLATE'] == "custom"): ?>
        <? include(__DIR__ . "/location_custom.php"); ?>
    <? else: ?>
    <div class="location">
        <a href="javascript:void(0)" data-dropdown-links="select-region" class="current"><i class="icon-map-pin-line"></i><span><?=$arRegion['NAME']?></span><i class="icon-arrow-drop-down-fill"></i></a>
        <? if ($arRegions): ?>
        <div class="dropdown-links" data-dropdown-links-id="select-region">
            <? foreach ($arRegions as $arItem):
                $link = SITE_DIR . "include/components/set_region.php?id=" . $arItem['ID'] . '&r=' . $APPLICATION->GetCurPageParam();
                if (CSolution::$options['LOCATIONS_ON_SUBDOMAIN'] == 'Y')
                    $link = CLocations::getSubdomainLink($arItem['PROPERTIES']['SUBDOMAIN']['VALUE']) . $APPLICATION->GetCurPageParam();
            ?>
            <a class="item" href="<?=$link?>"><?=$arItem['NAME']?></a>
            <? endforeach; ?>
        </div>
        <? endif; ?>
    </div>
    <? endif; ?>

<? } ?>

