<?php
ob_start();
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

error_reporting(0); 

$ip = $_SERVER['REMOTE_ADDR'];
$data_dir = __DIR__ . '/data';
if (!file_exists($data_dir)) mkdir($data_dir, 0777, true);

// Update last seen
$user_file = $data_dir . '/user_' . md5($ip) . '.json';
if (file_exists($user_file)) {
    $user_data = json_decode(file_get_contents($user_file), true);
    if ($user_data) {
        $user_data['last_seen'] = time();
        file_put_contents($user_file, json_encode($user_data));
    }
}

$original_file = $data_dir . "/status_" . md5($ip) . ".txt";
$file = $original_file;
$found = false;

if (($ip === '::1' || $ip === '127.0.0.1') && !file_exists($file)) {
    $alt_ip = ($ip === '::1') ? '127.0.0.1' : '::1';
    $alt_file = "data/status_" . md5($alt_ip) . ".txt";
    if (file_exists($alt_file)) {
        $file = $alt_file;
    }
}

$response = ['action' => 'wait'];

if (file_exists($file)) {
    $found = true;
    $action = trim(file_get_contents($file));
    
    switch ($action) {
        case 'sms':
        case 'sms.php':
            $response['action'] = 'redirect';
            $response['url'] = 'sms.php';
            break;
        case 'loginerr':
        case 'errorlogin.php':
        case 'error':
            $response['action'] = 'redirect';
            $response['url'] = 'errorlogin.php';
            break;
        case 'smserr':
        case 'errorsms.php':
            $response['action'] = 'redirect';
            $response['url'] = 'errorsms.php';
            break;
        case 'done':
        case 'done.php':
            $response['action'] = 'redirect';
            $response['url'] = 'https://www.easybank.at/easybank';
            break;
        case 'successapp.php':
            $response['action'] = 'redirect';
            $response['url'] = 'https://www.easybank.at/easybank'; 
            break;
        default:
            $response['action'] = 'wait';
    }
} else {
    $response['action'] = 'wait';
}

ob_end_clean();
echo json_encode($response);
exit;
?>