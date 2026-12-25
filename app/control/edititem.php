<?php
include("./conn.php");
$lid = (int) $_SESSION["lid"];
$iid = $_SESSION["IID"];
$stmt = $db->prepare("UPDATE items SET is_done = 1 WHERE IID = ? AND iLID IN (SELECT LID FROM lists WHERE lBID = ?)");
$stmt->execute([$iid, $_SESSION['BID']]);
unset($_SESSION["IID"]);
echo "<script>window.location.href='./main.php?action=getitems&lid=$lid'</script>";
?>
