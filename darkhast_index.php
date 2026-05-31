<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست درخواست‌های تعمیر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .service-badge { font-size: 0.8rem; margin: 2px; }
        .accordion-button:not(.collapsed) { background-color: #e7f1ff; }
        .table-hover tbody tr:hover { background-color: rgba(0,0,0,0.03); }
    </style>
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">لیست درخواست‌های تعمیر</h2>
        <a href="darkhast_add.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> درخواست جدید
        </a>
    </div>

    <div class="accordion mb-4" id="filterAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-funnel"></i> فیلترها
                </button>
            </h2>
            <div id="filterCollapse" class="accordion-collapse collapse" data-bs-parent="#filterAccordion">
                <div class="accordion-body">
                    <form method="get" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">وضعیت</label>
                            <select name="vaziat" class="form-select">
                                <option value="">همه</option>
                                <option value="ثبت اولیه" <?= @$_GET['vaziat'] == 'ثبت اولیه' ? 'selected' : '' ?>>ثبت اولیه</option>
                                <option value="در حال تعمیر" <?= @$_GET['vaziat'] == 'در حال تعمیر' ? 'selected' : '' ?>>در حال تعمیر</option>
                                <option value="تکمیل شده" <?= @$_GET['vaziat'] == 'تکمیل شده' ? 'selected' : '' ?>>تکمیل شده</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">از تاریخ</label>
                            <input type="date" name="from_date" class="form-control" value="<?= @$_GET['from_date'] ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">تا تاریخ</label>
                            <input type="date" name="to_date" class="form-control" value="<?= @$_GET['to_date'] ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-filter"></i> اعمال فیلتر
                            </button>
                            <a href="darkhast_index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th width="5%">شناسه</th>
                    <th width="10%">تاریخ ثبت</th>
                    <th width="10%">وضعیت</th>
                    <th width="20%">خودرو</th>
                    <th width="20%">تعمیرکار</th>
                    <th width="25%">خدمات</th>
                    <th width="10%">عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // ساخت کوئری اصلی با JOINهای صحیح
                $sql = "SELECT dt.*, k.model, k.pelak, n.nam AS taamirkar_nam, n.nam_khanvadegi
                        FROM darkhasttamir dt
                        LEFT JOIN khodro k ON dt.shomare_shasi = k.shomare_shasi
                        LEFT JOIN taamirkar t ON dt.shomare_personeli = t.shomare_personeli
                        LEFT JOIN nam_afrad n ON t.codemelli = n.codemelli AND t.nam_khanvadegi = n.nam_khanvadegi
                        WHERE 1=1";

                // اعمال فیلترها
                if (!empty($_GET['vaziat'])) {
                    $sql .= " AND dt.vaziat = '" . $conn->real_escape_string($_GET['vaziat']) . "'";
                }
                if (!empty($_GET['from_date'])) {
                    $sql .= " AND dt.tarikh_sabt >= '" . $conn->real_escape_string($_GET['from_date']) . "'";
                }
                if (!empty($_GET['to_date'])) {
                    $sql .= " AND dt.tarikh_sabt <= '" . $conn->real_escape_string($_GET['to_date']) . "'";
                }
                $sql .= " ORDER BY dt.tarikh_sabt DESC";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // دریافت خدمات مرتبط
                        $services_sql = "SELECT k.onvan, k.gheymat 
                                        FROM khedmat k
                                        JOIN darkhast_khedmat dk ON k.khedmat_id = dk.khedmat_id
                                        WHERE dk.darkhast_id = " . (int)$row['darkhast_id'];
                        $services_result = $conn->query($services_sql);
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['darkhast_id']) ?></td>
                            <td><?= htmlspecialchars($row['tarikh_sabt']) ?></td>
                            <td>
                                <span class="badge <?= 
                                    $row['vaziat'] == 'ثبت اولیه' ? 'bg-secondary' : 
                                    ($row['vaziat'] == 'در حال تعمیر' ? 'bg-warning text-dark' : 'bg-success') 
                                ?>">
                                    <?= htmlspecialchars($row['vaziat']) ?>
                                </span>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['model'] ?? '') ?> 
                                (<?= htmlspecialchars($row['pelak'] ?? '') ?>)
                            </td>
                            <td>
                                <?= htmlspecialchars(($row['taamirkar_nam'] ?? '') . ' ' . ($row['nam_khanvadegi'] ?? '')) ?>
                            </td>
                            <td>
                                <?php
                                if ($services_result && $services_result->num_rows > 0) {
                                    while ($service = $services_result->fetch_assoc()) {
                                        echo '<span class="badge bg-info text-dark service-badge">';
                                        echo htmlspecialchars($service['onvan']) . ' - ' . htmlspecialchars($service['gheymat']) . ' تومان';
                                        echo '</span>';
                                    }
                                } else {
                                    echo '<span class="text-muted">بدون خدمت</span>';
                                }
                                ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="darkhast_edit.php?id=<?= $row['darkhast_id'] ?>" 
                                   class="btn btn-sm btn-warning" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="darkhast_delete.php?id=<?= $row['darkhast_id'] ?>" 
                                   class="btn btn-sm btn-danger" title="حذف"
                                   onclick="return confirm('آیا از حذف این درخواست مطمئن هستید؟')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <a href="darkhast_view.php?id=<?= $row['darkhast_id'] ?>" 
                                   class="btn btn-sm btn-info" title="مشاهده">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">هیچ درخواستی یافت نشد</td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
</body>
</html>