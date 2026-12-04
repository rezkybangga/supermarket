<?php

$rootDir = dirname(__DIR__);
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = ltrim((string) $path, '/');

if ($path === '' || $path === 'api' || $path === 'api/' || $path === 'api/index.php') {
    $path = 'index.php';
} elseif (substr($path, -4) !== '.php') {
    $path .= '.php';
}

$allowedRoutes = [
    'barcode_generate.php',
    'barcode_manager.php',
    'barcode_print_bulk.php',
    'categories.php',
    'customers.php',
    'index.php',
    'login.php',
    'logout.php',
    'low_stock.php',
    'pos.php',
    'print.php',
    'print_barcode.php',
    'products.php',
    'product_add.php',
    'product_delete.php',
    'product_edit.php',
    'reports.php',
    'report_view.php',
    'reset_data.php',
    'save_transaction.php',
    'set_shift.php',
    'settings.php',
    'stock_history.php',
    'stock_in.php',
    'users.php',
];

if (!in_array($path, $allowedRoutes, true) || !is_file($rootDir . '/' . $path)) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

chdir($rootDir);
$_SERVER['PHP_SELF'] = '/' . $path;
$_SERVER['SCRIPT_NAME'] = '/' . $path;
$_SERVER['SCRIPT_FILENAME'] = $rootDir . '/' . $path;

require $rootDir . '/' . $path;
