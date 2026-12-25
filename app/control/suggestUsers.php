<?php
session_start();
if (!isset($_SESSION['BID'])) { http_response_code(403); exit; }
require __DIR__ . '/../conn.php';

$query = $_GET['query'];

$sql = $db->prepare("SELECT username FROM users WHERE username LIKE ?");
$sql->execute(["%$query%"]);
$results = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
