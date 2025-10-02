<?php
include '../veritabani.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Geçersiz ID");
}

$silinecek = (int)$_GET['id'];


$sorgu = $veritabani->prepare("DELETE FROM musteri WHERE id = :id");
$sorgu->bindParam(':id', $silinecek, PDO::PARAM_INT);


if ($sorgu->execute()) {
    echo "Üye başarıyla silindi.";
    header("location:uye_goruntuleme.php");
    exit();
} else {
    echo "Silme işlemi sırasında hata oluştu.";
}
?>

