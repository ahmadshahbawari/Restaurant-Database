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
?>
<?php if ($confirmRow): ?>
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3> Confirm Delete</h3></div>
    <div class="card-body">
        <div class="alert alert-warning">
             Delete category <strong><?= h($confirmRow['CATEGORY_NAME']) ?></strong>? This cannot be undone.
        </div>
        <div style="display:flex;gap:10px;">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$confirmRow['CATEGORY_ID'] ?>">
                <button type="submit" class="btn btn-danger"> Yes, Delete</button>
            </form>
            <a href="<?= BASE_URL ?>frontend/pages/categories.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</div>

<?php elseif ($action === 'new' || $action === 'edit'): ?>
<div class="card" style="max-width:560px;">
    <div class="card-header">
        <h3><?= $action === 'new' ? ' Add Category' : ' Edit Category' ?></h3>
        <a href="<?= BASE_URL ?>frontend/pages/categories.php" class="btn btn-outline btn-sm">Back</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $action === 'new' ? 'create' : 'update' ?>">
            <?php if ($editRow): ?><input type="hidden" name="id" value="<?= (int)$editRow['CATEGORY_ID'] ?>"><?php endif; ?>
            <div class="form-group">
                <label>Category Name *</label>
                <input type="text" name="category_name" class="form-control" required
                       value="<?= h($editRow['CATEGORY_NAME'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?= h($editRow['DESCRIPTION'] ?? '') ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="<?= BASE_URL ?>frontend/pages/categories.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3> Menu Categories (<?= count($categories) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm"> Add Category</a>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($categories)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No categories found.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead><tr><th>ID</th><th>Category Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= h($c['CATEGORY_ID']) ?></td>
                <td><strong><?= h($c['CATEGORY_NAME']) ?></strong></td>
                <td><?= h($c['DESCRIPTION'] ?? '—') ?></td>
                <td>
                    <a href="?action=edit&id=<?= (int)$c['CATEGORY_ID'] ?>" class="btn btn-warning btn-sm"> Edit</a>
                    <a href="?action=confirm_delete&id=<?= (int)$c['CATEGORY_ID'] ?>" class="btn btn-danger btn-sm"> Delete</a>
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

