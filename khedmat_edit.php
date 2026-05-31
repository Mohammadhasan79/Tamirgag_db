<?php include "db.php"; ?>
<?php
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $onvan = $_POST['onvan'];
    $gheymat = $_POST['gheymat'];
    $modat_zaman = $_POST['modat_zaman'];

    $sql = "UPDATE khedmat SET onvan='$onvan', gheymat='$gheymat', modat_zaman='$modat_zaman' 
            WHERE khedmat_id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: khedmat_index.php");
        exit();
    } else {
        echo "خطا در ویرایش: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM khedmat WHERE khedmat_id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش خدمت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>✏️ ویرایش خدمت</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">عنوان</label>
            <input type="text" name="onvan" class="form-control" value="<?= $row['onvan'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">قیمت</label>
            <input type="text" name="gheymat" class="form-control" value="<?= $row['gheymat'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">مدت زمان</label>
            <input type="text" name="modat_zaman" class="form-control" value="<?= $row['modat_zaman'] ?>">
        </div>
        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        <a href="khedmat_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>