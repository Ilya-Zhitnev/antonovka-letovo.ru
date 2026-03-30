<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>

<div class="header type14">
    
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

    
    <?include(__DIR__ . "/include/search.php");?>
</div>

