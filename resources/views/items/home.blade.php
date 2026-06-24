<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris - Manajemen Gudang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .btn-masuk {
            background: #4f46e5;
            color: #fff;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-masuk:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(79,70,229,.3);
        }

        /* ── Hero ── */
        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 60px 0 80px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 13px;
            font-weight: 600;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 44px;
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -1.5px;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .hero h1 .gradient {
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 15px;
            max-width: 480px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
        }

        .btn-hero {
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-hero-primary {
            background: #4f46e5;
            color: #fff;
        }

        .btn-hero-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79,70,229,.35);
        }

        .btn-hero-secondary {
            background: #fff;
            color: #1e293b;
            border: 1.5px solid #e2e8f0;
        }

        .btn-hero-secondary:hover {
            border-color: #a5b4fc;
            color: #4f46e5;
            transform: translateY(-2px);
        }

        .hero-visual {
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            border-radius: 24px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .hero-visual::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(79,70,229,.06);
        }

        .hero-visual .mock-card {
            background: #fff;
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            animation: float 3s ease-in-out infinite;
        }

        .hero-visual .mock-card:nth-child(2) { animation-delay: .3s; }
        .hero-visual .mock-card:nth-child(3) { animation-delay: .6s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .mock-card .mc-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .mc-blue   { background: #eef2ff; }
        .mc-emerald { background: #ecfdf5; }
        .mc-amber  { background: #fef3c7; }

        .mock-card .mc-info { flex: 1; }

        .mock-card .mc-info .mc-title {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
        }

        .mock-card .mc-info .mc-sub {
            font-size: 12px;
            color: #94a3b8;
        }

        .mock-card .mc-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .mc-badge-green  { background: #ecfdf5; color: #065f46; }
        .mc-badge-yellow { background: #fef3c7; color: #92400e; }
        .mc-badge-red    { background: #fef2f2; color: #991b1b; }

        /* ── Features ── */
        .features {
            padding: 80px 0;
            background: #fff;
            border-top: 1px solid #f1f5f9;
        }

        .features h2 {
            text-align: center;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.8px;
            margin-bottom: 8px;
        }

        .features .sub {
            text-align: center;
            color: #64748b;
            font-size: 15px;
            margin-bottom: 48px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            padding: 32px 28px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            transition: all .25s;
        }

        .feature-card:hover {
            border-color: #e0e7ff;
            box-shadow: 0 8px 24px rgba(79,70,229,.08);
            transform: translateY(-3px);
        }

        .feature-card .fc-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .fc-purple  { background: #eef2ff; }
        .fc-emerald { background: #ecfdf5; }
        .fc-amber   { background: #fef3c7; }
        .fc-blue    { background: #dbeafe; }
        .fc-pink    { background: #fdf2f8; }
        .fc-cyan    { background: #cffafe; }

        .feature-card h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 14px;
            line-height: 1.6;
            color: #64748b;
        }

        /* ── CTA ── */
        .cta-section {
            padding: 80px 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.8px;
            margin-bottom: 12px;
        }

        .cta-section p {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 32px;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            background: #4f46e5;
            color: #fff;
            transition: all .25s;
        }

        .btn-cta:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79,70,229,.35);
        }

        /* ── Footer ── */
        footer {
            padding: 24px 0;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
        }

        @media (max-width: 800px) {
            .hero-grid { grid-template-columns: 1fr; gap: 40px; }
            .hero h1 { font-size: 32px; }
            .features-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div>
                <div class="hero-badge">🚀 Manajemen Gudang</div>
                <h1>Kelola <span class="gradient">Inventaris</span><br>Anda dengan Mudah</h1>
                <p>
                    Sistem inventaris sederhana namun powerful untuk melacak, mengatur, dan mengelola stok gudang Anda.
                    Tambah barang, pantau jumlah, dan jaga bisnis Anda tetap berjalan lancar.
                </p>

            </div>
            <div class="hero-visual">
                <div class="mock-card">
                    <div class="mc-icon mc-blue">📦</div>
                    <div class="mc-info">
                        <div class="mc-title">Wireless Mouse</div>
                        <div class="mc-sub">Elektronik</div>
                    </div>
                    <span class="mc-badge mc-badge-green">45 tersedia</span>
                </div>
                <div class="mock-card">
                    <div class="mc-icon mc-emerald">🪑</div>
                    <div class="mc-info">
                        <div class="mc-title">Kursi Kantor</div>
                        <div class="mc-sub">Furnitur</div>
                    </div>
                    <span class="mc-badge mc-badge-yellow">7 hampir habis</span>
                </div>
                <div class="mock-card">
                    <div class="mc-icon mc-amber">📄</div>
                    <div class="mc-info">
                        <div class="mc-title">Kertas Printer</div>
                        <div class="mc-sub">ATK</div>
                    </div>
                    <span class="mc-badge mc-badge-red">0 habis</span>
                </div>
                </div>
                <div class="hero-actions">
                    <a href="{{ route('items.index') }}" class="btn-hero btn-hero-primary">
                        Mulai →
                    </a>
                    <a href="#features" class="btn-hero btn-hero-secondary">
                        Pelajari
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="features" id="features">
    <div class="container">
        <h2>Semua yang Anda Butuhkan</h2>
        <p class="sub">Alat sederhana untuk menjaga inventaris Anda tetap teratur dan mudah diakses.</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="fc-icon fc-purple">➕</div>
                <h3>Tambah Barang</h3>
                <p>Tambahkan produk baru dengan nama, deskripsi, jumlah, dan harga. Mulai inventaris Anda dalam hitungan detik.</p>
            </div>

            <div class="feature-card">
                <div class="fc-icon fc-emerald">👁️</div>
                <h3>Lihat Inventaris</h3>
                <p>Jelajahi katalog lengkap dengan paginasi, status stok, dan akses instan ke detail barang.</p>
            </div>

            <div class="feature-card">
                <div class="fc-icon fc-amber">✏️</div>
                <h3>Edit Barang</h3>
                <p>Perbarui informasi barang kapan saja. Ubah harga, sesuaikan jumlah, atau revisi deskripsi dengan cepat.</p>
            </div>

            <div class="feature-card">
                <div class="fc-icon fc-blue">🗑️</div>
                <h3>Hapus Barang</h3>
                <p>Hapus barang yang tidak lagi relevan. Jaga inventaris Anda tetap bersih dan terkini.</p>
            </div>

            <div class="feature-card">
                <div class="fc-icon fc-pink">🔍</div>
                <h3>Cari & Filter</h3>
                <p>Temukan barang dengan cepat berdasarkan nama atau deskripsi. Filter berdasarkan status stok dan rentang harga.</p>
            </div>

            <div class="feature-card">
                <div class="fc-icon fc-cyan">📊</div>
                <h3>Ringkasan Stok</h3>
                <p>Indikator visual menunjukkan level stok secara sekilas — hijau untuk tersedia, kuning untuk hampir habis, merah untuk habis.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Siap mengatur inventaris Anda?</h2>
        <p>Mulai kelola stok Anda dalam hitungan menit — tanpa perlu pengaturan.</p>
        <a href="{{ route('items.index') }}" class="btn-cta">
            Ke Inventaris →
        </a>
    </div>
</section>

<footer>
    <div class="container">
        &copy; {{ date('Y') }} Inventaris. Dibangun dengan Laravel.
    </div>
</footer>

</body>
</html>
