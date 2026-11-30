<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Menu Items';
require_once __DIR__ . '/../../backend/includes/menu_item.php';
require_once __DIR__ . '/../../backend/includes/category.php';
require_once __DIR__ . '/../includes/header.php';
// Menu items accessible to admin, manager, cashier, waiter, chef
requireRole(['admin', 'manager', 'cashier', 'waiter', 'chef']);

$action = get('action', 'list');
$id     = (int)get('id', '0');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'item_name'    => post('item_name'),
        'description'  => post('description'),
        'category_id'  => (int)post('category_id'),
        'price'        => (float)post('price'),
        'availability' => post('availability', 'Yes'),
    ];
    $postAction = post('action');
    $postId     = (int)post('id');

    if ($postAction === 'create') {
        createMenuItem($data)         ? setFlash('success','Menu item added.')  : setFlash('danger','Failed to add.');
    } elseif ($postAction === 'update') {
        updateMenuItem($postId, $data) ? setFlash('success','Item updated.')    : setFlash('danger','Update failed.');
    } elseif ($postAction === 'delete') {
        deleteMenuItem($postId)        ? setFlash('success','Item deleted.')    : setFlash('danger','Cannot delete item.');
    }
    redirect('frontend/pages/menu_items.php');
}