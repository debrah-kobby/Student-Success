<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['SCRIPT_NAME'] = '/login.php';
$_POST['username_or_email'] = 'admin';
$_POST['password'] = 'password123';

ob_start();
require __DIR__ . '/../login.php';
$output = ob_get_clean();

$headers = xdebug_get_headers ? xdebug_get_headers() : headers_list();
echo "Headers sent:" . PHP_EOL;
print_r($headers);
echo "Output length: " . strlen($output) . PHP_EOL;
if (strpos($output, 'Active Session Detected') !== false) {
    echo "Found 'Active Session Detected' in output!" . PHP_EOL;
}
?>
