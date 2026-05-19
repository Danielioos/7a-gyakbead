<?php
require_once __DIR__ . '/../includes/db.inc.php';
$action = isset($_GET["action"]) ? $_GET["action"] : "";


if ($action == "get") {
    $res = $conn->query("SELECT * FROM gep_txt ORDER BY id DESC");
    $adatok = array();
    while ($row = $res->fetch_assoc()) {
        $adatok[] = $row;
    }
    header("Content-Type: application/json");
    echo json_encode($adatok);
    exit;
}

if ($action == "add") {
    $d = json_decode(file_get_contents("php://input"), true);
    $gyarto = $conn->real_escape_string($d["gyarto"]);
    $tipus = $conn->real_escape_string($d["tipus"]);
    $kijelzo = $conn->real_escape_string($d["kijelzo"]);
    $memoria = intval($d["memoria"]);
    $merevlemez = intval($d["merevlemez"]);
    $ar = intval($d["ar"]);

    $sql = "
    INSERT INTO gep_txt
    (
        gyarto,
        tipus,
        kijelzo,
        memoria,
        merevlemez,
        ar,
        processzorid,
        oprendszerid
    )
    VALUES
    (
        '$gyarto',
        '$tipus',
        '$kijelzo',
        $memoria,
        $merevlemez,
        $ar,
        1,
        1
    )
    ";

    $conn->query($sql);
    echo "OK";
    exit;
}

if ($action == "delete") {
    $id = intval($_GET["id"]);
    $conn->query("DELETE FROM gep_txt WHERE id=$id");
    echo "OK";
    exit;
}

if ($action == "update") {
    $d = json_decode(file_get_contents("php://input"), true);
    $id = intval($d["id"]);
    $gyarto = $conn->real_escape_string($d["gyarto"]);
    $tipus = $conn->real_escape_string($d["tipus"]);
    $kijelzo = $conn->real_escape_string($d["kijelzo"]);
    $memoria = intval($d["memoria"]);
    $merevlemez = intval($d["merevlemez"]);
    $ar = intval($d["ar"]);

    $sql = "
    UPDATE gep_txt SET
        gyarto='$gyarto',
        tipus='$tipus',
        kijelzo='$kijelzo',
        memoria=$memoria,
        merevlemez=$merevlemez,
        ar=$ar
    WHERE id=$id
    ";
    $conn->query($sql);
    echo "OK";
    exit;
}