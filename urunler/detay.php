<?php
include "../veritabani.php";
if (!isset($_GET['id'])) {
    die("Ürün bulunamadı.");
}
$id = $_GET['id'];
$sorgu = $veritabani->prepare("SELECT * FROM urun WHERE id = ?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$urun) {
    die("Ürün veritabanında bulunamadı.");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($urun['ad']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .urun-kutu {
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            padding: 15px;
        }
        .urun-resim {
            max-height: 300px;
            width: auto;
            object-fit: contain;
        }
    </style>
</head>
<body>
<?php include "../index.php"; ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 urun-kutu">
            <img src="/eticaret/urunler/görseller/<?= htmlspecialchars($urun['resim']) ?>" class="urun-resim" alt="<?= htmlspecialchars($urun['ad']) ?>">
        </div>
        <div class="col-md-6 d-flex flex-column justify-content-center">
            <h2><?= htmlspecialchars($urun['ad']) ?></h2>
            <p><strong>Fiyat:</strong> <?= number_format($urun['fiyat'], 2) ?> TL</p>
            <p><strong>Detay:</strong> <?= nl2br(htmlspecialchars($urun['detay'])) ?></p>
            <form action="../sepet/index.php" method="post" class="mt-2">
                <input type="hidden" name="id" value="<?= $urun['id'] ?>">
                <input type="hidden" name="adet" value="1">
                <button type="submit" class="btn btn-success">Sepete Ekle</button>
            </form>
        </div>
    </div>
</div>
<?php include "../footer.php"; ?>
</body>
</html>


