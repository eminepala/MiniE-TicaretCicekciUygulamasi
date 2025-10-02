
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['giris'])) {
        if ($_POST['giris'] == "üye") {
            header("Location: giris.php");
            exit();
        } else {
            header("Location: kayit.php");
            exit();
        }
    } else {
        $hata = "Lütfen yapmak istediğiniz işlemi seçin.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>GİRİŞ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .giris-kutusu {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .giris-kutusu h3 {
            text-align: center;
            margin-bottom: 30px;
        }
        .cikis-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="giris-kutusu">
        <div class="mt-4 text-center">
            <img src="/eticaret/urunler/görseller/logo.jpg" alt="Logo" style="width: 120px; height: auto; margin-bottom: 20px;">
        </div>
        <h3>Lütfen Giriş Yapınız</h3>
        <form method="post">
            <div class="form-check mb-3">
                <input class="form-check-input" type="radio" name="giris" value="üye" id="üye">
                <label class="form-check-label" for="üye">
                    MEVCUT BİR HESABIM VAR.
                </label>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="radio" name="giris" value="uyeOl" id="uyeOL">
                <label class="form-check-label" for="uyeOL">
                    MEVCUT BİR HESABIM YOK.
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Devam</button>
        </form>

        <div class="cikis-link">
            <p class="mt-3">Çıkış Yapmak İçin: <a href="\eticaret\kullanici\cikis.php">ÇIKIŞ</a></p>
        </div>
    </div>
</div>
<?php include "../footer.php"; ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>

<?php if (!empty($hata)): ?>
    <div class="text-center text-danger mt-3"><?= htmlspecialchars($hata) ?></div>
<?php endif; ?>
</body>
</html>
