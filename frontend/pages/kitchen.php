<?php
define('BASE_URL', '/Restaurant DataBase/');
$pageTitle = 'Kitchen Board';
require_once __DIR__ . '/../../backend/includes/kitchen.php';
 require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';

// Kitchen accessible to admin, manager, cashier, waiter, chef, staff
requireLogin();
requireRole(['admin', 'manager', 'cashier', 'waiter', 'chef', 'staff']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kitchenId = (int)post('kitchen_order_id');
    $status    = post('kitchen_status');
    updateKitchenStatus($kitchenId, $status)
        ? setFlash('success', 'Kitchen status updated.')
        : setFlash('danger', 'Update failed.');
    redirect('frontend/pages/kitchen.php');
}

$kitchenOrders = getAllKitchenOrders();

// Group by status for board view
$grouped = ['Pending' => [], 'Preparing' => [], 'Ready' => []];
foreach ($kitchenOrders as $ko) {
    $s = $ko['KITCHEN_STATUS'];
    if ($s === 'Cancelled') continue;
    if (isset($grouped[$s])) { $grouped[$s][] = $ko; }
    else { $grouped['Pending'][] = $ko; }
}


$kitchenStatuses = ['Pending','Preparing','Ready','Cancelled'];

require_once __DIR__ . '/../includes/header.php';
?>


<!-- Kanban-style board -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:28px;">

    <?php $cols = ['Pending' => [ ' ','warning'], 'Preparing' => ['','info'], 'Ready' => ['','success']]; ?>
    <?php foreach ($cols as $colStatus => [$icon, $colorClass]): ?>
    <div class="card">
        <div class="card-header">
            <h3><?= $icon ?> <?= h($colStatus) ?> <span class="badge badge-<?= $colStatus==='Pending'?'warning':($colStatus==='Preparing'?'info':'success') ?>"><?= count($grouped[$colStatus]) ?></span></h3>
        </div>

<div class="card-body" style="padding:12px;">
            <?php if (empty($grouped[$colStatus])): ?>
            <p style="text-align:center;color:var(--muted);padding:20px 0;">No orders</p>
            <?php endif; ?>
            <?php foreach ($grouped[$colStatus] as $ko): ?>
            <div style="border:1px solid var(--border);border-radius:6px;padding:14px;margin-bottom:12px;background:var(--light);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <strong>Order #<?= h($ko['ORDER_ID']) ?></strong>
                    <span class="badge badge-secondary"><?= h($ko['ORDER_TYPE']) ?></span>
                </div>
                <div style="font-size:12px;color:var(--muted);margin-bottom:4px;">
                     <?= h($ko['CUSTOMER_NAME']) ?>
                </div>

<?php if ($ko['NOTES']): ?>
                <div style="font-size:12px;color:var(--text);margin-bottom:8px;background:#fff;padding:6px;border-radius:4px;">
                     <?= h($ko['NOTES']) ?>
                </div>
                <?php endif; ?>
                <div style="font-size:11px;color:var(--muted);margin-bottom:10px;">
                    Started: <?= h($ko['STARTED_AT'] ?? '—') ?>
                    <?php if ($ko['READY_AT']): ?><br>Ready: <?= h($ko['READY_AT']) ?><?php endif; ?>
                </div>

 <form method="POST">
                    <input type="hidden" name="kitchen_order_id" value="<?= (int)$ko['KITCHEN_ORDER_ID'] ?>">
                    <div style="display:flex;gap:6px;">
                        <select name="kitchen_status" class="form-control" style="flex:1;font-size:12px;padding:6px;">
                            <?php foreach ($kitchenStatuses as $ks): ?>
                            <option value="<?= h($ks) ?>" <?= $ko['KITCHEN_STATUS'] === $ks ? 'selected' : '' ?>><?= h($ks) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">OK</button>
                    </div>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Full kitchen order table -->



<div class="card">
    <div class="card-header">
        <h3> All Kitchen Orders</h3>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($kitchenOrders)): ?>
        <div class="empty-state"><div class="empty-icon"></div><p>No kitchen orders yet.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead><tr><th>Kitchen ID</th><th>Order #</th><th>Customer</th><th>Type</th><th>Status</th><th>Started</th><th>Ready</th><th>Update</th></tr></thead>
            <tbody>
            <?php foreach ($kitchenOrders as $ko): ?>
            <tr>
                <td>#<?= h($ko['KITCHEN_ORDER_ID']) ?></td>
                <td>#<?= h($ko['ORDER_ID']) ?></td>
                <td><?= h($ko['CUSTOMER_NAME']) ?></td>
                <td><?= h($ko['ORDER_TYPE']) ?></td>
                <td><?= statusBadge($ko['KITCHEN_STATUS'] === 'Ready' ? 'Active' : ($ko['KITCHEN_STATUS'] === 'Preparing' ? 'Processing' : ($ko['KITCHEN_STATUS'] === 'Cancelled' ? 'Cancelled' : 'Pending'))) ?>
                    <span style="font-size:11px;margin-left:4px;"><?= h($ko['KITCHEN_STATUS']) ?></span>

</td>
                <td><?= h($ko['STARTED_AT'] ?? '—') ?></td>
                <td><?= h($ko['READY_AT'] ?? '—') ?></td>
                <td>
                    <form method="POST" style="display:flex;gap:6px;">
                        <input type="hidden" name="kitchen_order_id" value="<?= (int)$ko['KITCHEN_ORDER_ID'] ?>">
                        <select name="kitchen_status" class="form-control" style="width:auto;font-size:12px;padding:5px;">
                            <?php foreach ($kitchenStatuses as $ks): ?>
                            <option value="<?= h($ks) ?>" <?= $ko['KITCHEN_STATUS'] === $ks ? 'selected' : '' ?>><?= h($ks) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">OK</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>