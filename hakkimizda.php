<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }



        .logo {
            max-width: 200px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .slogan {
            font-style: italic;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .history-content {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        .history-content p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            text-align: justify;
        }

        .milestones {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        .milestone-card {
            flex: 1 1 300px;
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-top: 4px solid #e31837;
        }

        .milestone-card h3 {
            color: #e31837;
            margin-bottom: 15px;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 30px 0;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .history-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<?php include "index.php"; ?>
<header>
    <div class="container">
            <h1>Hakkımızda</h1>

    </div>
</header>
<main class="container">
    <section class="history-content">
        <p>Hanımeli Sokak’a adım attığınızda, sizi önce hafif bir yasemin kokusu karşılar…
            Ardından, sabahın ilk ışıklarıyla uyanmış güller, yapraklarının ucunda hâlâ parıldayan çiy taneleriyle gülümser.
            Biraz ileride, zarif duruşlarıyla lale ve orkideler rüzgârla usulca selam verir. Yol kenarındaki papatyalar ise
            sanki size “hoş geldiniz” der gibi başlarını hafifçe eğer.
        </p>

        <p>Biz, çiçeklerin sadece göz alıcı renklerinden değil; taşıdıkları anlamlardan, kokularından ve hissettirdiklerinden
            de ilham alırız. Ortancalar bahçemizin en sakin köşesinde mor, pembe ve mavi tonlarıyla huzurun resmini çizer.
            Menekşeler derin mavileriyle dinginliği fısıldar, karanfiller ise kırmızı, beyaz ve pembe dokunuşlarıyla sevgiyi,
            masumiyeti ve zarafeti anlatır.
        </p>

        <p>Hanımeli Sokak’ta her buket, sizin için özel olarak hazırlanır. Çünkü bizce çiçek, yalnızca bir hediye değil;
            bir hatıranın, bir duygunun, bir “iyi ki”nin en güzel anlatımıdır. Sevdiklerinizin yüzündeki tebessümü görmek,
            gönlünüzden geçenleri kelimelere gerek kalmadan ifade etmek… İşte bizim en büyük mutluluğumuz bu.
        </p>

        <p>Hanımeli Sokak’ta her buket, sizin için özel olarak hazırlanır. Çünkü bizce çiçek, yalnızca bir hediye değil;
            bir hatıranın, bir duygunun, bir “iyi ki”nin en güzel anlatımıdır. Sevdiklerinizin yüzündeki tebessümü görmek,
            gönlünüzden geçenleri kelimelere gerek kalmadan ifade etmek… İşte bizim en büyük mutluluğumuz bu.
        </p>

        <p>Hanımeli Sokak’ta dolaşırken, yalnızca çiçeklerin arasında değil; sevgi, huzur ve mutluluğun içinde dolaşırsınız.
            Çünkü biz, her rengin bir duygu, her kokunun bir hatıra, her buketin bir hikâye olduğuna inanıyoruz.</p>
    </section>
</main>
<?php include "footer.php"; ?>
</body>
</html>