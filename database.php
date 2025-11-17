<?php

$config = require_once __DIR__ . '/config.php';

$hostnamee = $config['hostname'];
$usernamee = $config['username'];
$passwordd = $config['password'];
$databasee = $config['database'];

$connection = new mysqli(
    $hostnamee,
    $usernamee,
    $passwordd,
    $databasee
);

if ($connection->connect_error) {
    die("database connection Error!" . $connection->connect_error);
}