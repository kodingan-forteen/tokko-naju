<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';

// Filter berdasarkan kategori & pencarian
$filter_kat  = $_GET['kategori'] ?? '';
$filter_cari = trim($_GET['cari'] ?? '');
$sort        = $_GET['sort'] ?? 'default';

$produk_tampil = $produk;

if ($filter_kat) {
    $produk_tampil = array_filter($produk_tampil, fn($p) => $p['kategori'] === $filter_kat);
}
if ($filter_cari) {
    $produk_tampil = array_filter($produk_tampil, fn($p) =>
        stripos($p['nama'], $filter_cari) !== false ||
        stripos($p['merek'], $filter_cari) !== false
    );
}
usort($produk_tampil, function($a, $b) use ($sort) {
    return match($sort) {
        'harga_asc'  => $a['harga'] - $b['harga'],
        'harga_desc' => $b['harga'] - $a['harga'],
        'rating'     => ($b['rating'] <=> $a['rating']),
        default      => 0,
    };
});

$page_title = 'Koleksi';
include 'includes/header.php';
?>

<style>
.page-hero {
    padding:8rem 5rem 3rem;
    background:linear-gradient(to bottom, var(--dark) 0%, var(--cream) 100%);
    text-align:center;
}
.page-hero h1 { font-family:'Playfair Display',serif; font-size:clamp(2.4rem,5vw,4rem); font-weight:900; color:var(--cream); margin-bottom:.5rem; }
.page-hero p { color:rgba(245,240,232,.6); font-weight:300; }

.koleksi-layout { display:grid; grid-template-columns:260px 1fr; gap:2.5rem; padding:3rem 5rem 5rem; }

/* SIDEBAR FILTER */
.filter-sidebar { position:sticky; top:100px; align-self:start; }
.filter-box { background:var(--card-bg); padding:1.5rem; margin-bottom:1.2rem; }
.filter-box h4 { font-size:.75rem; letter-spacing:.15em; text-transform:uppercase; font-weight:600; margin-bottom:1rem; color:var(--dark); }
.filter-box ul { list-style:none; }
.filter-box ul li { margin-bottom:.45rem; }
.filter-box ul li a { font-size:.85rem; color:var(--muted); transition:color .2s; font-weight:300; display:flex; justify-content:space-between; }
.filter-box ul li a:hover, .filter-box ul li a.active { color:var(--accent); font-weight:500; }
.filter-box ul li a span { background:var(--cream); padding:.1rem .5rem; font-size:.7rem; }
.search-input {
    width:100%; padding:.7rem 1rem; border:1px solid var(--border);
    background:var(--cream); font-family:'DM Sans',sans-serif; font-size:.85rem;
    outline:none; transition:border-color .2s;
}
.search-input:focus { border-color:var(--accent); }
.search-form { display:flex; }
.search-btn { padding:.7rem 1rem; background:var(--dark); color:var(--cream); border:none; cursor:pointer; font-size:.85rem; transition:background .2s; }
.search-btn:hover { background:var(--accent); }

/* PRODUK AREA */
.produk-toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.8rem; flex-wrap:wrap; gap:.8rem; }
.result-count { font-size:.83rem; color:var(--muted); }
.result-count strong { color:var(--dark); }
.sort-select {
    padding:.5rem 1rem; border:1px solid var(--border); background:var(--cream);
    font-family:'DM Sans',sans-serif; font-size:.82rem; outline:none; cursor:pointer;
}
.product-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.6rem; }
.product-card { background:#fff; transition:all .3s; position:relative; overflow:hidden; }
.product-card:hover { transform:translateY(-5px); box-shadow:0 18px 50px rgba(0,0,0,.11); }
.product-img { aspect-ratio:3/4; display:flex; align-items:center; justify-content:center; font-size:4.5rem; position:relative; overflow:hidden; }
.product-badge { position:absolute; top:.9rem; left:.9rem; background:var(--accent); color:#fff; font-size:.62rem; letter-spacing:.1em; text-transform:uppercase; padding:.28rem .65rem; font-weight:700; }
.product-overlay { position:absolute; inset:0; background:rgba(0,0,0,.05); display:flex; align-items:center; justify-content:center; opacity:0; transition:opacity .3s; }
.product-card:hover .product-overlay { opacity:1; }
.quick-add { background:var(--dark); color:var(--cream); border:none; padding:.65rem 1.4rem; font-family:'DM Sans',sans-serif; font-size:.75rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600; cursor:pointer; transition:background .2s; }
.quick-add:hover { background:var(--accent); }
.product-info { padding:1rem; }
.product-brand { font-size:.67rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.2rem; }
.product-name { font-family:'Playfair Display',serif; font-size:.95rem; font-weight:600; margin-bottom:.5rem; }
.product-price-row { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.3rem; }
.product-price { font-weight:700; font-size:.95rem; }
.product-old { font-size:.76rem; color:var(--muted); text-decoration:line-through; margin-left:.35rem; }
.product-rating { font-size:.7rem; color:var(--accent); }
.diskon-pill { background:#fff5f0; color:var(--accent2); font-size:.65rem; font-weight:700; padding:.18rem .45rem; margin-left:.3rem; border:1px solid rgba(200,149,108,.25); }
.empty-state { grid-column:1/-1; text-align:center; padding:4rem; color:var(--muted); }
.empty-state .icon { font-size:4rem; margin-bottom:1rem; }

@media(max-width:900px){ .koleksi-layout { grid-template-columns:1fr; padding:2rem 1.2rem; } .product-grid { grid-template-columns:repeat(2,1fr); } .filter-sidebar { position:static; } }
@media(max-width:500px){ .product-grid { grid-template-columns:repeat(2,1fr); gap:.7rem; } }
</style>

<div class="page-hero">
    <h1>Koleksi Kami</h1>
    <p>Temukan pakaian impianmu dari ratusan pilihan terbaik</p>
</div>

<div class="koleksi-layout">
    <!-- SIDEBAR -->
    <aside class="filter-sidebar">
        <div class="filter-box">
            <h4>Cari Produk</h4>
            <form class="search-form" method="GET">
                <input type="text" name="cari" class="search-input" placeholder="Nama produk..." value="<?= htmlspecialchars($filter_cari) ?>">
                <?php if ($filter_kat): ?>
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($filter_kat) ?>">
                <?php endif; ?>
                <button type="submit" class="search-btn">🔍</button>
            </form>
        </div>
        <div class="filter-box">
            <h4>Kategori</h4>
            <ul>
                <li><a href="produk.php<?= $filter_cari ? '?cari='.urlencode($filter_cari) : '' ?>" class="<?= !$filter_kat ? 'active' : '' ?>">
                    Semua <span><?= count($produk) ?></span>
                </a></li>
                <?php foreach ($kategori_list as $kat):
                    $jml = count(array_filter($produk, fn($p) => $p['kategori'] === $kat['slug']));
                ?>
                <li><a href="?kategori=<?= $kat['slug'] ?><?= $filter_cari ? '&cari='.urlencode($filter_cari) : '' ?>"
                       class="<?= $filter_kat === $kat['slug'] ? 'active' : '' ?>">
                    <?= $kat['emoji'] ?> <?= htmlspecialchars($kat['nama']) ?>
                    <span><?= $jml ?></span>
                </a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="filter-box">
            <h4>Filter Cepat</h4>
            <ul>
                <li><a href="?<?= http_build_query(array_merge($_GET, ['badge' => 'Diskon'])) ?>">🏷 Produk Diskon</a></li>
                <li><a href="?<?= http_build_query(array_merge($_GET, ['badge' => 'Baru'])) ?>">✨ Produk Baru</a></li>
                <li><a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'rating'])) ?>">⭐ Rating Tertinggi</a></li>
                <li><a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'harga_asc'])) ?>">💰 Harga Termurah</a></li>
            </ul>
        </div>
    </aside>

    <!-- PRODUK -->
    <main>
        <div class="produk-toolbar">
            <div class="result-count">
                Menampilkan <strong><?= count($produk_tampil) ?></strong> produk
                <?php if ($filter_kat): ?> dalam <strong><?= htmlspecialchars($filter_kat) ?></strong><?php endif; ?>
                <?php if ($filter_cari): ?> untuk "<strong><?= htmlspecialchars($filter_cari) ?></strong>"<?php endif; ?>
            </div>
            <form method="GET">
                <?php if ($filter_kat): ?><input type="hidden" name="kategori" value="<?= htmlspecialchars($filter_kat) ?>"><?php endif; ?>
                <?php if ($filter_cari): ?><input type="hidden" name="cari" value="<?= htmlspecialchars($filter_cari) ?>"><?php endif; ?>
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="default"  <?= $sort==='default'     ? 'selected':'' ?>>Urutan Default</option>
                    <option value="harga_asc"<?= $sort==='harga_asc'  ? 'selected':'' ?>>Harga: Terendah</option>
                    <option value="harga_desc"<?=$sort==='harga_desc' ? 'selected':'' ?>>Harga: Tertinggi</option>
                    <option value="rating"   <?= $sort==='rating'     ? 'selected':'' ?>>Rating Tertinggi</option>
                </select>
            </form>
        </div>

        <div class="product-grid">
            <?php if (empty($produk_tampil)): ?>
            <div class="empty-state">
                <div class="icon">🔍</div>
                <p>Produk tidak ditemukan. Coba kata kunci lain.</p><br>
                <a href="produk.php" class="btn-outline">Lihat Semua Produk</a>
            </div>
            <?php else: ?>
            <?php foreach ($produk_tampil as $p): ?>
            <div class="product-card">
                <div class="product-img" style="background:linear-gradient(135deg,<?= $p['warna'] ?>,<?= $p['warna'] ?>99)">
                    <?= $p['emoji'] ?>
                    <?php if ($p['badge']): ?>
                        <div class="product-badge"><?= htmlspecialchars($p['badge']) ?></div>
                    <?php endif; ?>
                    <div class="product-overlay">
                        <form method="POST" action="includes/keranjang.php">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="redirect" value="produk.php<?= $_SERVER['QUERY_STRING'] ? '?'.$_SERVER['QUERY_STRING'] : '' ?>">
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
                                <span class="diskon-pill">-<?= hitungDiskon($p['harga'], $p['harga_lama']) ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-rating"><?= renderBintang($p['rating']) ?> <?= $p['rating'] ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
