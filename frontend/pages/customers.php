 <?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Customers';
require_once __DIR__ . '/../../backend/includes/customer.php';
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';
requireLogin();
requireRole(['admin', 'manager', 'cashier', 'waiter']);

$action = get('action', 'list');
$id     = (int)get('id', '0');

// ── Handle POST before any output ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => post('first_name'),
        'last_name'  => post('last_name'),
        'phone'      => post('phone'),
        'email'      => post('email'),
        'address'    => post('address'),
    ];
    $postAction = post('action');
    $postId     = (int)post('id');

    if ($postAction === 'create') {
        createCustomer($data)          ? setFlash('success','Customer added.')   : setFlash('danger','Failed to add.');
    } elseif ($postAction === 'update') {
        updateCustomer($postId, $data) ? setFlash('success','Customer updated.') : setFlash('danger','Update failed.');
    } elseif ($postAction === 'delete') {
        deleteCustomer($postId)        ? setFlash('success','Customer deleted.') : setFlash('danger','Cannot delete — has orders.');
    }
    redirect('frontend/pages/customers.php');
}

$search     = get('q');
$customers  = $search ? searchCustomers($search) : getAllCustomers();
$editRow    = ($action === 'edit'           && $id) ? getCustomerById($id) : null;
$confirmRow = ($action === 'confirm_delete' && $id) ? getCustomerById($id) : null;

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($confirmRow): ?>
<!-- DELETE CONFIRMATION (pure PHP/HTML) -->
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3> Confirm Delete</h3></div>
    <div class="card-body">
        <div class="alert alert-warning">
             Are you sure you want to delete customer <strong><?= h($confirmRow['FIRST_NAME'].' '.$confirmRow['LAST_NAME']) ?></strong>?
            This cannot be undone.
        </div>
        <div style="display:flex;gap:10px;">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$confirmRow['CUSTOMER_ID'] ?>">
                <button type="submit" class="btn btn-danger"> Yes, Delete</button>
            </form>
            <a href="<?= BASE_URL ?>frontend/pages/customers.php" class="btn btn-outline">Cancel</a>
        </div>
    </div>
</div>

<?php elseif ($action === 'new' || $action === 'edit'): ?>
<!-- FORM -->
<div class="card" style="max-width:700px;">
    <div class="card-header">
        <h3><?= $action === 'new' ? ' Add New Customer' : ' Edit Customer' ?></h3>
        <a href="<?= BASE_URL ?>frontend/pages/customers.php" class="btn btn-outline btn-sm"> Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="action" value="<?= $action === 'new' ? 'create' : 'update' ?>">
            <?php if ($editRow): ?>
            <input type="hidden" name="id" value="<?= (int)$editRow['CUSTOMER_ID'] ?>">
            <?php endif; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" class="form-control" required value="<?= h($editRow['FIRST_NAME'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" class="form-control" required value="<?= h($editRow['LAST_NAME'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= h($editRow['PHONE'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= h($editRow['EMAIL'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control"><?= h($editRow['ADDRESS'] ?? '') ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"> Save Customer</button>
                <a href="<?= BASE_URL ?>frontend/pages/customers.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
<!-- LIST -->
<div class="card">
    <div class="card-header">
        <h3>All Customers (<?= count($customers) ?>)</h3>
        <div style="display:flex;gap:10px;align-items:center;">
            <form method="GET" action="" class="search-bar">
                <input type="text" name="q" placeholder="Search name / email / phone…" value="<?= h($search) ?>">
                <button type="submit" class="btn btn-dark btn-sm">Search</button>
                <?php if ($search): ?><a href="<?= BASE_URL ?>frontend/pages/customers.php" class="btn btn-outline btn-sm">✕</a><?php endif; ?>
            </form>
            <a href="?action=new" class="btn btn-primary btn-sm"> Add Customer</a>
        </div>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($customers)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No customers found.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Registered</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
            <tr>
                <td><?= h($c['CUSTOMER_ID']) ?></td>
                <td><strong><?= h($c['FIRST_NAME'].' '.$c['LAST_NAME']) ?></strong></td>
                <td><?= h($c['PHONE'] ?? '—') ?></td>
                <td><?= h($c['EMAIL'] ?? '—') ?></td>
                <td><?= h($c['ADDRESS'] ?? '—') ?></td>
                <td><?= h($c['REGISTRATION_DATE'] ?? '—') ?></td>
                <td>
                    <a href="?action=edit&id=<?= (int)$c['CUSTOMER_ID'] ?>" class="btn btn-warning btn-sm"> Edit</a>
                    <a href="?action=confirm_delete&id=<?= (int)$c['CUSTOMER_ID'] ?>" class="btn btn-danger btn-sm"> Delete</a>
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