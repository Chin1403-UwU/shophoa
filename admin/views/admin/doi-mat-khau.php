<style>
    body {
        background-color: #ffe6f2; /* Hồng nhạt */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    .container {
        padding: 20px;
    }

    .card {
        max-width: 500px;
        margin: 50px auto;
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        background-color: white;
        overflow: hidden;
    }

    .card-header {
        background-color: #ec1c90;
        color: white;
        border-radius: 0.75rem 0.75rem 0 0;
        text-align: center;
        padding: 1.2rem 1rem;
        font-weight: 700;
        font-size: 1.3rem;
        letter-spacing: 0.03em;
        user-select: none;
    }

    .card-body {
        padding: 2rem 2.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        font-weight: 600;
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        border: 1.5px solid #ddd;
        border-radius: 0.375rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #ec1c90;
        box-shadow: 0 0 8px rgba(236, 28, 144, 0.35);
    }

    .form-control-plaintext {
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        color: #555;
        background-color: #f8f8f8;
        border-radius: 0.375rem;
        border: 1.5px solid #ddd;
        user-select: none;
    }

    .alert {
        padding: 0.75rem 1rem;
        margin-bottom: 1.25rem;
        border-radius: 0.375rem;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    .alert-success {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .btn-pink {
        background-color: #ec1c90;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 0.375rem;
        padding: 12px 20px;
        font-size: 1rem;
        cursor: pointer;
        flex: 1;
        transition: background-color 0.3s ease;
    }

    .btn-pink:hover {
        background-color: #d2187f;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 0.375rem;
        padding: 12px 20px;
        font-size: 1rem;
        cursor: pointer;
        flex: 1;
        transition: background-color 0.3s ease;
        margin-left: 1rem;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .btn-group {
        display: flex;
        justify-content: space-between;
        gap: 0.5rem;
        margin-top: 1.5rem;
    }
</style>

<div class="container">
    <div class="card" role="main" aria-labelledby="change-password-title">
        <div class="card-header" id="change-password-title">
            🔒 Đổi mật khẩu tài khoản quản trị
        </div>
        <div class="card-body">
            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)) : ?>
                <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <div class="form-group">
                    <label for="username">👤 Tài khoản:</label>
                    <p id="username" class="form-control-plaintext"><?= htmlspecialchars($admin->ten_dang_nhap) ?></p>
                    <input type="hidden" name="username" value="<?= htmlspecialchars($admin->ten_dang_nhap) ?>">
                </div>

                <div class="form-group">
                    <label for="old_password">🔑 Mật khẩu cũ:</label>
                    <input type="password" id="old_password" name="old_password" class="form-control" required autocomplete="current-password" autofocus>
                </div>

                <div class="form-group">
                    <label for="new_password">🆕 Nhập mật khẩu mới:</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="confirm_password">🔁 Nhập lại mật khẩu mới:</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required autocomplete="new-password">
                </div>

                <div class="btn-group" role="group" aria-label="Form actions">
                    <button type="submit" name="change_password" class="btn btn-pink">✅ Cập nhật mật khẩu</button>
                    <button type="button" class="btn btn-secondary" onclick="window.history.back();">🔙 Quay lại</button>
                </div>
            </form>
        </div>
    </div>
</div>
