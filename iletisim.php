<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim Formu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-container img {
            width: 100px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-container text-center">
        <img src="/eticaret/urunler/görseller/logo.jpg" alt="Logo">
        <h3 class="mb-4">İletişim Formu</h3>
        <form action="" method="post">
            <div class="mb-3">
            <label for="ad" class="form-label">Ad</label>
            <input type="text" class="form-control" name="ad" id="ad" required>
        </div>
        <div class="mb-3">
            <label for="soyad" class="form-label">Soyad</label>
            <input type="text" class="form-control" name="soyad" id="soyad" required>
        </div>
            <div class="mb-3">
            <label for="telNo" class="form-label">Telefon Numarası</label>
            <input type="number" class="form-control" name="telNo" id="telNo" required>
        </div>
        <div class="mb-3">
            <label for="eposta" class="form-label">E-Posta</label>
            <input type="email" class="form-control" name="eposta" id="eposta" required>
        </div>
        <div class="mb-3">
            <label for="aciklama" class="form-label">Açıklama</label>
            <textarea class="form-control" name="aciklama" id="aciklama" required></textarea>
        </div>
            <div>
        <button type="submit" class="btn btn-success w-100" name="gonder">Gönder</button>
      </div>
    </div>
</div>
</form>
<div class="mt-4 text-center">
    <p>Çıkış Yapmak İçin:<a href="\eticaret\kullanici\cikis.php">ÇIKIŞ</a></p>
</div>
<?php
if (isset($_POST['aciklama'])) {
    require_once "veritabani.php";
    $ad = $_POST['ad'];
    $soyad = $_POST['soyad'];
    $eposta = $_POST['eposta'];
    $telNo = $_POST['telNo'];
    $aciklama = $_POST['aciklama'];
    $tarih = date('Y-m-d H:i:s');

    $kayit = $veritabani->prepare("INSERT INTO iletisim SET 
        ad = :ad,
        soyad = :soyad,
        eposta = :eposta,
        telefon = :telNo,
        konu = :aciklama,
        tarih = :tarih
    ");
        $kontrol = $kayit->execute(array(
        'ad' => $ad,
        'soyad' => $soyad,
        'eposta' => $eposta,
        'telNo' => $telNo,
        'aciklama' => $aciklama,
        'tarih' => $tarih
    ));

    if ($kontrol) {
        echo "<p>Talebiniz Alındı! Ana sayfaya yönlendiriliyorsunuz...</p>";
        header("Refresh: 2; url=anaekran.php");
        exit();
    } else {
        echo "<p>Talep sırasında bir hata oluştu. Lütfen tekrar deneyin.</p>";
    }
}
?>
<?php include "footer.php"; ?>
</body>
</html>
