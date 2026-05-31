<?php include "db.php"; ?>
<?php
$moshtari_id = $_GET['moshtari_id'];

// دریافت اطلاعات مشتری
$sql_find = "SELECT codemelli, nam_khanvadegi FROM moshtari WHERE moshtari_id='$moshtari_id'";
$result = $conn->query($sql_find);
$row = $result->fetch_assoc();
$codemelli = $row['codemelli'];
$nam_khanvadegi = $row['nam_khanvadegi'];

// حذف از جدول moshtari
$sql_moshtari = "DELETE FROM moshtari WHERE moshtari_id='$moshtari_id'";

if ($conn->query($sql_moshtari) === TRUE) {
    // حذف از جدول nam_afrad
    $sql_namafrad = "DELETE FROM nam_afrad WHERE codemelli='$codemelli' AND nam_khanvadegi='$nam_khanvadegi'";
    $conn->query($sql_namafrad);
    
    header("Location: moshtari_index.php");
    exit();
} else {
    echo "خطا در حذف مشتری: " . $conn->error;
}
?>