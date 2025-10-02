<?php
include "veritabani.php";
$sorgu = $veritabani->prepare("
    SELECT
        urun.ID,
        urun.ad,
        urun.resim,
        urun.fiyat,
        SUM(su.adet) AS toplam_satis
    FROM
        siparisurunleri su
    JOIN
        urun ON su.urunID = urun.ID
    GROUP BY
        su.urunID
    ORDER BY
        toplam_satis DESC
    LIMIT 10
");
$sorgu->execute();
$en_cok_satanlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="container my-5">
    <h2 class="text-center mb-4" style="color:#4a7c59; font-weight:700;">En Çok Satanlar</h2>

    <div class="products-scroller">
        <?php foreach ($en_cok_satanlar as $urun): ?>
            <div class="product-card">
                <img src="/eticaret/urunler/görseller/<?= htmlspecialchars($urun['resim']) ?>"
                     class="product-image"
                     alt="<?= htmlspecialchars($urun['ad']) ?>">
                <div class="product-details">
                    <h5 class="product-title" title="<?= htmlspecialchars($urun['ad']) ?>">
                        <?= htmlspecialchars($urun['ad']) ?>
                    </h5>
                    <p class="product-price">
                        <?= number_format($urun['fiyat'], 2, ',', '.') ?> TL
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
    /* Ana Scroller Stili */
    .products-scroller {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 15px;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }

    /* Scrollbar Stili */
    .products-scroller::-webkit-scrollbar {
        height: 8px;
    }
    .products-scroller::-webkit-scrollbar-thumb {
        background-color: #4a7c59;
        border-radius: 10px;
    }
    .products-scroller::-webkit-scrollbar-track {
        background: #e4e6da;
        border-radius: 10px;
    }
    .products-scroller {
        scrollbar-width: thin;
        scrollbar-color: #4a7c59 #e4e6da;
    }

    /* Ürün Kartı Stili */
    .product-card {
        min-width: 200px;
        max-width: 220px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(74, 124, 89, 0.15);
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 0 0 auto;
        background: white;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 10px 25px rgba(74, 124, 89, 0.3);
        z-index: 10;
    }

    /* Ürün Görseli */
    .product-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        border-bottom: 4px solid #4a7c59;
    }

    /* Ürün Detayları */
    .product-details {
        padding: 12px;
        text-align: center;
    }

    .product-title {
        color: #2c4a36;
        font-weight: 600;
        font-size: 1rem;
        margin: 0 0 8px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-price {
        color: #7a9e78;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
    }

    /* Mobil Uyumluluk */
    @media (max-width: 768px) {
        .product-card {
            min-width: 160px;
        }

        .product-image {
            height: 180px;
        }
    }
</style>