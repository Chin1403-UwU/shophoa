<?php require_once __DIR__ . '/../includes/header.php'; ?>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #ffe0ec, #ffb6d5);
        margin: 0;
        padding: 0;
    }

    .register-user {
        max-width: 500px;
        margin: 60px auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        padding: 40px 30px;
    }

    .register-user h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #d63384;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #333;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #d63384;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background-color: #c21867;
    }

    .alert {
        margin-bottom: 20px;
        padding: 12px;
        border-radius: 5px;
    }

    .alert-success {
        background: #f1f8f5;
        color: #2f7a5e;
        border: 1px solid #bde5ce;
    }

    .alert-error {
        background: #fdf0f1;
        color: #9d2b2e;
        border: 1px solid #f5c2c7;
    }

    .login-link {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .login-link a {
        color: #d63384;
        text-decoration: none;
        font-weight: bold;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-user">
    <h2>Đăng ký tài khoản</h2>

    <?php if (!empty($message)): ?>
        <div class="alert <?= strpos($message, '✅') !== false ? 'alert-success' : 'alert-error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/shophoa/public/auth/register">
        <div class="form-group">
            <label>Họ tên:</label>
            <input type="text" name="ten_khach_hang" value="<?= $formData['ten_khach_hang'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>Phái:</label>
            <select name="phai">
                <option value="1" <?= (isset($formData['phai']) && $formData['phai'] == '1') ? 'selected' : '' ?>>Nam</option>
                <option value="0" <?= (isset($formData['phai']) && $formData['phai'] == '0') ? 'selected' : '' ?>>Nữ</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= $formData['email'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>Địa chỉ:</label>
            <input type="text" name="dia_chi" value="<?= $formData['dia_chi'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>Điện thoại:</label>
            <input type="text" name="dien_thoai" value="<?= $formData['dien_thoai'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>Mật khẩu:</label>
            <input type="password" name="mat_khau" required>
        </div>

        <div class="form-group">
            <label>Nhập lại mật khẩu:</label>
            <input type="password" name="nhap_lai_mat_khau" required>
        </div>

        <button type="submit">Đăng ký</button>
    </form>

    <div class="login-link">
        Bạn đã có tài khoản? <a href="/shophoa/public/auth/login">Đăng nhập tại đây</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
