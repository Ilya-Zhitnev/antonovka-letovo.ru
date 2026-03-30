<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arItems = Array ();
if (!empty($arBlockParams['ITEMS']) && is_array($arBlockParams['ITEMS']))
{
    foreach ($arBlockParams['ITEMS'] as $arItem)
    {
        if (!empty($arItem['VALUE']))
        {
            if (strpos($arItem['VALUE'], "youtube") !== false || strpos($arItem['VALUE'], "youtu.be") !== false)
            {
                $src = explode("/", $arItem['VALUE']);
                $arItems[] = "https://www.youtube.com/embed/" . end($src);
            }
        }
    }
}

?>

<? if (!empty($arBlockParams['TITLE'])): ?>
<div class="h2"><?=$arBlockParams['TITLE']?></div>
<? endif; ?>

<? if (!empty($arBlockParams['DESCRIPTION'])): ?>
<div class="text-before-items">
    <?=$arBlockParams['DESCRIPTION']?>
</div>
<? endif; ?>

<? if (!empty($arItems)): ?>
<div class="videos-list">
    <? foreach ($arItems as $src): ?>
    <div class="video">
        <iframe height="670" src="<?=$src?>" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <? endforeach; ?>
</div>
<? endif; ?>