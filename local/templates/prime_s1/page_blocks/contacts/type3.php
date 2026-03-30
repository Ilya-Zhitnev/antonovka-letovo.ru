<?
use Nextype\Prime\CCache;
use Nextype\Prime\CSolution;

CSolution::getInstance(SITE_ID);
$logo = CSolution::getSiteLogo();

if (!empty(CSolution::$options['LOCATIONS_IBLOCKID']))
{
    $arFilter = Array(
        "IBLOCK_ID" => CSolution::$options['LOCATIONS_IBLOCKID'],
        "ACTIVE" => "Y"
    );
    
    $arResult = CCache::CIBlockElement_GetList(Array ('SORT' => 'ASC'), $arFilter, true);
    
    foreach ($arResult as $key => $arItem)
    {
        if (!empty($arItem['IBLOCK_SECTION_ID']))
        {
            $arNavChains = Array ();
            $rsNavChains = CIBlockSection::GetNavChain($arItem['IBLOCK_ID'], $arItem['IBLOCK_SECTION_ID']);
            while ($arNavChain = $rsNavChains->fetch())
            {
                $arNavChains[] = $arNavChain['NAME'];
            }
            
            $arResult[$key]['SECTION_NAV_CHAIN'] = implode(" \ ", $arNavChains);
        }
        
        
        
        if (!empty($arItem['PROPERTIES']['COORDS']['VALUE']) && is_array($arItem['PROPERTIES']['COORDS']['VALUE']))
        {
            
            foreach ($arItem['PROPERTIES']['COORDS']['VALUE'] as $coord)
            {
                $coord = explode(",", $coord);
                
                if (count($coord) == 2)
                {
                    $text = "";
                    
                    if ($arItem['PROPERTIES']['ADDRESS']['VALUE'])
                        $text .= $arItem['PROPERTIES']['ADDRESS']['VALUE'] . "<br><br>";
                    
                    if ($arItem['PROPERTIES']["ALL_PHONES"]['VALUE'])
                    {
                        foreach ($arItem['PROPERTIES']["ALL_PHONES"]['VALUE'] as $phoneNumber)
                        {
                            $text .= GetMessage('CONTACTS_PHONE_PLACEMARK_TITLE', Array ('#VALUE#' => $phoneNumber)) . "<br>";
                        }
                    }
                    
                    $GLOBALS['PLACEMARKS_MAP'][] = Array (
                        'LAT' => trim($coord[0]),
                        'LON' => trim($coord[1]),
                        'TITLE' => $arItem['NAME'],
                        'TEXT' => $text
                    );
                }
            }
        }
    }
    
}

?>

<div class="content-wrapper contacts">
    <div class="contacts-page type-3">
        
        <? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/map.php'); ?>

        <? if (!empty($arResult)): ?>
        <div class="container">

            <div class="row no-gutters">
                <div class="col-12">
                    <div class="contacts-item" itemscope itemtype="http://schema.org/Organization">
                        <div class="row no-gutters flex-md-row flex-column flex-nowrap">
                            
                            <div class="col block-overflow">
                                <div class="left-block">
                                    <ul class="nav nav-tabs font-element-title-small" id="myTab" role="tablist">
                                        <? foreach($arResult as $key => $arRegion): ?>
                                            <li class="nav-item">
                                                <a class="nav-link <?= $key == 0 ? "active" : ""?>" data-toggle="tab" href="#<?= $arRegion["CODE"]; ?>" role="tab">
                                                <span ><?= $arRegion["NAME"]; ?></span></a>
                                            </li>
                                        <? endforeach; ?>
                                    </ul>

                                    <div class="tab-content">
                                        <? foreach($arResult as $key => $arRegion): ?>
                                            <div itemprop="department" itemscope itemtype="http://schema.org/LocalBusiness" class="tab-pane <?= $key == 0 ? "active" : ""?>" id="<?= $arRegion["CODE"]; ?>" role="tabpanel">
                                            <meta itemprop="image" content="<?echo($logo['DEFAULT'])?>"></meta>
                                            <meta content="<?= $arRegion["NAME"]; ?>" itemprop="name">
                                            <div class="properties row no-gutters">
                                                
                                                <? if (!empty($arRegion['PROPERTIES']["ALL_PHONES"]['VALUE'])): ?>
                                                <div class="property-wrap col-12 col-lg-6 col-xl-3">
                                                    <div class="property phone">
                                                        <div class="title font-overline"><?=GetMessage('CONTACTS_PHONES_TITLE')?></div>
                                                        <? foreach ($arRegion['PROPERTIES']["ALL_PHONES"]['VALUE'] as $phoneNumber): ?>
                                                            <div itemprop="telephone" class="value font-p">
                                                                <a href="tel:<?= CSolution::phone2int($phoneNumber) ?>"><?= $phoneNumber ?></a>
                                                            </div>
                                                        <? endforeach; ?>
                                                    </div>
                                                </div>
                                                <? endif; ?>
                                                
                                                <? if (!empty($arRegion['PROPERTIES']["ADDRESS"]["VALUE"])): ?>
                                                <div class="property-wrap col-12 col-lg-6 col-xl-3">
                                                    <div class="property adress">
                                                        <div class="title font-overline"><?=GetMessage('CONTACTS_ADDRESS_TITLE')?></div>
                                                        <div itemprop="address" class="value font-p"><?= $arRegion['PROPERTIES']["ADDRESS"]["VALUE"] ?></div>
                                                    </div>
                                                </div>
                                                <? endif; ?>
                                                
                                                <? if (!empty($arRegion['PROPERTIES']["WORKTIME"]["VALUE"])): ?>
                                                <div class="property-wrap col-12 col-lg-6 col-xl-3">
                                                    <div class="property schedule">
                                                        <div class="title font-overline"><?=GetMessage('CONTACTS_WORK_TIME_TITLE')?></div>
                                                        <div itemprop="openingHours" class="value font-p"><?= $arRegion['PROPERTIES']["WORKTIME"]["VALUE"] ?></div>
                                                    </div>
                                                </div>
                                                <? endif; ?>
                                                
                                                <? if (!empty($arRegion['PROPERTIES']["EMAIL"]["VALUE"])): ?>
                                                <div class="property-wrap col-12 col-lg-6 col-xl-3">
                                                    <div class="property e-mail">
                                                        <div class="title font-overline"><?=GetMessage('CONTACTS_EMAIL_TITLE')?></div>
                                                        <div class="value font-p">
                                                            <a href="mailto:<?= $arRegion['PROPERTIES']["EMAIL"]["VALUE"] ?>" itemprop="email"><?= $arRegion['PROPERTIES']["EMAIL"]["VALUE"] ?></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <? endif; ?>
                                                
                                            </div>

                                            <? include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . "include/page_blocks/contacts/socials.php"); ?>

                                            <? if (!empty($arRegion["PREVIEW_TEXT"])): ?>
                                            <div itemprop="description" class="description font-p">
                                                <?= $arRegion["PREVIEW_TEXT"] ?>
                                            </div>
                                            <? endif; ?>
                                                
                                        </div>
                                        <? endforeach; ?>
                                    </div>

                                </div>

                            </div>
                            
                            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/form.php'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <? endif; ?>
    </div>
</div>