<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Лицензии");
?>
<div class="content-wrapper licenses">
 <?$templateType = \Nextype\Prime\CSolution::$options['TEMPLATE_LICENSES_LIST'] ?>
        <?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	$templateType,
	Array(
		"ACTIVE_DATE_FORMAT" => "j F Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "N",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "N",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array("CODE","NAME","PREVIEW_TEXT","PREVIEW_PICTURE","DATE_ACTIVE_FROM",""),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "7",
		"IBLOCK_TYPE" => "nt_prime_content",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "12",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => "",
		"PAGER_TITLE" => "",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(0 => "LINK"),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "SORT",
		"SORT_BY2" => "ID",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "DESC",
		"STRICT_SECTION_CHECK" => "N",
                "BLOCK_TITLE" => "Лицензии",      

	)
);?>
</div>
    <div class="content-wrapper licenses">

<!--        <div class="licenses-items list">
            <div class="items row">
                <div class="item-wrap col-12">
                    <div class="item">
                        <div class="img">
                            <div class="image"
                                style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                            </div>
                            <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link"></a>
                        </div>
                        <div class="info">
                            <div class="name font-element-title-big">
                                <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">Лицензия на образовательную деятельность</a>
                                <span class="size font-p">132 кБ</span>
                            </div>
                            <div class="preview-text font-p">
                                <p>Образовательная деятельность подлежит лицензированию в соответствии с законодательством Российской Федерации о лицензировании. Федеральный закон от 29.12.2012 N 273-ФЗ (ред. от 26.07.2019) "Об образовании в Российской Федерации"</p>
                            </div>
                            <div class="buttons">
                                <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="btn btn-light btn-fullscreen">
                                    <i class="icon-fullscreen-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>   
                </div>
                <div class="item-wrap col-12">
                    <div class="item">
                        <div class="img">
                            <div class="image"
                                style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                            </div>
                            <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link"></a>
                        </div>
                        <div class="info">
                            <div class="name font-element-title-big">
                                <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">Лицензия на образовательную деятельность</a>
                                <span class="size font-p">132 кБ</span>
                            </div>
                            <div class="preview-text font-p">
                                <p>Образовательная деятельность подлежит лицензированию в соответствии с законодательством Российской Федерации о лицензировании. Федеральный закон от 29.12.2012 N 273-ФЗ (ред. от 26.07.2019) "Об образовании в Российской Федерации"</p>
                            </div>
                            <div class="buttons">
                                <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="btn btn-light btn-fullscreen">
                                    <i class="icon-fullscreen-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->

<!--        <div class="licenses-items block">
            <div class="items row">
                <div class="item-wrap col-auto">
                    <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">
                        <div class="item">
                            <div class="img">
                                <div class="image"
                                    style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                                </div>
                            </div>
                            <div class="info">
                                <div class="name font-p">
                                    Лицензия на образовательную деятельность
                                </div>
                                <span class="size font-p">132 кБ</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="item-wrap col-auto">
                    <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">
                        <div class="item">
                            <div class="img">
                                <div class="image"
                                    style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                                </div>
                            </div>
                            <div class="info">
                                <div class="name font-p">
                                    Лицензия на образовательную деятельность
                                </div>
                                <span class="size font-p">132 кБ</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="item-wrap col-auto">
                    <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">
                        <div class="item">
                            <div class="img">
                                <div class="image"
                                    style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                                </div>
                            </div>
                            <div class="info">
                                <div class="name font-p">
                                    Лицензия на образовательную деятельность
                                </div>
                                <span class="size font-p">132 кБ</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="item-wrap col-auto">
                    <a href="<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png" rel="lightbox" class="link">
                        <div class="item">
                            <div class="img">
                                <div class="image"
                                    style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/temp/licenses_photo-1.png')">
                                </div>
                            </div>
                            <div class="info">
                                <div class="name font-p">
                                    Лицензия на образовательную деятельность
                                </div>
                                <span class="size font-p">132 кБ</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>-->

    </div>

    

 <?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>