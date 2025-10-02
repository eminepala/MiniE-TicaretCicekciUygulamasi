<?php
session_start();
include '../veritabani.php';

$hata = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eposta = $_POST['eposta'];
    $sifre = $_POST['sifre'];

    if ($eposta == "admin@mail.com" && $sifre == "12345") {
        $_SESSION['admin_giris'] = true;
        header("Location: /eticaret/admin/index.php");
        exit();
    } else {
        $hata = true;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Satıcı Giriş Ekranı</title>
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
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            background-color: #ffffff;
        }
    </style>
</head>
<body>
    <script src="/css/bootstrap.min.js"></script>
    <div class="container">
        <div class="giris-kutusu">
            <div class="mt-4 text-center">
                <img src="/eticaret/urunler/görseller/logo.jpg" alt="Logo" style="width: 120px; height: auto; margin-bottom: 20px;">
            </div>
            <h4 class="text-center mb-4">Admin Giriş Paneli</h4>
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
<p>Çıkış Yapmak İçin: <a href="../admin/cikis.php">ÇIKIŞ</a></p>
 </div>

<?php
if ($hata) {
    echo "<p style='color:red;'>Kullanıcı adı veya şifre yanlış!</p>";
}
?>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
            integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
            integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
            integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
            crossorigin="anonymous"></script>
<?php include "../footer.php"; ?>
</body>
</html>


