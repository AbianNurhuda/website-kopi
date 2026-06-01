<?php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // Sesuai dengan konfigurasi .env kita (kosong)
$db   = 'fnb';

try {
    // Konek ke MySQL tanpa spesifik database dulu
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buat databasenya
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`");
    echo "1. Database '$db' berhasil dibuat/ditemukan.\n";
    
    // Pilih database fnb
    $pdo->exec("USE `$db`");
    
    // Baca isi file fnb.sql
    $sql = file_get_contents('database/fnb.sql');
    if ($sql === false) {
        die("Gagal membaca file database/fnb.sql\n");
    }
    
    // Jalankan seluruh query di dalam fnb.sql
    $pdo->exec($sql);
    echo "2. Seluruh tabel dan data berhasil di-import!\n";
    echo "Selesai! Silakan refresh website Anda.\n";
    
} catch (PDOException $e) {
    echo "Terjadi Error: " . $e->getMessage() . "\n";
}
?>
