<?php
require 'ortak.php';
require 'yukle.php';
giris_zorunlu();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    // Kullanıcı yalnızca kendi eklediği arabayı ve resmini silebilir
    $s = $db->prepare('SELECT resim FROM arabalar WHERE id = ? AND kullanici_id = ?');
    $s->execute([(int) post('id'), $_SESSION['id']]);
    if ($resim = $s->fetchColumn()) {
        $db->prepare('DELETE FROM arabalar WHERE id = ?')->execute([(int) post('id')]);
        resim_sil($resim);
    }
}
header('Location: index.php');
