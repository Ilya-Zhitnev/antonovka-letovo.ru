<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $APPLICATION;


$aMenuLinksExt = $APPLICATION->IncludeComponent(
   "nextype:prime.menu.sections",
   "",
   Array(
       "IS_SEF" => "Y",
       "DEPTH_LEVEL" => "2",
        "SEF_BASE_URL" => "",
        "SECTION_PAGE_URL" => "/events/#SECTION_CODE#/",
        "DETAIL_PAGE_URL" => "/events/#SECTION_CODE#/#ELEMENT_CODE#/",
      "IBLOCK_TYPE" => "nt_prime_content", 
      "IBLOCK_ID" => "25", 
      "CACHE_TIME" => "3600000000" 
   )
);

$aMenuLinks = array_merge($aMenuLinks, $aMenuLinksExt);