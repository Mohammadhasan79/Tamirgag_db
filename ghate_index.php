<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست قطعات یدکی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>لیست قطعات یدکی</h2>
        <a href="ghate_add.php" class="btn btn-success">➕ افزودن قطعه جدید</a>
    </div>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>شناسه</th>
                <th>نام قطعه</th>
                <th>قیمت (تومان)</th>
                <th>موجودی انبار</th>
                <th>خدمت مرتبط</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT g.*, k.onvan AS khedmat_name 
                FROM ghate g 
                LEFT JOIN khedmat k ON g.khedmat_id = k.khedmat_id";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["ghate_id"]."</td>";
            echo "<td>".$row["nam_ghate"]."</td>";
            echo "<td>".number_format($row["gheymat"])."</td>";
            echo "<td>".$row["mojoodi_anbar"]."</td>";
            echo "<td>".($row["khedmat_name"] ?? '-')."</td>";
            echo "<td>
                    <a href='ghate_edit.php?id=".$row["ghate_id"]."' class='btn btn-sm btn-warning'>✏️ ویرایش</a>
                    <a href='ghate_delete.php?id=".$row["ghate_id"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئنی؟')\">🗑️ حذف</a>
                </td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
</body>

</html>