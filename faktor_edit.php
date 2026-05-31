<?php include "db.php"; ?>
<?php
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $darkhast_id = $_POST['darkhast_id'];
    $gheymat = $_POST['gheymat_kol'];
    $takhfif = $_POST['takhfif'] ?: NULL;
    $tarikh = $_POST['tarikh_sodor'];

    $sql = "UPDATE faktor SET 
            darkhast_id=$darkhast_id, 
            gheymat_kol='$gheymat', 
            takhfif=" . ($takhfif ? "'$takhfif'" : "NULL") . ", 
            tarikh_sodor='$tarikh' 
            WHERE faktor_id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: faktor_index.php");
        exit();
    } else {
        echo "خطا در ویرایش: " . $conn->error;
    }
}

$row = $conn->query("SELECT * FROM faktor WHERE faktor_id=$id")->fetch_assoc();
$darkhast_result = $conn->query("SELECT * FROM darkhastTamir");
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش فاکتور</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>✏️ ویرایش فاکتور</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">درخواست تعمیر</label>
            <select name="darkhast_id" class="form-select" required>
                <?php while($d = $darkhast_result->fetch_assoc()): ?>
                    <option value="<?= $d['darkhast_id'] ?>" <?= ($d['darkhast_id'] == $row['darkhast_id']) ? 'selected' : '' ?>>
                        درخواست #<?= $d['darkhast_id'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">قیمت کل (تومان)</label>
            <input type="number" name="gheymat_kol" class="form-control" value="<?= $row['gheymat_kol'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">تخفیف (تومان)</label>
            <input type="number" name="takhfif" class="form-control" value="<?= $row['takhfif'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">تاریخ صدور</label>
            <input type="date" name="tarikh_sodor" class="form-control" value="<?= $row['tarikh_sodor'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
        <a href="faktor_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>