<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';

$page_title = 'Promo & Diskon';

// Filter hanya produk diskon
$produk_diskon = array_filter($produk, fn($p) => $p['harga_lama'] !== null);
usort($produk_diskon, fn($a,$b) => hitungDiskon($b['harga'],$b['harga_lama']) <=> hitungDiskon($a['harga'],$a['harga_lama']));

include 'includes/header.php';
?>

<style>
.promo-hero {
    padding:8rem 5rem 4rem; background:var(--dark); text-align:center; color:var(--cream);
    position:relative; overflow:hidden;
}
.promo-hero::before {
    content:'50%'; position:absolute; font-family:'Playfair Display',serif;
    font-size:20rem; font-weight:900; color:rgba(200,149,108,.06);
    top:50%; left:50%; transform:translate(-50%,-50%); white-space:nowrap;
}
.promo-hero .tag { color:var(--accent); font-size:.75rem; letter-spacing:.25em; text-transform:uppercase; margin-bottom:1rem; }
.promo-hero h1 { font-family:'Playfair Display',serif; font-size:clamp(2.5rem,5vw,4rem); font-weight:900; margin-bottom:.8rem; }
.promo-hero h1 span { color:var(--accent); }
.promo-hero p { color:rgba(245,240,232,.65); font-weight:300; max-width:500px; margin:0 auto 2rem; }
.countdown { display:flex; gap:1.5rem; justify-content:center; margin-top:2rem; }
.count-item { text-align:center; }
.count-item .num { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:900; display:block; background:rgba(200,149,108,.15); border:1px solid var(--border); padding:.5rem 1.2rem; min-width:70px; }
.count-item .lbl { font-size:.68rem; letter-spacing:.15em; text-transform:uppercase; opacity:.5; margin-top:.4rem; display:block; }

.promo-section { padding:4rem 5rem; }
.promo-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.8rem; }
.product-card { background:#fff; position:relative; overflow:hidden; transition:all .3s; }
.product-card:hover { transform:translateY(-5px); box-shadow:0 18px 50px rgba(0,0,0,.12); }
.product-img { aspect-ratio:3/4; display:flex; align-items:center; justify-content:center; font-size:4.5rem; position:relative; overflow:hidden; }
.diskon-splash {
    position:absolute; top:.8rem; right:.8rem;
    background:var(--accent); color:#fff;
    width:52px; height:52px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:.75rem; font-weight:700; text-align:center; line-height:1.2;
    flex-direction:column;
}
.product-overlay { position:absolute; inset:0; background:rgba(0,0,0,.05); display:flex; align-items:center; justify-content:center; opacity:0; transition:opacity .3s; }
.product-card:hover .product-overlay { opacity:1; }
.quick-add { background:var(--dark); color:var(--cream); border:none; padding:.65rem 1.4rem; font-family:'DM Sans',sans-serif; font-size:.75rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600; cursor:pointer; transition:background .2s; }
.quick-add:hover { background:var(--accent); }
.product-info { padding:1.1rem; }
.product-brand { font-size:.67rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.2rem; }
.product-name { font-family:'Playfair Display',serif; font-size:.95rem; font-weight:600; margin-bottom:.5rem; }
.price-block { display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; }
.price-new { font-weight:700; font-size:1rem; color:var(--accent2); }
.price-old { font-size:.78rem; color:var(--muted); text-decoration:line-through; }
.price-save { font-size:.72rem; background:#fff5f0; color:var(--accent); padding:.15rem .4rem; font-weight:600; }

@media(max-width:768px){
    .promo-hero { padding:6rem 1.2rem 2.5rem; }
    .promo-section { padding:2.5rem 1.2rem; }
    .promo-grid { grid-template-columns:repeat(2,1fr); gap:.9rem; }
    .countdown { gap:.8rem; }
    .count-item .num { font-size:1.8rem; padding:.4rem .8rem; min-width:55px; }
}
</style>

<div class="promo-hero">
    <div class="tag">Penawaran Eksklusif</div>
    <h1>Diskon hingga <span>50%</span></h1>
    <p>Hemat lebih banyak dengan koleksi promo pilihan. Terbatas selama persediaan masih ada!</p>
    <a href="#produk-promo" class="btn-primary">Lihat Promo →</a>
    <div class="countdown" id="countdown">
        <div class="count-item"><span class="num" id="c-jam">00</span><span class="lbl">Jam</span></div>
        <div class="count-item"><span class="num" id="c-menit">00</span><span class="lbl">Menit</span></div>
        <div class="count-item"><span class="num" id="c-detik">00</span><span class="lbl">Detik</span></div>
    </div>
</div>

<section class="promo-section" id="produk-promo">
    <div class="section-title">Produk dengan Diskon</div>
    <div class="section-sub"><?= count($produk_diskon) ?> produk sedang promo — jangan sampai kehabisan!</div>
    <div class="promo-grid">
        <?php foreach ($produk_diskon as $p):
            $pct = hitungDiskon($p['harga'], $p['harga_lama']);
            $hemat = $p['harga_lama'] - $p['harga'];
        ?>
        <div class="product-card">
            <div class="product-img" style="background:linear-gradient(135deg,<?= $p['warna'] ?>,<?= $p['warna'] ?>99)">
                <?= $p['emoji'] ?>
                <div class="diskon-splash">-<?= $pct ?>%</div>
                <div class="product-overlay">
                    <form method="POST" action="includes/keranjang.php">
                        <input type="hidden" name="aksi" value="tambah">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="redirect" value="promo.php">
                        <button type="submit" class="quick-add">+ Keranjang</button>
                    </form>
                </div>
            </div>
            <div class="product-info">
                <div class="product-brand"><?= htmlspecialchars($p['merek']) ?></div>
                <div class="product-name"><?= htmlspecialchars($p['nama']) ?></div>
                <div class="price-block">
                    <span class="price-new"><?= formatRupiah($p['harga']) ?></span>
                    <span class="price-old"><?= formatRupiah($p['harga_lama']) ?></span>
                </div>
                <div style="margin-top:.4rem">
                    <span class="price-save">Hemat <?= formatRupiah($hemat) ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
// Countdown 24 jam dari sekarang
const target = new Date();
target.setHours(target.getHours() + 23, 59, 59);
function tick(){
    const now = new Date(), diff = target - now;
    if(diff <= 0) return;
    const j = Math.floor(diff/3600000);
    const m = Math.floor((diff%3600000)/60000);
    const s = Math.floor((diff%60000)/1000);
    document.getElementById('c-jam').textContent   = String(j).padStart(2,'0');
    document.getElementById('c-menit').textContent = String(m).padStart(2,'0');
    document.getElementById('c-detik').textContent = String(s).padStart(2,'0');
}
tick(); setInterval(tick, 1000);
</script>

<?php include 'includes/footer.php'; ?>
