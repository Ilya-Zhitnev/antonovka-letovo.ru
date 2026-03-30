<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>

<div class="header type2-fixed header-fixed">
    
    <div class="container">
        <div class="main-header">
            
            <div class="menu-btn">
                <a href="javascript:void(0)" data-main-menu-btn="" class="icon icon-menu-2-line"></a>
            </div>
            <div class="logo">
                <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
            </div>
           
          
            <div class="search-header">
                <? $APPLICATION->IncludeFile(SITE_DIR . 'include/search_line_fly.php', array(), array('SHOW_BORDER' => false)); ?>
            </div>

            <div class="contacts">

                <?include(__DIR__ . "/../header/include/location.php"); ?>
                
                <div class="phone">
                    <?include(__DIR__ . "/../header/include/phones.php");?>
                </div>

            </div>
            
            <div class="icons">
                <?include(__DIR__ . "/../header/include/icons.php");?>
            </div>
        </div>

    </div>

</div>

