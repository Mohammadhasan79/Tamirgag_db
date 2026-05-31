<?php include "db.php"; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM khedmat WHERE khedmat_id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: khedmat_index.php");
    exit();
} else {
    echo "خطا در حذف: " . $conn->error;
}
?>