<footer>
<div class="footer-inner">
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="index.php" class="logo">TEST<span>IS</span></a>
            <p>Toko baju premium dengan koleksi terkurasi untuk gaya hidup modern. Kualitas terbaik, harga terjangkau.</p>
            <div class="social-links">
                <a href="#" title="Facebook">📘</a>
                <a href="#" title="Instagram">📷</a>
                <a href="#" title="TikTok">🎵</a>
                <a href="#" title="YouTube">▶️</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Koleksi</h4>
            <ul>
                <li><a href="produk.php?kategori=wanita">Baju Wanita</a></li>
                <li><a href="produk.php?kategori=pria">Baju Pria</a></li>
                <li><a href="produk.php?kategori=unisex">Unisex</a></li>
                <li><a href="promo.php">Promo & Diskon</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Bantuan</h4>
            <ul>
                <li><a href="#">Panduan Ukuran</a></li>
                <li><a href="#">Kebijakan Retur</a></li>
                <li><a href="#">Info Pengiriman</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Lacak Pesanan</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul>
                <li><a href="kontak.php">📍 Surabaya, Indonesia</a></li>
                <li><a href="tel:+62811234567">📞 0811-234-567</a></li>
                <li><a href="mailto:halo@TESTIS.id">✉️ halo@TESTIS.id</a></li>
                <li><a href="#">💬 WhatsApp</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?= date('Y') ?> TESTIS. Semua hak dilindungi.</span>
        <div class="pay-icons">💳 🏧 📱 🔒</div>
    </div>
</div>
</footer>

<style>
footer { background:var(--dark); color:rgba(245,240,232,.6); padding:4rem 5rem 2rem; }
.footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:3rem; margin-bottom:3rem; }
.footer-brand .logo { display:inline-block; margin-bottom:1rem; color:var(--cream); }
.footer-brand p { font-size:.83rem; line-height:1.7; font-weight:300; max-width:280px; margin-bottom:1.2rem; }
.social-links { display:flex; gap:.8rem; }
.social-links a { font-size:1rem; transition:color .2s; }
.social-links a:hover { color:var(--accent); }
.footer-col h4 { color:var(--cream); font-size:.75rem; letter-spacing:.15em; text-transform:uppercase; font-weight:600; margin-bottom:1.1rem; }
.footer-col ul { list-style:none; }
.footer-col ul li { margin-bottom:.55rem; }
.footer-col ul li a { font-size:.83rem; font-weight:300; transition:color .2s; }
.footer-col ul li a:hover { color:var(--accent); }
.footer-bottom { border-top:1px solid rgba(255,255,255,.08); padding-top:1.4rem; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; }
.pay-icons { font-size:1.1rem; letter-spacing:.3rem; opacity:.5; }
@media(max-width:768px){
    footer { padding:3rem 1.2rem 1.5rem; }
    .footer-grid { grid-template-columns:1fr 1fr; gap:1.8rem; }
    .footer-bottom { flex-direction:column; gap:.8rem; text-align:center; }
}
</style>

<script>
// Scroll fade-up animation
const obs = new IntersectionObserver(entries=>{
    entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('visible'); });
},{threshold:.1});
document.querySelectorAll('.fade-up').forEach(el=>obs.observe(el));
</script>
</body>
</html>
