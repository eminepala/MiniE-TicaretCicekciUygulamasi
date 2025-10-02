<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../veritabani.php';

$hata = ''; // Hata mesajı için boş değişken

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $eposta = $_POST['eposta'];
    $sifre = $_POST['sifre'];

    $sorgu = $veritabani->prepare("SELECT * FROM musteri WHERE eposta = ?");
    $sorgu->execute([$eposta]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        $_SESSION['eposta'] = $kullanici['eposta'];
        $_SESSION['kullanici_id'] = $kullanici['id'];
        header("Location: ../anaekran.php");
        exit();
    } else {
        $hata = "E-posta veya şifre hatalı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş</title>
    <link rel="stylesheet" href="../css/bootsrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
          crossorigin="anonymous">
    <style>
        .giris-kutusu {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="giris-kutusu">
        <div class="mt-4 text-center">
            <img src="/eticaret/urunler/görseller/logo.jpg" alt="Logo"
                 style="width: 120px; height: auto; margin-bottom: 20px;">
        </div>
        <h4 class="text-center mb-4">Giriş Yap</h4>

        <?php if (!empty($hata)): ?>
            <p style="color:red; text-align:center;"><?= htmlspecialchars($hata) ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group mb-3">
                <label for="exampleInputEmail1">E-Posta</label>
                <input type="email" class="form-control" id="exampleInputEmail1" name="eposta" required>
            </div>
            <div class="form-group mb-4">
                <label for="exampleInputPassword1">Şifre</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="sifre" required>
            </div>
            <button type="submit" class="btn btn-success w-100">GİRİŞ</button>
        </form>
    </div>
</div>

<div class="mt-4 text-center">
    <p>Hesabınız yok mu? <a href="\eticaret\kullanici\kayit.php">Kayıt Olun</a></p>
    <p>Çıkış Yapmak İçin: <a href="\eticaret\kullanici\cikis.php">ÇIKIŞ</a></p>
</div>
<?php include "../footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>
</body>
</html>
