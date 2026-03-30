<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

use Nextype\Prime\CSolution;

$this->setFrameMode(true);
?>

<div class="container">
    <div class="services-section type2">
        <div class="section-name">
            <? if (!empty($arParams['BLOCK_TITLE'])): ?>
                <h2 class="title"><?= $arParams["BLOCK_TITLE"] ?></h2>
            <? endif; ?>
                
            <? if (!empty($arParams['BLOCK_MORE_TITLE'])): ?>
                <a href="<?= $arParams["BLOCK_MORE_LINK"] ?>" class="all"><?= $arParams["BLOCK_MORE_TITLE"] ?></a>
            <? endif; ?>
        </div>
        <? if (!empty($arParams['BLOCK_DESCRIPTION'])): ?>
            <div class="description"><?= $arParams["BLOCK_DESCRIPTION"] ?></div>
        <? endif; ?>
            
        <? if (!empty($arResult["ITEMS"])): ?>    
            <div class="row items no-gutters">
                <? foreach ($arResult["ITEMS"] as $key => $arItem): ?>
                    <?
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], $arResult["AREA"] . "_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], $arResult["AREA"] . "_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <div class="col-lg-4 col-md-6 item-wrap" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                        <div class="item">
                            <? if ($arParams["DISPLAY_PICTURE"] != "N" && !empty($arItem["ICON"])): ?>
                            <a href="<?= $arItem["DETAIL_PAGE_URL"]; ?>" class="image">
                                <?
                                if (strtolower(end(explode(".",$arItem["ICON"]['SRC']))) == 'svg')
                                {
                                    include($_SERVER['DOCUMENT_ROOT'] . $arItem["ICON"]['SRC']);
                                }
                                else
                                {
                                    CSolution::showImage(Array (
                                        'SRC' => $arItem["ICON"]['SRC'],
                                        'ALT' => $arItem['NAME'],
                                        'TITLE' => $arItem['NAME'],
                                    ), true);
                                }
                                ?>
                                
                            </a>
                            <? endif; ?> 

                            <?if($arParams["DISPLAY_NAME"] != "N" && $arItem["NAME"]):?>
                            <a href="<?=$arItem["DETAIL_PAGE_URL"];?>" class="name font-element-title-big"><?= $arItem["NAME"]; ?></a>
                            <? endif; ?> 

                            <? if (isset($arItem["SUB"])): ?>
                                <div class="subcategories">
                                    <? foreach ($arItem["SUB"] as $arSubSection): ?>
                                        <a href="<?= $arSubSection["SECTION_PAGE_URL"];?>" class="subcategory"><?= $arSubSection["NAME"] ?></a>
                                    <? endforeach; ?>
                                </div>
                            <? endif; ?>
                            
                            <? if (isset($arItem['SUB_ITEMS'])): ?>
                                <div class="subcategories">
                                    <? foreach ($arItem['SUB_ITEMS'] as $arSubItem): ?>
                                        <a href="<?= $arSubItem["DETAIL_PAGE_URL"];?>" class="subcategory"><?= $arSubItem["NAME"] ?></a>
                                    <? endforeach; ?>
                                </div>
                            <? endif; ?>

                            <? if (isset($arItem['PREVIEW_TEXT'])):
                                ?>
                                <div class="text">
                                    <?=$arItem['PREVIEW_TEXT']?>
                                </div>
                            <?endif;?>
                        </div>
                    </div>
                <? endforeach; ?>
            </div>
        <? endif; ?>
    </div>
</div>