<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Nextype\Prime\CSolution;
use \Bitrix\Main\Localization\Loc;
/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CatalogSectionComponent $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 * @var string $templateFolder
 */

CSolution::getInstance(SITE_ID);
$this->setFrameMode(true);
$containerID = "top-banners-" . randString(6);
?>
<link rel="stylesheet" href="css/owl.carousel.min.css">
<link rel="stylesheet" href="css/owl.theme.default.min.css">
<script src="js/owl.carousel.min.js"></script>


<div class="section-name">
            <div class="title h2">Галерея</div>
                        
                    </div>
<div class="owl-carousel" id="main_slider">
<?foreach($arResult['ITEMS'] as $item):?>
<?//echo "<pre>";print_r($item);echo "</pre>";?>

<? //if (!empty($item['PREVIEW_PICTURE']['SRC'])): ?>


<?endforeach;?>
</div>
<? if ($arParams["DISPLAY_PICTURE"] != "N" && isset($arResult["PICTURES"])): ?>
   <!--  <div><img src="<?=$item['PREVIEW_PICTURE']['SRC']?>"/></div> -->
<div class="project-img">
                <div class="fotorama" data-role="project-images" data-allowfullscreen="true" data-nav="thumbs" data-thumbmargin="4" data-width="100%" data-maxheight="100%" data-ratio="3/2" data-thumbfit="contain" data-fit="cover">
                </div>
            </div>
<? endif; ?>
<script>
        $(document).ready(function () {

            $('[data-role="project-images"]').fotorama({
                data: <?=CUtil::PhpToJSObject($arResult["PICTURES"])?>
            });
        });
        </script>

<script type="text/javascript">
/*$(function() {
  // Owl Carousel
  var owl = $("#main_slider");
  owl.owlCarousel({
    items: 3,
    margin: 10,
    loop: true,
    nav: true
  });
});*/

</script>