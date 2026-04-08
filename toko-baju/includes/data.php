<?php
require_once __DIR__ . '/koneksi.php';

define('TOKO_NAMA', 'paspas');
define('TOKO_TAGLINE', 'Gaya yang paspas');

$result = $conn->query("SELECT * FROM produk");
$produk = [];
while ($row = $result->fetch_assoc()) {
    $produk[] = $row;
}

$kategori_list = [
    ['slug'=>'wanita', 'nama'=>'Wanita',   'emoji'=>'👗', 'deskripsi'=>'Koleksi wanita'],
    ['slug'=>'pria',   'nama'=>'Pria',      'emoji'=>'👔', 'deskripsi'=>'Koleksi pria'],
    ['slug'=>'unisex', 'nama'=>'Unisex',    'emoji'=>'👕', 'deskripsi'=>'Untuk semua'],
    ['slug'=>'outer',  'nama'=>'Outerwear', 'emoji'=>'🧥', 'deskripsi'=>'Jaket & outer'],
];

function formatRupiah(int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
function hitungDiskon(int $harga, ?int $harga_lama): int {
    if (!$harga_lama) return 0;
    return (int)(($harga_lama - $harga) / $harga_lama * 100);
}
function renderBintang(float $rating): string {
    $b = '';
    for ($i = 1; $i <= 5; $i++) $b .= $i <= round($rating) ? '★' : '☆';
    return $b;
}