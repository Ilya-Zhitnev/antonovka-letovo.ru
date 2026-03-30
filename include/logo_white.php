<a href="<?=SITE_DIR?>">
    <? $arLogo = \Nextype\Prime\CSolution::getSiteLogo('white'); ?>
    <? if (!empty($arLogo['SRC'])): ?>
        <img src="<?=$arLogo['SRC']?>" alt="<?=$arLogo['ALT']?>" class="image" title="<?=$arLogo['TITLE']?>">
    <? else: ?>
        <? include($arLogo['DEFAULT']) ?>
    <? endif; ?>
</a>