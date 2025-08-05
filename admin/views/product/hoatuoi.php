<ul>
<?php foreach ($loaihoa as $loai): ?>
    <li>
        <a href="index.php?url=home&action=sanphamtheoloai&id=<?= $loai['MaLoai'] ?>" style="color: orange;">
            <?= $loai['TenLoai'] ?>
        </a>
    </li>
<?php endforeach; ?>
</ul>

