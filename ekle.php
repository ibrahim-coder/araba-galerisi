<?php
require 'ortak.php';
require 'yukle.php';
giris_zorunlu();
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $marka = post('marka');
    $model = post('model');
    $yil = (int) post('yil');
    $fiyat = (int) post('fiyat');
    $resim = null;
    if ($marka === '' || $model === '' || $yil < 1900 || $yil > date('Y') + 1
        || $fiyat <= 0 || $fiyat > 2000000000) {
        $hata = 'Bilgileri kontrol edin.';
    } elseif (!($resim = resim_yukle('resim'))) {
        $hata = 'En fazla 2 MB boyutunda JPG, PNG veya WEBP resim seçin.';
    } else {
        $s = $db->prepare('INSERT INTO arabalar (kullanici_id, marka, model, yil, fiyat, resim) VALUES (?, ?, ?, ?, ?, ?)');
        $s->execute([$_SESSION['id'], $marka, $model, $yil, $fiyat, $resim]);
        header('Location: index.php');
        exit;
    }
}
ust('Araba ekle');
?>
<form method="post" enctype="multipart/form-data" class="kutu">
  <p class="hata"><?= e($hata) ?></p>
  <?= token_alani() ?>
  <label>Marka <input name="marka" maxlength="50" required></label>
  <label>Model <input name="model" maxlength="50" required></label>
  <label>Yıl <input type="number" name="yil" min="1900" required></label>
  <label>Fiyat (TL) <input type="number" name="fiyat" min="1" max="2000000000" required></label>
  <label>Resim <input type="file" name="resim" accept="image/jpeg,image/png,image/webp" required></label>
  <button>Arabayı ekle</button>
</form>
<?php alt(); ?>
