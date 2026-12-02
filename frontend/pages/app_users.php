 
<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'App Users';
require_once __DIR__ . '/../../backend/includes/app_user.php';
require_once __DIR__ . '/../../backend/includes/employee.php';
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';
requireLogin();
requireRole(['admin', 'manager']);

$action = get('action', 'list');
$id     = (int)get('id', '0');

// ── Handle POST before any output ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username'    => post('username'),
        'password'    => post('password'),
        'employee_id' => (int)post('employee_id'),
        'status'      => post('status', 'Active'),
    ];
    $postAction = post('action');
    $postId     = (int)post('id');

    if ($postAction === 'create') {
        if (empty($data['password'])) {
            setFlash('danger', 'Password is required for new users.');
        } elseif (createAppUser($data)) {
            setFlash('success', 'User created.');
        } else {
            setFlash('danger', 'Failed — username may already exist.');
        }
    } elseif ($postAction === 'update') {
        updateAppUser($postId, $data) ? setFlash('success','User updated.') : setFlash('danger','Update failed.');
    } elseif ($postAction === 'delete') {
        if ($postId == $_SESSION['user_id']) {
            setFlash('danger', 'You cannot delete your own account.');
        } elseif (deleteAppUser($postId)) {
            setFlash('success', 'User deleted.');
        } else {
            setFlash('danger', 'Failed to delete.');
        }
    }
    redirect('frontend/pages/app_users.php');
}

$users      = getAllAppUsers();
$employees  = getAllEmployees();
$editRow    = ($action === 'edit'           && $id) ? getAppUserById($id) : null;
$confirmRow = ($action === 'confirm_delete' && $id) ? getAppUserById($id) : null;

require_once __DIR__ . '/../includes/header.php';
?>
<?php if ($confirmRow): ?>
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3>Confirm Delete</h3></div>
    <div class="card-body">
        <div class="alert alert-warning">
            Delete user account <strong><?= h($confirmRow['USERNAME']) ?></strong>? This cannot be undone.
        </div>
        <div style="display:flex;gap:10px;">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$confirmRow['USER_ID'] ?>">
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </form>
            <a href="<?= BASE_URL ?>frontend/pages/app_users.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</div>

<?php elseif ($action === 'new' || $action === 'edit'): ?>
<div class="card" style="max-width:580px;">
    <div class="card-header">
        <h3><?= $action === 'new' ? ' Create App User' : 'Edit App User' ?></h3>
        <a href="<?= BASE_URL ?>frontend/pages/app_users.php" class="btn btn-outline btn-sm"> Back</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $action === 'new' ? 'create' : 'update' ?>">
            <?php if ($editRow): ?><input type="hidden" name="id" value="<?= (int)$editRow['USER_ID'] ?>"><?php endif; ?>

            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" class="form-control" required
                       value="<?= h($editRow['USERNAME'] ?? '') ?>" autocomplete="off">
            </div>
            <div class="form-group">
                <label><?= $action === 'edit' ? 'New Password <small style="font-weight:400;color:var(--muted)">(leave blank to keep current)</small>' : 'Password *' ?></label>
                <input type="password" name="password" class="form-control"
                       <?= $action === 'new' ? 'required' : '' ?> autocomplete="new-password">
            </div>
            <div class="form-group">
                <label>Linked Employee *</label>
                <select name="employee_id" class="form-control" required>
                    <option value="">— Select Employee —</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= (int)$e['EMPLOYEE_ID'] ?>"
                        <?= (isset($editRow['EMPLOYEE_ID']) && $editRow['EMPLOYEE_ID'] == $e['EMPLOYEE_ID']) ? 'selected' : '' ?>>
                        <?= h($e['FIRST_NAME'].' '.$e['LAST_NAME'].' ('.$e['ROLE'].')') ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Active"   <?= (($editRow['STATUS'] ?? 'Active') === 'Active')   ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= (($editRow['STATUS'] ?? '') === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save User</button>
                <a href="<?= BASE_URL ?>frontend/pages/app_users.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3>App Users (<?= count($users) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm">Create User</a>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($users)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No users found.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Status</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= h($u['USER_ID']) ?></td>
                <td>
                    <strong><?= h($u['USERNAME']) ?></strong>
                    <?php if ($u['USER_ID'] == $_SESSION['user_id']): ?>
                    <span class="badge badge-info" style="margin-left:4px;">You</span>
                    <?php endif; ?>
                </td>
                <td><?= h($u['FULL_NAME'] ?? '—') ?></td>
                <td><?= h($u['ROLE'] ?? '—') ?></td>
                <td><?= statusBadge($u['STATUS'] ?? 'Inactive') ?></td>
                <td><?= h($u['CREATED_DATE'] ?? '—') ?></td>
                <td>
                    <a href="?action=edit&id=<?= (int)$u['USER_ID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <?php if ($u['USER_ID'] != $_SESSION['user_id']): ?>
                    <a href="?action=confirm_delete&id=<?= (int)$u['USER_ID'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    <?php endif; ?>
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
