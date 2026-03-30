<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
	die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
use Nextype\Prime\CSolution;

\Bitrix\Main\Localization\Loc::loadMessages(__FILE__);

if (! \Bitrix\Main\Loader::includeModule('nextype.prime') )
    die(GetMessage('NOT_MODULE_INSTALLED'));

$instance = CSolution::getInstance(SITE_ID);
CSolution::start();

CJSCore::Init(array('ajax', 'window'));
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="<?= LANGUAGE_ID?>">
	<head>
		<? $APPLICATION->ShowMeta("viewport"); ?>
		<title><? $APPLICATION->ShowTitle(); ?></title>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="HandheldFriendly" content="true" />
		<meta name="format-detection" content="telephone=no">
        <meta name="cmsmagazine" content="5763cb4475f5ecfe5599cd6d743fb9d7" />
		<? $APPLICATION->ShowHead(); ?>
		<? $APPLICATION->AddHeadString('<script>BX.message(' . CUtil::PhpToJSObject($MESS, false) . ')</script>', true); ?>
                <? CSolution::ShowJsScripts('in_head'); ?>
                    <style>
                        .img-lazy-spinner {animation: rotate-lazy-spinner 2s linear infinite; width: 50px; height: 50px;}
                        .img-lazy-spinner .path {stroke: #efefef; stroke-linecap: round; animation: dash-lazy-spinner 1.5s ease-in-out infinite;}
                        .img-lazy-background {display: flex; align-items: center; justify-content: center;}
                        .ajax-block {min-height: 300px; opacity: 0; transition: opacity 1s ease-in-out;}
                        .ajax-block.loaded {opacity: 1;}

                        @keyframes rotate-lazy-spinner {
                          100% {
                            transform: rotate(360deg);
                          }
                        }

                        @keyframes dash-lazy-spinner {
                          0% {
                            stroke-dasharray: 1, 150;
                            stroke-dashoffset: 0;
                          }
                          50% {
                            stroke-dasharray: 90, 150;
                            stroke-dashoffset: -35;
                          }
                          100% {
                            stroke-dasharray: 90, 150;
                            stroke-dashoffset: -124;
                          }
                        }
                    </style>
<meta name="yandex-verification" content="38c2400f2053f76f" />

	</head>
	<body<?=CSolution::ShowBodyAttributes(); ?>>
    
            <? CSolution::ShowJsScripts('after_open_body'); ?>
		
		<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
                <div id="html-container">
                    <div class="wrapper">
                        <? CSolution::ShowBanners('before_header') ?>
                        
                        <? CSolution::ShowPageBlock('header'); ?>
                        <!--noindex-->
                        <? CSolution::ShowPageBlock('header.fly'); ?>
                        <!--/noindex-->

                        <? CSolution::ShowPageBlock('header.mobile'); ?>
                        <?

                        if (!CSolution::isCustomPage() || (CSolution::isCustomPage() && $APPLICATION->GetDirProperty("bShowHeaderImportant") == "Y"))
                            $APPLICATION->ShowViewContent('header.title');

                        if (!CSolution::isCustomPage()): ?>                        
                        <div class="container wrapper-container">
                            <div class="row flex-nowrap">
                                <div class="col left-block-wrap">
                                    <? CSolution::ShowBanners('before_content') ?>
                        <? endif; ?>

                               