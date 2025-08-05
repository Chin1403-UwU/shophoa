<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
    body {
        background-color: #f0f2f5;
        font-family: "Segoe UI", sans-serif;
    }

    .container {
        max-width: 768px;
        margin: 50px auto;
    }

    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-header.bg-pink {
        background: linear-gradient(to right, #ec407a, #d81b60);
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 24px;
        font-weight: 600;
        border-radius: 16px 16px 0 0;
    }

    .form-group label {
        font-weight: 500;
        font-size: 16px;
        margin-bottom: 6px;
    }

    .form-control {
        font-size: 15px;
        padding: 10px;
        border-radius: 10px;
    }

    .form-control:focus {
        border-color: #ec407a;
        box-shadow: 0 0 0 0.2rem rgba(236, 64, 122, 0.25);
    }

    .btn-pink {
        background-color: #ec407a;
        border: none;
        color: white;
        font-size: 16px;
        padding: 10px;
        border-radius: 10px;
    }

    .btn-pink:hover {
        background-color: #d81b60;
    }

    .btn-secondary {
        font-size: 16px;
        padding: 10px;
        border-radius: 10px;
    }

    label sup {
        color: red;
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
        <div class="card-header bg-pink">
            Thêm sản phẩm mới
        </div>
        <div class="card-body px-4 py-4">
            <form action="index.php?url=themHoa/addHoa" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="TenHoa">Tên hoa <sup>*</sup></label>
                    <input type="text" name="TenHoa" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="TenHoa_URL">Tên hoa URL</label>
                    <input type="text" name="TenHoa_URL" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Gia">Giá <sup>*</sup></label>
                    <input type="number" name="Gia" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="GiaKhuyenMai">Giá khuyến mãi</label>
                    <input type="number" name="GiaKhuyenMai" class="form-control">
                </div>

                <div class="form-group">
                    <label for="SoLuongSP">Số lượng sản phẩm</label>
                    <input type="number" name="SoLuongSP" class="form-control">
                </div>

                <div class="form-group">
                    <label for="ThanhPhan">Thành phần</label>
                    <textarea name="ThanhPhan" class="form-control" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="NoiDung">Nội dung mô tả</label>
                    <textarea name="NoiDung" class="form-control" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="MaLoai">Loại Hoa <sup>*</sup></label>
                    <select class="form-control" name="MaLoai" required>
                        <option value="">-- Chọn loại hoa --</option>
                        <?php foreach ($data['loaiHoa'] ?? [] as $loai): ?>
                            <option value="<?= $loai->MaLoai ?>"><?= htmlspecialchars($loai->TenLoai) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ThoiGian">Thời gian đăng</label>
                    <input type="datetime-local" class="form-control" name="ThoiGian" value="<?= date('Y-m-d\TH:i') ?>">
                </div>

                <div class="form-group">
                    <label for="Hinh">Ảnh đại diện <sup>*</sup></label>
                    <input type="file" name="Hinh" class="form-control-file">
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 mb-2">
                        <button type="submit" class="btn btn-pink btn-block">Thêm hoa</button>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?url=qlsp" class="btn btn-secondary btn-block">Quay lại</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- JS xử lý AJAX (nếu cần dùng lại) -->
<script>
document.querySelector("#form-add-hoa").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    fetch("<?= $data['baseUrl'] ?>admin/addHoa", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(result => {
        if (result.includes("Thêm hoa thành công")) {
            alert("✔️ Thêm hoa thành công!");
            form.reset();
        } else {
            document.querySelector(".card-body").innerHTML = result;
        }
    })
    .catch(() => {
        alert("❌ Lỗi kết nối server");
    });
});
</script>
