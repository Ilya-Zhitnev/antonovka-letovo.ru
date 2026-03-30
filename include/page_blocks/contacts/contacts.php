<?

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;


if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
    $arPhones = $GLOBALS['arCurrentRegion']['PROPERTIES']['ALL_PHONES']['VALUE'];
else
    $arPhones = !empty(CSolution::$options['CONTACT_PHONES']) ? unserialize(CSolution::$options['CONTACT_PHONES']) : Array();

$CSolution = \Nextype\Prime\CSolution::getInstance();

$address = CSolution::ShowAddress();
$worktime = CSolution::ShowWorktime();
$email = CSolution::ShowEmail();
$logo = CSolution::getSiteLogo();

?>


<div class="col">
    <div class="left-block">
        <meta itemprop="image" content="<?=$logo['DEFAULT']?>"></meta>
        
        <div itemprop="name" class="heading h3">
            <?
            if (CSolution::$options['LOCATIONS_ENABLED'] != "Y")
                $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/main_title.php');
            else
                $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/main_title_region.php');
            ?>
        </div>
        <div class="properties row no-gutters">
            <div class="property-wrap col-12 col-lg-6 col-xl-3">
                <div class="property phone">
                    <div class="title font-overline">
                        <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/phone_title.php");?>
                    </div>
                    <? foreach ($arPhones as $phoneNumber): ?>
                        <div class="value font-p" itemprop="telephone">
                            <a href="tel:<?= CSolution::phone2int($phoneNumber) ?>"
                               ><?= $phoneNumber ?></a>
                        </div>
                    <? endforeach; ?>

                </div>
            </div>
            
            <? if (!empty($address)): ?>
            <div class="property-wrap col-12 col-lg-6 col-xl-3">
                <div class="property adress">
                    <div class="title font-overline">
                        <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/address_title.php");?>
                    </div>
                    <div class="value font-p" itemprop="address"><?= $address; ?></div>
                </div>
            </div>
            <? endif; ?>
            
            <? if (!empty($worktime)): ?>
            <div class="property-wrap col-12 col-lg-6 col-xl-3">
                <div class="property schedule">
                    <div class="title font-overline">
                        <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/work_time_title.php");?>
                    </div>
                    <div class="value font-p" itemprop="openingHours"><?= $worktime?></div>

                </div>
            </div>
            
            <? endif; ?>
            
            <? if (!empty($email)): ?>
            <div class="property-wrap col-12 col-lg-6 col-xl-3">
                <div class="property e-mail">
                    <div class="title font-overline">
                        <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/email_title.php");?>
                    </div>
                    <div class="value font-p">
                        <a href="mailto:<?= $email ?>"
                           ><span itemprop="email"><?= $email ?></span></a>
                    </div>
                </div>
            </div>
            <? endif; ?>
            
        </div>

        <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/socials.php");?>

        <div class="description font-p" itemprop="description">
            
                <?$APPLICATION->IncludeFile(SITE_DIR . "include/page_blocks/contacts/description.php");?>
            
        </div>
    </div>
</div>