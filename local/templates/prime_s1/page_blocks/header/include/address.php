<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;


if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
{  
?>
    <div class="location">
        <a href="javascript:void(0)" class="current"><i class="icon-map-pin-line"></i><span>Петропавловск-Камчатский</span><i class="arrow-drop-down-fill"></i></a>
    </div>

<? } ?>

