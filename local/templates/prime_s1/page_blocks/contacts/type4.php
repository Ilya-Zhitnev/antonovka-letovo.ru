<?

use Nextype\Prime\CSolution;
use Nextype\Prime\CLocations;

CSolution::getInstance(SITE_ID);

if (CSolution::$options['LOCATIONS_ENABLED'] == "Y")
    $arPhones = $GLOBALS['arCurrentRegion']['PROPERTIES']['ALL_PHONES']['VALUE'];
else
    $arPhones = !empty(CSolution::$options['CONTACT_PHONES']) ? unserialize(CSolution::$options['CONTACT_PHONES']) : Array();


?>
<div class="content-wrapper contacts">
<div class="contacts-page type-4" >
    
            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/map.php'); ?>
    
            <div class="container">

                <div class="row no-gutters">
                    <div class="col-12">
                        <div class="contacts-item"  itemscope itemtype="http://schema.org/LocalBusiness">
                            <div class="row no-gutters flex-md-row flex-column">
                                <? include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . "include/page_blocks/contacts/contacts_short.php"); ?>
                                <div class="col-auto">
                                    <div class="right-block">
                                        <? include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . "include/page_blocks/contacts/socials.php"); ?>

                                        <div class="form-footer" itemscope itemtype="http://schema.org/InteractAction">
                                            <a href="javascript:void(0);" class="btn btn-primary btn-m question-popup-btn"><?=GetMessage('CONTACTS_BUTTON_TITLE')?></a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
</div>