<?php include "db.php"; ?>
<?php
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['nam_ghate'];
    $price = $_POST['gheymat'];
    $stock = $_POST['mojoodi_anbar'];
    $khedmat_id = $_POST['khedmat_id'] ?: NULL;

    $sql = "UPDATE ghate SET 
            nam_ghate='$name', 
            gheymat='$price', 
            mojoodi_anbar='$stock', 
            khedmat_id=" . ($khedmat_id ?: "NULL") . " 
            WHERE ghate_id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: ghate_index.php");
        exit();
    } else {
        echo "خطا در ویرایش: " . $conn->error;
    }
}

$row = $conn->query("SELECT * FROM ghate WHERE ghate_id=$id")->fetch_assoc();
$khedmat_result = $conn->query("SELECT * FROM khedmat");
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش قطعه یدکی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>✏️ ویرایش قطعه یدکی</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">نام قطعه</label>
            <input type="text" name="nam_ghate" class="form-control" value="<?= $row['nam_ghate'] ?>" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">قیمت (تومان)</label>
                <input type="number" name="gheymat" class="form-control" value="<?= $row['gheymat'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">موجودی انبار</label>
                <input type="number" name="mojoodi_anbar" class="form-control" value="<?= $row['mojoodi_anbar'] ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">خدمت مرتبط (اختیاری)</label>
            <select name="khedmat_id" class="form-select">
                <option value="">-- انتخاب خدمت --</option>
                <?php while($k = $khedmat_result->fetch_assoc()): ?>
                    <option value="<?= $k['khedmat_id'] ?>" <?= ($k['khedmat_id'] == $row['khedmat_id']) ? 'selected' : '' ?>>
                        <?= $k['onvan'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        <a href="ghate_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>