<?php include "db.php"; ?>
<?php
$codemelli = $_GET['codemelli'];
$nam_khanvadegi = $_GET['nam_khanvadegi'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_codemelli = $_POST['codemelli'];
    $nam = $_POST['nam'];
    $new_nam_khanvadegi = $_POST['nam_khanvadegi'];
    $shomare_tamas = $_POST['shomare_tamas'];
    $sen = $_POST['sen'];

    $sql = "UPDATE nam_afrad SET 
            codemelli = '$new_codemelli',
            nam = '$nam',
            nam_khanvadegi = '$new_nam_khanvadegi',
            shomare_tamas = '$shomare_tamas',
            sen = '$sen'
            WHERE codemelli = '$codemelli' AND nam_khanvadegi = '$nam_khanvadegi'";

    if ($conn->query($sql) === TRUE) {
        header("Location: namafrad_index.php");
        exit();
    } else {
        echo "خطا در ویرایش: " . $conn->error;
    }
}

$sql = "SELECT * FROM nam_afrad WHERE codemelli = '$codemelli' AND nam_khanvadegi = '$nam_khanvadegi'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش اطلاعات فرد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">✏️ ویرایش اطلاعات فرد</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">کد ملی</label>
            <input type="text" name="codemelli" class="form-control" value="<?= $row['codemelli'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نام</label>
            <input type="text" name="nam" class="form-control" value="<?= $row['nam'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نام خانوادگی</label>
            <input type="text" name="nam_khanvadegi" class="form-control" value="<?= $row['nam_khanvadegi'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">شماره تماس</label>
            <input type="text" name="shomare_tamas" class="form-control" value="<?= $row['shomare_tamas'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">سن</label>
            <input type="number" name="sen" class="form-control" value="<?= $row['sen'] ?>">
        </div>
        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        <a href="namafrad_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>