<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';
$page_title = 'Tentang Kami';
include 'includes/header.php';
?>
<style>
.tentang-hero { padding:8rem 5rem 4rem; background:var(--dark); color:var(--cream); display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center; }
.tentang-hero h1 { font-family:'Playfair Display',serif; font-size:clamp(2.4rem,5vw,4rem); font-weight:900; margin-bottom:1rem; }
.tentang-hero h1 em { font-style:italic; color:var(--accent); }
.tentang-hero p { color:rgba(245,240,232,.65); font-size:.95rem; line-height:1.8; font-weight:300; }
.tentang-visual { display:flex; align-items:center; justify-content:center; height:350px; background:rgba(200,149,108,.1); border:1px solid var(--border); font-size:8rem; }
.nilai-section { padding:5rem; background:var(--card-bg); }
.nilai-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:2rem; margin-top:2.5rem; }
.nilai-card { background:#fff; padding:2rem; border-top:3px solid var(--accent); }
.nilai-icon { font-size:2.5rem; margin-bottom:1rem; }
.nilai-card h3 { font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; margin-bottom:.7rem; }
.nilai-card p { font-size:.85rem; line-height:1.7; color:var(--muted); font-weight:300; }
.team-section { padding:5rem; }
.team-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:2rem; margin-top:2.5rem; }
.team-card { text-align:center; }
.team-avatar { width:100px; height:100px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:#fff; margin:0 auto 1rem; }
.team-name { font-family:'Playfair Display',serif; font-weight:700; margin-bottom:.2rem; }
.team-role { font-size:.78rem; color:var(--muted); letter-spacing:.08em; text-transform:uppercase; }
.stats-section { padding:4rem 5rem; background:var(--dark); display:grid; grid-template-columns:repeat(4,1fr); text-align:center; }
.stat-item .num { font-family:'Playfair Display',serif; font-size:3rem; font-weight:900; color:var(--accent); display:block; }
.stat-item .lbl { font-size:.8rem; letter-spacing:.12em; text-transform:uppercase; color:rgba(245,240,232,.5); margin-top:.3rem; display:block; }
@media(max-width:768px){
    .tentang-hero { grid-template-columns:1fr; padding:5rem 1.2rem 2.5rem; }
    .tentang-visual { display:none; }
    .nilai-section,.team-section { padding:3rem 1.2rem; }
    .nilai-grid,.team-grid { grid-template-columns:repeat(2,1fr); }
    .stats-section { grid-template-columns:repeat(2,1fr); padding:3rem 1.2rem; gap:1.5rem; }
}
</style>

<div class="tentang-hero">
    <div>
        <div style="font-size:.72rem;letter-spacing:.22em;text-transform:uppercase;color:var(--accent);margin-bottom:1rem">Kisah Kami</div>
        <h1>Mode yang <em>Bermakna</em></h1>
        <p>TESTIS lahir dari keyakinan bahwa pakaian bukan sekadar penutup tubuh — ini adalah ekspresi diri, kepercayaan diri, dan cerita yang ingin kamu bagikan ke dunia.</p>
        <br>
        <p>Didirikan tahun 2020 di Surabaya, kami telah melayani lebih dari 12.000 pelanggan di seluruh Indonesia dengan koleksi yang terkurasi dengan penuh cinta.</p>
    </div>
    <div class="tentang-visual">👗</div>
</div>

<section class="nilai-section fade-up">
    <div class="section-title">Nilai-Nilai Kami</div>
    <div class="section-sub">Prinsip yang memandu setiap keputusan kami</div>
    <div class="nilai-grid">
        <div class="nilai-card"><div class="nilai-icon">✨</div><h3>Kualitas Tanpa Kompromi</h3><p>Setiap bahan dipilih dengan teliti. Setiap jahitan diperiksa dua kali. Karena kamu layak mendapatkan yang terbaik.</p></div>
        <div class="nilai-card"><div class="nilai-icon">🌿</div><h3>Berkelanjutan</h3><p>Kami berkomitmen pada praktik produksi yang ramah lingkungan, dari pemilihan bahan hingga kemasan yang dapat didaur ulang.</p></div>
        <div class="nilai-card"><div class="nilai-icon">💛</div><h3>Inklusivitas</h3><p>Mode untuk semua — tanpa batasan ukuran, usia, atau latar belakang. Kecantikan ada di setiap bentuk tubuh.</p></div>
    </div>
</section>

<section class="team-section fade-up">
    <div class="section-title">Tim Kami</div>
    <div class="section-sub">Orang-orang di balik TESTIS</div>
    <div class="team-grid">
        <?php
        $tim = [
            ['nama'=>'Ayu Ramadhani','role'=>'Founder & CEO','inisial'=>'A'],
            ['nama'=>'Bimo Pratama', 'role'=>'Head of Design', 'inisial'=>'B'],
            ['nama'=>'Clara Situmorang','role'=>'Creative Director','inisial'=>'C'],
            ['nama'=>'Dian Kusuma',  'role'=>'Customer Experience','inisial'=>'D'],
        ];
        foreach ($tim as $t): ?>
        <div class="team-card">
            <div class="team-avatar"><?= $t['inisial'] ?></div>
            <div class="team-name"><?= htmlspecialchars($t['nama']) ?></div>
            <div class="team-role"><?= htmlspecialchars($t['role']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<div class="stats-section">
    <div class="stat-item"><span class="num">2020</span><span class="lbl">Tahun Berdiri</span></div>
    <div class="stat-item"><span class="num">12K+</span><span class="lbl">Pelanggan</span></div>
    <div class="stat-item"><span class="num"><?= count($produk) ?>+</span><span class="lbl">Produk Aktif</span></div>
    <div class="stat-item"><span class="num">4.9★</span><span class="lbl">Rating Rata-rata</span></div>
</div>

<?php include 'includes/footer.php'; ?>
