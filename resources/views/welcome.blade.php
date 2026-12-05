<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b2b45">
    <meta name="description" content="Vibrating Screen SMART berbahan stainless SS304 dengan direct motor, tersedia ukuran standar dan custom sesuai kebutuhan pabrik.">
    <title>Vibrating Screen SMART | PT Syirkah Mandiri Artomoro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/vibrating-screen.css') }}">
        <script src="{{ asset('js/vibrating-screen.js') }}" defer></script>
    @endif
</head>
<body>
    <header class="site-header">
        <div class="nav-wrap">
            <a class="brand" href="#beranda" aria-label="SMART - kembali ke beranda">
                <img class="brand-logo" src="{{ asset('images/smart-logo.png') }}" alt="">
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu navigasi">
                <span></span><span></span><span></span>
            </button>
            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a href="#spesifikasi">Spesifikasi</a>
                <a href="#custom">Custom</a>
                <a href="#aplikasi">Aplikasi</a>
                <a class="nav-cta" href="#konsultasi">Minta Penawaran</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="beranda">
            <div class="hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow">VIBRATING SCREEN <span>Â·</span> DIRECT MOTOR <span>Â·</span> SS304</p>
                    <h1>Investasi tepat<br>untuk produksi<br>jangka panjang.</h1>
                    <p class="hero-description">Vibrating screen berbahan stainless SS304 dengan direct motor yang minim perawatan, dirancang untuk pemakaian jangka panjang. Harga yang kompetitif membantu efisiensi anggaran pengadaan Anda. Tersedia ukuran standar dan bisa dibuat custom sesuai kebutuhan pabrik.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="https://wa.me/6282367636469" target="_blank" rel="noopener noreferrer">Chat via WhatsApp</a>
                        <a class="button button-outline" href="#spesifikasi">Lihat Spesifikasi</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <img class="screen-product" src="{{ asset('images/vibrating-screen-cutout.png') }}" alt="Vibrating screen circular berbahan stainless steel">
                </div>
            </div>
        </section>

        <section class="spec-section" id="spesifikasi">
            <div class="section-inner">
                <h2>Spesifikasi Standar</h2>
                <div class="spec-grid">
                    <article class="spec-card"><span>DIAMETER</span><strong>30&quot; Â· 48&quot; Â· 60&quot;</strong></article>
                    <article class="spec-card"><span>DIRECT MOTOR</span><strong>1 â€“ 2,5 kW</strong></article>
                    <article class="spec-card"><span>UKURAN MESH</span><strong>20 Â· 30 Â· 40</strong></article>
                    <article class="spec-card"><span>MATERIAL</span><strong>SS304</strong></article>
                </div>
            </div>
        </section>

        <section class="benefits-section">
            <div class="section-inner">
                <h2>Kenapa Vibrating Screen SMART?</h2>
                <div class="benefit-grid">
                    <article class="benefit"><span class="benefit-number">01</span><h3>Direct motor</h3><p>Gerak langsung dari motor, konstruksi ringkas, dan perawatan sederhana.</p></article>
                    <article class="benefit"><span class="benefit-number">02</span><h3>Rangka SS304</h3><p>Tahan karat untuk aplikasi basah maupun kering.</p></article>
                    <article class="benefit"><span class="benefit-number">03</span><h3>Mesh mudah diganti</h3><p>Sistem clamp ring, ganti saringan cepat dan downtime singkat.</p></article>
                </div>
            </div>
        </section>

        <section class="custom-section" id="custom">
            <div class="section-inner">
                <h2>Bisa Custom Sesuai Kebutuhan</h2>
                <p class="section-intro">Spek standar di atas bisa disesuaikan dengan kapasitas, material, dan kondisi<br class="desktop-break"> pabrik Anda.</p>
                <div class="table-scroll" role="region" aria-label="Tabel perbandingan spesifikasi standar dan custom" tabindex="0">
                    <table>
                        <thead><tr><th>Spesifikasi</th><th>Standar</th><th>Bisa Custom</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">Diameter</th><td>30&quot; / 48&quot; / 60&quot;</td><td>Ukuran lain sesuai kapasitas</td></tr>
                            <tr><th scope="row">Penggerak</th><td>Direct motor 1 â€“ 2,5 kW</td><td>Daya &amp; voltase sesuai pabrik</td></tr>
                            <tr><th scope="row">Mesh</th><td>20 / 30 / 40</td><td>Lebih halus atau lebih kasar</td></tr>
                            <tr><th scope="row">Material</th><td>SS304</td><td>SS316 untuk material korosif</td></tr>
                            <tr><th scope="row">Jumlah deck</th><td>â€”</td><td>Single atau multi-deck</td></tr>
                            <tr><th scope="row">Aksesoris</th><td>â€”</td><td>Cover anti debu, posisi spout, finishing</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="applications-section" id="aplikasi">
            <div class="section-inner">
                <h2>Aplikasi</h2>
                <div class="application-list" aria-label="Kategori aplikasi">
                    <span>CPO &amp; sludge sawit</span><span>Gula</span><span>Pupuk</span><span>Kimia</span><span>Makanan</span><span>Pengolahan limbah</span>
                </div>
            </div>
        </section>

        <section class="contact-section" id="konsultasi">
            <div class="section-inner contact-inner">
                <div class="contact-copy">
                    <h2>Konsultasi spek &amp; minta penawaran</h2>
                    <p>Ceritakan material, kapasitas, dan ukuran yang Anda butuhkan. Tim kami bantu pilihkan tipe yang pas.</p>
                </div>
                <div class="contact-links" aria-label="Kontak SMART">
                    <a class="contact-button" href="https://wa.me/6282367636469" target="_blank" rel="noopener noreferrer"><span>WhatsApp</span><strong>+62 823 6763 6469</strong></a>
                    <a class="contact-button" href="https://wa.me/6281266723815" target="_blank" rel="noopener noreferrer"><span>WhatsApp</span><strong>+62 812 6672 3815</strong></a>
                    <a class="contact-email" href="mailto:admin@smartartomoro.com">admin@smartartomoro.com</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand brand-light" href="#beranda" aria-label="SMART - kembali ke atas"><img class="brand-logo" src="{{ asset('images/smart-logo-white.png') }}" alt=""></a>
            <p>PT. Syirkah Mandiri Artomoro Â· Pekanbaru, Riau Â· <a href="https://www.syirkahmandiri.com" target="_blank" rel="noopener noreferrer">www.syirkahmandiri.com</a></p>
        </div>
    </footer>
</body>
</html>
