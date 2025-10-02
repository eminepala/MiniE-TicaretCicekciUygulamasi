<?php
include '../veritabani.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Geçersiz ID");
}

$silinecek = (int)$_GET['id'];


$sorgu = $veritabani->prepare("DELETE FROM urun WHERE id = :id");
$sorgu->bindParam(':id', $silinecek, PDO::PARAM_INT);


if ($sorgu->execute()) {
    echo "Ürün başarıyla silindi.";
    header("location:index.php");
    exit();
} else {
    echo "Silme işlemi sırasında hata oluştu.";
}
?>




