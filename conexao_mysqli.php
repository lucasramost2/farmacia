<?php
$config = require 'config.php';
$conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['db']);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}