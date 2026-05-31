<?php include "db.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codemelli = $_POST['codemelli'];
    $nam = $_POST['nam'];
    $nam_khanvadegi = $_POST['nam_khanvadegi'];
    $shomare_tamas = $_POST['shomare_tamas'];
    $sen = $_POST['sen'];

    $sql = "INSERT INTO nam_afrad (codemelli, nam, nam_khanvadegi, shomare_tamas, sen) 
            VALUES ('$codemelli', '$nam', '$nam_khanvadegi', '$shomare_tamas', '$sen')";

    if ($conn->query($sql) === TRUE) {
        header("Location: namafrad_index.php");
        exit();
    } else {
        echo "خطا در ثبت: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن فرد جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">➕ افزودن فرد جدید</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">کد ملی</label>
            <input type="text" name="codemelli" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نام</label>
            <input type="text" name="nam" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نام خانوادگی</label>
            <input type="text" name="nam_khanvadegi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">شماره تماس</label>
            <input type="text" name="shomare_tamas" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">سن</label>
            <input type="number" name="sen" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">ذخیره</button>
        <a href="namafrad_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>