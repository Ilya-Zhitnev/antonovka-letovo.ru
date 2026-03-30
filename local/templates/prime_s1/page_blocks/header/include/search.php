<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;
use Nextype\Prime\CCache;

CSolution::getInstance(SITE_ID);
?>

<div class="search-header">
    <? $APPLICATION->IncludeFile(SITE_DIR . 'include/search_line.php', array(), array('SHOW_BORDER' => false)); ?>
</div>