<!-- Nội dung chính -->
<style>
    body {
        background-color: #ffe6f0;
        font-family: 'Segoe UI', sans-serif;
    }

    .main-content {
        padding: 2rem;
        max-width: 1000px;
        margin: 0 auto;
        background-color: #fff0f5;
        border-radius: 10px;
    }

    .main-content h2 {
        color: #d63384;
        font-weight: bold;
        font-size: 1.8rem;
        text-align: center;
        margin-bottom: 30px;
    }

    .table {
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(214, 51, 132, 0.2);
    }

    .thead-dark th {
        background-color: #d63384 !important;
        color: white;
        text-transform: uppercase;
    }

    .table-hover tbody tr:hover {
        background-color: #ffe6f0;
    }

    .search-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .search-bar input {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 100%;
        max-width: 300px;
    }

    .search-bar .btn-back {
        background-color: #d63384;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }

    .search-bar .btn-back:hover {
        background-color: #c2185b;
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 1rem;
            margin-left: 0 !important;
        }

        .main-content h2 {
            font-size: 1.5rem;
        }

        .table th, .table td {
            font-size: 0.85rem;
            padding: 8px;
        }
    }

    .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
    gap: 5px;
}

.page-item {
    list-style: none;
}

.page-link {
    color: #d63384;
    border: 1px solid #d63384;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
}

.page-link:hover {
    background-color: #f8d7e3;
    color: #d63384;
    text-decoration: none;
}

.page-item.active .page-link {
    background-color: #d63384;
    color: white;
    border-color: #d63384;
}

</style>

<!-- Bootstrap icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="main-content">
    <h2>👥 Danh sách khách hàng</h2>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="🔍 Tìm kiếm theo tên, email..." onkeyup="searchTable()" />
        <a href="index.php" class="btn-back">← Quay lại</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center" id="khachHangTable">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên khách hàng</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($danhSachKhachHang)) : ?>
                    <?php foreach ($danhSachKhachHang as $khach) : ?>
                        <tr>
                            <td><?= htmlspecialchars($khach['ma_khach_hang']) ?></td>
                            <td><?= htmlspecialchars($khach['ten_khach_hang']) ?></td>
                            <td><?= htmlspecialchars($khach['email']) ?></td>
                            <td><?= htmlspecialchars($khach['dien_thoai']) ?></td>
                            <td><?= htmlspecialchars($khach['dia_chi']) ?></td>
                            <td>
                                <a href="index.php?url=khachhang/chitiet&id=<?= $khach['ma_khach_hang'] ?>" 
                                   class="btn btn-sm btn-info" 
                                   title="Xem chi tiết">
                                   <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="6">Không có khách hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- PHÂN TRANG -->
<?php if (!empty($tongTrang) && $tongTrang > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $tongTrang; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?url=khachhang/index&page=<?= $i ?>">

                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

</div>

<script>
    function searchTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let rows = document.querySelectorAll("#khachHangTable tbody tr");

        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? "" : "none";
        });
    }
</script>
