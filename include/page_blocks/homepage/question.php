<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?>">
    <div class="container">
        <div class="got-questions">
            <? $APPLICATION->IncludeFile(SITE_DIR . 'include/question_image.php'); ?>
            <div class="text-block">
                <h2><? $APPLICATION->IncludeFile(SITE_DIR . 'include/question_title.php'); ?></h2>
                <div class="text font-p">
                    <?// $APPLICATION->IncludeFile(SITE_DIR . 'include/question_text.php'); ?>
                </div>
                <div class="buttons">
                    <a href="javascript:void(0)" class="btn btn-primary btn-s offer-popup-btn"><? $APPLICATION->IncludeFile(SITE_DIR . 'include/write.php'); ?></a>
                    <a href="javascript:void(0)" class="btn btn-secondary service-popup-btn"><? $APPLICATION->IncludeFile(SITE_DIR . 'include/statement.php'); ?></a>

                    <script>
                    $(document).ready(function () {
                        $(".service-popup-btn").on('click', function () {
                            jqmPopup('service', 'include/ajax/form.php?getbyid=Y&id=4&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
                        });

                        $(".offer-popup-btn").on('click', function () {
                            jqmPopup('offer', 'include/ajax/form.php?id=offer&clear_cache=' + (window.location.href.indexOf('clear_cache=Y') !== -1 ? 'Y' : 'N'), true);
                        });


                        //$("body .service-popup form").on("submit",  function(e){
                                //e.preventDefault();
                                //console.log("sdfsdf");
                        //});
                    });

                </script>
                </div>
            </div>

        </div>
    </div>
</div>