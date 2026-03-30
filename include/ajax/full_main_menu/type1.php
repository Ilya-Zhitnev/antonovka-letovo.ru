<?
use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;
?>
<div class="inner type1 scrollbar-inner">
    
    <div class="container">
        <div class="row">
            <div class="logo">
                <?
                if (CSolution::$options['HEADER_FULLSCREEN_MENU_COLOR'] == 'dark')
                    $APPLICATION->IncludeFile(SITE_DIR . 'include/logo_white.php');
                else
                    $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php');
                ?>
            </div>
            <div class="col">
                <? $APPLICATION->IncludeFile(SITE_DIR . 'include/search_line_full_menu.php', array(), array('SHOW_BORDER' => false)); ?>
                
            </div>
            <div class="col-lg-3">
                <a href="javascript:void(0)" onclick="window.CPrime.openQuestionModal();" class="btn btn-primary btn-block"><?=GetMessage('HEADER_QUESTION_BTN')?></a>
            </div>
        </div>
        <div class="row main-menu-content">
            <div class="col-lg-9">
                <?
                $menuType = "top";
                if (CSolution::$options['HEADER_FULLSCREEN_MENU_SOURCE'] == 'catalog')
                    $menuType = "catalog";
                elseif (CSolution::$options['HEADER_FULLSCREEN_MENU_SOURCE'] == 'custom')
                    $menuType = "custom_top";
                
                $APPLICATION->IncludeComponent(
                        "bitrix:menu", "full_screen_menu", Array(
                        "ROOT_MENU_TYPE" => $menuType,
                        "MAX_LEVEL" => "3",
                        "CHILD_MENU_TYPE" => "left",
                        "USE_EXT" => "Y",
                        "ALLOW_MULTI_SELECT" => "N",
                        "MENU_CACHE_TYPE" => "A",
                        "MENU_CACHE_TIME" => "36000000",
                        "MENU_CACHE_USE_GROUPS" => "N",
                        "MENU_CACHE_GET_VARS" => ""
                            )
                    );
                ?>
            </div>
            <div class="col-lg-3">
                <div class="menu-contacts">
                    <div class="phone">
                        <?include($_SERVER['DOCUMENT_ROOT'] .  SITE_TEMPLATE_PATH . "/page_blocks/header/include/phones.php");?>
                    </div>
                    <? $email = CSolution::ShowEmail();
                       if (!empty($email)):
                    ?>
                    <div class="contact-row">
                        <i class="icon icon-mail-unread-line"></i>
                        <a href="mailto:<?=$email?>"><?=$email?></a>
                    </div>
                    <? endif; ?>
                    
                    <? $address = CSolution::ShowAddress();
                       if (!empty($address)):
                    ?>
                    <div class="contact-row">
                        <i class="icon icon-map-pin-line"></i>
                        <?=$address?>
                    </div>
                    <? endif; ?>
                    
                    <? $worktime = CSolution::ShowWorktime();
                       if (!empty($worktime)):
                    ?>
                    <div class="contact-row">
                        <i class="icon icon-time-line"></i>
                        <?=$worktime?>
                    </div>
                    <? endif; ?>
                    
                    <? if (!empty($arSocialItems)): ?>
                    <div class="socials-icons">
                        <? foreach ($arSocialItems as $arItem): ?>
                        <a href="<?=$arItem['LINK']?>" class="item icon icon-<?=$arItem['CLASS']?>" target="_blank"></a>
                        <? endforeach; ?>
                    </div>
                    <? endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>