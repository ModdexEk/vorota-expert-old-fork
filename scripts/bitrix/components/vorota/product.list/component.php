<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/include/vorota/runtime.php';
$arResult = vorota_get_items('vorota_products');
$this->includeComponentTemplate();
