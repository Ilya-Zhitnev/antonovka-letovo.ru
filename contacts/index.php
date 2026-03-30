<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");


use Nextype\Prime\CSolution;
$type = CSolution::$options['TEMPLATE_CONTACTS'];
?>

<? CSolution::ShowPageBlock('contacts') ?>

<div class="container">
<div class="row">
	<div class="col">
		<img class="w-100 pt-5 mt-5" src="map.png"/>
	</div>
</div>
</div>

 <?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>