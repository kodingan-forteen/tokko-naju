<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title ?? TOKO_NAMA) ?> — <?= TOKO_NAMA ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --cream: #f5f0e8;
    --dark: #1a1612;
    --accent: #c8956c;
    --accent2: #8b5e3c;
    --muted: #8a8070;
    --white: #ffffff;
    --card-bg: #faf7f2;
    --border: rgba(200,149,108,0.2);
}
* { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--cream); color:var(--dark); font-family:'DM Sans',sans-serif; overflow-x:hidden; }
a { text-decoration:none; color:inherit; }

/* ── NAVBAR ── */
nav {
    position:fixed; top:0; left:0; right:0; z-index:100;
    display:flex; align-items:center; justify-content:space-between;
    padding:1.1rem 4rem;
    background:rgba(245,240,232,0.94);
    backdrop-filter:blur(14px);
    border-bottom:1px solid var(--border);
}
.logo { font-family:'Playfair Display',serif; font-size:1.7rem; font-weight:900; letter-spacing:.12em; }
.logo span { color:var(--accent); }
.nav-links { display:flex; gap:2.2rem; list-style:none; }
.nav-links a { font-size:.82rem; letter-spacing:.1em; text-transform:uppercase; font-weight:500; transition:color .2s; }
.nav-links a:hover, .nav-links a.active { color:var(--accent); }
.nav-actions { display:flex; align-items:center; gap:1rem; }
.nav-actions a, .nav-actions button {
    background:none; border:none; cursor:pointer; font-size:1.15rem;
    color:var(--dark); transition:color .2s; position:relative; display:flex;
}
.nav-actions a:hover, .nav-actions button:hover { color:var(--accent); }
.badge {
    position:absolute; top:-6px; right:-8px;
    background:var(--accent); color:#fff;
    font-size:.58rem; font-weight:700;
    width:16px; height:16px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-family:'DM Sans',sans-serif;
}
/* ── BUTTONS ── */
.btn-primary {
    background:var(--dark); color:var(--cream); border:none;
    padding:.85rem 2.2rem; font-family:'DM Sans',sans-serif;
    font-size:.82rem; letter-spacing:.12em; text-transform:uppercase; font-weight:600;
    cursor:pointer; transition:all .3s; display:inline-block;
}
.btn-primary:hover { background:var(--accent); transform:translateY(-2px); }
.btn-outline {
    background:none; color:var(--dark); border:1.5px solid var(--dark);
    padding:.85rem 2.2rem; font-family:'DM Sans',sans-serif;
    font-size:.82rem; letter-spacing:.12em; text-transform:uppercase; font-weight:500;
    cursor:pointer; transition:all .3s; display:inline-block;
}
.btn-outline:hover { border-color:var(--accent); color:var(--accent); transform:translateY(-2px); }
/* ── SECTION ── */
.section { padding:5.5rem 5rem; }
.section-title { font-family:'Playfair Display',serif; font-size:clamp(1.8rem,3.5vw,2.8rem); font-weight:700; margin-bottom:.4rem; }
.section-sub { color:var(--muted); font-size:.88rem; font-weight:300; margin-bottom:2.5rem; }
/* ── TOAST ── */
.toast {
    position:fixed; bottom:2rem; left:50%;
    transform:translateX(-50%) translateY(100px);
    background:var(--dark); color:var(--cream);
    padding:.75rem 2rem; font-size:.83rem; letter-spacing:.05em;
    z-index:400; transition:transform .35s; pointer-events:none;
    white-space:nowrap;
}
.toast.show { transform:translateX(-50%) translateY(0); }
/* ── FADE UP ── */
.fade-up { opacity:0; transform:translateY(28px); transition:opacity .6s,transform .6s; }
.fade-up.visible { opacity:1; transform:translateY(0); }
/* ── RESPONSIVE ── */
@media(max-width:768px){
    nav { padding:1rem 1.2rem; }
    .nav-links { display:none; }
    .section { padding:3.5rem 1.2rem; }
}
</style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">TES<span>TIS</span></a>
    <ul class="nav-links">
        <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="produk.php" class="<?= basename($_SERVER['PHP_SELF']) === 'produk.php' ? 'active' : '' ?>">Koleksi</a></li>
        <li><a href="promo.php" class="<?= basename($_SERVER['PHP_SELF']) === 'promo.php' ? 'active' : '' ?>">Promo</a></li>
        <li><a href="tentang.php" class="<?= basename($_SERVER['PHP_SELF']) === 'tentang.php' ? 'active' : '' ?>">Tentang</a></li>
        <li><a href="kontak.php" class="<?= basename($_SERVER['PHP_SELF']) === 'kontak.php' ? 'active' : '' ?>">Kontak</a></li>
    </ul>
    <div class="nav-actions">
        <a href="produk.php" title="Cari">🔍</a>
        <a href="keranjang.php" title="Keranjang">
            🛒
            <?php if (totalKeranjang() > 0): ?>
            <span class="badge"><?= totalKeranjang() ?></span>
            <?php endif; ?>
        </a>
    </div>
</nav>

<!-- Flash message -->
<?php if (!empty($_SESSION['flash'])): ?>
<div class="toast show" id="flash-toast"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); ?>
<script>setTimeout(()=>document.getElementById('flash-toast')?.classList.remove('show'), 2800)</script>
<?php endif; ?>
