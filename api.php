<?php
header('Content-Type: application/json');
$data_dir = __DIR__ . '/data';

if (!file_exists($data_dir)) {
    mkdir($data_dir, 0777, true);
}

$action = $_GET['action'] ?? '';

if ($action === 'get_users') {
    $users = [];
    $files = glob($data_dir . '/user_*.json');
    foreach ($files as $file) {
        $user_data = json_decode(file_get_contents($file), true);
        if ($user_data) {
            $ip = $user_data['ip'];
            $status_file = $data_dir . '/status_' . md5($ip) . '.txt';
            $user_data['command'] = file_exists($status_file) ? trim(file_get_contents($status_file)) : 'none';
            $user_data['is_online'] = (time() - $user_data['last_seen'] < 10); 
            $users[] = $user_data;
        }
    }
    echo json_encode(['users' => $users]);
} 
elseif ($action === 'set_command') {
    $ip = $_GET['ip'] ?? '';
    $command = $_GET['command'] ?? '';
    if ($ip && $command) {
        $status_file = $data_dir . '/status_' . md5($ip) . '.txt';
        file_put_contents($status_file, $command);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing IP or command']);
    }
} 
elseif ($action === 'delete_user') {
    $ip = $_GET['ip'] ?? '';
    if ($ip) {
        @unlink($data_dir . '/user_' . md5($ip) . '.json');
        @unlink($data_dir . '/status_' . md5($ip) . '.txt');
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Missing IP']);
    }
} 
elseif ($action === 'delete_all_users') {
    $count = 0;
    $files = glob($data_dir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            @unlink($file);
            $count++;
        }
    }
    echo json_encode(['status' => 'success', 'count' => $count]);
}
?>