<a href="<?=SITE_DIR?>">
    <?
    $arLogo = \Nextype\Prime\CSolution::getSiteLogo();
    $arLogoWhite = \Nextype\Prime\CSolution::getSiteLogo('white');
    ?>
    <? if (!empty($arLogo['SRC'])): ?>
        <img src="<?=$arLogo['SRC']?>" alt="<?=$arLogo['ALT']?>" class="image black" title="<?=$arLogo['TITLE']?>">
    <? else: ?>
        <? @include($arLogo['DEFAULT']) ?>
    <? endif; ?>
    <!--noindex-->    
    <? if (!empty($arLogoWhite['SRC'])): ?>
        <img src="<?=$arLogoWhite['SRC']?>" alt="<?=$arLogo['ALT']?>" class="image white" title="<?=$arLogoWhite['TITLE']?>">
    <? else: ?>
        <? @include($arLogoWhite['DEFAULT']) ?>
    <? endif; ?>
    <!--/noindex-->
</a>