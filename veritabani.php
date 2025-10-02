
<?php
$sunucu="localhost";
$kullanici="root";
$sifre="";
$veritabaniAdi="eticaret";
try {
    $veritabani=new PDO("mysql:host=$sunucu;dbname=$veritabaniAdi".";charset=utf8", $kullanici,$sifre);

}catch (PDOException $e) {
    echo $e->getMessage();
    exit();
}
?>



