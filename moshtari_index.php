<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست مشتریان</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>لیست مشتریان</h2>
        <a href="moshtari_add.php" class="btn btn-success">➕ افزودن مشتری جدید</a>
    </div>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>کد ملی</th>
                <th>نام خانوادگی</th>
                <th>شغل</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT m.*, n.nam, n.shomare_tamas 
                FROM moshtari m
                JOIN nam_afrad n ON m.codemelli = n.codemelli AND m.nam_khanvadegi = n.nam_khanvadegi
                ORDER BY m.moshtari_id";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["codemelli"]."</td>";
            echo "<td>".$row["nam_khanvadegi"]."</td>";
            echo "<td>".$row["shoql"]."</td>";
            echo "<td>
                    <a href='moshtari_edit.php?moshtari_id=".$row["moshtari_id"]."' class='btn btn-sm btn-warning'>ویرایش</a>
                    <a href='moshtari_delete.php?moshtari_id=".$row["moshtari_id"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئن هستید؟')\">حذف</a>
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