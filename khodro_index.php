<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست خودروها</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>لیست خودروها</h2>
        <a href="khodro_add.php" class="btn btn-success">➕ افزودن خودرو جدید</a>
    </div>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>شماره شاسی</th>
                <th>مدل</th>
                <th>رنگ</th>
                <th>پلاک</th>
                <th>سال تولید</th>
                <th>نوع سوخت</th>
                <th>مشتری</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "
        SELECT k.*, n.nam_khanvadegi AS moshtari_nam 
        FROM khodro k 
        LEFT JOIN moshtari m ON k.moshtari_id = m.moshtari_id
        LEFT JOIN nam_afrad n ON m.codemelli = n.codemelli
        ";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["shomare_shasi"]."</td>";
            echo "<td>".$row["model"]."</td>";
            echo "<td>".$row["rang"]."</td>";
            echo "<td>".$row["pelak"]."</td>";
            echo "<td>".$row["sal_tolid"]."</td>";
            echo "<td>".$row["noe_sookht"]."</td>";
            echo "<td>".($row["moshtari_nam"] ?? '-')."</td>";
            echo "<td>
                    <a href='khodro_edit.php?id=".$row["shomare_shasi"]."' class='btn btn-sm btn-warning'>✏️ ویرایش</a>
                    <a href='khodro_delete.php?id=".$row["shomare_shasi"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئنی؟')\">🗑️ حذف</a>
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
