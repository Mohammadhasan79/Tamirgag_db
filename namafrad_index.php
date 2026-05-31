<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست افراد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>لیست افراد</h2>
        <a href="namafrad_add.php" class="btn btn-success">➕ افزودن فرد جدید</a>
    </div>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>کد ملی</th>
                <th>نام</th>
                <th>نام خانوادگی</th>
                <th>شماره تماس</th>
                <th>سن</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM nam_afrad ORDER BY nam_khanvadegi, nam";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row["codemelli"]."</td>";
            echo "<td>".$row["nam"]."</td>";
            echo "<td>".$row["nam_khanvadegi"]."</td>";
            echo "<td>".$row["shomare_tamas"]."</td>";
            echo "<td>".$row["sen"]."</td>";
            echo "<td>
                    <a href='namafrad_edit.php?codemelli=".$row["codemelli"]."&nam_khanvadegi=".$row["nam_khanvadegi"]."' class='btn btn-sm btn-warning'>ویرایش</a>
                    <a href='namafrad_delete.php?codemelli=".$row["codemelli"]."&nam_khanvadegi=".$row["nam_khanvadegi"]."' class='btn btn-sm btn-danger' onclick=\"return confirm('آیا مطمئن هستید؟')\">حذف</a>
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