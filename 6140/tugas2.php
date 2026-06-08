<?php
$countryData = null;
$errorMsg = null;

if (isset($_GET['negara']) && !empty(trim($_GET['negara']))) {
    $searchQuery = urlencode(trim($_GET['negara']));
    $url = "https://restcountries.com/v3.1/name/" . $searchQuery;
    
    // Menggunakan stream context untuk mengabaikan error (misal 404 jika negara tidak ditemukan)
    $context = stream_context_create(['http' => ['ignore_errors' => true]]);
    $response = file_get_contents($url, false, $context);
    
    $data = json_decode($response, true);
    
    // Mengecek apakah API mengembalikan status error (seperti 404 Not Found)
    if (isset($data['status']) && $data['status'] == 404) {
        $errorMsg = "Negara tidak ditemukan.";
    } else {
        $countryData = $data[0]; // Mengambil hasil pertama
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 2 - Cari Negara</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result-card { border: 1px solid #ccc; padding: 15px; margin-top: 20px; max-width: 400px; border-radius: 8px;}
        .result-card img { max-width: 150px; border: 1px solid #eee;}
    </style>
</head>
<body>
    <h2>Pencarian Data Negara</h2>
    
    <form method="GET" action="">
        <input type="text" name="negara" placeholder="Masukkan nama negara..." required 
               value="<?= isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : '' ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if ($errorMsg): ?>
        <p style="color: red;"><strong><?= $errorMsg ?></strong></p>
    <?php endif; ?>

    <?php if ($countryData): ?>
        <div class="result-card">
            <h3><?= htmlspecialchars($countryData['name']['common']) ?> (<?= htmlspecialchars($countryData['name']['official']) ?>)</h3>
            <img src="<?= $countryData['flags']['png'] ?>" alt="Bendera <?= $countryData['name']['common'] ?>">
            <p><strong>Ibu Kota:</strong> <?= isset($countryData['capital'][0]) ? $countryData['capital'][0] : '-' ?></p>
            <p><strong>Benua:</strong> <?= isset($countryData['region']) ? $countryData['region'] : '-' ?></p>
            <p><strong>Populasi:</strong> <?= number_format($countryData['population']) ?> jiwa</p>
        </div>
    <?php endif; ?>

</body>
</html>