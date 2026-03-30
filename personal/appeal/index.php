<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Обращение к администрации");
?>

<!--     <div class="got-questions">
            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/question_image.php'); ?>
            <div class="text-block">
                <h2><? $APPLICATION->IncludeFile(SITE_DIR . 'include/question_title.php'); ?></h2>
                <div class="text font-p">
                    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/question_text.php'); ?>
                </div>
                <div class="buttons">
                    
                    <a href="javascript:void(0)" class="btn btn-secondary service-popup-btn"><? $APPLICATION->IncludeFile(SITE_DIR . 'include/statement.php'); ?></a>

                    <script>
                    $(document).ready(function () {
                        $(".service-popup-btn").on('click', function () {
                            jqmPopup('service', 'include/ajax/form.php?id=service&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
                        });

                  
                    });

                </script>
                </div>
            </div>

        </div> -->
<div class="container">
    <?$APPLICATION->IncludeComponent(
    "bitrix:form",
    "question",
    Array(
        "AJAX_MODE" => "Y",
        "AJAX_OPTION_ADDITIONAL" => "",
        "AJAX_OPTION_HISTORY" => "N",
        "AJAX_OPTION_JUMP" => "N",
        "AJAX_OPTION_STYLE" => "Y",
        "AUTOCOMPLETE_FIELD_NAME" => "",
        "AUTOCOMPLETE_FIELD_VALUE" => "",
        "CACHE_TIME" => "3600",
        "CACHE_TYPE" => "A",
        "CHAIN_ITEM_LINK" => "",
        "CHAIN_ITEM_TEXT" => "",
        "COMPOSITE_FRAME_MODE" => "A",
        "COMPOSITE_FRAME_TYPE" => "AUTO",
        "EDIT_ADDITIONAL" => "N",
        "EDIT_STATUS" => "N",
        "IGNORE_CUSTOM_TEMPLATE" => "Y",
        "NOT_SHOW_FILTER" => "",
        "NOT_SHOW_TABLE" => "",
        "RESULT_ID" => $_REQUEST["RESULT_ID"],
        "SEF_MODE" => "N",
        "SHOW_ADDITIONAL" => "N",
        "SHOW_ANSWER_VALUE" => "N",
        "SHOW_EDIT_PAGE" => "N",
        "SHOW_LIST_PAGE" => "N",
        "SHOW_STATUS" => "N",
        "SHOW_VIEW_PAGE" => "N",
        "START_PAGE" => "new",
        "SUCCESS_URL" => "",
        "USER_CONSENT" => "Y",
        "USER_CONSENT_ID" => "1",
        "USER_CONSENT_IS_CHECKED" => "Y",
        "USER_CONSENT_IS_LOADED" => "N",
        "USE_EXTENDED_ERRORS" => "Y",
        "VARIABLE_ALIASES" => Array("action"=>"action"),
        "WEB_FORM_ID" => "3"
    )
);?>
</div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>