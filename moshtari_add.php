<?php include "db.php"; ?>

<?php
// گرفتن لیست افراد برای نمایش در dropdown
$sql_namafrad = "SELECT codemelli, nam_khanvadegi FROM nam_afrad ORDER BY nam_khanvadegi, codemelli";
$result_namafrad = $conn->query($sql_namafrad);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codemelli = $_POST['codemelli'];
    $shoql = $_POST['shoql'];

    // با کدملی، نام خانوادگی را از جدول nam_afrad می‌گیریم
    $sql_get_nam = "SELECT nam_khanvadegi FROM nam_afrad WHERE codemelli = ?";
    $stmt = $conn->prepare($sql_get_nam);
    $stmt->bind_param("s", $codemelli);
    $stmt->execute();
    $stmt->bind_result($nam_khanvadegi);
    $stmt->fetch();
    $stmt->close();

    if ($nam_khanvadegi) {
        // ثبت در جدول moshtari (نام خانوادگی را از کوئری بالا گرفتیم)
        $sql_moshtari = "INSERT INTO moshtari (shoql, codemelli, nam_khanvadegi) VALUES (?, ?, ?)";
        $stmt2 = $conn->prepare($sql_moshtari);
        $stmt2->bind_param("sss", $shoql, $codemelli, $nam_khanvadegi);
        if ($stmt2->execute()) {
            header("Location: moshtari_index.php");
            exit();
        } else {
            echo "خطا در ثبت مشتری: " . $conn->error;
        }
        $stmt2->close();
    } else {
        echo "کد ملی انتخاب شده معتبر نیست.";
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن مشتری جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">➕ افزودن مشتری جدید</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">کد ملی و نام خانوادگی</label>
            <select name="codemelli" class="form-select" required>
                <option value="" disabled selected>انتخاب کنید...</option>
                <?php
                if ($result_namafrad->num_rows > 0) {
                    while($row = $result_namafrad->fetch_assoc()) {
                        echo "<option value='" . htmlspecialchars($row['codemelli']) . "'>" 
                             . htmlspecialchars($row['codemelli']) . " - " . htmlspecialchars($row['nam_khanvadegi']) . "</option>";
                    }
                } else {
                    echo "<option disabled>هیچ فردی یافت نشد</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">شغل</label>
            <input type="text" name="shoql" class="form-control" placeholder="اختیاری">
        </div>
        <button type="submit" class="btn btn-primary">ذخیره</button>
        <a href="moshtari_index.php" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
</body>
</html>
