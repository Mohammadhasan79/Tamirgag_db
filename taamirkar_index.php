<?php include "db.php"; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست تعمیرکاران</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        .table-responsive {
            overflow-x: auto;
        }
        .action-btns .btn {
            margin: 2px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">لیست تعمیرکاران</h2>
        <a href="taamirkar_add.php" class="btn btn-success">
            <i class="fas fa-plus"></i> افزودن تعمیرکار
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>شماره پرسنلی</th>
                    <th>کد ملی</th>
                    <th>نام خانوادگی</th>
                    <th>تخصص</th>
                    <th>سابقه کار</th>
                    <th>سطح دسترسی</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT t.*, n.nam, n.shomare_tamas 
                    FROM taamirkar t
                    JOIN nam_afrad n ON t.codemelli = n.codemelli AND t.nam_khanvadegi = n.nam_khanvadegi
                    ORDER BY t.shomare_personeli";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$row["shomare_personeli"]."</td>";
                    echo "<td>".$row["codemelli"]."</td>";
                    echo "<td>".$row["nam_khanvadegi"]."</td>";
                    echo "<td>".$row["takhasos"]."</td>";
                    echo "<td>".$row["sabeqe_kari"]." سال</td>";
                    echo "<td>";
                    echo $row["sath_dastresi"] == "Admin" ? 
                         '<span class="badge bg-danger">مدیر سیستم</span>' : 
                         '<span class="badge bg-primary">کاربر عادی</span>';
                    echo "</td>";
                    echo "<td class='action-btns'>";
                    echo "<a href='taamirkar_edit.php?shomare_personeli=".$row["shomare_personeli"]."' class='btn btn-sm btn-warning'>
                            <i class='fas fa-edit'></i> ویرایش
                          </a>";
                    echo "<a href='taamirkar_delete.php?shomare_personeli=".$row["shomare_personeli"]."' 
                          class='btn btn-sm btn-danger' 
                          onclick=\"return confirm('آیا از حذف این تعمیرکار مطمئن هستید؟')\">
                            <i class='fas fa-trash'></i> حذف
                          </a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>هیچ تعمیرکاری یافت نشد</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<?php include 'footer.php'; ?>
</body>
</html>