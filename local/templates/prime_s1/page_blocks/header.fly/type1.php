<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
?>

<div class="header type1-fixed header-fixed">
    
    <div class="container">
        <div class="main-header">
            
            <div class="menu-btn">
                <a href="javascript:void(0)" data-main-menu-btn="" class="icon icon-menu-2-line"></a>
            </div>
            <div class="logo">
                <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
            </div>
           
            <div class="menu hidden-lg" id="top-menu-container-fixed">
                <!--noindex-->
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
                <!--/noindex-->
                
            </div>
            <div class="icons">
                <?include(__DIR__ . "/../header/include/icons.php");?>
            </div>
        </div>

    </div>

    <div class="search-header">
        <? $APPLICATION->IncludeFile(SITE_DIR . 'include/search_line_fly.php', array(), array('SHOW_BORDER' => false)); ?>
    </div>
</div>

