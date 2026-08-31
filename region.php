<?php

function get_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$ip = get_ip();
$country = 'Unknown'; 
$isp = 'Unknown';     


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://ip-api.com/json/{$ip}");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 3); // Ajout d'un timeout de 3 secondes
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $details = json_decode($response, true);
    // On vérifie que l'API a bien retourné un statut de succès
    if ($details && $details['status'] == 'success') {
        $country = $details['country'] ?? 'Unknown';
        $isp = $details['isp'] ?? 'Unknown';
    }
}

// Hna atzid les country li bghiti ydkhlo

$allowed_countries = ['Morocco', 'Germany'];

$blocked_bots_keywords = ['bot', 'crawl', 'spider', 'scraper', 'bingbot', 'googlebot', 'slurp', 'duckduckbot'];
$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';
$is_bot = false;

foreach ($blocked_bots_keywords as $keyword) {
    if (strpos($user_agent, $keyword) !== false) {
        $is_bot = true;
        break;
    }
}


$access_granted = false;
if (in_array($country, $allowed_countries) && !$is_bot) {
    $access_granted = true;
}


$log_status = $access_granted ? 'Access Granted' : 'Blocked';
$log_entry = "$ip | $country | $isp | " . date("Y-m-d H:i:s") . " | $log_status\n";
file_put_contents('visitor.txt', $log_entry, FILE_APPEND);


if (!$access_granted) {

    header("Location: https://bbc.com"); 
    exit();
}