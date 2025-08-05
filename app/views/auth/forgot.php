<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Quicksand', sans-serif;
        }

        body {
            background-image: url('https://www.transparenttextures.com/patterns/flowers.png'); /* nền hoa pastel */
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .forgot-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 1s ease;
        }

        .forgot-container h2 {
            color: #ff5e99;
            margin-bottom: 25px;
            font-size: 26px;
        }

        input[type="email"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            transition: border 0.3s;
        }

        input[type="email"]:focus {
            border-color: #ff94c2;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #ff85b3, #ffa3cb);
            border: none;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background: linear-gradient(135deg, #ffa3cb, #ff85b3);
            transform: translateY(-2px);
        }

        .message {
            margin-top: 15px;
            color: #28a745;
            font-weight: 600;
        }

        .back-login {
            margin-top: 18px;
            display: inline-block;
            color: #555;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .back-login:hover {
            color: #ff66a3;
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <h2>Quên mật khẩu</h2>
        <form method="post" action="<?= $baseUrl ?>/public/index.php?url=auth/handleForgot">
            <input type="email" name="email" placeholder="Nhập email của bạn" required>
            <button type="submit">Gửi mật khẩu</button>
        </form>
        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>
        <a href="http://localhost/shophoa/public/index.php?url=auth/login" class="back-login">← Quay lại đăng nhập</a>
    </div>
</body>
</html>

