<?php
session_start();
require_once "../veritabani.php";
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: /eticaret/kullanici/giris.php");
    exit;
}
if (isset($_POST['siparis_ver'])) {
    $musteriID = $_SESSION['kullanici_id'];
    $adres = $_POST['adres'];
    $tarih = date("Y-m-d H:i:s");
    if (!isset($_SESSION['sepet']) || empty($_SESSION['sepet'])) {
        echo "Sepetiniz boş!";
        exit;
    }
    $toplam = 0;
    foreach ($_SESSION['sepet'] as $urun)
    {
        $toplam += $urun['adet'] * $urun['fiyat'];
    }
    $sorgu = $veritabani->prepare("INSERT INTO siparis (musteriID, toplam, tarih, adres) VALUES (?, ?, ?, ?)");
    $sorgu->execute([$musteriID, $toplam, $tarih, $adres]);
    $siparisID = $veritabani->lastInsertId();
    foreach ($_SESSION['sepet'] as $urunID => $urun) {
        $adet = $urun['adet'];
        $fiyat = $urun['fiyat'];
        $sorgu = $veritabani->prepare("INSERT INTO siparisurunleri (siparisID, urunID, adet, fiyat) VALUES (?, ?, ?, ?)");
        $sorgu->execute([$siparisID, $urunID, $adet, $fiyat]);
        $stokGuncelle = $veritabani->prepare("UPDATE urun SET stok = stok - ? WHERE id = ? AND stok >= ?");
        $stokGuncelle->execute([$adet, $urunID, $adet]);
    }
    unset($_SESSION['sepet']);
    header("Location: /eticaret/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head lang="tr">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width", initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
    <title>Sipariş Onay</title>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Siparişi Tamamla</h3>
                    <form method="post" action="/eticaret/sepet/siparis.php">
                        <div class="mb-3">
                            <label for="adres" class="form-label">Teslimat Adresi</label>
                            <textarea id="adres" name="adres" rows="4" class="form-control" required></textarea>
                        </div>
                        <button type="submit" name="siparis_ver" class="btn btn-success w-100" style="border-radius: 6px;">
                            Siparişi Onayla
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

