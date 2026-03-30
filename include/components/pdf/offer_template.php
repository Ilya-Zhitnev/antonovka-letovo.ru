<?
define('PDF_FONT', 'Arial');
define('PDF_FONT_SIZE', '10');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
    </head>
    <body>


        <table border="0" cellspacing="0" cellpadding="0" style="border: none; border-bottom: 2px solid #000; padding-bottom: 32px;">
            <tr style="vertical-align: top">
                <td style="vertical-align: top">
                    <? if ($arResult['SITE_LOGO']['SRC']): ?>
                    <img src="<?=$arResult['SITE_LOGO']['SRC']?>" style="width: 150px; height: 40px; margin-right: 52px;" />
                    <? endif; ?>
                </td>
                <td style="width: 165px; vertical-align: top">
                    <? if (!empty($arResult['COMPANY']['PHONES'])): ?>
                    <div class="phones">
                        <? foreach ($arResult['COMPANY']['PHONES'] as $key => $phone): ?>
                            <?=$phone?> 
                            <? if($key != count($arResult['COMPANY']['PHONES']) - 1): ?><br><? endif; ?>
                        <? endforeach; ?>
                    </div>
                    <? endif; ?>
                </td>
                <td style="width: 200px; vertical-align: top">
                    <?=$arResult['COMPANY']['ADDRESS']?>
                </td>
                <td style="width: 110px; vertical-align: top">
                    <?=$arResult['COMPANY']['EMAIL']?> 
                </td>
            </tr>
        </table>
        
        <? if (!empty($arResult['BASKET']['ITEMS'])): ?>
        <table cellspacing="0" style="margin-top: 32px;">
            <caption style="margin-top: 64px; text-align: left; font-size: 36px; line-height: 48px; letter-spacing: -0.03em; font-family: Arial; font-style: normal; font-weight: normal;">Подборка</caption>
            <tr>
                <th style="padding-bottom: 12px; border-bottom: 1px solid #606060; text-align: left; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">Фото</th>
                <th style="padding-bottom: 12px; border-bottom: 1px solid #606060; text-align: left; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">Наименование</th>
                <th style="padding-bottom: 12px; border-bottom: 1px solid #606060; text-align: right; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">Цена</th>
                <th style="padding-bottom: 12px; border-bottom: 1px solid #606060; text-align: right; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">Количество</th>
                <th style="padding-bottom: 12px; border-bottom: 1px solid #606060; text-align: right; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">Сумма</th>
            </tr>
            <? foreach ($arResult['BASKET']['ITEMS'] as $arItem): ?>
            
            <tr>
                <td style="width: 112px; text-align: center; border-bottom: 1px solid #606060; padding: 16px 10px 16px 0;  ">
                    <? if (!empty($arItem['PREVIEW_PICTURE'])): ?>
                        <img src="<?=$_SERVER['DOCUMENT_ROOT'] . \CFile::GetPath($arItem['PREVIEW_PICTURE'])?>" style="width: 80px; height: 80px;" />
                    <? endif; ?>
                </td>
                <td style="width: 280px; text-align: left; border-bottom: 1px solid #606060; padding: 16px 0; font-size: 16px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">
                    <?=$arItem['NAME']?>
                </td>
                <td style="width: 120px; text-align: right; border-bottom: 1px solid #606060; padding: 16px 0; font-weight: bold; font-size: 14px; line-height: 24px; font-family: Arial; font-style: normal;">
                    <?
                        if (!empty($arItem['PRICE']['RESULT_PRICE']['DISCOUNT_PRICE_PRINT']))
                        {
                            if ($arItem['MEASURE'])
                            {
                                echo \Nextype\Prime\CSolution::CurrencyFormat($arItem['PRICE']['RESULT_PRICE']['DISCOUNT_PRICE'], $arItem['PRICE']['RESULT_PRICE']['CURRENCY']) . "/" . $arItem['MEASURE']['SYMBOL'] . ".";
                            }
                            else
                            {
                                echo \Nextype\Prime\CSolution::CurrencyFormat($arItem['PRICE']['RESULT_PRICE']['DISCOUNT_PRICE'], $arItem['PRICE']['RESULT_PRICE']['CURRENCY']);
                            }
                        }
                        
                        ?>
                </td>
                <td style="width: 110px; text-align: right; border-bottom: 1px solid #606060; padding: 16px 0; font-size: 14px; line-height: 24px; font-family: Arial; font-style: normal; font-weight: normal;">
                    <?=$arItem['QUANTITY']?>
                    <?=$arItem['MEASURE'] ? $arItem['MEASURE']['SYMBOL'] . "." : "" ?>
                </td>
                <td style="width: 100px; text-align: right; border-bottom: 1px solid #606060; padding: 16px 0; font-weight: bold; font-size: 14px; line-height: 24px; font-family: Arial; font-style: normal;">
                    <?=\Nextype\Prime\CSolution::CurrencyFormat($arItem['PRICE']['RESULT_PRICE']['DISCOUNT_PRICE'] * $arItem['QUANTITY'], $arItem['PRICE']['RESULT_PRICE']['CURRENCY'])?>
                </td>
            </tr>
            <? endforeach; ?>

            <tr>
                <td colspan="5" style="text-align: right; padding-top: 16px; font-size: 18px; line-height: 26px; font-family: Arial; font-style: normal; font-weight: bold; white-space: nowrap;">Итого:&emsp;<?=$arResult['BASKET']['TOTAL']['DISCOUNT_RESULT_PRINT']?></td>
            </tr>

        </table>
        <? endif; ?>
        
    </body>
</html>
