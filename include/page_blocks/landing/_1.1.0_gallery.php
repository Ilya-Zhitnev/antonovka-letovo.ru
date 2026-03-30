<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arImages = Array ();
if (!empty($arBlockParams['FILES']) && is_array($arBlockParams['FILES']))
{
    foreach ($arBlockParams['FILES'] as $key => $arImage)
    {
        $arImageId = $arImage['VALUE'];
        
        if (!empty($arImageId))
        {
            $arImage = CFile::ResizeImageGet($arImageId, array('width'=>1000, 'height'=>1000), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
            $arThumb = CFile::ResizeImageGet($arImageId, array('width'=>300, 'height'=>300), BX_RESIZE_IMAGE_EXACT);
            
            $arImages[] = Array (
                'img' => $arImage['src'],
                'thumb' => $arThumb['src'],
            );
            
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

<? if (!empty($arImages)): ?>
<div class="fotorama" data-allowfullscreen="true" data-nav="thumbs" data-thumbmargin="4" data-entity="fotorama" data-width="100%" data-maxheight="512" data-ratio="3/2" data-thumbfit="contain"></div>

<script>
$(function () {
    var $fotoramaDiv = $('[data-entity="fotorama"]').fotorama({
        data: <?= CUtil::PhpToJSObject($arImages) ?>
    });
});
</script>
<? endif; ?>