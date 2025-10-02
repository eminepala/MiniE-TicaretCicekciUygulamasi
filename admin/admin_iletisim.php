<?php
include "../veritabani.php";

try {
    $stmt = $veritabani->query("SELECT * FROM iletisim ORDER BY tarih DESC");
    $siparisler = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $siparisler = [];
    $dbHata = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şikayet ve Öneriler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgb(0 0 0 / 0.1);
        }
        .card-body {
            background-color: #fff;
            padding: 1rem 1.5rem;
            color: #444;
            font-size: 1rem;
        }
        .info-label {
            font-weight: 600;
            color: #555;
        }
        .info-item {
            margin-bottom: 6px;
        }
        .tarih {
            font-size: 0.9rem;
            color: #888;
            text-align: right;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">İletişim Formu</h2>

    <?php if (!empty($dbHata)): ?>
        <div class="alert alert-danger">
            Veritabanı hatası: <?= htmlspecialchars($dbHata) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($siparisler)): ?>
        <?php foreach ($siparisler as $siparis): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="info-item"><span class="info-label">Ad:</span> <?= htmlspecialchars($siparis['ad']) ?></div>
                    <div class="info-item"><span class="info-label">Soyad:</span> <?= htmlspecialchars($siparis['soyad']) ?></div>
                    <div class="info-item"><span class="info-label">Telefon Numarası:</span> <?= htmlspecialchars($siparis['telefon']) ?></div>
                    <div class="info-item"><span class="info-label">E-Posta:</span> <?= htmlspecialchars($siparis['eposta']) ?></div>
                    <div class="info-item"><span class="info-label">Açıklama:</span><br> <?= nl2br(htmlspecialchars($siparis['konu'])) ?></div>
                    <div class="tarih">Tarih: <?= htmlspecialchars($siparis['tarih']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">Gösterilecek kayıt bulunamadı.</p>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>
</body>
</html>

