<?php include "db.php"; ?>

<?php
// دریافت لیست افراد موجود در جدول nam_afrad
$sql_afrad = "SELECT codemelli, nam_khanvadegi FROM nam_afrad";
$result_afrad = $conn->query($sql_afrad);

// ذخیره‌سازی تعمیرکار
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shomare_personeli = $_POST['shomare_personeli'];
    $takhasos = $_POST['takhasos'];
    $sabeqe_kari = $_POST['sabeqe_kari'];
    $sath_dastresi = $_POST['sath_dastresi'];

    // استخراج codemelli و nam_khanvadegi از کشوی انتخاب‌شده
    $person_info = explode('|', $_POST['person_info']);
    $codemelli = $person_info[0];
    $nam_khanvadegi = $person_info[1];

    // ثبت در جدول taamirkar (فقط این جدول چون فرد از قبل در nam_afrad وجود دارد)
    $sql_taamirkar = "INSERT INTO taamirkar (shomare_personeli, takhasos, sabeqe_kari, sath_dastresi, codemelli, nam_khanvadegi) 
                      VALUES ('$shomare_personeli', '$takhasos', '$sabeqe_kari', '$sath_dastresi', '$codemelli', '$nam_khanvadegi')";
    
    if ($conn->query($sql_taamirkar) === TRUE) {
        header("Location: taamirkar_index.php");
        exit();
    } else {
        echo "❌ خطا در افزودن تعمیرکار: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن تعمیرکار جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 50px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 25px;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-center">➕ افزودن تعمیرکار جدید</h2>
    <form method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">شماره پرسنلی</label>
                <input type="text" name="shomare_personeli" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">انتخاب فرد (کد ملی - نام خانوادگی)</label>
                <select name="person_info" class="form-select" required>
                    <option value="">-- انتخاب کنید --</option>
                    <?php
                    while ($row = $result_afrad->fetch_assoc()) {
                        $val = $row['codemelli'] . '|' . $row['nam_khanvadegi'];
                        $label = $row['codemelli'] . ' - ' . $row['nam_khanvadegi'];
                        echo "<option value=\"$val\">$label</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">تخصص</label>
                <input type="text" name="takhasos" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">سابقه کار (سال)</label>
                <input type="number" name="sabeqe_kari" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">سطح دسترسی</label>
                <select name="sath_dastresi" class="form-select">
                    <option value="User">کاربر عادی</option>
                    <option value="Admin">مدیر سیستم</option>
                </select>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
            <a href="taamirkar_index.php" class="btn btn-outline-secondary me-md-2">بازگشت</a>
            <button type="submit" class="btn btn-primary">ذخیره اطلاعات</button>
        </div>
    </form>
</div>
</body>
</html>

