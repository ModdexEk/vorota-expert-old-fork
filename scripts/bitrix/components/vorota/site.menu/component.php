<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/vorota/runtime.php';
$variant = isset($arParams['VARIANT']) && $arParams['VARIANT'] === 'mobile' ? 'mobile' : 'desktop';
$arResult = array(
    'VARIANT' => $variant,
    'ITEMS' => vorota_get_items('vorota_menu'),
    'PRODUCTS' => vorota_get_items('vorota_products')
);
$this->includeComponentTemplate();
