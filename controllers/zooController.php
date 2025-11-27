<?php
session_start();  

if (!isset($_SESSION['zoo'])) {
    $_SESSION['zoo'] = new Zoo();
}

$zoo = $_SESSION['zoo'];

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'hour') $zoo->passHour();
    if ($_GET['action'] === 'feed') $zoo->feed();
}

if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: /zoo-simulator/");
    exit;
}

$_SESSION['zoo'] = $zoo;

// Load view
require_once __DIR__ . "/../views/zooView.php";
