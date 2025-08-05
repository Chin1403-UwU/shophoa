<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chọn loại đăng nhập</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            padding-top: 100px;
            background-color: #fff0f5;
        }
        .btn {
            padding: 15px 30px;
            font-size: 18px;
            margin: 20px;
            background-color: #e91e63;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover {
            background-color: #c2185b;
        }
    </style>
</head>
<body>
    <h1>Bạn muốn đăng nhập với tư cách nào?</h1>
    <a href="/shophoa/public/auth/login">
        <button class="btn">Khách hàng</button>
    </a>
    <a href="/shophoa/public/admin/dang-nhap">
        <button class="btn">Quản trị viên (Admin)</button>
    </a>
</body>
</html>
