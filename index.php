<?php
session_start();
require __DIR__ . '/includes/config.inc.php';
$route = isset($_GET['oldal'])
    ? trim($_GET['oldal'], '/')
    : '/';
if ($route === '') {
    $route = '/';
}
if ($route === 'belep') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require __DIR__ . '/logicals/belep.php';
        exit;
    }
    header('Location: ' . BASE_URL . '/index.php?oldal=belepes');
    exit;
}
if ($route === 'regisztral' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/logicals/regisztral.php';
    exit;
}
if ($route === 'kilepes') {
    require __DIR__ . '/logicals/kilepes.php';
    exit;
}
if ($route === '/') {
    $keres = $oldalak['/'];
} elseif (
    isset($oldalak[$route]) &&
    file_exists(__DIR__ . '/templates/pages/' . $oldalak[$route]['fajl'] . '.tpl.php')
) {
    $keres = $oldalak[$route];
} else {
    $keres = $hiba_oldal;
    header("HTTP/1.0 404 Not Found");
}
require __DIR__ . '/templates/index.tpl.php';