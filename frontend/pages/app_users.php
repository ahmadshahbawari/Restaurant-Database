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