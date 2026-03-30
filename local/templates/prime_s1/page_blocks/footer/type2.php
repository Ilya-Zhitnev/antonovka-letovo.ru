<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

CSolution::getInstance(SITE_ID);

?>
<div class="footer type2 <?=CSolution::$options['FOOTER_COLOR']?>">
    <div class="footer-content">
        <div class="container">
            <div class="row flex-column flex-lg-row">
                <div class="col-auto column logo hidden-xl">
                    <?
                    if (CSolution::$options['FOOTER_COLOR'] == 'dark')
                        $APPLICATION->IncludeFile(SITE_DIR . 'include/logo_white.php');
                    else
                        $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php');
                    ?>
                </div>
                <div class="col">
                    <div class="row">
                        
                        <div class="col-12 col-md-2">
                            <?
                                $APPLICATION->IncludeComponent(
                                        "bitrix:menu", "footer1", Array(
                                    "ROOT_MENU_TYPE" => "footer1",
                                    "MAX_LEVEL" => "1",
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "MENU_CACHE_TYPE" => "A",
                                    "MENU_CACHE_TIME" => "360000000",
                                    "MENU_CACHE_USE_GROUPS" => "N",
                                    "MENU_CACHE_GET_VARS" => ""
                                        )
                                );
                            ?>
                        </div>
                        
                        <div class="col-12 col-md-2">
                            <?
                                $APPLICATION->IncludeComponent(
                                        "bitrix:menu", "footer1", Array(
                                    "ROOT_MENU_TYPE" => "footer2",
                                    "MAX_LEVEL" => "1",
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "MENU_CACHE_TYPE" => "A",
                                    "MENU_CACHE_TIME" => "360000000",
                                    "MENU_CACHE_USE_GROUPS" => "N",
                                    "MENU_CACHE_GET_VARS" => ""
                                        )
                                );
                            ?>
                        </div>
                        
                        <div class="col-12 col-md-3 pl-md-4">
                            <?
                                $APPLICATION->IncludeComponent(
                                        "bitrix:menu", "footer1", Array(
                                    "ROOT_MENU_TYPE" => "footer3",
                                    "MAX_LEVEL" => "1",
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "MENU_CACHE_TYPE" => "A",
                                    "MENU_CACHE_TIME" => "360000000",
                                    "MENU_CACHE_USE_GROUPS" => "N",
                                    "MENU_CACHE_GET_VARS" => ""
                                        )
                                );
                            ?>
                        </div>
                        <div class="col-12 col-md-2">
                            <?
                                $APPLICATION->IncludeComponent(
                                        "bitrix:menu", "footer2", Array(
                                    "ROOT_MENU_TYPE" => "footer5",
                                    "MAX_LEVEL" => "1",
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "MENU_CACHE_TYPE" => "A",
                                    "MENU_CACHE_TIME" => "360000000",
                                    "MENU_CACHE_USE_GROUPS" => "N",
                                    "MENU_CACHE_GET_VARS" => ""
                                        )
                                );
                            ?>
                        </div>
                        <div class="col-12 col-md-2">
                            <?
                                $APPLICATION->IncludeComponent(
                                        "bitrix:menu", "footer2", Array(
                                    "ROOT_MENU_TYPE" => "footer4",
                                    "MAX_LEVEL" => "1",
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "MENU_CACHE_TYPE" => "A",
                                    "MENU_CACHE_TIME" => "360000000",
                                    "MENU_CACHE_USE_GROUPS" => "N",
                                    "MENU_CACHE_GET_VARS" => ""
                                        )
                                );
                            ?>
                        </div>
                        
                    </div>
                </div>
                <div class="col-md-auto col-12 mr-auto ml-lg-auto contact-column">

                    <? if (\Bitrix\Main\Loader::includeModule('sender')): ?>
                    <div class="column subscribe">
                        <a href="javascript:void(0)" class="btn btn-outline-primary subscribe-popup-btn"><i class="icon icon-mail-send-line"></i><?=GetMessage('SUBSCRIBE_BTN')?></a>
                    </div>
                    <? endif; ?>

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
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md text-center text-md-left">
                    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/copyright.php'); ?>
                </div>
                <div class="col-12 col-md column center-col">
                    <? include(__DIR__ . "/include/socials.php"); ?>
                </div>
                <div class="col-12 col-md text-center text-md-right">
                    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/policy_link.php'); ?>
                </div>
            </div>
        </div>
    </div>
</div>