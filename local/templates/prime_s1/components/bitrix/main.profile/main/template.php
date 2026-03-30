<?
/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 */
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

if($arResult["SHOW_SMS_FIELD"] == true)
{
	CJSCore::Init('phone_auth');
}
?>



<div class="bx-auth-profile">

<? if (!empty($arResult["strProfileError"])): ?>
    <div class="alert alert-danger">
        <?=$arResult["strProfileError"]?>
    </div>
<? endif; ?>
    
<? if ($arResult['DATA_SAVED'] == 'Y'): ?>
    <div class="alert alert-success">
        <?=GetMessage('PROFILE_DATA_SAVED')?>
    </div>
<? endif; ?>

<?if($arResult["SHOW_SMS_FIELD"] == true):?>

<form method="post" action="<?=$arResult["FORM_TARGET"]?>">
    <?=$arResult["BX_SESSION_CHECK"]?>
    <input type="hidden" name="lang" value="<?=LANG?>" />
    <input type="hidden" name="ID" value=<?=$arResult["ID"]?> />
    <input type="hidden" name="SIGNED_DATA" value="<?=htmlspecialcharsbx($arResult["SIGNED_DATA"])?>" />
    
    <div class="form-group">
        <label><?echo GetMessage("main_profile_code")?><span class="starrequired">*</span></label>
        <input size="30" class="form-control" type="text" name="SMS_CODE" value="<?=htmlspecialcharsbx($arResult["SMS_CODE"])?>" autocomplete="off" />
    </div>
    
    <button type="submit" name="code_submit_button" value="y" class="btn btn-primary"><?echo GetMessage("main_profile_send")?></button>
    
</form>

<script>
new BX.PhoneAuth({
	containerId: 'bx_profile_resend',
	errorContainerId: 'bx_profile_error',
	interval: <?=$arResult["PHONE_CODE_RESEND_INTERVAL"]?>,
	data:
		<?=CUtil::PhpToJSObject([
			'signedData' => $arResult["SIGNED_DATA"],
		])?>,
	onError:
		function(response)
		{
			var errorDiv = BX('bx_profile_error');
			var errorNode = BX.findChildByClassName(errorDiv, 'errortext');
			errorNode.innerHTML = '';
			for(var i = 0; i < response.errors.length; i++)
			{
				errorNode.innerHTML = errorNode.innerHTML + BX.util.htmlspecialchars(response.errors[i].message) + '<br>';
			}
			errorDiv.style.display = '';
		}
});
</script>

<div id="bx_profile_error" style="display:none"><?ShowError("error")?></div>

<div id="bx_profile_resend"></div>

<?else:?>

<script type="text/javascript">
<!--
var opened_sections = [<?
$arResult["opened"] = $_COOKIE[$arResult["COOKIE_PREFIX"]."_user_profile_open"];
$arResult["opened"] = preg_replace("/[^a-z0-9_,]/i", "", $arResult["opened"]);
if (strlen($arResult["opened"]) > 0)
{
	echo "'".implode("', '", explode(",", $arResult["opened"]))."'";
}
else
{
	$arResult["opened"] = "reg";
	echo "'reg'";
}
?>];
//-->

var cookie_prefix = '<?=$arResult["COOKIE_PREFIX"]?>';
</script>

<form method="post" name="form1" action="<?=$arResult["FORM_TARGET"]?>" enctype="multipart/form-data">
    <?=$arResult["BX_SESSION_CHECK"]?>
    <input type="hidden" name="lang" value="<?=LANG?>" />
    <input type="hidden" name="ID" value=<?=$arResult["ID"]?> />
    <input type="hidden" name="LOGIN" maxlength="50" value="<? echo $arResult["arUser"]["LOGIN"]?>" />
    
    <div class="form-group">
        <label><?=GetMessage('NAME')?></label>
        <input class="form-control" name="NAME" maxlength="50" value="<?=$arResult["arUser"]["NAME"]?>" />
    </div>
    
    <div class="form-group">
        <label><?=GetMessage('LAST_NAME')?></label>
        <input class="form-control" name="LAST_NAME" maxlength="50" value="<?=$arResult["arUser"]["LAST_NAME"]?>" />
    </div>
    
    <div class="form-group">
        <label><?=GetMessage('EMAIL')?></label>
        <input class="form-control" name="EMAIL" maxlength="50" value="<?=$arResult["arUser"]["EMAIL"]?>" />
    </div>
    
    <?if($arResult["PHONE_REGISTRATION"]):?>
    <div class="form-group">
        <label><?echo GetMessage("main_profile_phone_number")?><?if($arResult["PHONE_REQUIRED"]):?><span class="starrequired">*</span><?endif?></label>
        <input type="text" class="form-control" data-mask="phone" name="PHONE_NUMBER" maxlength="50" value="<? echo $arResult["arUser"]["PHONE_NUMBER"]?>" />
    </div>
    <?endif?>
    
    <div class="form-group">
        <label><?=GetMessage('USER_PHONE')?></label>
	<input type="text" name="PERSONAL_PHONE" data-mask="phone" maxlength="255" class="form-control" value="<?=$arResult["arUser"]["PERSONAL_PHONE"]?>" />
    </div>
    
    <?if($arResult['CAN_EDIT_PASSWORD']):?>
        <div class="form-group">
            <label><?=GetMessage('NEW_PASSWORD_REQ')?></label>
            <input type="password" name="NEW_PASSWORD" maxlength="50" value="" autocomplete="off" class="form-control" />
            <small class="form-text text-muted"><?echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"];?></small>
        </div>
    
        <?if($arResult["SECURE_AUTH"]):?>
                                        <span class="bx-auth-secure" id="bx_auth_secure" title="<?echo GetMessage("AUTH_SECURE_NOTE")?>" style="display:none">
                                                <div class="bx-auth-secure-icon"></div>
                                        </span>
                                        <noscript>
                                        <span class="bx-auth-secure" title="<?echo GetMessage("AUTH_NONSECURE_NOTE")?>">
                                                <div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
                                        </span>
                                        </noscript>
        <script type="text/javascript">
        document.getElementById('bx_auth_secure').style.display = 'inline-block';
        </script>
        <?endif?>
        
        <div class="form-group">
            <label><?=GetMessage('NEW_PASSWORD_CONFIRM')?></label>
            <input class="form-control" type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" value="" autocomplete="off" />
        </div>
    <?endif?>
     
        
        
        <button type="submit" name="save" value="y" class="btn btn-primary"><?=(($arResult["ID"]>0) ? GetMessage("MAIN_SAVE") : GetMessage("MAIN_ADD"))?></button>
        <button type="reset" class="btn btn-outline-secondary"><?=GetMessage('MAIN_RESET');?></button>
	
</form>
<?
if($arResult["SOCSERV_ENABLED"])
{
	$APPLICATION->IncludeComponent("bitrix:socserv.auth.split", ".default", array(
			"SHOW_PROFILES" => "Y",
			"ALLOW_DELETE" => "Y"
		),
		false
	);
}
?>

<?endif?>

</div>