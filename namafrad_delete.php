<?php include "db.php"; ?>
<?php
$codemelli = $_GET['codemelli'];
$nam_khanvadegi = $_GET['nam_khanvadegi'];

// بررسی وجود فرد در جداول وابسته
$sql_check_moshtari = "SELECT COUNT(*) as count FROM moshtari WHERE codemelli = '$codemelli' AND nam_khanvadegi = '$nam_khanvadegi'";
$result_moshtari = $conn->query($sql_check_moshtari);
$row_moshtari = $result_moshtari->fetch_assoc();

$sql_check_taamirkar = "SELECT COUNT(*) as count FROM taamirkar WHERE codemelli = '$codemelli' AND nam_khanvadegi = '$nam_khanvadegi'";
$result_taamirkar = $conn->query($sql_check_taamirkar);
$row_taamirkar = $result_taamirkar->fetch_assoc();

if ($row_moshtari['count'] > 0 || $row_taamirkar['count'] > 0) {
    echo "<script>
            alert('این فرد در سیستم استفاده شده و نمی‌توانید حذف کنید!');
            window.location.href = 'namafrad_index.php';
          </script>";
    exit();
}

$sql = "DELETE FROM nam_afrad WHERE codemelli = '$codemelli' AND nam_khanvadegi = '$nam_khanvadegi'";

if ($conn->query($sql) === TRUE) {
    header("Location: namafrad_index.php");
    exit();
} else {
    echo "خطا در حذف: " . $conn->error;
}
?>