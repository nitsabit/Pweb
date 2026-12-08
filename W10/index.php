<?php
require_once "includes/functions.php";
$page_title = "Beranda";
$active_page = "home";
require "includes/header.php";
?>
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="eyebrow">Penerimaan Peserta Didik Baru 2026/2027</span>
            <h1>Membentuk Generasi <em>Cerdas, Berkarakter,</em> dan Berprestasi</h1>
            <p>SMK Nusantara menghadirkan pendidikan vokasi yang memadukan kompetensi, karakter, dan pengalaman nyata untuk menyiapkan generasi siap menghadapi masa depan.</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="form-daftar.php">Daftar Sekarang <span>↗</span></a>
                <a class="btn btn-outline" href="#tentang">Jelajahi Sekolah</a>
            </div>
            <div class="hero-note">
                <span>Pembelajaran berbasis praktik</span>
                <span>Guru profesional</span>
                <span>Penguatan karakter</span>
            </div>
        </div>
    </div>
</section>

<section class="section section-white" id="tentang">
    <div class="container about-grid">
        <div class="about-panel">
            <span class="eyebrow">Tentang SMK Nusantara</span>
            <strong>Belajar hari ini, berkarya untuk masa depan.</strong>
        </div>
        <div class="about-copy">
            <span class="section-kicker">Sambutan Sekolah</span>
            <div class="section-heading">
                <h2>Tempat potensi tumbuh menjadi prestasi.</h2>
                <p>SMK Nusantara berkomitmen menciptakan lingkungan belajar yang aman, inspiratif, dan relevan dengan kebutuhan dunia kerja serta perkembangan teknologi.</p>
            </div>
            <div class="feature-list">
                <div class="feature"><b>Kompetensi berkualitas</b><span>Belajar teori dan praktik secara seimbang.</span></div>
                <div class="feature"><b>Guru profesional</b><span>Pendampingan dari tenaga pendidik berdedikasi.</span></div>
                <div class="feature"><b>Karakter unggul</b><span>Disiplin, tanggung jawab, dan kolaborasi.</span></div>
                <div class="feature"><b>Siap masa depan</b><span>Mengembangkan kreativitas dan daya saing.</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="program">
    <div class="container">
        <div class="section-heading">
            <span class="section-kicker">Akademik</span>
            <h2>Program yang membuka peluang.</h2>
            <p>Contoh bidang keahlian yang dapat disesuaikan dengan program resmi di sekolah.</p>
        </div>
        <div class="program-grid">
            <article class="program-card"><div class="program-icon">⌘</div><h3>Rekayasa Perangkat Lunak</h3><p>Mengenal pemrograman, pengembangan aplikasi, basis data, dan pemecahan masalah digital.</p></article>
            <article class="program-card"><div class="program-icon">◇</div><h3>Desain Komunikasi Visual</h3><p>Mengembangkan kreativitas melalui desain grafis, identitas visual, dan media digital.</p></article>
            <article class="program-card"><div class="program-icon">▤</div><h3>Manajemen Perkantoran</h3><p>Mempelajari administrasi, komunikasi bisnis, pengelolaan dokumen, dan layanan profesional.</p></article>
        </div>
        <p class="help-text" style="margin-top:14px">Catatan: nama program keahlian di atas adalah contoh. Ganti sesuai jurusan yang benar-benar tersedia di SMK Nusantara.</p>
    </div>
</section>

<section class="section section-white" id="fasilitas">
    <div class="container">
        <div class="section-heading">
            <span class="section-kicker">Fasilitas</span>
            <h2>Lingkungan belajar yang mendukung.</h2>
            <p>Ruang untuk bereksplorasi, berkolaborasi, dan mengasah keterampilan.</p>
        </div>
        <div class="facility-strip">
            <div class="facility"><b>Laboratorium praktik</b><span>Belajar melalui pengalaman langsung.</span></div>
            <div class="facility"><b>Perpustakaan</b><span>Ruang membaca dan memperluas wawasan.</span></div>
            <div class="facility"><b>Ruang kelas nyaman</b><span>Suasana belajar yang kondusif.</span></div>
            <div class="facility"><b>Area kegiatan siswa</b><span>Mengembangkan minat dan bakat.</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band">
            <div>
                <span class="eyebrow">PPDB 2026/2027</span>
                <h2>Langkah besar dimulai dari sini.</h2>
                <p>Daftarkan dirimu dan mulai perjalanan menuju masa depan yang kamu cita-citakan.</p>
            </div>
            <a class="btn btn-gold" href="form-daftar.php">Isi Formulir PPDB ↗</a>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
