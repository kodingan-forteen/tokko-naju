<?php
require_once 'includes/keranjang.php';
require_once 'includes/data.php';

$page_title = 'Kontak';

$sukses = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subjek= trim($_POST['subjek'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (strlen($nama) < 2)  $errors['nama']  = 'Nama minimal 2 karakter';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email tidak valid';
    if (strlen($subjek) < 3) $errors['subjek'] = 'Subjek terlalu pendek';
    if (strlen($pesan) < 10) $errors['pesan'] = 'Pesan minimal 10 karakter';

    if (empty($errors)) {
        // Di production: kirim email / simpan ke database
        $sukses = true;
    }
}

include 'includes/header.php';
?>

<style>
.kontak-page { padding:8rem 5rem 5rem; }
.kontak-page h1 { font-family:'Playfair Display',serif; font-size:2.8rem; font-weight:900; margin-bottom:.4rem; }
.kontak-page .sub { color:var(--muted); font-size:.9rem; font-weight:300; margin-bottom:3rem; }
.kontak-layout { display:grid; grid-template-columns:1fr 480px; gap:3rem; align-items:start; }
.kontak-info h3 { font-family:'Playfair Display',serif; font-size:1.5rem; font-weight:700; margin-bottom:1rem; }
.kontak-info p { color:var(--muted); font-size:.9rem; line-height:1.75; font-weight:300; margin-bottom:2rem; }
.info-item { display:flex; gap:1rem; align-items:flex-start; margin-bottom:1.5rem; }
.info-icon { width:44px; height:44px; background:var(--dark); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
.info-label { font-size:.72rem; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); margin-bottom:.2rem; }
.info-value { font-weight:600; font-size:.9rem; }
.jam-operasional { background:var(--card-bg); padding:1.5rem; margin-top:2rem; }
.jam-operasional h4 { font-size:.78rem; letter-spacing:.15em; text-transform:uppercase; font-weight:600; margin-bottom:1rem; }
.jam-row { display:flex; justify-content:space-between; font-size:.85rem; margin-bottom:.5rem; }
.jam-row .aktif { color:var(--accent); font-weight:600; }

/* FORM */
.kontak-form { background:#fff; padding:2.5rem; }
.kontak-form h3 { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; margin-bottom:1.5rem; }
.form-group { margin-bottom:1.3rem; }
.form-group label { display:block; font-size:.75rem; letter-spacing:.1em; text-transform:uppercase; font-weight:600; margin-bottom:.45rem; }
.form-group input, .form-group textarea, .form-group select {
    width:100%; padding:.75rem 1rem; border:1px solid var(--border);
    background:var(--cream); font-family:'DM Sans',sans-serif; font-size:.88rem;
    outline:none; transition:border-color .2s; color:var(--dark);
}
.form-group input:focus, .form-group textarea:focus { border-color:var(--accent); }
.form-group textarea { resize:vertical; min-height:130px; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
.error-msg { color:#e53e3e; font-size:.75rem; margin-top:.35rem; }
.sukses-box { background:#f0fff4; border:1px solid #9ae6b4; padding:1.5rem; margin-bottom:1.5rem; color:#2f855a; }
.sukses-box strong { display:block; margin-bottom:.3rem; }
.submit-btn { width:100%; padding:1rem; background:var(--dark); color:var(--cream); border:none; font-family:'DM Sans',sans-serif; font-size:.85rem; letter-spacing:.12em; text-transform:uppercase; font-weight:600; cursor:pointer; transition:background .2s; }
.submit-btn:hover { background:var(--accent); }

@media(max-width:900px){ .kontak-page { padding:6rem 1.2rem 3rem; } .kontak-layout { grid-template-columns:1fr; } .form-row { grid-template-columns:1fr; } }
</style>

<div class="kontak-page">
    <h1>Hubungi Kami</h1>
    <p class="sub">Ada pertanyaan? Kami siap membantu kamu 24/7</p>

    <div class="kontak-layout">
        <div class="kontak-info">
            <h3>Kami Senang Mendengar<br>dari Kamu</h3>
            <p>Hubungi tim kami melalui form di samping atau langsung melalui salah satu saluran komunikasi kami. Kami akan merespons dalam 1×24 jam.</p>

            <div class="info-item">
                <div class="info-icon">📍</div>
                <div>
                    <div class="info-label">Alamat</div>
                    <div class="info-value">Jl. Pemuda No. 42, Surabaya<br>Jawa Timur, 60272</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">📞</div>
                <div>
                    <div class="info-label">Telepon / WhatsApp</div>
                    <div class="info-value">+62 811-234-5678</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">✉️</div>
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value">halo@TESTIS.id</div>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">📷</div>
                <div>
                    <div class="info-label">Instagram</div>
                    <div class="info-value">@VESTIS.id</div>
                </div>
            </div>

            <div class="jam-operasional">
                <h4>Jam Operasional</h4>
                <?php
                $hari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
                $hariIni = (int)date('N') - 1; // 0=Senin
                foreach ($hari as $i => $h): ?>
                <div class="jam-row">
                    <span><?= $h ?></span>
                    <span class="<?= $i === $hariIni ? 'aktif' : '' ?>">
                        <?= $i < 5 ? '09.00 – 21.00' : ($i === 5 ? '10.00 – 20.00' : 'Tutup') ?>
                        <?= $i === $hariIni ? '← Hari ini' : '' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- FORM -->
        <div class="kontak-form">
            <h3>Kirim Pesan</h3>
            <?php if ($sukses): ?>
            <div class="sukses-box">
                <strong>✅ Pesan terkirim!</strong>
                Terima kasih <?= htmlspecialchars($_POST['nama']) ?>. Kami akan segera membalas.
            </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" placeholder="Nama kamu">
                        <?php if (!empty($errors['nama'])): ?><div class="error-msg"><?= $errors['nama'] ?></div><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="email@contoh.com">
                        <?php if (!empty($errors['email'])): ?><div class="error-msg"><?= $errors['email'] ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Topik</label>
                    <select name="subjek">
                        <option value="">-- Pilih topik --</option>
                        <?php foreach (['Pertanyaan Produk','Status Pesanan','Retur / Pengembalian','Kerjasama','Lainnya'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($_POST['subjek'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['subjek'])): ?><div class="error-msg"><?= $errors['subjek'] ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Pesan *</label>
                    <textarea name="pesan" placeholder="Ceritakan keperluanmu..."><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                    <?php if (!empty($errors['pesan'])): ?><div class="error-msg"><?= $errors['pesan'] ?></div><?php endif; ?>
                </div>
                <button type="submit" class="submit-btn">Kirim Pesan →</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
