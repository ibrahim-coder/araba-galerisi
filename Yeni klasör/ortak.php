<?php
session_name('galeri');
session_start();
require __DIR__ . '/ayarlar.php';

$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}

// Ekrana yazdırılan her veriyi güvenli hale getirir (XSS önlemi)
function e($metin) {
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function post($ad) {
    return is_string($_POST[$ad] ?? null) ? trim($_POST[$ad]) : '';
}

// Formun bu siteden gönderildiğini doğrular (CSRF önlemi)
function token_kontrol() {
    if (!hash_equals($_SESSION['token'], post('token'))) {
        exit('Geçersiz istek.');
    }
}

function token_alani() {
    return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

function giris_zorunlu() {
    if (empty($_SESSION['id'])) {
        header('Location: giris.php');
        exit;
    }
}

function ust($baslik) {
    echo '<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($baslik) . '</title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="index.php">Araba Galerisi</a><nav>';
    if (!empty($_SESSION['id'])) {
        echo '<span>' . e($_SESSION['ad']) . '</span><a href="ekle.php">Araba ekle</a>
<form method="post" action="cikis.php">' . token_alani() . '<button class="duz">Çıkış yap</button></form>';
    } else {
        echo '<a href="giris.php">Giriş yap</a><a href="kayit.php">Kayıt ol</a>';
    }
    echo '</nav></header><main><h1>' . e($baslik) . '</h1>';
}

function alt() {
    echo '</main></body></html>';
}
