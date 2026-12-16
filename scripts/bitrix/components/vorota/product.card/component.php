<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/vorota/runtime.php';
$arResult = vorota_get_item('vorota_products', (string)$arParams['ELEMENT_CODE']);
if (!$arResult) {
    return;
}
$this->includeComponentTemplate();
