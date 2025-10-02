<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>HanımeliSokak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .navbar-top {
            background-color: #eaf9ee;
            padding: 10px 20px;
        }
        .nav-search input {
            border-radius: 20px 0 0 20px;
            border-right: none;
        }
        .nav-search button {
            border-radius: 0 20px 20px 0;
        }
        .nav-menu {
            border-top: 1px solid #eee;
        }
        .nav-menu a {
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
        }
        .nav-menu a:hover {
            text-decoration: underline;
        }
        .kirmizi-buton {
            background-color: #ff6536;
            color: white;
            border-radius: 6px;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 14px;
        }
        .mavi-buton {
            background-color: #f0f8f4;
            border-radius: 6px;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 14px;
            color: #007b55;
        }
        footer {
            color: black !important;
        }
        footer a {
            color: black !important;
        }
        .ticker-wrapper {
            overflow: hidden;
            background-color: #198754;
        }
        .ticker {
            display: inline-block;
            white-space: nowrap;
            animation: tickerMove 15s linear infinite;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            padding: 10px 0;
        }
        @keyframes tickerMove {
            0% {
                transform: translateX(100%);
            }
            100% {
                transform: translateX(-100%);
            }
        }
        .navbar a,
        .navbar span a,
        .navbar .bi-heart,
        .navbar .bi-truck {
            text-decoration: none !important;
        }
    </style>
</head>
<body>
<div class="ticker-wrapper">
    <div class="ticker">
        🎉 BUGÜNE ÖZEL TÜM SİPARİŞLERDE KARGO ÜCRETSİZ 🚚 &nbsp;&nbsp;&nbsp;
        🎉 BUGÜNE ÖZEL TÜM SİPARİŞLERDE KARGO ÜCRETSİZ 🚚 &nbsp;&nbsp;&nbsp;
        🎉 BUGÜNE ÖZEL TÜM SİPARİŞLERDE KARGO ÜCRETSİZ 🚚
    </div>
</div>
<nav class="navbar navbar-expand-lg bg-white px-4">
    <a class="navbar-brand" href="#">
        <img src="/eticaret/urunler/görseller/logo.jpg" alt="HanımeliSokak" width="150">
    </a>
    <form class="d-flex nav-search ms-auto me-3" action="/eticaret/arama/arama.php" method="get">
        <input type="text" name="q" class="form-control" placeholder="Marka, ürün veya kategori ara" required>
        <button class="btn btn-success" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </form>
    <div class="d-flex align-items-center">
        <a href="/eticaret/kullanici/kullanici_siparis.php" class="me-3 text-dark">
            <i class="bi bi-truck"></i> Siparişler
        </a>
        <?php if (isset($_SESSION['kullanici_id'])): ?>
            <span class="me-3 text-dark">
            <i class="bi bi-person"></i> Hoş geldin, <?= htmlspecialchars($_SESSION['eposta']) ?> |
            <a href="/eticaret/kullanici/cikis.php">Çıkış</a>
        </span>
        <?php else: ?>
            <a href="/eticaret/kullanici/index.php" class="me-3 text-dark">
                <i class="bi bi-person"></i> Üyelik
            </a>
            <a href="/eticaret/admin/giris.php" class="me-3 text-dark" title="Admin Giriş">
                <i class="bi bi-key"></i>
            </a>
        <?php endif; ?>
        <a href="http://localhost:63342/eticaret/sepet/index.php?_ijt=b2mq6c69g4dsch2eptn41tfvau&_ij_reload=RELOAD_ON_SAVE" class="btn btn-success">
            <i class="bi bi-cart"></i>
        </a>
    </div>
</nav>
<div class="nav-menu d-flex justify-content-center bg-white">
    <a href="/eticaret/anaekran.php">Anasayfa</a>
    <a href="/eticaret/urunler/saksi.php">Saksı Çiçekleri</a>
    <a href="/eticaret/urunler/buket.php">Buketler</a>
    <a href="/eticaret/urunler/dugun.php">Düğün Çiçekleri</a>
    <a href="/eticaret/urunler/yapay.php">Yapay Çiçekler</a>
    <a href="/eticaret/urunler/ozel.php">Kişiye Özel</a>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</body>
</html>
