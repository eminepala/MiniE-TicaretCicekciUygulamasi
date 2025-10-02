<?php
include "../veritabani.php";
$sorgu = $veritabani->prepare("SELECT * FROM urun WHERE kategori = :kategori_adi");
$sorgu->execute([':kategori_adi' => 'gelin']);
$dugunler = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head lang="tr">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width", initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <title>ÜRÜNLER ANASAYFA</title>
    <style>
        .custom-btn {
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .custom-btn:hover {
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<?php include "../index.php"; ?>
<br><br>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>

<div class="container">
    <div class="row">
        <?php foreach ($dugunler as $urun): ?>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card h-100 shadow-sm position-relative">

                    <img src="görseller/<?= htmlspecialchars($urun['resim']) ?>"
                         class="card-img-top"
                         alt="<?= htmlspecialchars($urun['ad']) ?>"
                         style="height: 220px; object-fit: contain;">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($urun['ad']) ?></h5>
                        <p class="card-text fw-bold text-dark"><?= number_format($urun['fiyat'], 2) ?> TL</p>

                        <div class="mt-auto d-flex">
                            <a href="detay.php?id=<?= $urun['id'] ?>" class="btn btn-success custom-btn flex-grow-1 mr-3">
                                Detay
                            </a>

                            <form action="/eticaret/sepet/index.php" method="post" class="m-0 flex-grow-1">
                                <input type="hidden" name="id" value="<?= $urun['id'] ?>">
                                <input type="hidden" name="adet" value="1">
                                <button type="submit" class="btn btn-success custom-btn w-100">
                                    Sepete Ekle
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include "../footer.php"; ?>
</body>
</html>