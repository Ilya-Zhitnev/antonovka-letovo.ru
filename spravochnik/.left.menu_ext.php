<?php

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $APPLICATION;


$aMenuLinksExt = $APPLICATION->IncludeComponent(
   "nextype:prime.menu.sections",
   "",
   Array(
       "IS_SEF" => "Y",
       "DEPTH_LEVEL" => "3",
        "SEF_BASE_URL" => "/spravochnik/",
        "SECTION_PAGE_URL" => "#SECTION_CODE_PATH#/",
        "DETAIL_PAGE_URL" => "#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
      "IBLOCK_TYPE" => "nt_prime_content", 
      "IBLOCK_ID" => "16", 
      "CACHE_TIME" => "3600000000" 
   )
);


//print_r($aMenuLinksExt);
$aMenuLinks = array_merge($aMenuLinks, $aMenuLinksExt);