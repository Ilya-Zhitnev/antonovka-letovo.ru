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

<? if (!empty($arImages)): ?>

    <div class="gallery" id="<?=$arBlockParams['ID']?>">

        <div class="images">
            <div class="top-block">
                <div class="count">
                    <?= $arBlockParams['DESCRIPTION'] ?>
                </div>
                <div class="showing">
                    <div class="buttons"> 
                        <a href="#" data-show-container-entity="cards" rel="nofollow" class="icon"><i class="icon-function-line icon-2"></i></a>
                        <a href="#" data-show-container-entity="slides" rel="nofollow" class="icon carousel-view"><span></span></a>
                    </div>
                </div>
            </div>
            
            <div class="items active blocks row" data-container-entity="cards">
                <? foreach ($arImages as $arImage): ?>
                <div class="item-wrap col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="<?=$arImage['img']?>" rel="lightbox" class="link item">
                        <?
                        Nextype\Prime\CSolution::showBackgroundImage(Array (
                            'SRC' => $arImage['img'],
                            'CLASS' => 'img'
                        ), true);
                        ?>
                    </a>
                </div>
                <? endforeach; ?>
            </div>

            <div class="items carousel" data-container-entity="slides">
                <div class="events-img">
                    <div class="fotorama" data-entity="fotorama" data-role="events-images" data-allowfullscreen="true" data-nav="thumbs"
                         data-thumbmargin="4" data-width="100%" data-maxheight="100%" data-ratio="3/2" data-thumbfit="contain"
                         data-fit="contain">
                    </div>
                </div>
                
            </div>

        </div>
        
        <script>
                $(function () {
                    var $fotoramaDiv = $('#<?=$arBlockParams['ID']?> [data-entity="fotorama"]').fotorama({
                        data: <?= CUtil::PhpToJSObject($arImages) ?>
                    });
                    
                    $('#<?=$arBlockParams['ID']?> [data-show-container-entity]').on('click', function (event) {
                        event.preventDefault();
                        var containerId = $(this).attr('data-show-container-entity');
                        if (containerId !== undefined && containerId != "") {
                            $('#<?=$arBlockParams['ID']?> [data-container-entity]').removeClass('active');
                            $('#<?=$arBlockParams['ID']?> [data-container-entity="'+containerId+'"]').addClass('active');
                        }
                        return false;
                    })
                });
        </script>


    </div>



<? endif; ?>