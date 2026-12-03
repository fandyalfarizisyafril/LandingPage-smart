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
                <span class="brand-name">SMART</span>
                <span class="brand-tagline">EQUIPMENT &amp; PLANT SOLUTION</span>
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
                    <p class="eyebrow">VIBRATING SCREEN <span>·</span> DIRECT MOTOR <span>·</span> SS304</p>
                    <h1>Investasi tepat<br>untuk produksi<br>jangka panjang.</h1>
                    <p class="hero-description">Vibrating screen berbahan stainless SS304 dengan direct motor yang minim perawatan, dirancang untuk pemakaian jangka panjang. Harga yang kompetitif membantu efisiensi anggaran pengadaan Anda. Tersedia ukuran standar dan bisa dibuat custom sesuai kebutuhan pabrik.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="https://wa.me/6282367636469" target="_blank" rel="noopener noreferrer">Chat via WhatsApp</a>
                        <a class="button button-outline" href="#spesifikasi">Lihat Spesifikasi</a>
                    </div>
                </div>
                <div class="hero-visual" role="img" aria-label="Ilustrasi mesin vibrating screen stainless steel dengan direct motor">
                    <svg class="screen-machine" viewBox="0 0 620 430" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="steel" x1="0" y1="0" x2="1" y2=".2"><stop stop-color="#737c86"/><stop offset=".12" stop-color="#f6f8f9"/><stop offset=".23" stop-color="#7f8992"/><stop offset=".39" stop-color="#eff2f4"/><stop offset=".52" stop-color="#747e87"/><stop offset=".68" stop-color="#f9fafb"/><stop offset=".82" stop-color="#89939c"/><stop offset="1" stop-color="#dce1e4"/></linearGradient>
                            <linearGradient id="sideSteel" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#bec5ca"/><stop offset=".18" stop-color="#505a63"/><stop offset=".44" stop-color="#d9dee1"/><stop offset=".7" stop-color="#69737c"/><stop offset="1" stop-color="#aab2b8"/></linearGradient>
                            <linearGradient id="topSteel" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#f7f9fa"/><stop offset=".45" stop-color="#a9b0b5"/><stop offset="1" stop-color="#333d46"/></linearGradient>
                            <radialGradient id="mesh"><stop stop-color="#202a31"/><stop offset=".72" stop-color="#535d65"/><stop offset="1" stop-color="#dfe3e5"/></radialGradient>
                            <filter id="shadow" x="-.3" y="-.3" width="1.6" height="1.8"><feGaussianBlur stdDeviation="12"/></filter>
                        </defs>
                        <ellipse cx="318" cy="371" rx="218" ry="21" fill="#293541" opacity=".24" filter="url(#shadow)"/>
                        <!-- support arms -->
                        <path d="M140 139h55v38h-27v124h-31zM440 173h56v26h-29v87h-27z" fill="url(#steel)" stroke="#77818a" stroke-width="3"/>
                        <path d="M146 147h38v8h-38M446 181h38v7h-38" fill="#fff" opacity=".7"/>
                        <!-- lower collection bowl -->
                        <path d="M218 253h203l-16 78c-4 19-20 32-40 32h-92c-19 0-35-12-40-31z" fill="url(#sideSteel)" stroke="#515b64" stroke-width="3"/>
                        <ellipse cx="319" cy="254" rx="103" ry="25" fill="url(#steel)" stroke="#59636b" stroke-width="4"/>
                        <ellipse cx="319" cy="253" rx="77" ry="15" fill="#4c565e" opacity=".78"/>
                        <path d="M230 290h178M236 317h166" stroke="#f7f9fa" stroke-opacity=".55" stroke-width="3"/>
                        <!-- clamp ring and screen deck -->
                        <path d="M181 204h276v55c0 18-20 31-47 35-57 10-127 10-183 0-27-5-46-17-46-35z" fill="url(#sideSteel)" stroke="#424d56" stroke-width="4"/>
                        <ellipse cx="319" cy="204" rx="138" ry="43" fill="url(#steel)" stroke="#48535c" stroke-width="4"/>
                        <ellipse cx="319" cy="202" rx="117" ry="31" fill="url(#mesh)" stroke="#eef1f2" stroke-width="4"/>
                        <ellipse cx="319" cy="200" rx="99" ry="23" fill="none" stroke="#bec5ca" stroke-width="2" stroke-dasharray="2 5" opacity=".8"/>
                        <ellipse cx="319" cy="199" rx="77" ry="17" fill="none" stroke="#d9dee1" stroke-width="1.5" stroke-dasharray="2 4" opacity=".68"/>
                        <path d="M198 228c65 25 177 27 242 0M205 242c63 20 165 21 228 0" fill="none" stroke="#fff" stroke-opacity=".6" stroke-width="3"/>
                        <!-- central fixing and mesh details -->
                        <circle cx="319" cy="198" r="7" fill="#e2e6e8" stroke="#3b454d" stroke-width="3"/>
                        <g fill="#e9edef" stroke="#39434b" stroke-width="2"><circle cx="271" cy="193" r="5"/><circle cx="367" cy="193" r="5"/><circle cx="291" cy="214" r="4"/><circle cx="347" cy="214" r="4"/><circle cx="319" cy="177" r="4"/></g>
                        <!-- side clamps -->
                        <g fill="url(#steel)" stroke="#4c565e" stroke-width="2"><path d="M181 213h18v31h-18z"/><path d="M439 213h18v31h-18z"/><path d="M190 248h16v13h-16z"/><path d="M432 248h16v13h-16z"/></g>
                        <g fill="#f6f8f9"><circle cx="190" cy="223" r="3"/><circle cx="448" cy="223" r="3"/><circle cx="198" cy="254" r="2.5"/><circle cx="440" cy="254" r="2.5"/></g>
                        <!-- motor housing -->
                        <path d="M286 330h66v21h-66z" fill="#5a646d"/><path d="M291 349h56v19h-56z" fill="url(#steel)" stroke="#57616a" stroke-width="2"/><path d="M298 354v10m9-10v10m9-10v10m9-10v10m9-10v10m9-10v10" stroke="#606b73" stroke-width="2"/>
                    </svg>
                </div>
            </div>
        </section>

        <section class="spec-section" id="spesifikasi">
            <div class="section-inner">
                <h2>Spesifikasi Standar</h2>
                <div class="spec-grid">
                    <article class="spec-card"><span>DIAMETER</span><strong>30&quot; · 48&quot; · 60&quot;</strong></article>
                    <article class="spec-card"><span>DIRECT MOTOR</span><strong>1 – 2,5 kW</strong></article>
                    <article class="spec-card"><span>UKURAN MESH</span><strong>20 · 30 · 40</strong></article>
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
                            <tr><th scope="row">Penggerak</th><td>Direct motor 1 – 2,5 kW</td><td>Daya &amp; voltase sesuai pabrik</td></tr>
                            <tr><th scope="row">Mesh</th><td>20 / 30 / 40</td><td>Lebih halus atau lebih kasar</td></tr>
                            <tr><th scope="row">Material</th><td>SS304</td><td>SS316 untuk material korosif</td></tr>
                            <tr><th scope="row">Jumlah deck</th><td>—</td><td>Single atau multi-deck</td></tr>
                            <tr><th scope="row">Aksesoris</th><td>—</td><td>Cover anti debu, posisi spout, finishing</td></tr>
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
            <a class="brand brand-light" href="#beranda" aria-label="SMART - kembali ke atas"><span class="brand-name">SMART</span><span class="brand-tagline">EQUIPMENT &amp; PLANT SOLUTION</span></a>
            <p>PT. Syirkah Mandiri Artomoro · Pekanbaru, Riau · <a href="https://www.syirkahmandiri.com" target="_blank" rel="noopener noreferrer">www.syirkahmandiri.com</a></p>
        </div>
    </footer>
</body>
</html>
