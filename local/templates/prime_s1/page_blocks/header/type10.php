<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>

<div class="header type10">

    <div class="top-header-wrapper">
        <div class="container">
            <div class="top-header">
                <div class="sub-menu">
                    <?
                        $APPLICATION->IncludeComponent(
                                "bitrix:menu", "top_sub", Array(
                            "ROOT_MENU_TYPE" => "top_sub",
                            "MAX_LEVEL" => "1",
                            "USE_EXT" => "Y",
                            "ALLOW_MULTI_SELECT" => "N",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600000",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "MENU_CACHE_GET_VARS" => ""
                                )
                        );
                    ?>
                </div>
                <? $address = CSolution::ShowAddress();
                if (!empty($address)):?>
                <div class="address">
                    <?=$address; ?>
                </div>
                <? endif; ?>
                
                <?include(__DIR__ . "/include/socials.php");?>
                
            </div>

        </div>
    </div>
    
    <div class="main-header-wrapper">
        <div class="container">
            <div class="main-header">
                
                <div class="menu-btn">
                    <a href="javascript:void(0)" data-main-menu-btn="" class="icon icon-menu-2-line"></a>
                </div>
                <div class="logo">
                    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
    
                    <div class="slogan hidden-xl">
                     <? CSolution::IncludeFile(SITE_DIR . "include/header_slogan.php", Array(), Array("MODE" => "html")); ?>
                </div>
                </div>
                
                <div class="contacts">
    
                    <?include(__DIR__ . "/include/location.php"); ?>
                    
                    <div class="phone">
                        <?include(__DIR__ . "/include/phones.php");?>
                    </div>
        
                </div>
           
                <div class="icons">
                    <?include(__DIR__ . "/include/icons.php");?>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-header-wrapper">
        <div class="container">
            <div class="bottom-header">
                     <div class="menu hidden-lg" id="top-menu-container">
                        
                        <?
                            $APPLICATION->IncludeComponent(
                                    "bitrix:menu", "top", Array(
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
                        
                        
                    </div>
            </div>
        </div>
    </div>

    
    <?include(__DIR__ . "/include/search.php");?>
</div>

