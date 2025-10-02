<?php
if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}
include "../veritabani.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $adet = isset($_POST['adet']) ? intval($_POST['adet']) : 1;
    $sorgu = $veritabani->prepare("SELECT * FROM urun WHERE id = ?");
    $sorgu->execute([$id]);
    $urun = $sorgu->fetch(PDO::FETCH_ASSOC);
    if ($urun) {
        if (!isset($_SESSION['sepet'])) {
            $_SESSION['sepet'] = [];
        }
        if (isset($_SESSION['sepet'][$id])) {
            $_SESSION['sepet'][$id]['adet'] += $adet;
        }
        else {
            $_SESSION['sepet'][$id] = [
                'ad' => $urun['ad'],
                'fiyat' => $urun['fiyat'],
                'resim' => $urun['resim'],
                'adet' => $adet
            ];
        }
    }
    header("Location: index.php");
    exit;
}
if (isset($_GET['sil'])) {
    unset($_SESSION['sepet'][$_GET['sil']]);
    header("Location: /eticaret/sepet/index.php");
    exit;
}
if (isset($_POST['guncelle']))
{
    foreach ($_POST['adetler'] as $id => $adet)
    {
        if ($adet > 0)
        {
            $_SESSION['sepet'][$id]['adet'] = $adet;
        } else {
            unset($_SESSION['sepet'][$id]);
        }
    }
    header("Location: /eticaret/sepet/index.php");
    exit;
}

// Sepet boşsa mesaj ver
if (!isset($_SESSION['sepet']) || empty($_SESSION['sepet'])) {
    echo "<p>Sepetiniz boş.</p>";
    echo '<a href="../anaekran.php">Alışverişe Dön</a>';
    exit();
}
$toplam = 0;
?>
<DOCTYPE! html>
<html>
<body>
<?php include "../index.php"; ?>
<br><br>
<h2 >Sepetiniz</h2>
<br><br>
<form method="post" style="max-width: 900px; margin: auto;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
        <tr style="background-color: #f0f0f0;">
            <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Ürün</th>
            <th style="padding: 10px; border: 1px solid #ccc; width: 80px;">Adet</th>
            <th style="padding: 10px; border: 1px solid #ccc; width: 100px;">Birim Fiyat</th>
            <th style="padding: 10px; border: 1px solid #ccc; width: 100px;">Ara Toplam</th>
            <th style="padding: 10px; border: 1px solid #ccc; width: 80px;">İşlem</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $toplam = 0;
        foreach ($_SESSION['sepet'] as $id => $urun):
            $ara_toplam = $urun['fiyat'] * $urun['adet'];
            $toplam += $ara_toplam;
            ?>
            <tr>
                <td style="padding: 10px; border: 1px solid #ccc; display: flex; align-items: center; gap: 10px;">
                    <img src="../urunler/görseller/<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['ad']) ?>"
                         style="height: 80px; object-fit: contain; border: 1px solid #ddd; padding: 4px;">
                    <span><?= htmlspecialchars($urun['ad']) ?></span>
                </td>
                <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                    <input type="number" name="adetler[<?= $id ?>]" value="<?= $urun['adet'] ?>" min="1" style="width: 50px; padding: 4px; text-align: center;">
                </td>
                <td style="padding: 10px; border: 1px solid #ccc; text-align: right;"><?= number_format($urun['fiyat'], 2) ?> TL</td>
                <td style="padding: 10px; border: 1px solid #ccc; text-align: right;"><?= number_format($ara_toplam, 2) ?> TL</td>
                <td style="padding: 10px; border: 1px solid #ccc; text-align: center;">
                    <a href="?sil=<?= $id ?>" style="color: #c00; text-decoration: none;" onclick="return confirm('Ürünü sepetten silmek istediğinize emin misiniz?')">Sil</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr style="background-color: #fafafa; font-weight: bold;">
            <td colspan="3" style="padding: 10px; border: 1px solid #ccc; text-align: right;">Toplam:</td>
            <td colspan="2" style="padding: 10px; border: 1px solid #ccc; text-align: right;"><?= number_format($toplam, 2) ?> TL</td>
        </tr>
        </tbody>
    </table>
    <div style="display: flex; justify-content: space-between; max-width: 900px; margin: auto;">
        <button type="submit" name="guncelle" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; cursor: pointer;">Sepeti Güncelle</button>
        <div>
            <a href="../anaekran.php" style="margin-right: 15px; text-decoration: none; color: #333;">Alışverişe Devam Et</a>
            <a href="/sepet/siparis.php" style="background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 3px;">Siparişi Tamamla</a>
        </div>
    </div>
</form>
<br><br><br>
<?php include "../footer.php"; ?>
</body>
</html>


