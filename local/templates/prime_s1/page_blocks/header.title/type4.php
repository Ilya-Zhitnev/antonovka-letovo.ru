<?
use Nextype\Prime\CSolution;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

$arSectionProperties = CSolution::getSectionProperties();
$bCustom = !empty($arSectionProperties['headerBackgroundImage']) || !empty($arSectionProperties['headerBackgroundVideo']) ? true : false;
?>
<? if (!$bCustom): ?>
<div class="header-title type-4">
    <div class="container">
        <? $APPLICATION->IncludeFile(SITE_DIR . 'include/breadcrumbs.php'); ?>
        <h1 id="pagetitle"><?=$APPLICATION->GetTitle(false) ?></h1>
    </div>
</div>
<? else: ?>
<div class="header-title custom <?=$arSectionProperties['headerTextColor'] == 'white' ? 'white' : 'black'?>">
    <div class="background" style="background-image: url('<?=$arSectionProperties['headerBackgroundImage']?>')">
        <? if (!empty($arSectionProperties['headerBackgroundVideo'])): ?>
        <video src="<?=$arSectionProperties['headerBackgroundVideo']?>" loop muted autoplay width="100%" height="100%">
            <source src="<?=$arSectionProperties['headerBackgroundVideo']?>" type="video/mp4">
        </video> 
        <? endif; ?>
    </div>
    <div class="container">
        <h1 id="pagetitle"><?=$APPLICATION->GetTitle(false) ?></h1>
        <? if (!empty($arSectionProperties['headerBackgroundDescription'])): ?>
        <div class="description font-big">
            <?=$arSectionProperties['headerBackgroundDescription']?>
        </div>
        <? endif; ?>
    </div>
</div>
<? endif; ?>
