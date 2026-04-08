<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';

$page_title = 'Keranjang Belanja';
include 'includes/header.php';

$keranjang = $_SESSION['keranjang'];
$total     = totalHargaKeranjang();
$ongkir    = $total > 300000 ? 0 : 15000;
$grand_total = $total + $ongkir;
?>

<style>
.keranjang-page { padding:8rem 5rem 5rem; }
.keranjang-page h1 { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:900; margin-bottom:.4rem; }
.keranjang-page .sub { color:var(--muted); font-size:.88rem; font-weight:300; margin-bottom:2.5rem; }
.keranjang-layout { display:grid; grid-template-columns:1fr 360px; gap:2.5rem; align-items:start; }

/* TABLE */
.keranjang-table { background:#fff; }
.keranjang-header { display:grid; grid-template-columns:3fr 1fr 1fr 1fr 40px; gap:1rem; padding:1rem 1.5rem; background:var(--dark); color:var(--cream); font-size:.75rem; letter-spacing:.12em; text-transform:uppercase; font-weight:600; }
.keranjang-row { display:grid; grid-template-columns:3fr 1fr 1fr 1fr 40px; gap:1rem; padding:1.2rem 1.5rem; border-bottom:1px solid rgba(0,0,0,.06); align-items:center; }
.keranjang-row:last-child { border-bottom:none; }
.item-info { display:flex; align-items:center; gap:1rem; }
.item-emoji { width:60px; height:75px; display:flex; align-items:center; justify-content:center; font-size:2.2rem; border-radius:2px; flex-shrink:0; }
.item-nama { font-family:'Playfair Display',serif; font-size:.92rem; font-weight:600; margin-bottom:.2rem; }
.item-merek { font-size:.72rem; color:var(--muted); }
.item-price { font-weight:600; font-size:.9rem; }
.qty-control { display:flex; align-items:center; gap:.5rem; }
.qty-btn { width:28px; height:28px; border:1px solid var(--border); background:none; cursor:pointer; font-size:1rem; display:flex; align-items:center; justify-content:center; transition:all .2s; font-family:'DM Sans',sans-serif; }
.qty-btn:hover { background:var(--dark); color:var(--cream); border-color:var(--dark); }
.qty-val { font-weight:600; font-size:.9rem; min-width:20px; text-align:center; }
.subtotal { font-weight:700; color:var(--accent2); }
.hapus-btn { background:none; border:none; cursor:pointer; color:var(--muted); font-size:1.1rem; transition:color .2s; }
.hapus-btn:hover { color:#e53e3e; }
.keranjang-empty { text-align:center; padding:4rem; background:#fff; }
.keranjang-empty .icon { font-size:4rem; margin-bottom:1rem; }
.keranjang-empty p { color:var(--muted); font-weight:300; margin-bottom:1.5rem; }

/* RINGKASAN */
.ringkasan { background:#fff; padding:1.8rem; position:sticky; top:100px; }
.ringkasan h3 { font-family:'Playfair Display',serif; font-size:1.2rem; font-weight:700; margin-bottom:1.4rem; padding-bottom:.9rem; border-bottom:1px solid var(--border); }
.ringkasan-row { display:flex; justify-content:space-between; font-size:.88rem; margin-bottom:.75rem; }
.ringkasan-row.ongkir { color:var(--muted); }
.ringkasan-row.gratis { color:#2e7d32; font-weight:500; }
.ringkasan-divider { border:none; border-top:1px solid var(--border); margin:1rem 0; }
.ringkasan-total { display:flex; justify-content:space-between; font-family:'Playfair Display',serif; font-size:1.15rem; font-weight:700; margin-bottom:1.5rem; }
.ringkasan-total span:last-child { color:var(--accent2); }
.checkout-btn { width:100%; padding:1rem; background:var(--dark); color:var(--cream); border:none; font-family:'DM Sans',sans-serif; font-size:.83rem; letter-spacing:.12em; text-transform:uppercase; font-weight:600; cursor:pointer; transition:background .2s; margin-bottom:.7rem; }
.checkout-btn:hover { background:var(--accent); }
.lanjut-belanja { display:block; text-align:center; font-size:.8rem; color:var(--muted); transition:color .2s; }
.lanjut-belanja:hover { color:var(--accent); }
.promo-input { display:flex; margin-top:1rem; }
.promo-input input { flex:1; padding:.6rem .9rem; border:1px solid var(--border); font-family:'DM Sans',sans-serif; font-size:.82rem; outline:none; }
.promo-input input:focus { border-color:var(--accent); }
.promo-input button { padding:.6rem 1rem; background:var(--dark); color:var(--cream); border:none; font-size:.75rem; cursor:pointer; font-family:'DM Sans',sans-serif; transition:background .2s; }
.promo-input button:hover { background:var(--accent); }
.free-shipping-bar { background:var(--card-bg); padding:.8rem 1rem; margin-top:1rem; font-size:.8rem; text-align:center; color:var(--muted); }
.free-shipping-bar strong { color:var(--dark); }
.garansi-strip { display:flex; justify-content:space-around; margin-top:1.5rem; padding-top:1.2rem; border-top:1px solid var(--border); }
.garansi-item { text-align:center; font-size:.7rem; color:var(--muted); }
.garansi-item .icon-g { font-size:1.4rem; margin-bottom:.3rem; }

@media(max-width:900px){ .keranjang-page { padding:6rem 1.2rem 3rem; } .keranjang-layout { grid-template-columns:1fr; } .keranjang-header,.keranjang-row { grid-template-columns:1fr 1fr; } .keranjang-header .th-qty,.keranjang-header .th-sub,.keranjang-row .item-price,.keranjang-row .subtotal { display:none; } }
</style>

<div class="keranjang-page">
    <h1>Keranjang Belanja</h1>
    <p class="sub">
        <?php if (empty($keranjang)): ?>
            Keranjangmu masih kosong
        <?php else: ?>
            <?= count($keranjang) ?> item, total <?= totalKeranjang() ?> produk
        <?php endif; ?>
    </p>

    <div class="keranjang-layout">
        <!-- ITEM LIST -->
        <div>
            <?php if (empty($keranjang)): ?>
            <div class="keranjang-empty">
                <div class="icon">🛒</div>
                <p>Belum ada produk di keranjangmu.</p>
                <a href="produk.php" class="btn-primary">Mulai Belanja</a>
            </div>
            <?php else: ?>
            <div class="keranjang-table">
                <div class="keranjang-header">
                    <span>Produk</span>
                    <span class="th-qty">Harga Satuan</span>
                    <span>Jumlah</span>
                    <span class="th-sub">Subtotal</span>
                    <span></span>
                </div>
                <?php foreach ($keranjang as $item): ?>
                <div class="keranjang-row">
                    <div class="item-info">
                        <div class="item-emoji" style="background:<?= $item['warna'] ?>33"><?= $item['emoji'] ?></div>
                        <div>
                            <div class="item-nama"><?= htmlspecialchars($item['nama']) ?></div>
                            <div class="item-merek"><?= formatRupiah($item['harga']) ?> / pcs</div>
                        </div>
                    </div>
                    <div class="item-price"><?= formatRupiah($item['harga']) ?></div>
                    <div class="qty-control">
                        <form method="POST" action="includes/keranjang.php" style="display:inline">
                            <input type="hidden" name="aksi" value="kurangi">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="redirect" value="keranjang.php">
                            <button type="submit" class="qty-btn">−</button>
                        </form>
                        <span class="qty-val"><?= $item['qty'] ?></span>
                        <form method="POST" action="includes/keranjang.php" style="display:inline">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="redirect" value="keranjang.php">
                            <button type="submit" class="qty-btn">+</button>
                        </form>
                    </div>
                    <div class="subtotal"><?= formatRupiah($item['harga'] * $item['qty']) ?></div>
                    <form method="POST" action="includes/keranjang.php">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <input type="hidden" name="redirect" value="keranjang.php">
                        <button type="submit" class="hapus-btn" title="Hapus">✕</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:1rem; text-align:right">
                <form method="POST" action="includes/keranjang.php" onsubmit="return confirm('Kosongkan keranjang?')">
                    <input type="hidden" name="aksi" value="kosongkan">
                    <input type="hidden" name="redirect" value="keranjang.php">
                    <button type="submit" style="background:none;border:none;cursor:pointer;font-size:.8rem;color:var(--muted);text-decoration:underline;">Kosongkan Keranjang</button>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <!-- RINGKASAN ORDER -->
        <?php if (!empty($keranjang)): ?>
        <div class="ringkasan">
            <h3>Ringkasan Pesanan</h3>
            <div class="ringkasan-row"><span>Subtotal (<?= totalKeranjang() ?> item)</span><span><?= formatRupiah($total) ?></span></div>
            <div class="ringkasan-row <?= $ongkir === 0 ? 'gratis' : 'ongkir' ?>">
                <span>Ongkos Kirim</span>
                <span><?= $ongkir === 0 ? '✓ GRATIS' : formatRupiah($ongkir) ?></span>
            </div>
            <hr class="ringkasan-divider">
            <div class="ringkasan-total"><span>Total</span><span><?= formatRupiah($grand_total) ?></span></div>
            <button class="checkout-btn" onclick="alert('Fitur checkout akan segera tersedia!')">Lanjut ke Pembayaran →</button>
            <a href="produk.php" class="lanjut-belanja">← Lanjut Belanja</a>

            <div class="promo-input">
                <input type="text" placeholder="Kode promo...">
                <button onclick="alert('Kode tidak valid')">Pakai</button>
            </div>

            <?php if ($total < 300000): ?>
            <div class="free-shipping-bar">
                Tambah <strong><?= formatRupiah(300000 - $total) ?></strong> lagi untuk gratis ongkir!
            </div>
            <?php else: ?>
            <div class="free-shipping-bar" style="color:#2e7d32">
                🎉 Kamu mendapat <strong>gratis ongkir</strong>!
            </div>
            <?php endif; ?>

            <div class="garansi-strip">
                <div class="garansi-item"><div class="icon-g">🔒</div>Transaksi Aman</div>
                <div class="garansi-item"><div class="icon-g">↩️</div>Retur 30 Hari</div>
                <div class="garansi-item"><div class="icon-g">🚚</div>Kirim Cepat</div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
