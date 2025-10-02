<?php
session_start();
include "../veritabani.php";
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../kullanici/giris.php");
    exit;
}
$kullanici_id = $_SESSION['kullanici_id'];
$siparisSorgu = $veritabani->prepare("SELECT * FROM siparis WHERE musteriID = ? ORDER BY tarih DESC");
$siparisSorgu->execute([$kullanici_id]);
$siparisler = $siparisSorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişlerim</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .urun-resim {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Siparişlerim</h2>
    <?php if (count($siparisler) === 0): ?>
        <p>Henüz siparişiniz bulunmamaktadır.</p>
    <?php else: ?>
        <?php foreach ($siparisler as $siparis): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Sipariş No:</strong> <?= htmlspecialchars($siparis['id']) ?>
                    <span class="float-right"><strong>Tarih:</strong> <?= htmlspecialchars($siparis['tarih']) ?></span>
                </div>
                <div class="card-body">
                    <p><strong>Durum:</strong> <?= htmlspecialchars($siparis['durum']) ?></p>
                    <p><strong>Toplam Tutar:</strong> <?= number_format($siparis['toplam'], 2) ?> TL</p>
                    <p><strong>Adres:</strong> <?= htmlspecialchars($siparis['adres']) ?></p>

                    <h5>Ürünler:</h5>
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th>Resim</th>
                            <th>Ürün Adı</th>
                            <th>Adet</th>
                            <th>Birim Fiyat</th>
                            <th>Tutar</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $urunSorgu = $veritabani->prepare("
                            SELECT u.ad, u.resim, su.adet, su.fiyat 
                            FROM siparisurunleri su
                            INNER JOIN urun u ON su.urunID = u.id
                            WHERE su.siparisID = ?
                        ");
                        $urunSorgu->execute([$siparis['id']]);
                        $urunler = $urunSorgu->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($urunler as $urun):
                            $tutar = $urun['adet'] * $urun['fiyat'];
                            ?>
                            <tr>
                                <td><img src="../urunler/görseller/<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['ad']) ?>" class="urun-resim"></td>
                                <td><?= htmlspecialchars($urun['ad']) ?></td>
                                <td><?= $urun['adet'] ?></td>
                                <td><?= number_format($urun['fiyat'], 2) ?> TL</td>
                                <td><?= number_format($tutar, 2) ?> TL</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include "../footer.php"; ?>
</body>
</html>
