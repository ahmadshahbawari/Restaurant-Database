<?php

define('BASE_URL', '/Restaurant DataBase/');

$pageTitle = 'App Users';

// Include backend functions
require_once __DIR__ . '/../../backend/includes/app_user.php';
require_once __DIR__ . '/../../backend/includes/employee.php';

// Include session and helper functions
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/includes/helpers.php';

// Check login and user permissions
requireLogin();
requireRole(['admin', 'manager']);

// Get requested action and user ID
$action = get('action', 'list');
$id     = (int)get('id', '0');


// Handle POST before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'username'    => post('username'),
        'password'    => post('password'),
        'employee_id' => (int)post('employee_id'),
        'status'      => post('status', 'Active'),
    ];

    $postAction = post('action');
    $postId     = (int)post('id');

    // Create new application user
    if ($postAction === 'create') {

        if (empty($data['password'])) {
            setFlash('danger', 'Password is required for new users.');

        } elseif (createAppUser($data)) {
            setFlash('success', 'User created.');

        } else {
            setFlash('danger', 'Failed — username may already exist.');
        }

    // Update existing application user
    } elseif ($postAction === 'update') {

        updateAppUser($postId, $data)
            ? setFlash('success', 'User updated.')
            : setFlash('danger', 'Update failed.');

    // Delete application user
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

// Retrieve all application users
$users = getAllAppUsers();

// Retrieve all employees
$employees = getAllEmployees();

// Retrieve selected user for editing
$editRow = ($action === 'edit' && $id)
    ? getAppUserById($id)
    : null;

// Retrieve selected user for deletion confirmation
$confirmRow = ($action === 'confirm_delete' && $id)
    ? getAppUserById($id)
    : null;

// Include shared header
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($confirmRow): ?>

<div class="card" style="max-width:480px;">

    <div class="card-header">
        <h3>Confirm Delete</h3>
    </div>

    <div class="card-body">

        <div class="alert alert-warning">
            Delete user account
            <strong><?= h($confirmRow['USERNAME']) ?></strong>?
            This cannot be undone.
        </div>

        <div style="display:flex;gap:10px;">

            <form method="POST">
                <input type="hidden" name="action" value="delete">

                <input type="hidden" name="id"
                       value="<?= (int)$confirmRow['USER_ID'] ?>">

                <button type="submit" class="btn btn-danger">
                    Yes, Delete
                </button>
            </form>

            <a href="<?= BASE_URL ?>frontend/pages/app_users.php"
               class="btn btn-outline">
                Cancel
            </a>

        </div>
    </div>
</div>