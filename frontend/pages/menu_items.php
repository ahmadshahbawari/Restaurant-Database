<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Menu Items';
require_once __DIR__ . '/../../backend/includes/menu_item.php';
require_once __DIR__ . '/../../backend/includes/category.php';
 require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';
// Menu items accessible to admin, manager, cashier, waiter, chef
requireLogin();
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
$items      = getAllMenuItems();
$categories = getAllCategories();
$editRow    = ($action === 'edit'           && $id) ? getMenuItemById($id) : null;
$confirmRow = ($action === 'confirm_delete' && $id) ? getMenuItemById($id) : null;
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($confirmRow): ?>
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3> Confirm Delete</h3></div>
    <div class="card-body">
        <div class="alert alert-warning">
            ⚠️ Delete menu item <strong><?= h($confirmRow['ITEM_NAME']) ?></strong>? This cannot be undone.
        </div>
        <div style="display:flex;gap:10px;">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$confirmRow['ITEM_ID'] ?>">
                <button type="submit" class="btn btn-danger"> Yes, Delete</button>
            </form>
            <a href="<?= BASE_URL ?>frontend/pages/menu_items.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</div>
<?php elseif ($action === 'new' || $action === 'edit'): ?>
<div class="card" style="max-width:660px;">
    <div class="card-header">
        <h3><?= $action === 'new' ? ' Add Menu Item' : ' Edit Menu Item' ?></h3>
        <a href="<?= BASE_URL ?>frontend/pages/menu_items.php" class="btn btn-outline btn-sm"> Back</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $action === 'new' ? 'create' : 'update' ?>">
            <?php if ($editRow): ?><input type="hidden" name="id" value="<?= (int)$editRow['ITEM_ID'] ?>"><?php endif; ?>
            <div class="form-group">
                <label>Item Name *</label>
                <input type="text" name="item_name" class="form-control" required
                       value="<?= h($editRow['ITEM_NAME'] ?? '') ?>">
            </div>
<div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= h($editRow['DESCRIPTION'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">— Select Category —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['CATEGORY_ID'] ?>"
                            <?= (isset($editRow['CATEGORY_ID']) && $editRow['CATEGORY_ID'] == $cat['CATEGORY_ID']) ? 'selected' : '' ?>>
                            <?= h($cat['CATEGORY_NAME']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price ($) *</label>
                    <input type="number" name="price" class="form-control" required step="0.01" min="0"
                           value="<?= h($editRow['PRICE'] ?? '') ?>">
                </div>
            </div>
<div class="form-group">
                <label>Availability</label>
                <select name="availability" class="form-control">
                    <option value="Yes" <?= (($editRow['AVAILABILITY'] ?? 'Yes') === 'Yes') ? 'selected' : '' ?>>Yes — Available</option>
                    <option value="No"  <?= (($editRow['AVAILABILITY'] ?? '') === 'No')     ? 'selected' : '' ?>>No  — Unavailable</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"> Save Item</button>
                <a href="<?= BASE_URL ?>frontend/pages/menu_items.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>


<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3> Menu Items (<?= count($items) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm"> Add Item</a>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($items)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No menu items found.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>ID</th><th>Item Name</th><th>Category</th><th>Price</th><th>Available</th><th>Actions</th></tr>
            </thead>
            <tbody>
<?php foreach ($items as $m): ?>
            <tr>
                <td><?= h($m['ITEM_ID']) ?></td>
                <td>
                    <strong><?= h($m['ITEM_NAME']) ?></strong><br>
                    <small style="color:var(--muted)"><?= h(substr($m['DESCRIPTION'] ?? '', 0, 60)) ?></small>
                </td>
                <td><?= h($m['CATEGORY_NAME']) ?></td>
                <td><?= money((float)$m['PRICE']) ?></td>
                <td><?= statusBadge($m['AVAILABILITY'] === 'Yes' ? 'Active' : 'Inactive') ?></td>
                <td>
                    <a href="?action=edit&id=<?= (int)$m['ITEM_ID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="?action=confirm_delete&id=<?= (int)$m['ITEM_ID'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>