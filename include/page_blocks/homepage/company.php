<?$templateType = \Nextype\Prime\CSolution::$options['HOMEPAGE_COMPANY_TYPE'] ?>

<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?> <?=$templateType == "company_section_4" ? 'no-padding' : ''?>">
        
<??>
        <?$APPLICATION->IncludeComponent(
	"bitrix:news.detail",
	$templateType,
	Array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_ELEMENT_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "N",
		"BROWSER_TITLE" => "-",
		"CACHE_GROUPS" => "N",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "N",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "N",
		"DISPLAY_DATE" => "N",
		"DISPLAY_NAME" => "N",
		"DISPLAY_PICTURE" => "N",
		"DISPLAY_PREVIEW_TEXT" => "N",
		"DISPLAY_TOP_PAGER" => "N",
		"ELEMENT_CODE" => "about_company",
		"ELEMENT_ID" => "",
		"FIELD_CODE" => array("ID", "NAME", "PREVIEW_PICTURE", "PREVIEW_TEXT"),
		"IBLOCK_ID" => "13",
		"IBLOCK_TYPE" => "nt_prime_content",
		"IBLOCK_URL" => "",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"MESSAGE_404" => "",
		"META_DESCRIPTION" => "-",
		"META_KEYWORDS" => "-",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_TEMPLATE" => "",
		"PAGER_TITLE" => "",
		"PROPERTY_CODE" => array("VIDEO_YOUTUBE", "ADVANTAGES", "BACKGROUND_IMAGE", "BLOCK_TITLE", "BLOCK_DESCRIPTION", "MORE_LINK"),
		"SET_BROWSER_TITLE" => "N",
		"SET_CANONICAL_URL" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"STRICT_SECTION_CHECK" => "N",
		"USE_PERMISSIONS" => "N",
		"USE_SHARE" => "N"
	)
);?>
    
</div>
   
