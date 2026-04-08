<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';

$page_title = 'Beranda';
include 'includes/header.php';

// Ambil 8 produk untuk ditampilkan di beranda
$produk_unggulan = array_slice($produk, 0, 8);
?>

<style>
/* ── HERO ── */
.hero {
    min-height:100vh; display:grid; grid-template-columns:1fr 1fr; padding-top:80px; overflow:hidden;
}
.hero-text {
    display:flex; flex-direction:column; justify-content:center;
    padding:6rem 4rem 6rem 5rem;
}
.hero-tag {
    font-size:.73rem; letter-spacing:.25em; text-transform:uppercase;
    color:var(--accent); font-weight:500; margin-bottom:1.4rem;
    display:flex; align-items:center; gap:.8rem;
}
.hero-tag::before { content:''; width:38px; height:1px; background:var(--accent); }
.hero h1 {
    font-family:'Playfair Display',serif;
    font-size:clamp(3rem,5.5vw,5.2rem);
    font-weight:900; line-height:1.06; margin-bottom:1.4rem;
}
.hero h1 em { font-style:italic; color:var(--accent); }
.hero-desc { font-size:.97rem; line-height:1.75; color:var(--muted); max-width:420px; margin-bottom:2.5rem; font-weight:300; }
.hero-cta { display:flex; gap:1rem; align-items:center; flex-wrap:wrap; }
.hero-visual {
    background:var(--dark); position:relative; overflow:hidden;
    display:flex; align-items:center; justify-content:center;
    min-height:500px;
}
.hero-bg {
    width:100%; height:100%; position:absolute; inset:0;
    background:linear-gradient(135deg,#2a1f15 0%,#1a1612 50%,#0f0c09 100%);
    display:flex; align-items:center; justify-content:center;
    font-size:10rem; opacity:.15;
}
.hero-emoji-main {
    font-size:9rem; position:relative; z-index:2;
    animation: float 4s ease-in-out infinite;
}
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-18px)} }
.hero-badge {
    position:absolute; bottom:2.5rem; right:2.5rem;
    width:108px; height:108px;
    border:1px solid rgba(200,149,108,.4); border-radius:50%;
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    color:var(--accent); font-size:.62rem; letter-spacing:.14em;
    text-transform:uppercase; text-align:center; line-height:1.6;
    animation:spin 20s linear infinite;
}
.hero-badge .big { font-family:'Playfair Display',serif; font-size:1.4rem; font-weight:700; letter-spacing:0; }
@keyframes spin { to { transform:rotate(360deg); } }
.hero-stat-strip {
    position:absolute; bottom:0; left:0; right:0;
    background:rgba(200,149,108,.1); border-top:1px solid rgba(200,149,108,.2);
    padding:1rem 2rem; display:flex; justify-content:space-around;
}
.stat { text-align:center; color:var(--cream); }
.stat .num { font-family:'Playfair Display',serif; font-size:1.35rem; font-weight:700; }
.stat .lbl { font-size:.62rem; letter-spacing:.1em; text-transform:uppercase; opacity:.5; }

/* ── KATEGORI ── */
.cat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.4rem; }
.cat-card {
    aspect-ratio:3/4; position:relative; overflow:hidden; cursor:pointer;
    transition:transform .3s;
}
.cat-card:hover { transform:translateY(-4px); }
.cat-bg {
    width:100%; height:100%; display:flex; align-items:center; justify-content:center;
    font-size:4rem; transition:transform .5s;
}
.cat-card:hover .cat-bg { transform:scale(1.06); }
.cat-card:nth-child(1) .cat-bg { background:linear-gradient(160deg,#8b5e3c,#c8956c); }
.cat-card:nth-child(2) .cat-bg { background:linear-gradient(160deg,#2c3e50,#4a6274); }
.cat-card:nth-child(3) .cat-bg { background:linear-gradient(160deg,#3d3d3d,#6b6b6b); }
.cat-card:nth-child(4) .cat-bg { background:linear-gradient(160deg,#2d4a3e,#5a8a76); }
.cat-label {
    position:absolute; bottom:0; left:0; right:0;
    padding:2rem 1.4rem 1.4rem;
    background:linear-gradient(to top,rgba(0,0,0,.72),transparent);
    color:#fff;
}
.cat-label h3 { font-family:'Playfair Display',serif; font-size:1.15rem; font-weight:700; }
.cat-label p { font-size:.72rem; opacity:.7; margin-top:.2rem; }

/* ── PRODUK GRID ── */
.products-section { background:var(--card-bg); }
.products-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:2.5rem; flex-wrap:wrap; gap:1rem; }
.product-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.8rem; }
.product-card { background:#fff; cursor:pointer; transition:all .3s; position:relative; overflow:hidden; }
.product-card:hover { transform:translateY(-6px); box-shadow:0 20px 55px rgba(0,0,0,.12); }
.product-img {
    aspect-ratio:3/4; display:flex; align-items:center; justify-content:center;
    font-size:4.5rem; position:relative; overflow:hidden;
}
.product-badge {
    position:absolute; top:.9rem; left:.9rem;
    background:var(--accent); color:#fff;
    font-size:.62rem; letter-spacing:.1em; text-transform:uppercase;
    padding:.28rem .65rem; font-weight:700;
}
.product-overlay {
    position:absolute; inset:0; background:rgba(0,0,0,.04);
    display:flex; align-items:center; justify-content:center;
    opacity:0; transition:opacity .3s;
}
.product-card:hover .product-overlay { opacity:1; }
.quick-add {
    background:var(--dark); color:var(--cream); border:none;
    padding:.65rem 1.4rem; font-family:'DM Sans',sans-serif;
    font-size:.75rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600;
    cursor:pointer; transition:background .2s;
}
.quick-add:hover { background:var(--accent); }
.product-info { padding:1.1rem; }
.product-brand { font-size:.68rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.25rem; }
.product-name { font-family:'Playfair Display',serif; font-size:.98rem; font-weight:600; margin-bottom:.55rem; }
.product-price-row { display:flex; align-items:center; justify-content:space-between; }
.product-price { font-weight:700; font-size:.97rem; }
.product-old { font-size:.78rem; color:var(--muted); text-decoration:line-through; margin-left:.4rem; }
.product-rating { font-size:.72rem; color:var(--accent); }
.diskon-badge { background:#e8f5e9; color:#2e7d32; font-size:.68rem; font-weight:700; padding:.2rem .5rem; margin-left:.4rem; }

/* ── PROMO BANNER ── */
.promo-banner {
    background:var(--dark); padding:5rem;
    display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;
    position:relative; overflow:hidden;
}
.promo-banner::before {
    content:'SALE'; position:absolute;
    font-family:'Playfair Display',serif; font-size:18rem; font-weight:900;
    color:rgba(255,255,255,.03); right:-2rem; top:50%; transform:translateY(-50%); line-height:1;
}
.promo-text { color:var(--cream); }
.promo-tag { color:var(--accent); font-size:.72rem; letter-spacing:.2em; text-transform:uppercase; margin-bottom:.9rem; }
.promo-text h2 { font-family:'Playfair Display',serif; font-size:3.2rem; font-weight:900; line-height:1.1; margin-bottom:1.4rem; }
.promo-text h2 span { color:var(--accent); }
.promo-text p { color:rgba(245,240,232,.6); font-size:.92rem; line-height:1.75; max-width:400px; font-weight:300; margin-bottom:2rem; }
.promo-visual {
    display:flex; align-items:center; justify-content:center;
    height:300px; font-size:8rem;
    background:rgba(255,255,255,.04); border:1px solid var(--border);
    animation:float 4s ease-in-out infinite;
}

/* ── TESTIMONI ── */
.testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.8rem; }
.testi-card { background:var(--card-bg); padding:1.8rem; border-left:3px solid var(--accent); position:relative; }
.testi-card::before {
    content:'"'; font-family:'Playfair Display',serif; font-size:5rem;
    color:var(--accent); opacity:.18; position:absolute; top:.5rem; left:.9rem; line-height:1;
}
.testi-text { font-size:.88rem; line-height:1.75; font-weight:300; margin-bottom:1.4rem; }
.testi-author { display:flex; align-items:center; gap:.8rem; }
.testi-avatar { width:38px; height:38px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-family:'Playfair Display',serif; font-size:.95rem; }
.testi-name { font-weight:600; font-size:.83rem; }
.testi-stars { color:var(--accent); font-size:.72rem; }

/* ── NEWSLETTER ── */
.newsletter { background:linear-gradient(135deg,#c8956c,#8b5e3c); padding:5rem; text-align:center; color:#fff; }
.newsletter h2 { font-family:'Playfair Display',serif; font-size:2.4rem; font-weight:900; margin-bottom:.7rem; }
.newsletter p { opacity:.85; font-weight:300; margin-bottom:2.2rem; }
.newsletter-form { display:flex; max-width:460px; margin:0 auto; }
.newsletter-form input { flex:1; padding:.95rem 1.5rem; border:none; font-family:'DM Sans',sans-serif; font-size:.88rem; outline:none; }
.newsletter-form button { padding:.95rem 1.8rem; background:var(--dark); color:var(--cream); border:none; font-family:'DM Sans',sans-serif; font-size:.78rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600; cursor:pointer; transition:background .2s; white-space:nowrap; }
.newsletter-form button:hover { background:#333; }

@media(max-width:768px){
    .hero { grid-template-columns:1fr; }
    .hero-visual { height:280px; }
    .hero-text { padding:3rem 1.2rem; }
    .cat-grid, .product-grid { grid-template-columns:repeat(2,1fr); gap:.9rem; }
    .promo-banner { grid-template-columns:1fr; padding:2.5rem 1.2rem; }
    .testi-grid { grid-template-columns:1fr; }
    .newsletter { padding:3rem 1.2rem; }
    .newsletter-form { flex-direction:column; }
}
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <div class="hero-tag">Koleksi Musim Ini</div>
        <h1>Gaya yang <em>Bicara</em> Sendiri</h1>
        <p class="hero-desc">Temukan koleksi pakaian premium kami — dirancang untuk mereka yang menghargai kualitas, kenyamanan, dan keindahan dalam setiap detail.</p>
        <div class="hero-cta">
            <a href="produk.php" class="btn-primary">Belanja Sekarang</a>
            <a href="produk.php" class="btn-outline">Lihat Koleksi</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-bg">👗</div>
        <div class="hero-emoji-main">👗</div>
        <div class="hero-badge">
            <span class="big">NEW</span>
            <span>Koleksi<br>2025</span>
        </div>
        <div class="hero-stat-strip">
            <div class="stat"><div class="num"><?= count($produk) ?>+</div><div class="lbl">Produk</div></div>
            <div class="stat"><div class="num">12K+</div><div class="lbl">Pelanggan</div></div>
            <div class="stat"><div class="num">4.9★</div><div class="lbl">Rating</div></div>
        </div>
    </div>
</section>

<!-- KATEGORI -->
<section class="section fade-up">
    <div class="section-title">Belanja per Kategori</div>
    <div class="section-sub">Pilih gaya yang sesuai dengan kepribadianmu</div>
    <div class="cat-grid">
        <?php foreach ($kategori_list as $kat): ?>
        <a href="produk.php?kategori=<?= $kat['slug'] ?>" class="cat-card">
            <div class="cat-bg"><?= $kat['emoji'] ?></div>
            <div class="cat-label">
                <h3><?= htmlspecialchars($kat['nama']) ?></h3>
                <p><?= htmlspecialchars($kat['deskripsi']) ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- PRODUK UNGGULAN -->
<section class="section products-section fade-up">
    <div class="products-header">
        <div>
            <div class="section-title">Produk Unggulan</div>
            <div class="section-sub">Pilihan terbaik minggu ini</div>
        </div>
        <a href="produk.php" class="btn-outline">Lihat Semua →</a>
    </div>
    <div class="product-grid">
        <?php foreach ($produk_unggulan as $p): ?>
        <div class="product-card">
            <div class="product-img" style="background:linear-gradient(135deg,<?= $p['warna'] ?>,<?= $p['warna'] ?>aa)">
                <?= $p['emoji'] ?>
                <?php if ($p['badge']): ?>
                    <div class="product-badge"><?= htmlspecialchars($p['badge']) ?></div>
                <?php endif; ?>
                <div class="product-overlay">
                    <form method="POST" action="includes/keranjang.php">
                        <input type="hidden" name="aksi" value="tambah">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="redirect" value="index.php">
                        <button type="submit" class="quick-add">+ Keranjang</button>
                    </form>
                </div>
            </div>
            <div class="product-info">
                <div class="product-brand"><?= htmlspecialchars($p['merek']) ?></div>
                <div class="product-name"><?= htmlspecialchars($p['nama']) ?></div>
                <div class="product-price-row">
                    <div>
                        <span class="product-price"><?= formatRupiah($p['harga']) ?></span>
                        <?php if ($p['harga_lama']): ?>
                            <span class="product-old"><?= formatRupiah($p['harga_lama']) ?></span>
                            <span class="diskon-badge">-<?= hitungDiskon($p['harga'], $p['harga_lama']) ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-rating"><?= renderBintang($p['rating']) ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PROMO BANNER -->
<section class="promo-banner fade-up">
    <div class="promo-text">
        <div class="promo-tag">Penawaran Terbatas</div>
        <h2>Diskon <span>50%</span><br>Koleksi Premium</h2>
        <p>Jangan lewatkan kesempatan emas ini. Dapatkan pakaian premium pilihan dengan harga spesial hanya untuk hari ini.</p>
        <a href="promo.php" class="btn-primary">Klaim Sekarang →</a>
    </div>
    <div class="promo-visual">🎁</div>
</section>

<!-- TESTIMONI -->
<section class="section fade-up">
    <div class="section-title">Kata Mereka</div>
    <div class="section-sub">Ribuan pelanggan puas berbicara</div>
    <div class="testi-grid">
        <?php
        $testimonial = [
            ['nama'=>'Anisa Rahma', 'inisial'=>'A', 'bintang'=>5, 'teks'=>'Kualitas baju dari TESTIS benar-benar luar biasa. Bahannya nyaman dipakai seharian, dan desainnya selalu mengikuti tren. Sudah berlangganan lebih dari 2 tahun!'],
            ['nama'=>'Budi Santoso', 'inisial'=>'B', 'bintang'=>5, 'teks'=>'Pengiriman super cepat dan packaging sangat rapi. Baju yang datang persis seperti foto, bahkan lebih bagus! Harga juga sepadan dengan kualitas.'],
            ['nama'=>'Citra Dewi',   'inisial'=>'C', 'bintang'=>5, 'teks'=>'Customer service yang responsif. Saat ada masalah dengan ukuran, mereka langsung bantu proses tukar. Pasti belanja lagi di sini!'],
        ];
        foreach ($testimonial as $t):
        ?>
        <div class="testi-card">
            <p class="testi-text"><?= htmlspecialchars($t['teks']) ?></p>
            <div class="testi-author">
                <div class="testi-avatar"><?= $t['inisial'] ?></div>
                <div>
                    <div class="testi-name"><?= htmlspecialchars($t['nama']) ?></div>
                    <div class="testi-stars"><?= str_repeat('★', $t['bintang']) ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter">
    <h2>Dapatkan Penawaran Eksklusif</h2>
    <p>Daftar newsletter kami dan nikmati diskon 10% untuk pembelian pertamamu</p>
    <form class="newsletter-form" onsubmit="handleNewsletter(event)">
        <input type="email" placeholder="Masukkan email kamu..." required>
        <button type="submit">Daftar Sekarang</button>
    </form>
</section>

<script>
function handleNewsletter(e){
    e.preventDefault();
    const t = document.createElement('div');
    t.className = 'toast show';
    t.textContent = '🎉 Terima kasih! Cek email kamu ya.';
    document.body.appendChild(t);
    setTimeout(()=>t.classList.remove('show'), 3000);
    e.target.reset();
}
</script>

<?php include 'includes/footer.php'; ?>
