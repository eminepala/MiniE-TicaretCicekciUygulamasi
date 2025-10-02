<?php
include "../veritabani.php";
$sorgu = $veritabani->prepare("SELECT * FROM musteri");
$sorgu->execute();
$kullanicilar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head lang="tr">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
    <title>Kayıtlı Üyeler</title>
    <style>
        .card-img-top {
            height: 200px;
            object-fit: contain;
            background-color: #f8f9fa; /* Açık gri zemin, boşluklar rahatsız etmesin */
            padding: 10px; /* Kenarlardan biraz iç boşluk */
        }
    </style>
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
<div class="container mt-4">
    <div class="row">
        <?php foreach ($kullanicilar as $kullanici): ?>
            <div class="col-lg-4 col-sm-12 mb-4">
                <div class="card" style="width: 18rem;">
                    <img src="../urunler/görseller/kullanicilogo.jpg" class="card-img-top" alt="Kullanıcı Logosu">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($kullanici['ad'])." ".htmlspecialchars($kullanici['soyad']) ?></h5>
                        <p class="card-text"><?=htmlspecialchars($kullanici['eposta'])?></p>
                        <p class="card-text"><?=htmlspecialchars($kullanici['telefon'])?></p>
                        <a href="uye_siparis.php?id=<?= $kullanici['id'] ?>" class="btn btn-primary btn-sm">Sipariş Geçmişi</a>

                        <a href="uye_sil.php?id=<?= $kullanici['id'] ?>"
                           onclick="return confirm('Kullanıcıyı Silmek İstediğinize Emin Misiniz?');">Sil</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include "../footer.php"; ?>
</body>
</html>
