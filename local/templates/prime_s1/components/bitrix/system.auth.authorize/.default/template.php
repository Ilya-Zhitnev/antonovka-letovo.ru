<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Nextype\Prime\CSolution;

CSolution::getInstance(SITE_ID);

if (!empty($arResult['LAST_LOGIN']))
{
    $arUser = \CUser::GetList(($by="id"), ($order="desc"), Array ('LOGIN' => $arResult['LAST_LOGIN']))->fetch();
    if ($arUser)
    {
        $arResult['LAST_LOGIN'] = $arUser['EMAIL'];
    }
}

$arValues = Array (
    'LOGIN' => $arResult['LAST_LOGIN'],
    'PASSWORD' => ''
);

if (isset($arResult['POST']) && strlen($_REQUEST['USER_LOGIN']) > 0)
{
    $arValues['LOGIN'] = htmlspecialcharsbx($_REQUEST['USER_LOGIN']);
}

?>

<div class="authorization">
    <div class="wrap">
        <div class="title h3"><?=GetMessage('AUTH_PLEASE_AUTH')?></div>
            <form name="form_auth" method="post" target="_top" action="<?= $arResult["AUTH_URL"] ?>">
                <input type="hidden" name="AUTH_FORM" value="Y" />
                <input type="hidden" name="TYPE" value="AUTH" />
                <? if (strlen($arResult["BACKURL"]) > 0): ?>
                    <input type="hidden" name="backurl" value="<?= $arResult["BACKURL"] ?>" />
                <? endif ?>
                <? foreach ($arResult["POST"] as $key => $value): ?>
                    <input type="hidden" name="<?= $key ?>" value="<?= $value ?>" />
                <? endforeach ?>
            <?
            if (!empty($arParams["~AUTH_RESULT"])):
                $text = str_replace(array("<br>", "<br />"), "\n", $arParams["~AUTH_RESULT"]["MESSAGE"]);
                ?>
                <div class="alert alert-danger"><?= nl2br(htmlspecialcharsbx($text)) ?></div>
            <? endif ?>
                
            <?
                    if($arResult['ERROR_MESSAGE'] <> ''):
                            $text = str_replace(array("<br>", "<br />"), "\n", $arResult['ERROR_MESSAGE']);
                    ?>
                            <div class="alert alert-danger"><?=nl2br(htmlspecialcharsbx($text))?></div>
            <?endif?>
                
            <div class="user-info-inputs">
                <div class="form-group email light">

                    <input type="text" name="USER_LOGIN" value="<?=$arValues["LOGIN"]?>" class="form-control" id="email" aria-describedby="emailHelp" >
                    <label for="email"><?=GetMessage("AUTH_LOGIN")?></label>
                </div>

                <div class="form-group password light">

                    <input type="password" name="USER_PASSWORD" class="form-control" id="password">
                    <label for="password"><?=GetMessage("AUTH_PASSWORD")?></label>
                </div>
            </div>
            
            <? if ($arResult["SECURE_AUTH"]): ?>
                <span class="input-container" id="bx_auth_secure" title="<? echo GetMessage("AUTH_SECURE_NOTE") ?>" style="display:none">
                    <div class="bx-auth-secure-icon"></div>
                </span>
                <noscript>
                    <span class="bx-auth-secure" title="<? echo GetMessage("AUTH_NONSECURE_NOTE") ?>">
                        <div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
                    </span>
                </noscript>
                <script type="text/javascript">
                    document.getElementById('bx_auth_secure').style.display = 'inline-block';
                </script>
            <? endif ?>
                
            <?if ($arResult["CAPTCHA_CODE"]):?>
            <div class="form-group">
                <label><?echo GetMessage("AUTH_CAPTCHA_PROMT")?><span class="danger-color">*</span></label>
                <div class="row">
                    <div class="col">
                        <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />
                        <img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="captcha_word" maxlength="50" value="" />
                    </div>
                </div>
            </div>
            <?endif?>
                            
            <div class="row m-0 align-items-center">
                <?if ($arResult["STORE_PASSWORD"] == "Y"):?>
                <div class="form-group form-check">
                    <input type="checkbox" name="USER_REMEMBER" value="Y" class="form-check-input" id="remember-me-check">
                    <label class="form-check-label remember-me-label" for="remember-me-check"><?=GetMessage("AUTH_REMEMBER_ME")?></label>
                </div>
                <? endif; ?>
                
                <button type="submit" name="Login" value="Y" class="btn btn-primary btn-submit btn-m"><?=GetMessage("AUTH_AUTHORIZE")?></button>
            </div>
        </form>
        
        <? if ($arResult["AUTH_SERVICES"]): ?>
            <?
            $APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "", array(
                "AUTH_SERVICES" => $arResult["AUTH_SERVICES"],
                "CURRENT_SERVICE" => $arResult["CURRENT_SERVICE"],
                "AUTH_URL" => $arResult["AUTH_URL"],
                "POST" => $arResult["POST"],
                "SHOW_TITLES" => $arResult["FOR_INTRANET"] ? 'N' : 'Y',
                "FOR_SPLIT" => $arResult["FOR_INTRANET"] ? 'Y' : 'N',
                "AUTH_LINE" => $arResult["FOR_INTRANET"] ? 'N' : 'Y',
                    ), $component, array("HIDE_ICONS" => "Y")
            );
            ?>
        <? endif ?>
        
        <span class="help font-small">
            <?=GetMessage('AUTH_HELP_TEXT', Array (
                "#REGISTRATION_URL#" => $arParams["NOT_SHOW_LINKS"] != "Y" && $arResult["NEW_USER_REGISTRATION"] == "Y" && $arParams["AUTHORIZE_REGISTRATION"] != "Y" ? $arResult["AUTH_REGISTER_URL"] : '',
                "#FORGOT_PASSWORD_URL#" => $arParams["NOT_SHOW_LINKS"] != "Y" ? $arResult["AUTH_FORGOT_PASSWORD_URL"] : ''
            )); ?>
        </span>
    </div>
</div>

