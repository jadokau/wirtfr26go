<?php
function getDeviceDetails($userAgent) {
    $os = "Unknown OS";
    $browser = "Unknown Browser";
    
    if (preg_match('/windows nt 10/i', $userAgent)) $os = "Windows 10";
    elseif (preg_match('/windows nt 6.3/i', $userAgent)) $os = "Windows 8.1";
    elseif (preg_match('/windows nt 6.2/i', $userAgent)) $os = "Windows 8";
    elseif (preg_match('/windows nt 6.1/i', $userAgent)) $os = "Windows 7";
    elseif (preg_match('/macintosh|mac os x/i', $userAgent)) $os = "Mac OS X";
    elseif (preg_match('/linux/i', $userAgent)) $os = "Linux";
    elseif (preg_match('/android/i', $userAgent)) $os = "Android";
    elseif (preg_match('/iphone/i', $userAgent)) $os = "iPhone";
    elseif (preg_match('/ipad/i', $userAgent)) $os = "iPad";

    if (preg_match('/MSIE/i', $userAgent) && !preg_match('/Opera/i', $userAgent)) $browser = 'Internet Explorer';
    elseif (preg_match('/Firefox/i', $userAgent)) $browser = 'Firefox';
    elseif (preg_match('/Chrome/i', $userAgent)) $browser = 'Chrome';
    elseif (preg_match('/Safari/i', $userAgent)) $browser = 'Safari';
    elseif (preg_match('/Opera/i', $userAgent)) $browser = 'Opera';
    elseif (preg_match('/Netscape/i', $userAgent)) $browser = 'Netscape';

    return "$os - $browser";
}

function ensureBotRunning() {
    return;
}


?>
