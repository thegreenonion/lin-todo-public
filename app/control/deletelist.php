<?php
include("./conn.php");
$lid = (int) $_SESSION["lid"];
$stmt = $db->prepare("DELETE FROM lists WHERE LID = ? AND lBID = ?");
$stmt->execute([$lid, $_SESSION['BID']]);
unset($_SESSION["lid"]);
echo "<script>window.location.href='./main.php?action=getlists'</script>";
?>
