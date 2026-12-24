<?php
require 'ortak.php';
giris_zorunlu();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    // Kullanıcı yalnızca kendi eklediği arabayı silebilir
    $s = $db->prepare('DELETE FROM arabalar WHERE id = ? AND kullanici_id = ?');
    $s->execute([(int) post('id'), $_SESSION['id']]);
}
header('Location: index.php');
