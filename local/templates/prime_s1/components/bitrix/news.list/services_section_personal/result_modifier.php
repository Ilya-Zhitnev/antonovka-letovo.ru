<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

use Nextype\Prime\CCache;

$arSections = CCache::CIBlockSection_GetList(array("SORT" => "ASC"), Array('IBLOCK_ID' => $arParams["IBLOCK_ID"], 'ACTIVE' => "Y", 'DEPTH_LEVEL' => 1), false, Array("UF_ICON"));

if (!empty($arSections))
{
    $arTempSections = $arSections;
    $arResult["AREA"] = "SECTION";

    foreach ($arSections as $key => $arSection)
    {
        $arButtons = CIBlock::GetPanelButtons(
            $arSection["IBLOCK_ID"], 0, $arSection["ID"], false
        );
        

        $arTempSections[$key] = array_merge($arTempSections[$key], Array (
            "EDIT_LINK" => $arButtons["edit"]["edit_section"]["ACTION_URL"],
            "DELETE_LINK" => $arButtons["edit"]["delete_section"]["ACTION_URL"],
            "ICON" => \CFile::GetFileArray($arSection['UF_ICON']),
            "SUB" => CCache::CIBlockSection_GetList(Array("SORT" => "ASC"), Array("SECTION_ID" => $arSection["ID"])),
            "DETAIL_PAGE_URL" => $arSection["SECTION_PAGE_URL"]
        ));
        
        if (empty($arTempSections[$key]['SUB']) && $arParams['SHOW_SECTION_ITEMS'] == "Y")
        {
            $arTempSections[$key]['SUB_ITEMS'] = CCache::CIBlockElement_GetList(Array("SORT" => "ASC"), Array("IBLOCK_ID" => $arParams["IBLOCK_ID"], "ACTIVE" => "Y", "IBLOCK_SECTION_ID" => $arSection["ID"], "INCLUDE_SUBSECTIONS" => "N"));
        }

    }

    $arResult["ITEMS"] = $arTempSections;
}
else
{
    $arTempItems = array();
    $arResult["AREA"] = "ELEMENT";
    foreach ($arResult["ITEMS"] as $arItem)
    {
        if (empty($arItem["IBLOCK_SECTION_ID"]))
        {
            $arItem["ICON"] = \CFile::GetFileArray($arItem["PROPERTIES"]["ICON"]["VALUE"]);
            $arTempItems[] = $arItem;
        }
    }
    $arResult["ITEMS"] = $arTempItems;
}