<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Categories';
require_once __DIR__ . '/../../backend/includes/category.php';
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';
requireLogin();
requireRole(['admin', 'manager', 'cashier', 'waiter', 'chef']);

$action = get('action', 'list');
$id     = (int)get('id', '0');

// ── Handle POST before any output ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data       = ['category_name' => post('category_name'), 'description' => post('description')];
    $postAction = post('action');
    $postId     = (int)post('id');

    if ($postAction === 'create') {
        createCategory($data)          ? setFlash('success','Category added.')   : setFlash('danger','Failed to add.');
    } elseif ($postAction === 'update') {
        updateCategory($postId, $data) ? setFlash('success','Category updated.') : setFlash('danger','Update failed.');
    } elseif ($postAction === 'delete') {
        deleteCategory($postId)        ? setFlash('success','Category deleted.') : setFlash('danger','Cannot delete — menu items may depend on it.');
    }
    redirect('frontend/pages/categories.php');
}

$categories = getAllCategories();
$editRow    = ($action === 'edit'           && $id) ? getCategoryById($id) : null;
$confirmRow = ($action === 'confirm_delete' && $id) ? getCategoryById($id) : null;

require_once __DIR__ . '/../includes/header.php';
?>//
