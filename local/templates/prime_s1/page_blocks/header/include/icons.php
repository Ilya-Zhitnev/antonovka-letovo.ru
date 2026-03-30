<div class="auth-popup-container">
    <? include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . "include/components/auth.php"); ?>
</div>

<!-- <a href="javascript:void(0)" data-header-search-btn="" class="icon icon-search-line"></a> -->
<a href="<?=SITE_DIR?>personal/" data-header-auth-btn="" class="icon icon-user-line"></a>

<? if (CModule::IncludeModule('sale'))
    include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . "include/components/basket.php");
?>