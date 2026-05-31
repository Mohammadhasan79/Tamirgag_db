<?php include "db.php"; ?>

<?php
// گرفتن شناسه خودرو از پارامتر GET
if (!isset($_GET['id'])) {
    header("Location: khodro_index.php");
    exit();
}
$shasi_id = $_GET['id'];

// گرفتن اطلاعات خودرو جهت نمایش در فرم ویرایش
$sql = "SELECT * FROM khodro WHERE shomare_shasi = '$shasi_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "خودرو یافت نشد.";
    exit();
}

$khodro = $result->fetch_assoc();

// پردازش فرم ارسال شده
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $model = $_POST['model'];
    $rang = $_POST['rang'];
    $pelak = $_POST['pelak'];
    $sal = $_POST['sal_tolid'];
    $sookht = $_POST['noe_sookht'];
    $moshtari_id = $_POST['moshtari_id'];

    $sql_update = "UPDATE khodro SET 
                    model = '$model', 
                    rang = '$rang', 
                    pelak = '$pelak', 
                    sal_tolid = '$sal', 
                    noe_sookht = '$sookht', 
                    moshtari_id = " . ($moshtari_id ?: "NULL") . "
                   WHERE shomare_shasi = '$shasi_id'";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: khodro_index.php");
        exit();
    } else {
        echo "خطا در به‌روزرسانی: " . $conn->error;
    }
}

// دریافت لیست مشتری‌ها همراه نام خانوادگی و کد ملی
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
    <title>ویرایش خودرو</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>✏️ ویرایش خودرو</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">شماره شاسی</label>
            <input type="text" name="shomare_shasi" class="form-control" value="<?= htmlspecialchars($khodro['shomare_shasi']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">مدل</label>
            <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($khodro['model']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">رنگ</label>
            <input type="text" name="rang" class="form-control" value="<?= htmlspecialchars($khodro['rang']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">پلاک</label>
            <input type="text" name="pelak" class="form-control" value="<?= htmlspecialchars($khodro['pelak']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">سال تولید</label>
            <input type="text" name="sal_tolid" class="form-control" value="<?= htmlspecialchars($khodro['sal_tolid']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">نوع سوخت</label>
            <input type="text" name="noe_sookht" class="form-control" value="<?= htmlspecialchars($khodro['noe_sookht']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">مشتری</label>
            <select name="moshtari_id" class="form-select">
                <option value="">-- انتخاب مشتری --</option>
                <?php while($m = $moshtari_result->fetch_assoc()): ?>
                    <option value="<?= $m['moshtari_id'] ?>" 
                        <?= ($khodro['moshtari_id'] == $m['moshtari_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nam_khanvadegi'] ?: 'بدون نام') ?> (<?= htmlspecialchars($m['codemelli']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">ثبت تغییرات</button>
        <a href="khodro_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>
