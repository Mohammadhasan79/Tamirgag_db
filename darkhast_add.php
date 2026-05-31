<?php include "db.php"; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // دریافت داده‌های فرم
    $tarikh_sabt = $_POST['tarikh_sabt'];
    $vaziat = $_POST['vaziat'];
    $tozihat = $_POST['tozihat'];
    $shomare_personeli = $_POST['shomare_personeli'];
    $shomare_shasi = $_POST['shomare_shasi'];
    $selected_services = $_POST['services'] ?? [];

    // شروع تراکنش
    $conn->begin_transaction();

    try {
        // 1. ثبت درخواست تعمیر
        $sql = "INSERT INTO darkhasttamir (tarikh_sabt, vaziat, tozihat, shomare_personeli, shomare_shasi) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $tarikh_sabt, $vaziat, $tozihat, $shomare_personeli, $shomare_shasi);
        $stmt->execute();
        $darkhast_id = $conn->insert_id;

        // 2. ثبت خدمات انتخاب شده
        if (!empty($selected_services)) {
            $sql = "INSERT INTO darkhast_khedmat (darkhast_id, khedmat_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            
            foreach ($selected_services as $khedmat_id) {
                $khedmat_id = (int)$khedmat_id;
                $stmt->bind_param("ii", $darkhast_id, $khedmat_id);
                $stmt->execute();
            }
        }

        // تایید تراکنش
        $conn->commit();
        header("Location: darkhast_index.php");
        exit();
    } catch (Exception $e) {
        // برگشت تراکنش در صورت خطا
        $conn->rollback();
        echo "خطا در ثبت: " . $e->getMessage();
    }
}

// دریافت لیست تعمیرکارها با اطلاعات نام از جدول nam_afrad
$taamirkar_result = $conn->query("
    SELECT t.shomare_personeli, n.nam, n.nam_khanvadegi 
    FROM taamirkar t
    JOIN nam_afrad n ON t.codemelli = n.codemelli AND t.nam_khanvadegi = n.nam_khanvadegi
");

// دریافت لیست خودروها
$khodro_result = $conn->query("SELECT shomare_shasi, model FROM khodro");

// دریافت لیست خدمات
$services_result = $conn->query("SELECT * FROM khedmat");
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن درخواست تعمیر جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .select2-container--default .select2-selection--multiple {
            min-height: 38px;
            padding: 5px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">➕ افزودن درخواست تعمیر جدید</h2>
    <form method="post">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">تاریخ ثبت</label>
                    <input type="date" name="tarikh_sabt" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">وضعیت</label>
                    <select name="vaziat" class="form-select" required>
                        <option value="ثبت اولیه">ثبت اولیه</option>
                        <option value="در حال تعمیر">در حال تعمیر</option>
                        <option value="تکمیل شده">تکمیل شده</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">تعمیرکار</label>
                    <select name="shomare_personeli" class="form-select" required>
                        <?php while ($row = $taamirkar_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['shomare_personeli']) ?>">
                                <?= htmlspecialchars($row['nam'] . ' ' . $row['nam_khanvadegi']) ?> 
                                (<?= htmlspecialchars($row['shomare_personeli']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">خودرو</label>
                    <select name="shomare_shasi" class="form-select" required>
                        <?php while ($row = $khodro_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['shomare_shasi']) ?>">
                                <?= htmlspecialchars($row['model']) ?> 
                                (<?= htmlspecialchars($row['shomare_shasi']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">توضیحات</label>
            <textarea name="tozihat" class="form-control" rows="3"></textarea>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">خدمات مورد نیاز</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">انتخاب خدمات</label>
                    <select name="services[]" class="form-select select2-multiple" multiple="multiple">
                        <?php while ($service = $services_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($service['khedmat_id']) ?>">
                                <?= htmlspecialchars($service['onvan']) ?> - 
                                <?= htmlspecialchars($service['gheymat']) ?> تومان
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div id="selected-services" class="mt-3"></div>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">ثبت درخواست</button>
            <a href="darkhast_index.php" class="btn btn-secondary">انصراف</a>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-multiple').select2({
            placeholder: "خدمات مورد نیاز را انتخاب کنید",
            allowClear: true
        });

        $('.select2-multiple').on('change', function() {
            let selected = $(this).select2('data');
            let html = '<strong>خدمات انتخاب شده:</strong><ul class="mt-2">';
            
            selected.forEach(function(item) {
                html += `<li>${item.text}</li>`;
            });
            
            html += '</ul>';
            $('#selected-services').html(selected.length > 0 ? html : '');
        });
    });
</script>
</body>
</html>