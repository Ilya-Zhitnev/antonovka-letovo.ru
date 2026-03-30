<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
	"NAME" => "Летово. Сообщение с правами доступа",
	"DESCRIPTION" => "Отображает информационное собщение если у пользователя недостаточно прав",
	
	"SORT" => 290,
	"PATH" => array(
		"ID" => "utility",
		"CHILD" => array(
			"ID" => "user",
		
		)
	),
);
?>