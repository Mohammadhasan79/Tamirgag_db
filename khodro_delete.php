<?php include "db.php"; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM khodro WHERE shomare_shasi='$id'";
$conn->query($sql);
header("Location: khodro_index.php");
exit();
?>