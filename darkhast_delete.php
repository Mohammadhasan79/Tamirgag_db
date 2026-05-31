<?php 
include "db.php";

$id = (int)$_GET['id'];

// حذف خدمات مرتبط اول
$conn->query("DELETE FROM darkhast_khedmat WHERE darkhast_id = $id");

// سپس حذف درخواست اصلی
$sql = "DELETE FROM darkhasttamir WHERE darkhast_id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: darkhast_index.php");
    exit();
} else {
    echo "خطا در حذف: " . $conn->error;
}
?>