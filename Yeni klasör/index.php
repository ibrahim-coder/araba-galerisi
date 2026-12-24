<?php
require 'ortak.php';
$arabalar = $db->query('SELECT * FROM arabalar ORDER BY id DESC')->fetchAll();
ust('Galerideki arabalar');
?>
<?php if (!$arabalar): ?>
  <p>Henüz araba yok. Giriş yapıp ilk arabayı ekleyin.</p>
<?php endif; ?>
<div class="galeri">
<?php foreach ($arabalar as $a): ?>
  <article>
    <img src="<?= e($a['resim']) ?>" alt="<?= e($a['marka'] . ' ' . $a['model']) ?>">
    <h2><?= e($a['marka'] . ' ' . $a['model']) ?></h2>
    <p><?= e($a['yil']) ?> model</p>
    <p class="fiyat"><?= number_format($a['fiyat'], 0, ',', '.') ?> TL</p>
    <?php if (($_SESSION['id'] ?? 0) == $a['kullanici_id']): ?>
      <form method="post" action="sil.php">
        <?= token_alani() ?>
        <input type="hidden" name="id" value="<?= e($a['id']) ?>">
        <button class="duz">Sil</button>
      </form>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php alt(); ?>
