<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$_SESSION = array();
session_destroy();

header('Location: ' . BASE_URL . '/index.php');
exit;