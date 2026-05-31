<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>سیستم مدیریت تعمیرگاه (نسخه جدید)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            direction: rtl;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('بنر-لایه-باز-مکانیکی-و-تعمیرگاه-خودرو-02.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .container {
            margin-top: 80px;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
        }
        .btn {
            font-weight: bold;
            transition: all 0.3s ease;
            margin-bottom: 10px;
            border: none;
        }
        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.4);
        }
        h2 {
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
        }
        .menu-title {
            font-size: 1.1rem;
            margin-bottom: 40px;
            color: #ddd;
        }
    </style>
</head>
<body>
<div class="container text-center">
    <h2 class="mb-4">سیستم مدیریت تعمیرگاه پیشرفته</h2>
    <p class="menu-title">لطفاً بخش مورد نظر را انتخاب کنید:</p>
    
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <a href="namafrad_index.php" class="btn btn-info btn-lg w-100 py-3">
                <i class="fas fa-users"></i> مدیریت اطلاعات افراد
            </a>
        </div>
        
        <div class="col-md-4 mb-4">
            <a href="moshtari_index.php" class="btn btn-primary btn-lg w-100 py-3">
                <i class="fas fa-user-tie"></i> مدیریت مشتریان
            </a>
        </div>
        
        <div class="col-md-4 mb-4">
            <a href="taamirkar_index.php" class="btn btn-warning btn-lg w-100 py-3">
                <i class="fas fa-tools"></i> مدیریت تعمیرکاران
            </a>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <a href="khodro_index.php" class="btn btn-secondary btn-lg w-100 py-3">
                <i class="fas fa-car"></i> مدیریت خودروها
            </a>
        </div>
        
        <div class="col-md-4 mb-4">
            <a href="khedmat_index.php" class="btn btn-success btn-lg w-100 py-3">
                <i class="fas fa-concierge-bell"></i> مدیریت خدمات
            </a>
        </div>
        
        <div class="col-md-4 mb-4">
            <a href="ghate_index.php" class="btn btn-dark btn-lg w-100 py-3">
                <i class="fas fa-cogs"></i> مدیریت قطعات
            </a>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-6 mb-4">
            <a href="darkhast_index.php" class="btn btn-danger btn-lg w-100 py-3">
                <i class="fas fa-file-alt"></i> درخواست‌های تعمیر
            </a>
        </div>
        
        <div class="col-md-6 mb-4">
            <a href="faktor_index.php" class="btn btn-light btn-lg w-100 py-3 text-dark">
                <i class="fas fa-file-invoice-dollar"></i> مدیریت فاکتورها
            </a>
        </div>
    </div>
</div>

<!-- Add Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>