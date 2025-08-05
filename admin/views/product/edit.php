<!-- Nếu chưa có Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
    body {
        background-color: #f0f2f5;
    }

    .container {
        max-width: 768px;
        margin: 40px auto;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
    }

    .form-group label {
        font-weight: 500;
    }

    .btn-block {
        width: 100%;
    }

    img.preview {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-top: 5px;
    }

    @media (max-width: 576px) {
        .form-group label {
            font-size: 14px;
        }

        .btn {
            font-size: 14px;
            padding: 8px 12px;
        }
    }
</style>

<div class="container">
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Chi tiết sản phẩm: <?= htmlspecialchars($hoa->TenHoa) ?></h4>
        </div>

        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="MaHoa" value="<?= htmlspecialchars($hoa->MaHoa) ?>">
                <input type="hidden" name="HinhCu" value="<?= htmlspecialchars($hoa->Hinh) ?>">

                <div class="form-group">
                    <label for="TenHoa">Tên hoa <sup class="text-danger">*</sup></label>
                    <input type="text" name="TenHoa" class="form-control" value="<?= htmlspecialchars($hoa->TenHoa) ?>" required>
                </div>

                <div class="form-group">
                    <label for="TenHoa_URL">Tên Hoa URL</label>
                    <input type="text" name="TenHoa_URL" class="form-control" value="<?= htmlspecialchars($hoa->TenHoa_URL) ?>">
                </div>

                <div class="form-group">
                    <label for="Gia">Giá <sup class="text-danger">*</sup></label>
                    <input type="number" step="0.01" name="Gia" class="form-control" value="<?= htmlspecialchars($hoa->Gia) ?>" required>
                </div>

                <div class="form-group">
                    <label for="GiaKhuyenMai">Giá khuyến mãi</label>
                    <input type="number" step="0.01" name="GiaKhuyenMai" class="form-control" value="<?= htmlspecialchars($hoa->GiaKhuyenMai) ?>">
                </div>

                <div class="form-group">
                    <label for="SoLuongSP">Số lượng sản phẩm</label>
                    <input type="number" name="SoLuongSP" class="form-control" value="<?= htmlspecialchars($hoa->SoLuongSP ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="ThanhPhan">Thành phần</label>
                    <textarea name="ThanhPhan" class="form-control" rows="2"><?= htmlspecialchars($hoa->ThanhPhan) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="NoiDung">Nội dung mô tả</label>
                    <textarea name="NoiDung" class="form-control" rows="4"><?= htmlspecialchars($hoa->NoiDung) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="MaLoai">Loại Hoa</label>
                    <select class="form-control" name="MaLoai" required>
                        <?php foreach ($dsLoai as $loai): ?>
                            <option value="<?= $loai->MaLoai ?>" <?= $hoa->MaLoai == $loai->MaLoai ? 'selected' : '' ?>>
                                <?= htmlspecialchars($loai->TenLoai) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ThoiGian">Thời gian cập nhật</label>
                    <input type="datetime-local" class="form-control" name="ThoiGian"
                           value="<?= isset($hoa->ThoiGian) ? date('Y-m-d\TH:i', strtotime($hoa->ThoiGian)) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Ảnh hiện tại:</label><br>
                    <img src="/shophoa/public/images/hoa/<?= htmlspecialchars($hoa->Hinh) ?>" alt="Ảnh hoa" class="preview">
                </div>

                <div class="form-group">
                    <label for="Hinh">Chọn ảnh mới</label>
                    <input type="file" name="Hinh" class="form-control-file">
                </div>

                <div class="row">
                    <div class="col-sm-6 mb-2">
                        <button type="submit" class="btn btn-success btn-block">Cập nhật</button>
                    </div>
                    <div class="col-sm-6">
                        <a href="index.php?url=qlsp" class="btn btn-secondary btn-block">Quay lại</a>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
