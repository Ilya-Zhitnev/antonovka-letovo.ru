<?php
define('IS_CUSTOM_PAGE', 'Y');
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle("Посадочные страницы");
?><?$APPLICATION->IncludeComponent(
	"nextype:magnet.landing",
	"main",
	Array(
		"HIDE_NOT_AVAILABLE" => "N",
		"ID" => $_REQUEST['ID'],
		"LINK_PRODUCTS_ELEMENT_COUNT" => "20",
		"PRICE_CODE" => array("BASE"),
		"STORES" => array("",""),
                "DISPLAY_LIST_SORT" => Array (
                    "POPULAR",
                    "NAME",
                    "PRICE"
                ),
                "AJAX_MODE" => "Y",
                "AJAX_OPTION_HISTORY" => "N",
                "AJAX_OPTION_JUMP" => "N",
	),
false,
Array(
	'HIDE_ICONS' => 'Y'
)
);?><?
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
?>