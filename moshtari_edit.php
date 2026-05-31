<?php include "db.php"; ?>
<?php
$moshtari_id = $_GET['moshtari_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codemelli = $_POST['codemelli'];
    $nam_khanvadegi = $_POST['nam_khanvadegi'];
    $shoql = $_POST['shoql'];

    // به‌روزرسانی در جدول nam_afrad
    $sql_namafrad = "UPDATE nam_afrad SET 
                    codemelli = '$codemelli',
                    nam_khanvadegi = '$nam_khanvadegi'
                    WHERE codemelli = (SELECT codemelli FROM moshtari WHERE moshtari_id = '$moshtari_id')";
    
    if ($conn->query($sql_namafrad) === TRUE) {
        // به‌روزرسانی در جدول moshtari
        $sql_moshtari = "UPDATE moshtari SET 
                        shoql = '$shoql',
                        codemelli = '$codemelli',
                        nam_khanvadegi = '$nam_khanvadegi'
                        WHERE moshtari_id = '$moshtari_id'";
        
        if ($conn->query($sql_moshtari) === TRUE) {
            header("Location: moshtari_index.php");
            exit();
        } else {
            echo "خطا در ویرایش مشتری: " . $conn->error;
        }
    } else {
        echo "خطا در ویرایش اطلاعات فردی: " . $conn->error;
    }
}

$sql = "SELECT m.*, n.nam, n.shomare_tamas 
        FROM moshtari m
        JOIN nam_afrad n ON m.codemelli = n.codemelli AND m.nam_khanvadegi = n.nam_khanvadegi
        WHERE m.moshtari_id = '$moshtari_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش مشتری</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">✏️ ویرایش مشتری</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">کد ملی</label>
            <input type="text" name="codemelli" class="form-control" value="<?= $row['codemelli'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نام خانوادگی</label>
            <input type="text" name="nam_khanvadegi" class="form-control" value="<?= $row['nam_khanvadegi'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">شغل</label>
            <input type="text" name="shoql" class="form-control" value="<?= $row['shoql'] ?>">
        </div>
        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        <a href="moshtari_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>