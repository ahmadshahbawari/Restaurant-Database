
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