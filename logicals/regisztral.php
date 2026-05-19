<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/../includes/db.inc.php';

$base = BASE_URL;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $base . '/index.php?oldal=regisztral');
    exit;
}

$vnev = isset($_POST["vnev"]) ? trim($_POST["vnev"]) : '';
$knev = isset($_POST["knev"]) ? trim($_POST["knev"]) : '';
$felnev = isset($_POST["felnev"]) ? trim($_POST["felnev"]) : '';
$email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
$jelszo = isset($_POST["jelszo"]) ? password_hash($_POST["jelszo"], PASSWORD_DEFAULT) : '';

if ($vnev === '' || $knev === '' || $felnev === '' || $email === '' || $jelszo === '') {
    $_SESSION['reg_hiba'] = 'Minden mező kitöltése kötelező!';
    header('Location: ' . $base . '/index.php?oldal=regisztral');
    exit;
}

$ellenorzes = $conn->prepare("SELECT id FROM felhasznalok WHERE felnev = ?");
$ellenorzes->bind_param("s", $felnev);
$ellenorzes->execute();
$ellenorzes->store_result();

if ($ellenorzes->num_rows > 0) {
    $_SESSION['reg_hiba'] = 'Ez a felhasználónév már foglalt!';
    header('Location: ' . $base . '/index.php?oldal=regisztral');
    exit;
}

$stmt = $conn->prepare("INSERT INTO felhasznalok (vnev, knev, felnev, jelszo, email) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $vnev, $knev, $felnev, $jelszo, $email);

if ($stmt->execute()) {
    $_SESSION['reg_siker'] = 'Sikeres regisztráció. Most be tudsz jelentkezni.';
    header('Location: ' . $base . '/index.php?oldal=belepes');
    exit;
}

$_SESSION['reg_hiba'] = 'Hiba történt a mentés során!';
header('Location: ' . $base . '/index.php?oldal=regisztral');
exit;