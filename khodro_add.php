<?php include "db.php"; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shasi = $_POST['shomare_shasi'];
    $model = $_POST['model'];
    $rang = $_POST['rang'];
    $pelak = $_POST['pelak'];
    $sal = $_POST['sal_tolid'];
    $sookht = $_POST['noe_sookht'];
    $moshtari_id = $_POST['moshtari_id'];

    $sql = "INSERT INTO khodro (shomare_shasi, model, rang, pelak, sal_tolid, noe_sookht, moshtari_id) 
            VALUES ('$shasi', '$model', '$rang', '$pelak', '$sal', '$sookht', " . ($moshtari_id ?: "NULL") . ")";

    if ($conn->query($sql) === TRUE) {
        header("Location: khodro_index.php");
        exit();
    } else {
        echo "خطا در افزودن: " . $conn->error;
    }
}

// گرفتن لیست مشتری‌ها به همراه نام خانوادگی و کد ملی برای نمایش در کشویی
$moshtari_result = $conn->query("
    SELECT m.moshtari_id, m.codemelli, n.nam_khanvadegi 
    FROM moshtari m 
    LEFT JOIN nam_afrad n ON m.codemelli = n.codemelli
");
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن خودرو</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>➕ افزودن خودرو جدید</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">شماره شاسی</label>
            <input type="text" name="shomare_shasi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">مدل</label>
            <input type="text" name="model" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">رنگ</label>
            <input type="text" name="rang" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">پلاک</label>
            <input type="text" name="pelak" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">سال تولید</label>
            <input type="text" name="sal_tolid" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">نوع سوخت</label>
            <input type="text" name="noe_sookht" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">مشتری</label>
            <select name="moshtari_id" class="form-select">
                <option value="">-- انتخاب مشتری --</option>
                <?php while($m = $moshtari_result->fetch_assoc()): ?>
                    <option value="<?= $m['moshtari_id'] ?>">
                        <?= htmlspecialchars($m['nam_khanvadegi'] ?: 'بدون نام') ?> (<?= htmlspecialchars($m['codemelli']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">ذخیره</button>
        <a href="khodro_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>
