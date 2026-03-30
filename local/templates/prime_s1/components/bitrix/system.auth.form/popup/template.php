<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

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

<div class="auth-popup">
    <?
    if (isset($_REQUEST['is_ajax_auth']) && $_REQUEST['is_ajax_auth'] == 'y')
        $APPLICATION->RestartBuffer();
    ?>
    <?if($arResult["FORM_TYPE"] == "login"):?>
    <? if ($arResult['SHOW_ERRORS'] == 'Y' && $arResult['ERROR']): ?>
        <div class="alert alert-danger"><?=$arResult['ERROR_MESSAGE']['MESSAGE']?></div>
    <? endif; ?>
        
    <form name="system_auth_form<?=$arResult["RND"]?>" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
        <?if($arResult["BACKURL"] <> ''):?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
        <?endif?>
        <?foreach ($arResult["POST"] as $key => $value):?>
        <input type="hidden" name="<?=$key?>" value="<?=$value?>" />
        <?endforeach?>
        <input type="hidden" name="AUTH_FORM" value="Y" />
        <input type="hidden" name="TYPE" value="AUTH" />
        
        <div class="form-group light">
            <input type="text" name="USER_LOGIN" class="form-control<?=!empty($arValues['LOGIN']) ? ' filled' : ''?>" maxlength="50" value="<?=$arValues['LOGIN']?>" size="17" />
            <label><?=GetMessage("AUTH_LOGIN")?> <span class="danger-color">*</span></label>
        </div>
        
        <div class="form-group light">
            <input type="password" name="USER_PASSWORD" class="form-control" maxlength="255" size="17" autocomplete="off" />
            <label><?=GetMessage("AUTH_PASSWORD")?> <span class="danger-color">*</span></label>
        </div>
        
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
        
        <div class="row auth-actions align-items-center">
            <div class="col">
            <div class="form-group form-check">
                    <input type="checkbox" <?=isset($arResult['POST']['USER_REMEMBER']) ? 'checked="checked"' : ''?> id="USER_REMEMBER_<?=$arResult["RND"]?>" class="form-check-input" name="USER_REMEMBER" value="Y" />
                    <label for="USER_REMEMBER_<?=$arResult["RND"]?>" class="form-check-label" title="<?=GetMessage("AUTH_REMEMBER_ME")?>"><?echo GetMessage("AUTH_REMEMBER_SHORT")?></label>
            </div>
            </div>
            <div class="col-auto">
                <button type="submit" name="Login" class="btn btn-primary btn-block" value="Y"><?=GetMessage("AUTH_LOGIN_BUTTON")?></button>
            </div>
        </div>
           
        <?if($arResult["AUTH_SERVICES"]):?>
        <div class="auth-socials">
            <?
            $APPLICATION->IncludeComponent("bitrix:socserv.auth.form", "icons", 
                    array(
                            "AUTH_SERVICES"=>$arResult["AUTH_SERVICES"],
                            "SUFFIX"=>"form",
                    ), 
                    $component, 
                    array("HIDE_ICONS"=>"Y")
            );
            ?>
        </div>
        <?endif?>
        
        <div class="reg-text font-small">
        <?=GetMessage('auth_form_reg_and_forgot_text', Array (
            '#REGISTER_URL#' => $arResult["AUTH_REGISTER_URL"],
            '#FORGOT_PASSWORD_URL#' => $arResult["AUTH_FORGOT_PASSWORD_URL"],
        ))?>
        </div>
    </form>
        
    <? else: ?>
        <form action="<?=$arResult["AUTH_URL"]?>">
            <div class="authorized-text">
                <?=GetMessage('authorized_text', Array (
                    '#PROFILE_URL#' => $arResult["PROFILE_URL"],
                    '#USER_NAME#' => !empty($arResult["USER_NAME"]) ? $arResult["USER_NAME"] : $arResult["USER_LOGIN"]
                ))?>
            </div>
            <div class="row">
                <div class="col">
                    <a href="<?=$arResult["PROFILE_URL"]?>" class="btn btn-primary btn-block"><?=GetMessage("AUTH_PROFILE")?></a>
                </div>
                <div class="col-auto">
                    <button type="submit" value="yes" name="logout" class="btn btn-secondary btn-block"><?=GetMessage("AUTH_LOGOUT_BUTTON")?></button>
                </div>
            </div>
            
    </form>
    <? endif; ?>
        
    <?
    if (isset($_REQUEST['is_ajax_auth']) && $_REQUEST['is_ajax_auth'] == 'y')
        die;
    ?>
</div>