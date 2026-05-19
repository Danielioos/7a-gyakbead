<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/../includes/db.inc.php';

$base = BASE_URL;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $base . '/belepes');
    exit;
}

$felnev = isset($_POST["felnev"]) ? trim($_POST["felnev"]) : '';
$jelszo = isset($_POST["jelszo"]) ? $_POST["jelszo"] : '';

if ($felnev === '' || $jelszo === '') {
    $_SESSION['login_hiba'] = 'A felhasználónév és a jelszó kötelező!';
    header('Location: ' . $base . '/index.php?oldal=belepes');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM felhasznalok WHERE felnev = ?");
$stmt->bind_param("s", $felnev);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $user = $res->fetch_assoc();

    if (password_verify($jelszo, $user["jelszo"])) {
        $_SESSION["user"] = $user;
        unset($_SESSION['login_hiba']);
        header('Location: ' . $base . '/');
        exit;
    }
}

$_SESSION['login_hiba'] = 'Hibás felhasználónév vagy jelszó!';
header('Location: ' . $base . '/index.php');
exit;