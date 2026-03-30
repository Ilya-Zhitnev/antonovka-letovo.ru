<? $templateType = \Nextype\Prime\CSolution::$options['HOMEPAGE_TEASERS_TYPE'] ?>

<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?= $arParams['BACKGROUND'] ?> <?= $templateType == "type1" ? 'no-padding' : '' ?>">
    <div class="teasers-section <?= $templateType ?>">
        <div class="<?= $templateType == "type1" ? 'wrap' : 'wrapper' ?>">

            <div class="container">
                <ul class="list nums reset-ul-list row d-flex justify-content-center">
                    <li class="item col-lg-3">
                        <div class="number">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-first-number.php'); ?>
                        </div>

                        <div class="item-heading font-element-title">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-first-title.php'); ?>
                        </div>

                        <div class="item-text font-small">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-first-desc.php'); ?>
                        </div>
                    </li>


                    <li class="item col-lg-3">
                        <div class="number">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-second-number.php'); ?>
                        </div>

                        <div class="item-heading font-element-title">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-second-title.php'); ?>
                        </div>

                        <div class="item-text font-small">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-second-desc.php'); ?>
                        </div>
                    </li>

                    <li class="item col-lg-3">
                        <div class="number">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-third-number.php'); ?>
                        </div>

                        <div class="item-heading font-element-title">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-third-title.php'); ?>
                        </div>

                        <div class="item-text font-small">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-third-desc.php'); ?>
                        </div>
                    </li>
                <!-- </ul>

                <ul class="list nums reset-ul-list row d-flex justify-content-center"> -->
                    

                    <li class="item col-lg-3">
                        <div class="number">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-fourth-number.php'); ?>
                        </div>

                        <div class="item-heading font-element-title">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-fourth-title.php'); ?>
                        </div>

                        <div class="item-text font-small">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-fourth-desc.php'); ?>
                        </div>
                    </li>
                   <!--  <li class="item col-lg-3">
                        <div class="number">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-five-number.php'); ?>
                        </div>

                        <div class="item-heading font-element-title">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-five-title.php'); ?>
                        </div>

                        <div class="item-text font-small">
                            <? $APPLICATION->IncludeFile(SITE_DIR . '/include/teasers/item-five-desc.php'); ?>
                        </div>
                    </li> -->
                </ul>
            </div>
        </div>

    </div>
</div>