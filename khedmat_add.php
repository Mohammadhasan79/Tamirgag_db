<?php include "db.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $onvan = $_POST['onvan'];
    $gheymat = $_POST['gheymat'];
    $modat_zaman = $_POST['modat_zaman'];

    $sql = "INSERT INTO khedmat (onvan, gheymat, modat_zaman) 
            VALUES ('$onvan', '$gheymat', '$modat_zaman')";
    if ($conn->query($sql) === TRUE) {
        header("Location: khedmat_index.php");
        exit();
    } else {
        echo "خطا در افزودن: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن خدمت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>➕ افزودن خدمت جدید</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">عنوان</label>
            <input type="text" name="onvan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">قیمت</label>
            <input type="text" name="gheymat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">مدت زمان</label>
            <input type="text" name="modat_zaman" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">ذخیره</button>
        <a href="khedmat_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>