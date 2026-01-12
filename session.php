<?php
// Ayarları yapıyorum.
ob_start();
session_start();
date_default_timezone_set('Europe/Istanbul');


// Veritabanı bağlantısı (lazım olursa diye ekledim).
$baglan = mysql_connect("localhost", "root", "");
mysql_query("SET NAMES 'utf8'");
mysql_select_db("vt", $baglan);

// Temayı öğreniyorum.
$tema = isset($_COOKIE["tema"]) ? $_COOKIE["tema"] : "light";

// ----------------------------------------------------------------------------------------
// GEÇİŞ YAPMA
// ----------------------------------------------------------------------------------------
if (isset($_POST['gecis'])) {
    $yeni_ad = $_POST['gecis'];

    // Sadece benim listemdeki kişilere geçiş yapılabilsin.
    if (isset($_SESSION['hesaplar']) && in_array($yeni_ad, $_SESSION['hesaplar'])) {
        $_SESSION['user'] = $yeni_ad;
        setcookie("kullanici", $yeni_ad, time() + (86400 * 30));
    }
    // Sayfayı yeniliyorum.
    header("Location: session.php");
    exit;
}

// ----------------------------------------------------------------------------------------
// ÇIKIŞ İŞLEMLERİ
// ----------------------------------------------------------------------------------------

// Hepsini Kapat
if (isset($_POST['cikis'])) {
    session_destroy(); // Oturumu patlatıyorum (siliyorum).
    setcookie("kullanici", "", time() - 3600); // Çerezi de siliyorum.
    header("Location: session.php");
    exit;
}

// Sadece Bu Hesaptan Çık
if (isset($_POST['tek_cikis'])) {
    $aktif = $_SESSION['user'];

    // Listeden bu kişiyi bulup çıkarıyorum.
    $key = array_search($aktif, $_SESSION['hesaplar']);
    if ($key !== false) {
        unset($_SESSION['hesaplar'][$key]);
        $_SESSION['hesaplar'] = array_values($_SESSION['hesaplar']); // Listeyi düzeltiyorum.
    }

    // Bilgilerini de temizliyorum.
    if (isset($_SESSION['hesaplar_detay'][$aktif])) {
        unset($_SESSION['hesaplar_detay'][$aktif]);
    }

    // Aktif oturumu bitiriyorum.
    unset($_SESSION['user']);
    setcookie("kullanici", "", time() - 3600);

    // Kimse kalmadıysa her şeyi siliyorum.
    if (empty($_SESSION['hesaplar'])) {
        session_destroy();
    }

    header("Location: session.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8" />
    <title>Oturum Yönetimi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .session-container {
            width: 60%;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            border-radius: 10px;
        }

        .dark-mode .session-container {
            background-color: #333;
            border-color: #555;
            color: #fff;
        }

        .btn {
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>

<body class="<?php echo $tema; ?>-mode">

    <!-- Menü -->
    <div class="menu">
        <ul>
            <li><a href="index.php">Ana Sayfa</a></li>
            <li><a href="cookie.php">Çerezler</a></li>
            <li><a href="session.php" class="active">Oturumlar</a></li>
        </ul>
    </div>


    <div class="session-container">
        <h2 style="text-align:center;">Detaylı Oturum Yönetimi</h2>

        <?php
        // Eğer giriş yapmış biri varsa bilgilerini gösteriyorum.
        if (isset($_SESSION['user'])) {
            $aktif = $_SESSION['user'];

            // Bilgileri diziden çekiyorum.
            $detay = isset($_SESSION['hesaplar_detay'][$aktif]) ? $_SESSION['hesaplar_detay'][$aktif] : null;
            $bilgi = $detay ? $detay['bilgi'] : null;
            ?>

            <h3>Aktif Oturum: <span style="color:green;"><?php echo $aktif; ?></span></h3>

            <?php if ($bilgi): ?>
                <table border="1" style="width:100%; text-align:left; border-collapse: collapse; margin-bottom: 20px;">
                    <tr>
                        <td style="padding:10px; width:150px;">Ad Soyad</td>
                        <td style="padding:10px;">: <?php echo $bilgi['ad']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;">E-Posta</td>
                        <td style="padding:10px;">: <?php echo $bilgi['mail']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;">Telefon</td>
                        <td style="padding:10px;">: <?php echo $bilgi['telefon']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;">Adres</td>
                        <td style="padding:10px;">: <?php echo $bilgi['adres']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;">Oturum Başlangıcı</td>
                        <td style="padding:10px;">: <?php echo $detay['tarih']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;">IP Adresi</td>
                        <td style="padding:10px;">: <?php echo $detay['ip']; ?> </td>
                    </tr>
                </table>

                <div style="text-align:right;">
                    <form method='post' action=''>
                        <input type='hidden' name='tek_cikis' value='1'>
                        <input type='submit' value='Bu Hesaptan Çıkış Yap' class='btn'
                            style='background-color:#bbb; border:1px solid #999;'>
                    </form>
                </div>
            <?php else: ?>
                <p>Veriler okunamadı hocam, session'da sorun olabilir.</p>
            <?php endif; ?>

        <?php } else { ?>
            <!-- Kimse yoksa bunu göster -->
            <div style="text-align:center; padding: 20px; border: 1px dashed #ccc;">
                <p>Şu an aktif bir oturumunuz yok.</p>
                <p><a href="index.php#oturum">Yeni bir giriş yapmak için tıklayınız</a></p>
            </div>
        <?php } ?>

        <hr>

        <!-- DİĞER AÇIK OLANLARI LİSTELİYORUM -->
        <h3>Oturumu Açık Olanlar</h3>
        <?php
        if (isset($_SESSION['hesaplar']) && count($_SESSION['hesaplar']) > 0) {
            echo "<table border='0' width='100%' cellspacing='0' cellpadding='5'>";

            foreach ($_SESSION['hesaplar'] as $h) {
                echo "<tr>";
                echo "<td width='70%'><b>- $h</b></td>";
                echo "<td>";

                if (isset($_SESSION['user']) && $_SESSION['user'] == $h) {
                    echo "<span style='color:green; font-weight:bold;'>(Aktif)</span>";
                } else {
                    echo "<form method='post' action='' style='display:inline;'>";
                    echo "<input type='hidden' name='gecis' value='$h'>";
                    echo "<input type='submit' value='Geçiş Yap' class='btn'>";
                    echo "</form>";
                }

                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";

            // Tümünü Kapat Butonu
            echo "<div style='margin-top: 30px; text-align: center;'>";
            echo "<form method='post' action=''>";
            echo "<input type='hidden' name='cikis' value='1'>";
            echo "<input type='submit' value='Tüm Oturumları Kapat' class='btn' style='background-color: #d9534f; color: white; border: none; padding: 10px 20px;'>";
            echo "</form>";
            echo "</div>";

        } else {
            echo "<p>Başka açık oturum bulunmuyor.</p>";
        }
        ?>

        <br>
        <div style="text-align:center;">
            <button onclick="window.location.href='index.php'" class="btn">Ana Sayfaya Dön</button>
        </div>
    </div>

</body>

</html>