<!-- footer.php -->
<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow-x: hidden;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    main {
        flex: 1;
    }

    footer {
        background-color: #f8f9fa;
        color: #6c757d;
        text-align: center;
        font-size: 14px;
        padding: 20px 0;
        border-top: 1px solid #dee2e6;
        margin-top: auto;
        width: 100%;
    }

    .footer-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 15px;
    }

    @media (max-width: 768px) {
        footer {
            font-size: 13px;
            padding: 15px 10px;
        }
    }

    @media (max-width: 576px) {
        footer {
            font-size: 12px;
        }
    }
</style>

<footer>
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> <strong>Shop Hoa Tươi</strong> | Thiết kế bởi bạn ❤️</p>
    </div>
</footer>

<script>
    // Chỉ gán sự kiện nếu nút và form tồn tại
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("btn-them-san-pham");
        const form = document.getElementById("form-them-san-pham");

        if (btn && form) {
            btn.addEventListener("click", function () {
                form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
            });
        }
    });
</script>
