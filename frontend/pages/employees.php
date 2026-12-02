
<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Employees';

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
        'first_name' => post('first_name'),
        'last_name'  => post('last_name'),
        'phone'      => post('phone'),
        'role'       => post('role'),
        'salary'     => (float)post('salary'),
        'hire_date'  => post('hire_date'),
        'status'     => post('status', 'Active'),
    ];

    $postAction = post('action');
    $postId     = (int)post('id');

    if ($postAction === 'create') {
        createEmployee($data)          ? setFlash('success','Employee added.')   : setFlash('danger','Failed to add.');
    } elseif ($postAction === 'update') {
        updateEmployee($postId, $data) ? setFlash('success','Employee updated.') : setFlash('danger','Update failed.');
    } elseif ($postAction === 'delete') {
        deleteEmployee($postId)        ? setFlash('success','Employee deleted.') : setFlash('danger','Cannot delete — linked to user or orders.');
    }

    redirect('frontend/pages/employees.php');
} 
$employees  = getAllEmployees();

$editRow    = ($action === 'edit' && $id)
              ? getEmployeeById($id) : null;

$confirmRow = ($action === 'confirm_delete' && $id)
              ? getEmployeeById($id) : null;

$roles = ['Manager', 'Waiter', 'Chef', 'Cashier', 'Delivery', 'Admin'];

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($confirmRow): ?>
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3> Confirm Delete</h3></div>
    <div class="card-body">
        <div class="alert alert-warning">
             Delete employee <strong><?= h($confirmRow['FIRST_NAME'].' '.$confirmRow['LAST_NAME']) ?></strong>? This cannot be undone.
        </div>
        <div style="display:flex;gap:10px;">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$confirmRow['EMPLOYEE_ID'] ?>">
                <button type="submit" class="btn btn-danger"> Yes, Delete</button>
            </form>
            <a href="<?= BASE_URL ?>frontend/pages/employees.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</div>

<?php elseif ($action === 'new' || $action === 'edit'): ?>
<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3><?= $action === 'new' ? 'Add Employee' : 'Edit Employee' ?></h3>
        <a href="<?= BASE_URL ?>frontend/pages/employees.php" class="btn btn-outline btn-sm">← Back</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $action === 'new' ? 'create' : 'update' ?>">
            <?php if ($editRow): ?><input type="hidden" name="id" value="<?= (int)$editRow['EMPLOYEE_ID'] ?>"><?php endif; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" class="form-control" required
                           value="<?= h($editRow['FIRST_NAME'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" class="form-control" required
                           value="<?= h($editRow['LAST_NAME'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= h($editRow['PHONE'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="">— Select Role —</option>
                        <?php foreach ($roles as $r): ?>
                        <option value="<?= h($r) ?>" <?= (($editRow['ROLE'] ?? '') === $r) ? 'selected' : '' ?>>
                            <?= h($r) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Salary ($)</label>
                    <input type="number" name="salary" class="form-control" step="0.01" min="0"
                           value="<?= h($editRow['SALARY'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Hire Date</label>
                    <input type="date" name="hire_date" class="form-control"
                           value="<?= h($editRow['HIRE_DATE'] ?? date('Y-m-d')) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Active"   <?= (($editRow['STATUS'] ?? 'Active') === 'Active')   ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= (($editRow['STATUS'] ?? '') === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"> Save</button>
                <a href="<?= BASE_URL ?>frontend/pages/employees.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3> Employees (<?= count($employees) ?>)</h3>
        <a href="?action=new" class="btn btn-primary btn-sm">Add Employee</a>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($employees)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No employees found.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Phone</th><th>Role</th>
                    <th>Salary</th><th>Hire Date</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($employees as $e): ?>
            <tr>
                <td><?= h($e['EMPLOYEE_ID']) ?></td>
                <td><strong><?= h($e['FIRST_NAME'].' '.$e['LAST_NAME']) ?></strong></td>
                <td><?= h($e['PHONE'] ?? '—') ?></td>
                <td><?= h($e['ROLE'] ?? '—') ?></td>
                <td><?= money((float)($e['SALARY'] ?? 0)) ?></td>
                <td><?= h($e['HIRE_DATE'] ?? '—') ?></td>
                <td><?= statusBadge($e['STATUS'] ?? 'Inactive') ?></td>
                <td>
                    <a href="?action=edit&id=<?= (int)$e['EMPLOYEE_ID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="?action=confirm_delete&id=<?= (int)$e['EMPLOYEE_ID'] ?>" class="btn btn-danger btn-sm">Delete</a>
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