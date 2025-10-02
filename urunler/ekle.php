<?php
if (isset($_POST['kayit'])) {
    include "../veritabani.php";

    $ad = $_POST['ad'];
    $fiyat = $_POST['fiyat'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $resim = $_FILES['resim']['name'];
    move_uploaded_file($_FILES['resim']['tmp_name'], "görseller/" . $resim);
    $detay=$_POST['detay'];


    $kayit = $veritabani->prepare("INSERT INTO urun SET 
        ad = :ad,
        fiyat = :fiyat,
        kategori = :kategori,
        stok = :stok,
        resim = :resim,
        detay = :detay");


    $kontrol = $kayit->execute(array(
        'ad' => $ad,
        'fiyat' => $fiyat,
        'kategori' => $kategori,
        'resim' => $resim,
        'detay' => $detay,
        'stok' => $stok
    ));
    if ($kontrol)
    {
        header("Location: ../admin/index.php");
        exit();
    }
    else
    {
        echo "<p>Kayıt sırasında bir hata oluştu. Lütfen tekrar deneyin.</p>";
    }
}
?>



<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Ekle</title>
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
        <h3 class="mb-4">Ürün Kayıt Formu</h3>
        <form action="" method="post" enctype="multipart/form-data" class="text-start">
            <div class="mb-3">
                <label for="ad" class="form-label">Ad</label>
                <input type="text" class="form-control" name="ad" id="ad" required>
            </div>
            <div class="mb-3">
                <label for="fiyat" class="form-label">Fiyat</label>
                <input type="number" class="form-control" name="fiyat" id="fiyat" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Kategori</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="saksi" name="kategori" value="saksi">
                    <label class="form-check-label" for="saksi">Saksı Çiçekleri</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="buket" name="kategori" value="buket">
                    <label class="form-check-label" for="buket">Buket Çiçekleri</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="ozel" name="kategori" value="ozel">
                    <label class="form-check-label" for="ozel">Özel Günler</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="gelin" name="kategori" value="gelin">
                    <label class="form-check-label" for="gelin">Düğün Çiçeği</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="yapay" name="kategori" value="yapay">
                    <label class="form-check-label" for="yapay">Yapay Çiçekler</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok" id="stok" min="1">
            </div>
            <div class="mb-3">
                <label for="resim" class="form-label">Ürün için görsel seçiniz</label>
                <input type="file" class="form-control" id="resim" name="resim">
            </div>
            <div class="mb-4">
                <label for="detay" class="form-label">Ürün Detayı</label>
                <textarea class="form-control" id="detay" name="detay" rows="4"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100" name="kayit">Kaydet</button>
        </form>
    </div>
</div>
<?php  include '../footer.php'; ?>
</body>
</html>

