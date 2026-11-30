<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Menu Items';
require_once __DIR__ . '/../../backend/includes/menu_item.php';
require_once __DIR__ . '/../../backend/includes/category.php';
require_once __DIR__ . '/../includes/header.php';
// Menu items accessible to admin, manager, cashier, waiter, chef
requireRole(['admin', 'manager', 'cashier', 'waiter', 'chef']);