<?php require_once __DIR__ . '/../includes/header.php'; ?>


<style>
    .login-admin {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        background-color: #fff0f5;
    }

    .login-box {
        background: white;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    .login-box h2 {
        color: #d63384;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .form-group label {
        font-weight: 500;
        margin-bottom: 6px;
        display: block;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
    }

    .form-group input:focus {
        border-color: #d63384;
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background-color: #d63384;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background-color: #c02670;
    }

    .error-msg {
        color: red;
        margin-bottom: 15px;
    }
</style>

<div class="login-admin">
    <div class="login-box">
        <h2>Đăng nhập Admin</h2>

        <?php if (!empty($error)): ?>
            <p class="error-msg"><?= $error ?></p>
        <?php endif; ?>

        <form action="/shophoa/public/admin/xuLyDangNhap" method="post">
            <div class="form-group">
                <label for="ten_dang_nhap">Tên đăng nhập:</label>
                <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required>
            </div>

            <div class="form-group">
                <label for="mat_khau">Mật khẩu:</label>
                <input type="password" id="mat_khau" name="mat_khau" required>
            </div>

            <button type="submit" class="btn-login">Đăng nhập</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
