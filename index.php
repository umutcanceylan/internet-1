<?php
// Sayfa yönlendirmelerinde (header) hata çıkmasın diye bunu en başa ekledim hocam.
ob_start();

// Oturum işlemlerini başlatıyorum.
session_start();

// Saati Türkiye saatine ayarladım, yoksa sunucu saati farklı çıkabiliyor.
date_default_timezone_set('Europe/Istanbul');

// ----------------------------------------------------------------------------------------
// VERİTABANI BAĞLANTISI
// ----------------------------------------------------------------------------------------
// Hocam burada eski mysql komutlarını kullandım.
$baglan = mysql_connect("localhost", "root", "");
mysql_query("SET NAMES 'utf8'"); // Türkçe karakterler bozuk görünmesin diye.
mysql_select_db("vt", $baglan); // Veritabanımı seçtim.

// ----------------------------------------------------------------------------------------
// GECE / GÜNDÜZ MODU (TEMA)
// ----------------------------------------------------------------------------------------
// Kullanıcının seçtiği temayı çerezlerde (cookie) tutuyorum ki sayfa yenilenince gitmesin.
$tema = isset($_COOKIE["tema"]) ? $_COOKIE["tema"] : "light";

if (isset($_POST["tema_degistir"])) {
  // Eğer dark seçildiyse dark yap, değilse light yap.
  $yeni_tema = ($_POST["tema_degistir"] == "dark") ? "dark" : "light";

  // 30 gün boyunca bu ayarı hatırla.
  setcookie("tema", $yeni_tema, time() + (86400 * 30), "/");

  // Sayfayı yeniliyorum ki renkler hemen değişsin.
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// ----------------------------------------------------------------------------------------
// GİRİŞ İŞLEMLERİ
// ----------------------------------------------------------------------------------------
if (isset($_POST["giris_yap"])) {

  $ad = $_POST["ad"];
  $sifre = $_POST["sifre"];

  $kullanici = false;

  // Kutular boş mu diye kontrol ettim.
  if (empty($ad) && empty($sifre)) {
    $_SESSION['hata'] = "Kullanıcı adı ve şifre girmelisiniz!";
  } elseif (empty($ad)) {
    $_SESSION['hata'] = "Kullanıcı adını girmelisiniz!";
  } elseif (empty($sifre)) {
    $_SESSION['hata'] = "Şifrenizi girmelisiniz!";
  } else {
    // Veritabanında bu isim ve şifrede biri var mı diye bakıyorum.
    $sorgu = mysql_query("SELECT * FROM uyeler WHERE ad='$ad' AND sifre='$sifre'");
    $kullanici = mysql_fetch_array($sorgu); // Sonucu diziye çevirdim.

    if (!$kullanici) {
      $_SESSION['hata'] = "Hata: Kullanıcı adı veya şifre yanlış!";
    }
  }

  // Eğer giriş başarılıysa:
  if ($kullanici) {

    unset($_SESSION['hata']); // Eski hata mesajını sildim.

    // Çoklu oturum açabilmek için hesapları bir dizide (array) tutuyorum.
    // Eğer dizi yoksa önce oluşturuyorum.
    if (!isset($_SESSION['hesaplar'])) {
      $_SESSION['hesaplar'] = array();
    }

    // Bu kişi listemde yoksa ekliyorum.
    if (!in_array($ad, $_SESSION['hesaplar'])) {
      $_SESSION['hesaplar'][] = $ad;
    }

    // Şu an giriş yapan kişiyi 'aktif' yapıyorum.
    $_SESSION['user'] = $ad;
    $_SESSION['durum'] = "girildi";


    // IP Adresini bulma kısmı.
    $ip = $_SERVER['REMOTE_ADDR'];

    // Localhost'ta çalıştığım için IP 127.0.0.1 görünüyor, internetteki IP'mi bulmak için bu kodu buldum.
    if ($ip == '::1' || $ip == '127.0.0.1') {
      $ch = curl_init('https://api4.ipify.org');
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_TIMEOUT, 5);
      $ip = curl_exec($ch);
      curl_close($ch);
      if (!$ip) {
        $ip = '127.0.0.1';
      } // Bulamazsa yine 127.0.0.1 kalsın.
    }


    // Her kullanıcının detaylarını (IP, Tarih) karışmasın diye ismine özel bir dizide saklıyorum.
    if (!isset($_SESSION['hesaplar_detay'])) {
      $_SESSION['hesaplar_detay'] = array();
    }

    $_SESSION['hesaplar_detay'][$ad] = array(
      'ip' => $ip,
      'tarih' => date("d.m.Y H:i:s"),
      'bilgi' => $kullanici
    );

    // Beni hatırla özelliği için çerez oluşturdum.
    setcookie("kullanici", $kullanici['ad'], time() + (86400 * 30));

    // İSTATİSTİK İŞLEMLERİ (Çerezlerde tuttum)
    // Toplam kaç kere giriş yapılmış sayıyorum.
    $giris_sayisi = isset($_COOKIE['giris_sayisi']) ? intval($_COOKIE['giris_sayisi']) + 1 : 1;
    setcookie("giris_sayisi", $giris_sayisi, time() + (86400 * 365));

    // Hangi isimlerle girilmiş, virgülle ayırıp kaydediyorum.
    $kullanilan_adlar = isset($_COOKIE['kullanilan_adlar']) ? $_COOKIE['kullanilan_adlar'] : '';
    if (strpos($kullanilan_adlar, $ad) === false) {
      $kullanilan_adlar = $kullanilan_adlar ? $kullanilan_adlar . ',' . $ad : $ad;
      setcookie("kullanilan_adlar", $kullanilan_adlar, time() + (86400 * 365));
    }

    // Son giriş zamanı ve son IP.
    setcookie("son_giris", date("d.m.Y H:i:s"), time() + (86400 * 365));
    setcookie("son_ip", $ip, time() + (86400 * 365));

    // İlk giriş tarihini sadece bir kere kaydediyorum.
    if (!isset($_COOKIE['ilk_giris'])) {
      setcookie("ilk_giris", date("d.m.Y H:i:s"), time() + (86400 * 365));
    }

  }

  // İşlem bitince sayfayı yeniliyorum.
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}


// ----------------------------------------------------------------------------------------
// HESAP DEĞİŞTİRME (Session Değişimi)
// ----------------------------------------------------------------------------------------
if (isset($_POST['gecis'])) {
  $yeni_ad = $_POST['gecis'];

  // Sadece benim listemdeki (session dizimdeki) bir hesaba geçiş izni veriyorum.
  // Yoksa güvenlik açığı olurmuş.
  if (isset($_SESSION['hesaplar']) && in_array($yeni_ad, $_SESSION['hesaplar'])) {
    $_SESSION['user'] = $yeni_ad;
    setcookie("kullanici", $yeni_ad, time() + (86400 * 30));
  }

  header("Location: index.php");
  exit;
}


// ----------------------------------------------------------------------------------------
// ÇIKIŞ İŞLEMLERİ
// ----------------------------------------------------------------------------------------

// Hepsini Kapat
if (isset($_POST['cikis'])) {
  session_destroy(); // Session dosyasını sunucudan siliyorum.
  setcookie("kullanici", "", time() - 3600); // Çerezi de siliyorum.
  header("Location: index.php");
  exit;
}

// Sadece Aktif Olandan Çık
if (isset($_POST['tek_cikis'])) {
  $aktif = $_SESSION['user'];

  // Diziden (array) sadece bu kullanıcıyı bulup siliyorum (unset).
  $key = array_search($aktif, $_SESSION['hesaplar']);
  if ($key !== false) {
    unset($_SESSION['hesaplar'][$key]);
    $_SESSION['hesaplar'] = array_values($_SESSION['hesaplar']); // Sıralama bozulmasın diye düzenledim.
  }

  // Detaylarını da siliyorum.
  if (isset($_SESSION['hesaplar_detay'][$aktif])) {
    unset($_SESSION['hesaplar_detay'][$aktif]);
  }

  // Aktif kullanıcı bilgisini boşaltıyorum.
  unset($_SESSION['user']);
  setcookie("kullanici", "", time() - 3600);

  // Eğer listede hiç kimse kalmadıysa oturumu tamamen kapatıyorum.
  if (empty($_SESSION['hesaplar'])) {
    session_destroy();
  }

  header("Location: index.php");
  exit;
}


// Formda bugünün tarihini göstermek için.
$kayit_tarihi = date("d.m.Y");
?>

<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="utf-8" />
  <title>İlk PHP Formum</title>
  <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $tema; ?>-mode">

  <!-- Üst Menü -->
  <div class="menu">
    <ul>
      <li>
        <!-- Tema değiştirme butonu -->
        <form method="post" action="" style="display:inline; margin:0; padding:0;">
          <input type="hidden" name="tema_degistir" value="<?php echo ($tema == 'light') ? 'dark' : 'light'; ?>">
          <button type="submit" style="background:none; border:none; color:blue; cursor:pointer; font-weight:bold;">
            <?php echo ($tema == 'light') ? 'Gece Modu' : 'Gunduz Modu'; ?>
          </button>
        </form>
      </li>
      <li><a href="#anasayfa">Ana Sayfa</a></li>
      <li><a href="#kayit">Kayıt Ol</a> | <a href="#oturum">Giriş Yap</a></li>
      <li><a href="#duyuru">Duyuru</a></li>
      <li><a href="cookie.php">Çerezler</a></li>
      <li><a href="session.php">Oturumlar</a></li>
    </ul>
  </div>


  <div class="container" id="anasayfa">

    <!-- SOL TARAFTAKİ KAYIT FORMU -->
    <div class="tablo" id="kayit">
      <form id="form1" name="form1" method="post" action="">
        <table border="1">
          <tr>
            <td>ad</td>
            <td>:</td>
            <td><input type="text" name="ad" id="ad" /></td>
          </tr>
          <tr>
            <td>mail</td>
            <td>:</td>
            <td><input type="text" name="mail" id="mail" /></td>
          </tr>
          <tr>
            <td>telefon</td>
            <td>:</td>
            <td><input type="text" name="telefon" id="telefon" /></td>
          </tr>
          <tr>
            <td>şifre</td>
            <td>:</td>
            <td><input type="text" name="sifre" id="sifre" /></td>
          </tr>
          <tr>
            <td>adres</td>
            <td>:</td>
            <td><textarea name="adres" id="adres" cols="50" rows="5"></textarea></td>
          </tr>
          <tr>
            <td colspan="3"><input type="submit" name="kaydet" id="kaydet" value="KAYDET" /></td>
          </tr>
        </table>
      </form>

      <?php
      // KAYIT BUTONUNA BASILINCA BURASI ÇALIŞIR
      if (isset($_POST["kaydet"])) {
        $bos = false;
        // Tek tek boş mu diye kontrol ettim.
        if (empty($_POST["ad"])) {
          echo "Adı boş bırakmayınız!<br>";
          $bos = true;
        }
        if (empty($_POST["mail"])) {
          echo "Mail adresini boş bırakmayınız!<br>";
          $bos = true;
        }
        if (empty($_POST["telefon"])) {
          echo "Telefon numaranızı giriniz!<br>";
          $bos = true;
        }
        if (empty($_POST["sifre"])) {
          echo "Şifrenizi giriniz!<br>";
          $bos = true;
        }
        if (empty($_POST["adres"])) {
          echo "Adresinizi giriniz!<br>";
          $bos = true;
        }

        if ($bos == false) {
          $ad = $_POST["ad"];
          $mail = $_POST["mail"];
          $telefon = $_POST["telefon"];
          $sifre = $_POST["sifre"];
          $adres = $_POST["adres"];

          // Veritabanına ekleme (insert) komutu.
          $sorgu = mysql_query("insert into uyeler(ad,mail,telefon,sifre,adres) VALUES ('$ad', '$mail', '$telefon', '$sifre', '$adres') ") or die("Hata:" . mysql_error());

          if ($sorgu) {
            echo "<b>Başarıyla kayıt edildi.</b>";
          }
        }
      }
      ?>
    </div>


    <!-- SAĞ TARAFTAKİ GİRİŞ PANELİ -->
    <div class="duyuru" id="oturum">
      <?php
      if (isset($_SESSION['hata'])) {
        echo "<b style='color:red;'>" . $_SESSION['hata'] . "</b><br><br>";
      }
      ?>

      <form method="post" action="">
        <table border="1">
          <tr>
            <td colspan="3"><b><?php echo isset($_SESSION['user']) ? 'Giriş Menüsü' : 'Giriş Yap'; ?></b></td>
          </tr>
          <tr>
            <td>Kullanıcı Adı</td>
            <td>:</td>
            <td><input type="text" name="ad" /></td>
          </tr>
          <tr>
            <td>Şifre</td>
            <td>:</td>
            <td><input type="password" name="sifre" /></td>
          </tr>
          <tr>
            <td colspan="3"><input type="submit" name="giris_yap" value="Giriş Yap" /></td>
          </tr>
        </table>
      </form>

      <?php
      // GİRİŞ YAPILMIŞSA BİLGİLERİ GÖSTER
      if (isset($_SESSION['user'])) {
        $aktif = $_SESSION['user'];
        $detay = $_SESSION['hesaplar_detay'][$aktif];
        $bilgi = $detay['bilgi'];

        echo "<br><b>Kullanıcı Bilgileri:</b><br>";
        echo "<table border='1'>";
        echo "<tr><td>Kullanıcı</td><td>:</td><td>" . $bilgi['ad'] . "</td></tr>";
        echo "<tr><td>Mail</td><td>:</td><td>" . $bilgi['mail'] . "</td></tr>";
        echo "<tr><td>Telefon</td><td>:</td><td>" . $bilgi['telefon'] . "</td></tr>";
        echo "<tr><td>Adres</td><td>:</td><td>" . $bilgi['adres'] . "</td></tr>";
        echo "<tr><td>Giriş</td><td>:</td><td>" . $detay['tarih'] . "</td></tr>";
        echo "<tr><td>IP</td><td>:</td><td>" . $detay['ip'] . "</td></tr>";
        echo "</table>";

        echo "<br><a href='cookie.php'>Çerez İstatistiklerini Gör</a><br>";

        // Tek çıkış butonu.
        echo "<form method='post' action='' style='margin-top:10px;'>";
        echo "<input type='hidden' name='tek_cikis' value='1'>";
        echo "<input type='submit' value='Bu Hesaptan Çıkış Yap' style='background-color:#bbb; border:1px solid #999; padding:3px 10px; cursor:pointer;'>";
        echo "</form><br>";
      }

      // BAŞKA HESAPLAR AÇIKSA LİSTELE
      if (isset($_SESSION['hesaplar']) && count($_SESSION['hesaplar']) > 0) {
        echo "<hr><b>Oturumu Açık Olanlar:</b><br><br>";
        echo "<table border='0' width='100%' cellspacing='0' cellpadding='5'>";

        // Foreach ile dizi içindeki tüm isimleri dönüyorum.
        foreach ($_SESSION['hesaplar'] as $h) {
          echo "<tr>";
          echo "<td width='50%'><b>- $h</b></td>";
          echo "<td>";
          if (isset($_SESSION['user']) && $_SESSION['user'] == $h) {
            echo "<span style='color:green; font-weight:bold;'>(Aktif)</span>";
          } else {
            echo "<form method='post' action='' style='display:inline;'>";
            echo "<input type='hidden' name='gecis' value='$h'>";
            echo "<input type='submit' value='Geçiş Yap'>";
            echo "</form>";
          }
          echo "</td>";
          echo "</tr>";
        }
        echo "</table>";

        echo "<br><div style='text-align:right;'><form method='post' action=''><input type='hidden' name='cikis' value='1'><input type='submit' value='Tüm Oturumları Kapat' style='background-color:#d9534f; color:white; border:none; padding:5px 10px; cursor:pointer;'></form></div>";
      }
      ?>
    </div>
  </div>


  <!-- ALT KISIM: DUYURU VE KAYAN YAZI -->
  <div style="display: flex; gap: 10px; padding: 10px; align-items: stretch; max-width: 100%; overflow: hidden;">

    <!-- Sol: Mesaj Yazma -->
    <div id="duyuru" style="flex: 0 0 40%; max-width: 40%;">
      <form name="form2" method="post" action="">
        <table border="1" style="width: 100%; height: 100%;">
          <tr>
            <td style="width: 30%;">Kayıt Tarihi:</td>
            <td><input name="kayit" type="text" id="kayit" value="<?php echo $kayit_tarihi; ?>" readonly
                style="width: 95%;"></td>
          </tr>
          <tr>
            <td>Mesaj:</td>
            <td><textarea name="mesaj" id="mesaj" style="width: 95%; height: 60px;"></textarea></td>
          </tr>
          <tr>
            <td colspan="2"><input type="submit" name="kaydet2" id="kaydet2" value="Kaydet2" style="width: 100%;"></td>
          </tr>
        </table>
      </form>

      <?php
      if (isset($_POST["kaydet2"])) {
        if (empty($_POST["mesaj"])) {
          echo "<b>Lütfen mesaj alanını boş bırakmayınız!</b>";
        } else {
          $mesaj = $_POST["mesaj"];
          $kayit_yeri = "kayit.txt";

          // 'w' ile açtım ki her seferinde üstüne yazsın, dosya şişmesin.
          $ac = fopen($kayit_yeri, "w");

          if ($ac) {
            // Tarihle beraber dosyaya yazdırdım.
            fwrite($ac, $kayit_tarihi . " - " . $mesaj);
            fclose($ac);
            echo "<b>Kayıt başarılı: </b>" . $kayit_tarihi;
            // Marquee hemen güncellensin diye sayfayı yeniliyorum.
            header("Refresh:0");
          }
        }
      }
      ?>
    </div>

    <!-- Sağ: Kayan Yazı -->
    <div
      style="flex: 0 0 60%; max-width: 60%; border: 1px solid #ccc; background-color: #f9f9f9; display: flex; flex-direction: column; justify-content: center; overflow: hidden; min-height: 100%;">
      <h3 style="margin: 5px 0; text-align: center; font-size: 16px;">Duyuru Panosu</h3>
      <div style="flex: 1; display: flex; align-items: center; background: #fff; border-top: 1px solid #eee;">

        <!-- Marquee etiketiyle yazıyı kaydırıyorum -->
        <marquee direction="left" scrollamount="5" style="width: 100%; padding: 5px;">
          <?php
          if (file_exists("kayit.txt")) {
            // Dosya varsa içeriğini okuyup basıyorum.
            $icerik = file_get_contents("kayit.txt");
            // Alt satıra geçmeleri temizleyip tek satır yaptım.
            echo str_replace(array("\r\n", "\r", "\n"), " | ", htmlspecialchars($icerik));
          } else {
            echo "Henüz aktif bir duyuru bulunmamaktadır.";
          }
          ?>
        </marquee>
      </div>
    </div>

  </div>


  <script>
    // Menüdeki aktif linki işaretlemek için Javascript kullandım.
    function updateActiveMenu() {
      var hash = window.location.hash;
      var links = document.querySelectorAll('.menu a');
      for (var i = 0; i < links.length; i++) {
        links[i].className = links[i].className.replace(' active', '');
        if (links[i].getAttribute('href') == hash) {
          links[i].className += ' active';
        }
      }
    }
    window.onload = updateActiveMenu;
    window.onhashchange = updateActiveMenu;
  </script>

</body>

</html>