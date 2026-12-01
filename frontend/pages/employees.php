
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