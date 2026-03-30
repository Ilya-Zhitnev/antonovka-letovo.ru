<?


foreach ($arResult["ITEMS"] as $key ) {
	//print_r($key["PREVIEW_PICTURE"]["SRC"]);
	$arThumb = CFile::ResizeImageGet($key["PREVIEW_PICTURE"], Array ('width' => 200, 'height' => 200), BX_RESIZE_IMAGE_EXACT);
    $arResize = CFile::ResizeImageGet($key["PREVIEW_PICTURE"], Array ('width' => 1000, 'height' => 1000), BX_RESIZE_IMAGE_PROPORTIONAL_ALT);
    $arResult["PICTURES"][] = Array (
        'thumb' => $arThumb['src'],
        'img' => $arResize['src']
    );
}

//print_r($arResult["PICTURES"]);
?>