<?php
include "../veritabani.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['siparis_id'], $_POST['yeni_durum'])) {
    $siparis_id = $_POST['siparis_id'];
    $yeni_durum = $_POST['yeni_durum'];

    $guncelle = $veritabani->prepare("UPDATE siparis SET durum = ? WHERE id = ?");
    $guncelle->execute([$yeni_durum, $siparis_id]);
}


$siparisler = $veritabani->query("SELECT * FROM siparis ORDER BY tarih DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Sipariş Yönetimi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Gelen Siparişler</h2>

    <?php foreach ($siparisler as $siparis): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <strong>Sipariş ID:</strong> <?= $siparis['id'] ?>
                <span><strong>Müşteri ID:</strong> <?= $siparis['musteriID'] ?></span>
                <span><strong>Tarih:</strong> <?= $siparis['tarih'] ?></span>
            </div>
            <div class="card-body">
                <p><strong>Adres:</strong> <?= htmlspecialchars($siparis['adres']) ?></p>
                <p><strong>Toplam Tutar:</strong> <?= number_format($siparis['toplam'], 2) ?> TL</p>

                <!-- Sipariş Durumunu Göster ve Güncelle -->
                <form method="POST" class="d-flex align-items-center gap-3">
                    <input type="hidden" name="siparis_id" value="<?= $siparis['id'] ?>">
                    <label for="durum<?= $siparis['id'] ?>"><strong>Durum:</strong></label>
                    <select name="yeni_durum" id="durum<?= $siparis['id'] ?>" class="form-select w-auto">
                        <?php
                        $durumlar = ["Hazırlanıyor", "Kargoda", "Teslim Edildi"];
                        foreach ($durumlar as $durum) {
                            $secili = (isset($siparis['durum']) && $siparis['durum'] == $durum) ? "selected" : "";
                            echo "<option value='$durum' $secili>$durum</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Güncelle</button>
                </form>
                <hr>
                <h6>Ürünler:</h6>
                <ul class="list-group">
                    <?php
                    $siparisID = $siparis['id'];
                    $urunlerSorgu = $veritabani->prepare("
                        SELECT su.*, u.ad AS urun_adi
                        FROM siparisurunleri su
                        JOIN urun u ON su.urunID = u.id
                        WHERE su.siparisID = ?
                    ");
                    $urunlerSorgu->execute([$siparisID]);
                    $urunler = $urunlerSorgu->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($urunler as $urun): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($urun['urun_adi']) ?> - <?= $urun['adet'] ?> adet
                            <span><?= number_format($urun['fiyat'], 2) ?> TL</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php  include '../footer.php'; ?>
</body>
</html>
