<?php include "db.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $darkhast_id = $_POST['darkhast_id'];
    $gheymat = $_POST['gheymat_kol'];
    $takhfif = !empty($_POST['takhfif']) ? $_POST['takhfif'] : NULL;
    $tarikh = $_POST['tarikh_sodor'];

    // دستور SQL اصلاح شده (بدون سمیکالن انتهایی)
    $sql = "INSERT INTO faktor (darkhast_id, gheymat_kol, takhfif, tarikh_sodor) 
            VALUES ($darkhast_id, '$gheymat', " . ($takhfif ? "'$takhfif'" : "NULL") . ", '$tarikh')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: faktor_index.php");
        exit();
    } else {
        echo "خطا در افزودن فاکتور: " . $conn->error;
    }
}

$darkhast_result = $conn->query("SELECT * FROM darkhastTamir WHERE darkhast_id NOT IN (SELECT darkhast_id FROM faktor)");
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن فاکتور</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>➕ افزودن فاکتور جدید</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">درخواست تعمیر</label>
            <select name="darkhast_id" class="form-select" required>
                <option value="">-- انتخاب درخواست --</option>
                <?php while($d = $darkhast_result->fetch_assoc()): ?>
                    <option value="<?= $d['darkhast_id'] ?>">درخواست #<?= $d['darkhast_id'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">قیمت کل (تومان)</label>
            <input type="number" name="gheymat_kol" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">تخفیف (تومان)</label>
            <input type="number" name="takhfif" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">تاریخ صدور</label>
            <input type="date" name="tarikh_sodor" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">ذخیره</button>
        <a href="faktor_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>