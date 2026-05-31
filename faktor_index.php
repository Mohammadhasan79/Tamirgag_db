<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست فاکتورها</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>لیست فاکتورها</h2>
        <a href="faktor_add.php" class="btn btn-success">➕ افزودن فاکتور جدید</a>
    </div>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>شناسه فاکتور</th>
                <th>درخواست تعمیر</th>
                <th>قیمت کل</th>
                <th>تخفیف</th>
                <th>تاریخ صدور</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT f.*, d.darkhast_id 
                FROM faktor f 
                JOIN darkhastTamir d ON f.darkhast_id = d.darkhast_id";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["faktor_id"]."</td>";
            echo "<td>".$row["darkhast_id"]."</td>";
            echo "<td>".number_format($row["gheymat_kol"])." تومان</td>";
            echo "<td>".($row["takhfif"] ? number_format($row["takhfif"])." تومان" : "-")."</td>";
            echo "<td>".$row["tarikh_sodor"]."</td>";
            echo "<td>
                    <a href='faktor_edit.php?id=".$row["faktor_id"]."' class='btn btn-sm btn-warning'>✏️ ویرایش</a>
                    <a href='faktor_delete.php?id=".$row["faktor_id"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئنی؟')\">🗑️ حذف</a>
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