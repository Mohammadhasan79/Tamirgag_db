<?php include "db.php"; ?>
<?php
$id = (int)$_GET['id'];

// ویرایش اطلاعات اصلی درخواست
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_request'])) {
    $tarikh_sabt = $_POST['tarikh_sabt'];
    $vaziat = $_POST['vaziat'];
    $tozihat = $_POST['tozihat'];
    $shomare_personeli = $_POST['shomare_personeli'];
    $shomare_shasi = $_POST['shomare_shasi'];

    $sql = "UPDATE darkhasttamir SET 
            tarikh_sabt = ?,
            vaziat = ?,
            tozihat = ?,
            shomare_personeli = ?,
            shomare_shasi = ?
            WHERE darkhast_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $tarikh_sabt, $vaziat, $tozihat, $shomare_personeli, $shomare_shasi, $id);
    $stmt->execute();
}

// افزودن خدمت جدید به درخواست
if(isset($_POST['add_service'])) {
    $khedmat_id = (int)$_POST['khedmat_id'];
    $conn->query("INSERT INTO darkhast_khedmat (darkhast_id, khedmat_id) VALUES ($id, $khedmat_id)");
}

// حذف خدمت از درخواست
if(isset($_GET['delete_service'])) {
    $khedmat_id = (int)$_GET['delete_service'];
    $conn->query("DELETE FROM darkhast_khedmat WHERE darkhast_id=$id AND khedmat_id=$khedmat_id");
    header("Location: darkhast_edit.php?id=$id");
    exit();
}

// اطلاعات درخواست
$request = $conn->query("SELECT * FROM darkhasttamir WHERE darkhast_id=$id")->fetch_assoc();

// لیست تعمیرکارها با اطلاعات نام از جدول nam_afrad
$taamirkar_result = $conn->query("
    SELECT t.shomare_personeli, n.nam, n.nam_khanvadegi 
    FROM taamirkar t
    JOIN nam_afrad n ON t.codemelli = n.codemelli AND t.nam_khanvadegi = n.nam_khanvadegi
");

// لیست خودروها
$khodro_result = $conn->query("SELECT shomare_shasi, model FROM khodro");
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش درخواست تعمیر #<?= $id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">✏️ ویرایش درخواست تعمیر #<?= $id ?></h2>
    
    <form method="post">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">تاریخ ثبت</label>
                    <input type="date" name="tarikh_sabt" class="form-control" 
                           value="<?= htmlspecialchars($request['tarikh_sabt']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">وضعیت</label>
                    <select name="vaziat" class="form-select" required>
                        <option value="ثبت اولیه" <?= $request['vaziat'] == 'ثبت اولیه' ? 'selected' : '' ?>>ثبت اولیه</option>
                        <option value="در حال تعمیر" <?= $request['vaziat'] == 'در حال تعمیر' ? 'selected' : '' ?>>در حال تعمیر</option>
                        <option value="تکمیل شده" <?= $request['vaziat'] == 'تکمیل شده' ? 'selected' : '' ?>>تکمیل شده</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">تعمیرکار</label>
                    <select name="shomare_personeli" class="form-select" required>
                        <?php while ($row = $taamirkar_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($row['shomare_personeli']) ?>" 
                                <?= $row['shomare_personeli'] == $request['shomare_personeli'] ? 'selected' : '' ?>>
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
                            <option value="<?= htmlspecialchars($row['shomare_shasi']) ?>" 
                                <?= $row['shomare_shasi'] == $request['shomare_shasi'] ? 'selected' : '' ?>>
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
            <textarea name="tozihat" class="form-control" rows="3"><?= htmlspecialchars($request['tozihat']) ?></textarea>
        </div>

        <div class="mb-3">
            <button type="submit" name="update_request" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="darkhast_index.php" class="btn btn-secondary">بازگشت</a>
        </div>
    </form>

    <!-- بخش مدیریت خدمات -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">خدمات مرتبط</h4>
        </div>
        <div class="card-body">
            <form method="post" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-9">
                        <label class="form-label">افزودن خدمت جدید:</label>
                        <select name="khedmat_id" class="form-select">
                            <?php
                            $services = $conn->query("SELECT * FROM khedmat");
                            while($service = $services->fetch_assoc()):
                                $is_assigned = $conn->query("SELECT 1 FROM darkhast_khedmat WHERE darkhast_id=$id AND khedmat_id={$service['khedmat_id']}")->num_rows > 0;
                                if(!$is_assigned):
                            ?>
                                <option value="<?= htmlspecialchars($service['khedmat_id']) ?>">
                                    <?= htmlspecialchars($service['onvan']) ?> 
                                    (<?= htmlspecialchars($service['gheymat']) ?> تومان)
                                </option>
                            <?php endif; endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" name="add_service" class="btn btn-success w-100">
                            ➕ افزودن خدمت
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>عنوان خدمت</th>
                            <th>قیمت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $assigned_services = $conn->query("
                            SELECT k.* FROM khedmat k
                            JOIN darkhast_khedmat dk ON k.khedmat_id = dk.khedmat_id
                            WHERE dk.darkhast_id = $id
                        ");
                        
                        if ($assigned_services->num_rows > 0):
                            while($service = $assigned_services->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($service['onvan']) ?></td>
                                <td><?= htmlspecialchars($service['gheymat']) ?> تومان</td>
                                <td>
                                    <a href="darkhast_edit.php?id=<?= $id ?>&delete_service=<?= $service['khedmat_id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('آیا از حذف این خدمت مطمئن هستید؟')">
                                        حذف
                                    </a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">هیچ خدمتی ثبت نشده است</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>