<?
/**
 * Bitrix Framework
 * @package bitrix
 * @subpackage main
 * @copyright 2001-2014 Bitrix
 */

/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

use Nextype\Prime\CSolution;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

CSolution::getInstance(SITE_ID);

if($arResult["SHOW_SMS_FIELD"] == true)
{
	CJSCore::Init('phone_auth');
}

?>

<?if($arResult["SHOW_SMS_FIELD"] == true):?>
<div class="registration">
    <div class="wrap">

        <div class="title h3"><?=GetMessage("AUTH_REGISTER")?></div>

        <? if (!empty($arParams["~AUTH_RESULT"]['MESSAGE'])): ?>
        <div class="alert<?=$arParams["~AUTH_RESULT"]['TYPE'] == 'ERROR' ? ' alert-danger' : ''?>"><?=$arParams["~AUTH_RESULT"]['MESSAGE']?></div>
        <? endif; ?>

        <div id="bx_register_error" class="alert alert-danger" style="display:none"><?ShowError("error")?></div>

        <form method="post" action="<?=$arResult["AUTH_URL"]?>" name="regform">
        <input type="hidden" name="SIGNED_DATA" value="<?=htmlspecialcharsbx($arResult["SIGNED_DATA"])?>" />
        <div class="user-info-inputs">
            <div class="form-group light">

                <input type="text" name="SMS_CODE" value="<?=htmlspecialcharsbx($arResult["SMS_CODE"])?>" autocomplete="off" class="form-control">
                <label for="name"><?=GetMessage("main_register_sms_code")?><span class="danger-color">*</span></label>
            </div>
        </div>

        <p id="bx_register_resend"></p>

        <button type="submit" class="btn btn-primary btn-submit btn-m" name="code_submit_button" value="Y"><?=GetMessage("main_register_sms_send")?></button>

        </form>
    </div>
</div>

<script>
new BX.PhoneAuth({
	containerId: 'bx_register_resend',
	errorContainerId: 'bx_register_error',
	interval: <?=$arResult["PHONE_CODE_RESEND_INTERVAL"]?>,
	data:
		<?=CUtil::PhpToJSObject([
			'signedData' => $arResult["SIGNED_DATA"],
		])?>,
	onError:
		function(response)
		{
			var errorDiv = BX('bx_register_error');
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

<?elseif(!$arResult["SHOW_EMAIL_SENT_CONFIRMATION"]):?>

<div class="registration">
    <div class="wrap">
        <div class="title h3"><?=GetMessage("AUTH_REGISTER")?></div>

        <? if (!empty($arParams["~AUTH_RESULT"]['MESSAGE'])): ?>
        <div class="alert<?=$arParams["~AUTH_RESULT"]['TYPE'] == 'ERROR' ? ' alert-danger' : ''?>"><?=$arParams["~AUTH_RESULT"]['MESSAGE']?></div>
        <? endif; ?>

        <?if($arResult["SHOW_EMAIL_SENT_CONFIRMATION"]):?>
        <div class="alert alert-success">
                <?echo GetMessage("AUTH_EMAIL_SENT")?>
        </div>
        <?endif;?>

        <?if(!$arResult["SHOW_EMAIL_SENT_CONFIRMATION"] && $arResult["USE_EMAIL_CONFIRMATION"] === "Y"):?>
        <div class="alert alert-success">
            <?echo GetMessage("AUTH_EMAIL_WILL_BE_SENT")?>
        </div>
        <?endif?>

        <form method="post" action="<?=$arResult["AUTH_URL"]?>" name="bform" enctype="multipart/form-data">
	<input type="hidden" name="AUTH_FORM" value="Y" />
	<input type="hidden" name="TYPE" value="REGISTRATION" />

            <div class="user-info-inputs">
                <div class="form-group light">

                    <input type="text" name="USER_NAME" maxlength="50" required value="<?=$arResult["USER_NAME"]?>" class="form-control">
                    <label for="name"><?=GetMessage("AUTH_NAME")?><span class="danger-color">*</span></label>
                </div>

                <div class="form-group light">

                    <input type="text" class="form-control" name="USER_LAST_NAME"  maxlength="50" required value="<?=$arResult["USER_LAST_NAME"]?>">
                    <label for="second-name"><?=GetMessage("AUTH_LAST_NAME")?><span class="danger-color">*</span></label>
                </div>

<!--                --><?//if($arResult["EMAIL_REGISTRATION"]):?>
                <div class="form-group light">
                    <input type="text" name="USER_EMAIL" maxlength="255" required value="<?=$arResult["USER_EMAIL"]?>" class="form-control" />
                    <label><?=GetMessage("AUTH_EMAIL")?><span class="danger-color">*</span></label>
                </div>
<!--                --><?//endif?>

                <?if($arResult["PHONE_REGISTRATION"]):?>
                <div class="form-group light">
                    <input type="text" name="USER_PHONE_NUMBER" data-mask="phone" maxlength="255" value="<?=$arResult["USER_PHONE_NUMBER"]?>" class="form-control" />
                    <label><?=GetMessage("main_register_phone_number")?><?if($arResult["PHONE_REQUIRED"]):?><span class="danger-color">*</span><?endif;?></label>
                </div>
                <?endif?>

                <?if($arResult["USER_PROPERTIES"]["SHOW"] == "Y"):?>
                <?foreach ($arResult["USER_PROPERTIES"]["DATA"] as $FIELD_NAME => $arUserField):?>
                <div class="form-group light">
                    <?if ($FIELD_NAME == 'UF_UCHASTOK') {
                        $arUserField['USER_TYPE']['USE_FIELD_COMPONENT'] = 0;
                    } ?>
                    <?$APPLICATION->IncludeComponent(
                                                "bitrix:system.field.edit",
                                                $arUserField["USER_TYPE"]["USER_TYPE_ID"],
                                                array("bVarsFromForm" => $arResult["bVarsFromForm"], "arUserField" => $arUserField, "form_name" => "bform"), null, array("HIDE_ICONS"=>"Y"));?>
                    <label><?=$arUserField["EDIT_FORM_LABEL"]?><?if($arUserField["MANDATORY"]=="Y"):?><span class="danger-color">*</span><?endif;?></label>


                </div>
                <?endforeach;?>
                <?endif;?>
                <div class="form-group light">
                    <input type="text" readonly name="USER_LOGIN" class="form-control filled" autocomplete="off" tabindex="-1">
                    <label><?=GetMessage("AUTH_LOGIN")?><span class="danger-color">*</span></label>
                </div>

                <div class="form-group light">
                    <input type="password" name="USER_PASSWORD" maxlength="255" value="<?=$arResult["USER_PASSWORD"]?>" class="form-control" autocomplete="off" />
                    <label><?=GetMessage("AUTH_PASSWORD_REQ")?><span class="danger-color">*</span></label>
                </div>

                <div class="form-group light">
                    <input type="password" name="USER_CONFIRM_PASSWORD" maxlength="255" value="<?=$arResult["USER_CONFIRM_PASSWORD"]?>" class="form-control" autocomplete="off" />
                    <label><?=GetMessage("AUTH_CONFIRM")?><span class="danger-color">*</span></label>
		</div>

                <? if ($arResult["USE_CAPTCHA"] == "Y"): ?>
                <div class="form-group">
                    <label><?=GetMessage("CAPTCHA_REGF_TITLE")?><span class="danger-color">*</span></label>
                    <div class="row">
                        <div class="col-auto">
                            <input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
                            <img src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
                        </div>
                        <div class="col-auto">
                            <input type="text" name="captcha_word" class="form-control" maxlength="50" value="" autocomplete="off" />
                        </div>
                    </div>
                </div>
		<? endif; ?>


            </div>

            <?
            if (CSolution::$options['FORM_POLICY'] == 'Y')
            {
                $APPLICATION->IncludeComponent(
                        "bitrix:main.include", "", array(
                    "PATH" => SITE_DIR . "include/form_policy_checkbox.php",
                    "AREA_FILE_SHOW" => "file",
                    "AREA_FILE_SUFFIX" => "",
                    "AREA_FILE_RECURSIVE" => "Y",
                    "EDIT_TEMPLATE" => "standard.php",
                    "FORM_ID" => $sID,
                    "CHECKED" => CSolution::$options['FORM_POLICY_CHECKED'],
                    "DETAIL_PAGE_URL" => str_replace("#SITE_DIR#", SITE_DIR, CSolution::$options['LINK_PROCESSING_POLICY']),
                        ), false
                );
            }
            ?>


            <button type="submit" class="btn btn-primary btn-submit btn-m" name="Register" value="Y"><?=GetMessage("AUTH_REGISTER_BTN")?></button>
        </form>
        <span class="help font-small">
            <?=GetMessage("AUTH_BOTTOM_TEXT", Array (
                "#AUTH_URL#" => $arResult["AUTH_AUTH_URL"]
            ))?>
        </span>
    </div>
</div>
    <script>
        var a = {"Ё":"YO","Й":"I","Ц":"TS","У":"U","К":"K","Е":"E","Н":"N","Г":"G","Ш":"SH","Щ":"SCH","З":"Z","Х":"H","Ъ":"'","ё":"yo","й":"i","ц":"ts","у":"u","к":"k","е":"e","н":"n","г":"g","ш":"sh","щ":"sch","з":"z","х":"h","ъ":"'","Ф":"F","Ы":"I","В":"V","А":"a","П":"P","Р":"R","О":"O","Л":"L","Д":"D","Ж":"ZH","Э":"E","ф":"f","ы":"i","в":"v","а":"a","п":"p","р":"r","о":"o","л":"l","д":"d","ж":"zh","э":"e","Я":"Ya","Ч":"CH","С":"S","М":"M","И":"I","Т":"T","Ь":"'","Б":"B","Ю":"YU","я":"ya","ч":"ch","с":"s","м":"m","и":"i","т":"t","ь":"'","б":"b","ю":"yu"};

        function transliterate(word){
            return word.split('').map(function (char) {
                return a[char] || char;
            }).join("");
        }
        $(document).ready(function() {


            var $name = $('.user-info-inputs input[name="USER_NAME"]');
            var $lastName = $('.user-info-inputs input[name="USER_LAST_NAME"]');
            var $area = $('.user-info-inputs input[name="UF_UCHASTOK"]');
            var $login = $('.user-info-inputs input[name="USER_LOGIN"]');

            var $inputs = $name.add($lastName).add($area);
            $inputs.on('change paste keyup', generateLogin);
            console.log($inputs);

            function generateLogin() {
                console.log('login');
                var login = '';
                var delimiter = '_'
                if ($name.val() !== '' && $lastName.val() !== '' && $area.val() !== '') {
                    login += transliterate($lastName.val().toLowerCase());
                    login += delimiter;
                    login += transliterate($name.val().substr(0, 1).toLowerCase());
                    login += delimiter;
                    login += transliterate($area.val().replace(/[-\/]/g,'_'));
                    debugger;
                    login = login.trim();
                    $login.val(login).removeClass('border-danger');

                }else{
                    $login.val('').addClass('border-danger');
                }
            }
            generateLogin();
            $.mask.definitions['h'] = "[А-Яа-я0-9/\-]";
            $area.mask('h?hhhhhhhhhhh', {placeholder: ''});
        });
    </script>

<? endif; ?>

