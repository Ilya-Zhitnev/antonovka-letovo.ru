<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if (!empty($arBlockParams['FILES']) && is_array($arBlockParams['FILES']))
{
    foreach ($arBlockParams['FILES'] as $key => $arDoc)
    {
        $arDocId = $arDoc['VALUE'];
        
        if (!empty($arDocId))
        {
            if ($arFile = CFile::GetFileArray($arDocId))
            {
                $fileinfo = explode(".", $arFile['ORIGINAL_NAME']);
                
                $arFile['EXTENSION'] = trim(strtolower(end($fileinfo)));
                $arFile['NAME'] = str_replace("." . end($fileinfo), "", $arFile['ORIGINAL_NAME']);
                $arFile['PATH'] = CFile::GetPath($arFile['ID']);
                
                $arFile['FILE_SIZE'] = $arFile['FILE_SIZE'] / 1000;
        
                if ($arFile['FILE_SIZE'] < 1024)
                    $arFile['FILE_SIZE'] = round($arFile['FILE_SIZE'], 0) . " " . GetMessage('FILE_SIZE_KB');
                else
                    $arFile['FILE_SIZE'] = round($arFile['FILE_SIZE'] / 1024, 2) . " " . GetMessage('FILE_SIZE_MB');
                
                $arBlockParams['FILES'][$key] = $arFile;
            }
            else
            {
                unset($arBlockParams['FILES'][$key]);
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

<? if (!empty($arBlockParams['FILES'])): ?>
<div class="documents">
        <div class="wrap">
            <? foreach ($arBlockParams['FILES'] as $arDoc): ?>
            <div class="document font-p">
                <? if (file_exists($_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . "/images/icons/".$arDoc['EXTENSION'].".svg")): ?>
                <img src="<?= SITE_TEMPLATE_PATH ?>/images/icons/<?=$arDoc['EXTENSION']?>.svg" alt="">
                <? else: ?>
                <img src="<?= SITE_TEMPLATE_PATH ?>/images/icons/other.svg" alt="">
                <? endif; ?>
                <div class="document-info">
                    <a href="<?=$arDoc['SRC']?>" <?=(in_array($arDoc['EXTENSION'], Array ("png", "jpg", "jpeg", "gif"))) ? 'rel="lightbox"' : '' ?> target="_blank" class="title"><?=!empty($arDoc['DESCRIPTION']) ? $arDoc['DESCRIPTION'] : $arDoc['ORIGINAL_NAME']?></a>
                    <div class="size"><?=$arDoc['FILE_SIZE']?></div>
                </div>
                <div class="buttons">
                    <? if (in_array($arDoc['EXTENSION'], Array ("png", "jpg", "jpeg", "gif"))): ?>
                    <a href="<?=$arDoc['SRC']?>" rel="lightbox" class="btn btn-light btn-fullscreen">
                        <i class="icon-fullscreen-line"></i>
                    </a>
                    <? else: ?>
                    <a href="<?=$arDoc['SRC']?>" target="_blank" class="btn btn-light btn-download">
                        <i class="icon-download-line"></i>
                    </a>
                    <? endif; ?>
                </div>
            </div>
            <? endforeach; ?>
        </div>
    </div>
<? endif; ?>