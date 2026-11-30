<?php
    // 1. Session
    session_start();  //khởi tạo
    $_SESSION['Name'] = 'user';  //tạo và gán biến

    echo 'Session Name: ' . $_SESSION['Name'];

    // 2. Cookies
    $cookieName = 'user';
    $cookieValue = 'Kien';

    setcookie($cookieName, $cookieValue, time() + 86400, '/'); //Cookie user có giá trị Kien và thời hạn 1 ngày
    if (isset($_COOKIE[$cookieName])) {  
        echo 'cookie đã tồn tại';
    }
    else {
        echo 'Cookie chưa được thiết lập';
    }
?>