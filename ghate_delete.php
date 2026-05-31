<?php include "db.php"; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM ghate WHERE ghate_id=$id";
$conn->query($sql);
header("Location: ghate_index.php");
exit();
?>