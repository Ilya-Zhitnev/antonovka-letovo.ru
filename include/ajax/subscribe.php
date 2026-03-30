<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("");?><? if(!CModule::IncludeModule("nextype.prime"))
    die('Error include nextype.prime module'); 

if (!\Bitrix\Main\Loader::includeModule('sender'))
    die('Error include sender module');
?>
<?$APPLICATION->IncludeComponent("bitrix:sender.subscribe","main",Array(
        "COMPONENT_TEMPLATE" => "",
        "USE_PERSONALIZATION" => "Y",
        "CONFIRMATION" => "Y",
        "SHOW_HIDDEN" => "Y",
        "AJAX_MODE" => "Y",
        "AJAX_OPTION_JUMP" => "N",
        "AJAX_OPTION_STYLE" => "N",
        "AJAX_OPTION_HISTORY" => "N",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "SET_TITLE" => "N"
    )
);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");?>