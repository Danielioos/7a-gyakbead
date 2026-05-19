<?php

$conn = new mysqli("localhost", "notebook", "notebook0123456789", "notebook");

if ($conn->connect_error) {
    die("Hiba: " . $conn->connect_error);
}