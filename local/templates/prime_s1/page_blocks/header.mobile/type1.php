<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>


<div class="header-mobile">
    <div class="menu">
        <a href="javascript:void(0)" data-mobile-menu-btn="" class="icon icon-menu-2-line"></a>
    </div>
    <div class="logo">
        <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
    </div>
    <div class="contacts hidden-md">
        <div class="phone">
            <? include(__DIR__ . "/include/phones.php"); ?>
        </div>
    </div>
    <div class="icons">
        <?include(__DIR__ . "/include/icons.php");?>
    </div>

    <?include(__DIR__ . "/include/search.php");?>
</div>
<div class="header-mobile-content">
    <div class="top row">
        <div class="col-auto">
            <div class="logo">
            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
            </div>
        </div>
        <div class="col-auto ml-auto">
            <a href="javascript:void(0)" data-mobile-menu-btn-close="" class="icon close icon-close-line"></a>
        </div>
    </div>
    <div class="menu-container type1">
        <?
                $APPLICATION->IncludeComponent(
                        "bitrix:menu", "mobile1", Array(
                    "ROOT_MENU_TYPE" => "top",
                    "MAX_LEVEL" => "4",
                    "CHILD_MENU_TYPE" => "left",
                    "USE_EXT" => "Y",
                    "ALLOW_MULTI_SELECT" => "N",
                    "MENU_CACHE_TYPE" => "A",
                    "MENU_CACHE_TIME" => "3600000",
                    "MENU_CACHE_USE_GROUPS" => "N",
                    "MENU_CACHE_GET_VARS" => ""
                        )
                );
            ?>
        <!-- <ul class="menu-list-0 list">
            <li data-depth="1" class="item">
                <a href="<?=SITE_DIR?>personal/"><span><?=GetMessage('MOBILE_PERSONAL_TITLE')?></span></a>
            </li>
            
        </ul> -->
    </div>
    <div class="menu-contacts">
        <div class="phone font-big-bold">
            <? include(__DIR__ . "/include/phones.php"); ?>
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
            <span><?=$address?></span>
        </div>
        <? endif; ?>
        
        <? $worktime = CSolution::ShowWorktime();
            if (!empty($worktime)):
        ?>
        <div class="contact-row">
            <i class="icon icon-time-line"></i>
            <span><?=$worktime?></span>
        </div>
        <? endif; ?>


        <?include(__DIR__ . "/include/socials.php");?>
        
        <a href="javascript:void(0)" onclick="window.CPrime.openQuestionModal();" class="btn btn-primary btn-block"><?=GetMessage('HEADER_QUESTION_BTN')?></a>

    </div>

</div>
