<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

\Bitrix\Main\Localization\Loc::loadMessages(__FILE__);

use Nextype\Prime\CSolution;

CSolution::getInstance(SITE_ID);
$arSectionProperties = CSolution::getSectionProperties();
?>
<?
global $APPLICATION;
$dir = $APPLICATION->GetCurDir();

?>

<? if (!CSolution::isCustomPage()): ?>
        <? CSolution::ShowBanners('after_content') ?>
    </div>
        <? if ($arSectionProperties['bEnabledLeftSidebar'] == 'Y'): ?>
            <?//if($dir !== "/about/"):?>
            <div class="col-auto sidebar-left">
                
                <?= CSolution::ShowPageBlock('sidebar.left'); ?>
                
            </div>
            <?//endif;?>
        <? endif; ?>
    <? if ($arSectionProperties['bEnabledRightSidebar'] == 'Y'): ?>
            <div class="col-auto sidebar-right">
                <?=CSolution::ShowPageBlock('sidebar.right');?>
            </div>
        <? endif; ?>
    
</div>
<? endif; ?>

<? if (!CSolution::isCustomPage()): ?>
</div>
<? endif; ?>
</div>
    <? CSolution::ShowBanners('before_footer'); ?>

    <? CSolution::ShowPageBlock('footer'); ?>
    <? CSolution::ShowJsScripts('before_close_body'); ?>
    <? CSolution::SetBufferContent('header.title', CSolution::ShowPageBlock('header.title', false, true)); ?>
    <? CSolution::ShowBufferContent(); ?>
    <? CSolution::ShowPageBlock('cookie'); ?>
</div>
    <? $APPLICATION->IncludeComponent("nextype:prime.options", ".default", array(), false, array("HIDE_ICONS"=>"Y")); ?>
    <script src="//code-ya.jivosite.com/widget/HtlTX3gLLv" async></script>

<!-- CLEANTALK template addon -->
<?php $frame = (new \Bitrix\Main\Page\FrameHelper("cleantalk_frame"))->begin(); if(CModule::IncludeModule("cleantalk.antispam")) echo CleantalkAntispam::FormAddon(); $frame->end(); ?>
<!-- /CLEANTALK template addon -->
</body>
</html>
