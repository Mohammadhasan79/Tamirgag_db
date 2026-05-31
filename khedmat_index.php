<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست خدمات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>لیست خدمات</h2>
        <a href="khedmat_add.php" class="btn btn-success">➕ افزودن خدمت جدید</a>
    </div>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>شناسه</th>
                <th>عنوان</th>
                <th>قیمت</th>
                <th>مدت زمان</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM khedmat";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["khedmat_id"]."</td>";
            echo "<td>".$row["onvan"]."</td>";
            echo "<td>".$row["gheymat"]."</td>";
            echo "<td>".$row["modat_zaman"]."</td>";
            echo "<td>
                    <a href='khedmat_edit.php?id=".$row["khedmat_id"]."' class='btn btn-sm btn-warning'>✏️ ویرایش</a>
                    <a href='khedmat_delete.php?id=".$row["khedmat_id"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئنی؟')\">🗑️ حذف</a>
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