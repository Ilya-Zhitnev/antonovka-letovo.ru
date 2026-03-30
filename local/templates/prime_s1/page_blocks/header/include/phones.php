<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
    $arPhones = $GLOBALS['arCurrentRegion']['PROPERTIES']['ALL_PHONES']['VALUE'];
else
    $arPhones = !empty(CSolution::$options['CONTACT_PHONES']) ? unserialize(CSolution::$options['CONTACT_PHONES']) : Array();

$dropdownContainerId = "select-phone-" . randString(4);
?>

<? if (!empty($arPhones)) :?>
    <a href="tel:<?= CSolution::phone2int($arPhones[0]) ?>" <? if (count($arPhones) > 1): ?>data-dropdown-links="<?=$dropdownContainerId?>"<?endif;?> class="current<?= count($arPhones) > 1 ? ' more-btn' : ''?>"><i class="icon-phone-fill"></i><span><?=$arPhones[0]?></span><?= count($arPhones) > 1 ? '<i class="icon-arrow-drop-down-fill"></i>' : '' ?></a>
    <? if (count($arPhones) > 1): ?>
    <div class="dropdown-links" data-dropdown-links-id="<?=$dropdownContainerId?>">
    <? for ($i = 0; $i < count($arPhones); $i++): ?>
        <a class="item<?=$i == count($arPhones) - 1 ? ' last' : ''?>" href="tel:<?= CSolution::phone2int($arPhones[$i]) ?>"><?= $arPhones[$i] ?></a>
    <? endfor; ?>
    
    <? if (CSolution::$options['HEADER_CALLBACK'] == "Y"): ?>
        <a href="javascript:void(0)" class="btn btn-primary question-popup-btn"><?=GetMessage('HEADER_QUESTION_BUTTON')?></a>
    <? endif; ?>
    </div>
    <? endif; ?>
<? endif; ?>

<? if (CSolution::$options['HEADER_CALLBACK'] == "Y"): ?>
<a href="javascript:void(0)" class="btn btn-link question-popup-btn"><?=GetMessage('HEADER_QUESTION_BUTTON')?></a>

<? endif; ?>