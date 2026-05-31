<?php include "db.php"; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM faktor WHERE faktor_id=$id";
$conn->query($sql);
header("Location: faktor_index.php");
exit();
?>