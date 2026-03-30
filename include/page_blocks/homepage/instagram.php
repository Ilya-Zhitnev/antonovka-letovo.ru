<div data-code="<?=$arParams['CODE']?>" class="wrapper-section <?=$arParams['BACKGROUND']?>">
    <?$templateType = \Nextype\Prime\CSolution::$options['HOMEPAGE_INSTAGRAM_TYPE'] ?>
 

    <?$APPLICATION->IncludeComponent(
	"nextype:prime.instagram", 
	$templateType, 
	array(
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"ELEMENTS_COUNT" => "16"
	),
	false
);?> 

</div> 