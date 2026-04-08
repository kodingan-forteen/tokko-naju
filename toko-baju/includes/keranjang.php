<?php
session_start();

// Inisialisasi keranjang di session
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Handler aksi keranjang via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    require_once __DIR__ . '/data.php';

    $aksi = $_POST['aksi'];
    $id   = (int)($_POST['id'] ?? 0);

    switch ($aksi) {
        case 'tambah':
            $produk_item = null;
            foreach ($produk as $p) {
                if ($p['id'] === $id) { $produk_item = $p; break; }
            }
            if ($produk_item) {
                if (isset($_SESSION['keranjang'][$id])) {
                    $_SESSION['keranjang'][$id]['qty']++;
                } else {
                    $_SESSION['keranjang'][$id] = [
                        'id'    => $produk_item['id'],
                        'nama'  => $produk_item['nama'],
                        'harga' => $produk_item['harga'],
                        'emoji' => $produk_item['emoji'],
                        'warna' => $produk_item['warna'],
                        'qty'   => 1,
                    ];
                }
            }
            break;

        case 'kurangi':
            if (isset($_SESSION['keranjang'][$id])) {
                $_SESSION['keranjang'][$id]['qty']--;
                if ($_SESSION['keranjang'][$id]['qty'] <= 0) {
                    unset($_SESSION['keranjang'][$id]);
                }
            }
            break;

        case 'hapus':
            unset($_SESSION['keranjang'][$id]);
            break;

        case 'kosongkan':
            $_SESSION['keranjang'] = [];
            break;
    }

    // Redirect back (PRG pattern)
    $redirect = $_POST['redirect'] ?? '/';
    header('Location: ' . $redirect);
    exit;
}

// Hitung total keranjang
function totalKeranjang(): int {
    return array_sum(array_column($_SESSION['keranjang'], 'qty'));
}

function totalHargaKeranjang(): int {
    $total = 0;
    foreach ($_SESSION['keranjang'] as $item) {
        $total += $item['harga'] * $item['qty'];
    }
    return $total;
}
?>
