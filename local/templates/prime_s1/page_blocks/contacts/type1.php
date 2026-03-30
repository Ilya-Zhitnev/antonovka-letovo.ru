<div class="content-wrapper contacts">
    <div class="contacts-page type-1">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-12">
                    <div class="contacts-item"  itemscope itemtype="http://schema.org/LocalBusiness">
                        <div class="row no-gutters flex-md-row flex-column">
                            
                            <? include($_SERVER['DOCUMENT_ROOT'] . SITE_DIR . 'include/page_blocks/contacts/contacts.php'); ?>
                            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/form.php'); ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <? $APPLICATION->IncludeFile(SITE_DIR . 'include/page_blocks/contacts/map.php'); ?>
        
    </div>
</div>