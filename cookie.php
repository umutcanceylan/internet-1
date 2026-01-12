<?php
// Sayfa yönlendirmesi hatası almamak için.
ob_start();
session_start();
date_default_timezone_set('Europe/Istanbul');

// Hangi temada olduğumuzu çerezden öğreniyorum.
$tema = isset($_COOKIE["tema"]) ? $_COOKIE["tema"] : "light";
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8" />
    <title>Çerez İstatistikleri</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .cookie-container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            border-radius: 10px;
        }

        /* Gece modunda kutunun rengi değişsin */
        .dark-mode .cookie-container {
            background-color: #333;
            border-color: #555;
            color: #fff;
        }
    </style>
</head>

<body class="<?php echo $tema; ?>-mode">

    <!-- Menü -->
    <div class="menu">
        <ul>
            <li><a href="index.php">Ana Sayfa</a></li>
            <li><a href="cookie.php" class="active">Çerezler</a></li>
            <li><a href="session.php">Oturumlar</a></li>
        </ul>
    </div>

    <!-- İstatistikleri Gösterdiğim Alan -->
    <div class="cookie-container">
        <h2 style="text-align:center;">Çerez İstatistikleri</h2>
        <p style="text-align:center;">Tarayıcınızda kayıtlı olan çerez bilgileri aşağıdadır.</p>

        <table border="1" style="width:100%; text-align:left; border-collapse: collapse;">
            <?php
            // Çerezleri (COOKIE) tek tek kontrol edip değişkenlere atıyorum.
            // Eğer çerez yoksa ekranda boş görünmesin diye '-' işareti koydum.
            
            $giris_sayisi = isset($_COOKIE['giris_sayisi']) ? $_COOKIE['giris_sayisi'] : '0';
            $kullanilan_adlar = isset($_COOKIE['kullanilan_adlar']) ? $_COOKIE['kullanilan_adlar'] : '-';
            $son_giris = isset($_COOKIE['son_giris']) ? $_COOKIE['son_giris'] : '-';
            $ilk_giris = isset($_COOKIE['ilk_giris']) ? $_COOKIE['ilk_giris'] : '-';
            $son_ip = isset($_COOKIE['son_ip']) ? $_COOKIE['son_ip'] : '-';
            ?>
            <tr>
                <td style="padding:10px;">Toplam Giriş</td>
                <td style="padding:10px;">:</td>
                <td style="padding:10px;">
                    <?php echo $giris_sayisi; ?> kez
                </td>
            </tr>
            <tr>
                <td style="padding:10px;">Kullanılan Adlar</td>
                <td style="padding:10px;">:</td>
                <td style="padding:10px;">
                    <?php echo $kullanilan_adlar; ?>
                </td>
            </tr>
            <tr>
                <td style="padding:10px;">İlk Giriş</td>
                <td style="padding:10px;">:</td>
                <td style="padding:10px;">
                    <?php echo $ilk_giris; ?>
                </td>
            </tr>
            <tr>
                <td style="padding:10px;">Son Giriş</td>
                <td style="padding:10px;">:</td>
                <td style="padding:10px;">
                    <?php echo $son_giris; ?>
                </td>
            </tr>
            <tr>
                <td style="padding:10px;">Son IP</td>
                <td style="padding:10px;">:</td>
                <td style="padding:10px;">
                    <?php echo $son_ip; ?>
                </td>
            </tr>
        </table>

        <br>
        <div style="text-align:center;">
            <!-- Javascript ile geri dönüyorum -->
            <button onclick="window.history.back()">Geri Dön</button>
        </div>
    </div>

</body>

</html>