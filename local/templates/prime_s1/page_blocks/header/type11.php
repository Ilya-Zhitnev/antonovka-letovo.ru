<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

?>

<div class="header type11">
    
    <div class="main-header-wrapper">
        <div class="container">
            <div class="main-header">
                
                <div class="menu-btn">
                    <a href="javascript:void(0)" data-main-menu-btn="" class="icon icon-menu-2-line"></a>
                </div>

                <div class="contacts contacts-left">
                    
                    <div class="phone">
                        <?include(__DIR__ . "/include/phones.php");?>
                    </div>
        
                </div>

                <div class="logo">
                    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/logo.php'); ?>
    
                </div>
                
                <div class="contacts contacts-right">
    
                    <?include(__DIR__ . "/include/location.php"); ?>
        
                </div>
           
                <div class="icons">
                    <?include(__DIR__ . "/include/icons.php");?>
                </div>
            </div>
        </div>
    </div>
    
    <?include(__DIR__ . "/include/search.php");?>
</div>

