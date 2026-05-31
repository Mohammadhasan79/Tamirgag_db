<?php include "db.php"; ?>
<?php
$shomare_personeli = $_GET['shomare_personeli'];

// ابتدا اطلاعات فردی را از nam_afrad پیدا می‌کنیم
$sql_find = "SELECT codemelli, nam_khanvadegi FROM taamirkar WHERE shomare_personeli='$shomare_personeli'";
$result = $conn->query($sql_find);
$row = $result->fetch_assoc();
$codemelli = $row['codemelli'];
$nam_khanvadegi = $row['nam_khanvadegi'];

// ابتدا از جدول taamirkar حذف می‌کنیم
$sql_taamirkar = "DELETE FROM taamirkar WHERE shomare_personeli='$shomare_personeli'";

if ($conn->query($sql_taamirkar)) {
    // سپس از جدول nam_afrad حذف می‌کنیم
    $sql_namafrad = "DELETE FROM nam_afrad WHERE codemelli='$codemelli' AND nam_khanvadegi='$nam_khanvadegi'";
    $conn->query($sql_namafrad);
    
    header("Location: taamirkar_index.php");
    exit();
} else {
    echo "خطا در حذف تعمیرکار: " . $conn->error;
}
?>