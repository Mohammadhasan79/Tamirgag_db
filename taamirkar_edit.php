<?php include "db.php"; ?>
<?php
$shomare_personeli = $_GET['shomare_personeli'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codemelli = $_POST['codemelli'];
    $nam_khanvadegi = $_POST['nam_khanvadegi'];
    $takhasos = $_POST['takhasos'];
    $sabeqe_kari = $_POST['sabeqe_kari'];
    $sath_dastresi = $_POST['sath_dastresi'];

    // ابتدا اطلاعات فردی را در nam_afrad به‌روز می‌کنیم
    $sql_namafrad = "UPDATE nam_afrad SET 
                    codemelli = '$codemelli',
                    nam_khanvadegi = '$nam_khanvadegi'
                    WHERE codemelli = (SELECT codemelli FROM taamirkar WHERE shomare_personeli = '$shomare_personeli')";
    
    if ($conn->query($sql_namafrad)) {
        // سپس اطلاعات تعمیرکار را به‌روز می‌کنیم
        $sql_taamirkar = "UPDATE taamirkar SET 
                         takhasos = '$takhasos',
                         sabeqe_kari = '$sabeqe_kari',
                         sath_dastresi = '$sath_dastresi',
                         codemelli = '$codemelli',
                         nam_khanvadegi = '$nam_khanvadegi'
                         WHERE shomare_personeli = '$shomare_personeli'";
        
        if ($conn->query($sql_taamirkar)) {
            header("Location: taamirkar_index.php");
            exit();
        } else {
            echo "خطا در ویرایش تعمیرکار: " . $conn->error;
        }
    } else {
        echo "خطا در ویرایش اطلاعات فردی: " . $conn->error;
    }
}

// دریافت اطلاعات تعمیرکار و اطلاعات فردی مرتبط
$sql = "SELECT t.*, n.nam, n.shomare_tamas 
        FROM taamirkar t
        JOIN nam_afrad n ON t.codemelli = n.codemelli AND t.nam_khanvadegi = n.nam_khanvadegi
        WHERE t.shomare_personeli = '$shomare_personeli'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش تعمیرکار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">✏️ ویرایش تعمیرکار</h2>
    <form method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">شماره پرسنلی</label>
                <input type="text" class="form-control" value="<?= $row['shomare_personeli'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">کد ملی</label>
                <input type="text" name="codemelli" class="form-control" value="<?= $row['codemelli'] ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">نام خانوادگی</label>
                <input type="text" name="nam_khanvadegi" class="form-control" value="<?= $row['nam_khanvadegi'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">تخصص</label>
                <input type="text" name="takhasos" class="form-control" value="<?= $row['takhasos'] ?>">
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">سابقه کار (سال)</label>
                <input type="number" name="sabeqe_kari" class="form-control" value="<?= $row['sabeqe_kari'] ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">سطح دسترسی</label>
                <select name="sath_dastresi" class="form-select">
                    <option value="User" <?= $row['sath_dastresi'] == 'User' ? 'selected' : '' ?>>کاربر عادی</option>
                    <option value="Admin" <?= $row['sath_dastresi'] == 'Admin' ? 'selected' : '' ?>>مدیر سیستم</option>
                </select>
            </div>
        </div>
        
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="taamirkar_index.php" class="btn btn-outline-secondary me-md-2">بازگشت</a>
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        </div>
    </form>
</div>
</body>
</html>