<?php

if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}

$oldalak = array(

    '/' => array(
        'fajl' => 'home',
        'szoveg' => 'Főoldal',
        'menun' => array(1, 1)
    ),

    'kepek' => array(
        'fajl' => 'kepek',
        'szoveg' => 'Képek',
        'menun' => array(1, 1)
    ),

    'kapcsolat' => array(
        'fajl' => 'kapcsolat',
        'szoveg' => 'Kapcsolat',
        'menun' => array(1, 1)
    ),

    'crud' => array(
        'fajl' => 'crud',
        'szoveg' => 'CRUD',
        'menun' => array(1, 1)
    ),

    'uzenetek' => array(
        'fajl' => 'uzenetek',
        'szoveg' => 'Üzenetek',
        'menun' => array(1, 0)
    ),

    'belepes' => array(
        'fajl' => 'belepes',
        'szoveg' => 'Bejelentkezés',
        'menun' => array(0, 1)
    ),

    'regisztral' => array(
        'fajl' => 'regisztral',
        'szoveg' => 'Regisztráció',
        'menun' => array(0, 1)
    ),

    'kilepes' => array(
        'fajl' => 'kilepes',
        'szoveg' => 'Kilépés',
        'menun' => array(1, 0)
    )
);

$hiba_oldal = array(
    'fajl' => '404',
    'szoveg' => '404'
);