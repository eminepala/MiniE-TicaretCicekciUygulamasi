<?php
include '../veritabani.php';
if (!isset($_GET['q']) || empty(trim($_GET['q']))) {
    die("Arama terimi girilmedi.");
}
$arama = trim($_GET['q']);
$sorgu = $veritabani->prepare("SELECT * FROM urun WHERE ad LIKE ? OR kategori LIKE ?");
$param = "%$arama%";
$sorgu->execute([$param, $param]);
$sonuclar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Arama Sonuçları</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: contain; /* Oranı korur ve resmi kesmez */
            background-color: #f8f9fa; /* arka plan boşluk kalırsa güzel görünür */
            padding: 10px; /* iç boşluk */
        }
    </style>
</head>
<body>
<?php include "../index.php"; ?>
<div class="container my-4">
    <h3 class="mb-4">"<?= htmlspecialchars($arama) ?>" için Arama Sonuçları</h3>
    <?php if (count($sonuclar) === 0): ?>
        <div class="alert alert-warning">Hiçbir sonuç bulunamadı.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($sonuclar as $urun): ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="../urunler/görseller/<?= htmlspecialchars($urun['resim']) ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($urun['ad']) ?></h5>
                            <p class="card-text"><?= mb_strtoupper(htmlspecialchars($urun['kategori']), 'UTF-8') ?></p>
                            <p class="card-text"><strong><?= htmlspecialchars($urun['fiyat']) ?> TL</strong></p>
                            <a href="../urunler/detay.php?id=<?= $urun['id'] ?>" class="btn btn-success">Detay</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include "../footer.php"; ?>
</body>
</html>
