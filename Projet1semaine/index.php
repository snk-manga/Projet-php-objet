<?php
require_once 'connexion.php';
$sql = "SELECT * FROM users";
$stmt = $pdo->query($sql);