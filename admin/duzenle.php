<?php
include '../veritabani.php';

if (!isset($_GET['id'])) {
    die("Ürün ID'si belirtilmedi.");
}

$id = intval($_GET['id']);

// Ürünü çek
$sorgu = $veritabani->prepare("SELECT * FROM urun WHERE id=?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$urun) {
    die("Ürün bulunamadı.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = $_POST['ad'];
    $fiyat = $_POST['fiyat'];
    $stok = $_POST['stok'];
    $detay = $_POST['detay'];

    // Resim için değişken
    $resimAdi = $urun['resim']; // Varsayılan olarak eski resim

    if (isset($_FILES['resim']) && $_FILES['resim']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['resim']['type'], $allowedTypes)) {
            $gorselKlasor = __DIR__ . '/../urunler/görseller/';
            $gosterimYolu = 'urunler/görseller/';

            if (!is_dir($gorselKlasor)) {
                mkdir($gorselKlasor, 0755, true);
            }

            $uzanti = pathinfo($_FILES['resim']['name'], PATHINFO_EXTENSION);
            $yeniDosyaAdi = uniqid() . '.' . $uzanti;
            $hedefYol = $gorselKlasor . $yeniDosyaAdi;

            if (move_uploaded_file($_FILES['resim']['tmp_name'], $hedefYol)) {
                // Eski resmi sil
                if (!empty($urun['resim']) && file_exists(__DIR__ . '/../' . $urun['resim'])) {
                    unlink(__DIR__ . '/../' . $urun['resim']);
                }

                $resimAdi = $gosterimYolu . $yeniDosyaAdi;
            } else {
                echo "Resim yüklenemedi.";
            }
        } else {
            echo " Yalnızca JPG, PNG ve GIF dosyaları kabul edilir.";
        }
    }

    $guncelle = $veritabani->prepare("UPDATE urun SET ad=?, fiyat=?, stok=?, detay=?, resim=? WHERE id=?");
    $guncelle->execute([$ad, $fiyat, $stok, $detay, $resimAdi, $id]);

    header("Location: /eticaret/admin/index.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Düzenle</title>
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
            width: 150px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="mt-4 text-center">
            <img src="/eticaret/urunler/görseller/logo.jpg" alt="Logo" style="width: 120px; height: auto; margin-bottom: 20px;">
        </div>
        <h3 class="text-center mb-4">Ürün Düzenle</h3>
        <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Ürün Adı:</label>
                <input type="text" name="ad" class="form-control" value="<?=htmlspecialchars($urun['ad'])?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fiyat:</label>
                <input type="number" step="0.01" name="fiyat" class="form-control" value="<?=htmlspecialchars($urun['fiyat'])?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok:</label>
                <input type="number" name="stok" class="form-control" value="<?=htmlspecialchars($urun['stok'])?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Detay:</label>
                <textarea name="detay" class="form-control" rows="4" required><?=htmlspecialchars($urun['detay'])?></textarea>
            </div>


            <div class="mb-4">
                <label class="form-label">Yeni Resim (İstersen seç):</label>
                <input type="file" name="resim" class="form-control">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success">Güncelle</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
