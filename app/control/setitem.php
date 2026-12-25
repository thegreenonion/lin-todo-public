<?php
session_start();
if (!isset($_SESSION['BID'])) { http_response_code(403); exit; }
require __DIR__ . '/../conn.php';
$check = $db->prepare('SELECT LID FROM lists WHERE LID = ? AND lBID = ?');
$check->execute([$_POST['lid'], $_SESSION['BID']]);
if (!$check->fetch()) { http_response_code(403); exit; }
$stmt = $db->prepare("INSERT INTO items (content, due, is_done, iLID) VALUES (?, ?, ?, ?)");
$stmt->execute([htmlspecialchars($_POST['content']), $_POST['due'], 0, $_POST['lid']]);
$lid = (int) $_POST['lid'];
echo "<script>window.location.href='../main.php?action=getitems&lid=$lid'</script>";
?>
