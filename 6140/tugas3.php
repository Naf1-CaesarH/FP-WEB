<?php
// Mengambil data dari API
$url = "https://fakestoreapi.com/products";
$response = file_get_contents($url);
$products = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 3 - Katalog Produk Bootstrap</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* CSS tambahan untuk merapikan gambar agar tidak gepeng/terpotong */
        .card-img-top {
            height: 200px;
            object-fit: contain; /* Memastikan seluruh gambar terlihat */
            padding: 15px;
        }
        .card-title {
            font-size: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Membatasi judul maksimal 2 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-5">Katalog Produk Online</h2>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['title']) ?>">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" title="<?= htmlspecialchars($product['title']) ?>">
                                <?= htmlspecialchars($product['title']) ?>
                            </h5>
                            <p class="card-text text-success fw-bold mb-2">
                                $<?= number_format($product['price'], 2) ?>
                            </p>
                            <div class="mb-3">
                                <span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($product['category'])) ?></span>
                            </div>
                            <a href="#" class="btn btn-primary mt-auto">Detail Produk</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>Data produk tidak ditemukan atau gagal dimuat.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>