
<?php
function minify_output($buffer)
{
    return preg_replace(['/\n\s*/', '/>\s+</'], ['', '><'], $buffer);
}

ob_start('minify_output');

// Get the page parameter from URL
$page = strtolower($_GET['page'] ?? 'dashboard.view');

// Define the routes
$routes = [
    'dashboard.view'  => 'pages/dashboard.php',
    'inventory.view'  => 'pages/inventory.php',
    'reports.view'    => 'pages/reports.php',
    'analytics.view'  => 'pages/analytics.php',
    'summary.view'      => 'pages/summary.php',
    'masterlist.view'      => 'pages/masterlist.php',
];

// Include the requested page if it exists
if (array_key_exists($page, $routes) && file_exists($routes[$page])) {
    require $routes[$page];
} else {
    require 'pages/404.php';
}

ob_end_flush();

