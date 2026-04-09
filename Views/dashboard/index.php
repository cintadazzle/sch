<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Admin Nexus | Locker.ID</title>
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 20% 30%, #0a0f1f, #03060c);
            color: #eef5ff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* animated background grid */
        .bg-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(37, 99, 235, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.08) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            display: flex;
            position: relative;
            z-index: 2;
        }

        /* ========= SIDEBAR PREMIUM ========= */
        .sidebar {
            width: 280px;
            background: rgba(10, 20, 35, 0.75);
            backdrop-filter: blur(16px);
            border-right: 1px solid rgba(59, 130, 246, 0.3);
            height: 100vh;
            position: sticky;
            top: 0;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
            box-shadow: 8px 0 32px rgba(0, 0, 0, 0.2);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .logo-area i {
            font-size: 32px;
            color: #f59e0b;
            filter: drop-shadow(0 0 6px #f59e0b);
        }
        .logo-area h2 {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #fbbf24);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-menu {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 18px;
            border-radius: 60px;
            color: #cbd5f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.25s;
            background: transparent;
        }
        .nav-item i {
            width: 24px;
            font-size: 1.2rem;
        }
        .nav-item:hover {
            background: rgba(59, 130, 246, 0.2);
            color: white;
            transform: translateX(6px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .nav-item.active {
            background: linear-gradient(95deg, #2563eb, #1e40af);
            color: white;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.3);
        }
        .logout-item {
            margin-top: auto;
            background: rgba(231, 76, 60, 0.2);
            border: 1px solid rgba(231, 76, 60, 0.4);
        }
        .logout-item:hover {
            background: #e74c3c;
            color: white;
            transform: translateX(4px);
        }

        /* ========= MAIN CONTENT ========= */
        .main {
            flex: 1;
            padding: 28px 36px;
            overflow-x: auto;
        }

        /* header greeting */
        .greeting-card {
            background: rgba(15, 25, 45, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 24px 32px;
            margin-bottom: 32px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .greeting-text h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #94a3f8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .greeting-text p {
            color: #9cb2e0;
            margin-top: 8px;
        }
        .admin-badge {
            display: flex;
            align-items: center;
            gap: 16px;
            background: rgba(0,0,0,0.3);
            padding: 8px 20px;
            border-radius: 60px;
            border: 1px solid rgba(245,158,11,0.4);
        }
        .admin-badge i {
            font-size: 42px;
            color: #facc15;
        }
        .admin-badge span {
            font-weight: 600;
        }
        .date-time {
            font-size: 13px;
            color: #a0bbec;
        }

        /* STAT CARDS - NEON GLOW */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 28px;
            margin-bottom: 48px;
        }
        .stat-card {
            background: rgba(12, 22, 40, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 24px 28px;
            border: 1px solid rgba(59,130,246,0.25);
            transition: all 0.35s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 100% 0%, rgba(59,130,246,0.15), transparent);
            opacity: 0;
            transition: opacity 0.5s;
        }
        .stat-card:hover::before {
            opacity: 1;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            border-color: #f59e0b;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.5);
        }
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .stat-header h3 {
            font-weight: 600;
            font-size: 18px;
            color: #bfd9ff;
        }
        .stat-header i {
            font-size: 32px;
            color: #facc15;
            opacity: 0.8;
        }
        .stat-number {
            font-size: 52px;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(145deg, #ffffff, #c0d4ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .stat-footer {
            margin-top: 14px;
            font-size: 13px;
            color: #7c9bdb;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* aktivitas terbaru - dua kolom */
        .activity-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 20px;
        }
        .activity-panel {
            background: rgba(8, 18, 32, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 24px;
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s;
        }
        .activity-panel:hover {
            border-color: rgba(245,158,11,0.3);
            box-shadow: 0 12px 28px -8px rgba(0,0,0,0.4);
        }
        .panel-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #f59e0b;
            padding-left: 16px;
        }
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .activity-icon {
            width: 42px;
            height: 42px;
            background: rgba(37,99,235,0.2);
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .activity-detail {
            flex: 1;
        }
        .activity-detail strong {
            font-weight: 600;
        }
        .activity-time {
            font-size: 11px;
            color: #7895cb;
        }
        .empty-state {
            text-align: center;
            padding: 28px;
            color: #7e9ad0;
            font-style: italic;
        }

        /* responsive */
        @media (max-width: 1000px) {
            .sidebar { width: 240px; }
            .main { padding: 20px; }
        }
        @media (max-width: 780px) {
            .wrapper { flex-direction: column; }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex-direction: row;
                flex-wrap: wrap;
                padding: 16px 20px;
                gap: 16px;
                backdrop-filter: blur(20px);
            }
            .logo-area { margin-bottom: 0; border: none; width: auto; }
            .nav-menu { flex-direction: row; flex-wrap: wrap; justify-content: center; width: auto; margin-top: 0; gap: 6px; }
            .nav-item { padding: 8px 16px; font-size: 13px; }
            .logout-item { margin-top: 0; }
            .main { padding: 20px; }
            .activity-section { grid-template-columns: 1fr; }
            .greeting-card { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .stat-number { font-size: 40px; }
        }

        /* custom scroll */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0a0f1a; }
        ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 8px; }
    </style>
</head>
<body>
<div class="bg-grid"></div>
<div class="wrapper">

    <!-- SIDEBAR MODERN -->
    <aside class="sidebar">
        <div class="logo-area">
            <i class="fas fa-cube"></i>
            <h2>Locker<span style="color:#facc15;">.ID</span></h2>
        </div>
        <div class="nav-menu">
            <a href="<?= base_url('dashboard') ?>" class="nav-item active">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="<?= base_url('peminjaman') ?>" class="nav-item">
                <i class="fas fa-book-open"></i> <span>Data Peminjaman</span>
            </a>
            <a href="<?= base_url('penitipan') ?>" class="nav-item">
                <i class="fas fa-boxes"></i> <span>Data Penitipan</span>
            </a>
            <a href="<?= base_url('pengembalian') ?>" class="nav-item">
                <i class="fas fa-undo-alt"></i> <span>Pencatatan Pengembalian</span>
            </a>
            <a href="<?= base_url('riwayat') ?>" class="nav-item">
                <i class="fas fa-history"></i> <span>Riwayat Pinjam</span>
            </a>
            <a href="<?= base_url('riwayat-penitipan') ?>" class="nav-item">
                <i class="fas fa-archive"></i> <span>Riwayat Titip</span>
            </a>
            <a href="<?= base_url('logout') ?>" class="nav-item logout-item">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <!-- GREETING + ADMIN INFO -->
        <div class="greeting-card">
            <div class="greeting-text">
                <h1>Halo, <?= htmlspecialchars(session()->get('admin') ?? 'Admin') ?> 👋</h1>
                <p>Kelola semua peminjaman & penitipan barang dengan mudah. Semua data terkendali.</p>
            </div>
            <div class="admin-badge">
                <i class="fas fa-user-shield"></i>
                <div>
                    <span>Administrator</span>
                    <div class="date-time" id="liveDate"></div>
                </div>
            </div>
        </div>

        <!-- STATISTIK KEREN -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <h3><i class="fas fa-chart-line"></i> Total Peminjaman</h3>
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <div class="stat-number" id="totalPinjam"><?= number_format($total_pinjam ?? 0) ?></div>
                <div class="stat-footer">
                    <i class="fas fa-check-circle" style="color:#10b981;"></i> sepanjang waktu
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <h3><i class="fas fa-clock"></i> Menunggu Persetujuan</h3>
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-number" id="totalMenunggu"><?= number_format($total_menunggu ?? 0) ?></div>
                <div class="stat-footer">
                    <i class="fas fa-spinner fa-pulse"></i> perlu tindakan segera
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <h3><i class="fas fa-warehouse"></i> Menunggu Penitipan</h3>
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="stat-number" id="totalTitip"><?= number_format($total_titip ?? 0) ?></div>
                <div class="stat-footer">
                    <i class="fas fa-calendar-day"></i> proses penitipan aktif
                </div>
            </div>
        </div>

        <!-- AREA AKTIVITAS TERBARU (PREVIEW DINAMIS) -->
        <div class="activity-section">
            <!-- Peminjaman terbaru preview (dummy stylish) -->
            <div class="activity-panel">
                <div class="panel-title">
                    <i class="fas fa-exchange-alt" style="color:#facc15;"></i> Aktivitas Peminjaman Terbaru
                </div>
                <div class="activity-list">
                    <?php if (isset($latest_pinjam) && count($latest_pinjam) > 0): ?>
                        <?php foreach ($latest_pinjam as $item): ?>
                        <div class="activity-item">
                            <div class="activity-icon"><i class="fas fa-user-graduate"></i></div>
                            <div class="activity-detail">
                                <strong><?= esc($item['nama_peminjam'] ?? 'Siswa') ?></strong> meminjam <strong><?= esc($item['barang'] ?? 'Barang') ?></strong>
                                <div class="activity-time"><?= esc($item['tanggal'] ?? 'Baru saja') ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox" style="font-size: 36px; opacity: 0.5;"></i>
                            <p>Belum ada aktivitas peminjaman terbaru</p>
                            <small>Data akan muncul setelah transaksi</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div style="margin-top: 16px; text-align: right;">
                    <a href="<?= base_url('peminjaman') ?>" style="color:#facc15; text-decoration: none; font-size: 13px;">Lihat semua <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Penitipan terbaru preview -->
            <div class="activity-panel">
                <div class="panel-title">
                    <i class="fas fa-dolly" style="color:#10b981;"></i> Aktivitas Penitipan Terbaru
                </div>
                <div class="activity-list">
                    <?php if (isset($latest_titip) && count($latest_titip) > 0): ?>
                        <?php foreach ($latest_titip as $item): ?>
                        <div class="activity-item">
                            <div class="activity-icon"><i class="fas fa-archive"></i></div>
                            <div class="activity-detail">
                                <strong><?= esc($item['nama_penitip'] ?? 'Siswa') ?></strong> menitipkan <strong><?= esc($item['barang_titipan'] ?? 'Barang') ?></strong>
                                <div class="activity-time"><?= esc($item['tanggal_titip'] ?? 'Baru saja') ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-boxes" style="font-size: 36px; opacity: 0.5;"></i>
                            <p>Belum ada penitipan terbaru</p>
                            <small>Mulai catat penitipan sekarang</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div style="margin-top: 16px; text-align: right;">
                    <a href="<?= base_url('penitipan') ?>" style="color:#facc15; text-decoration: none; font-size: 13px;">Kelola penitipan <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- footer elegant -->
        <div style="margin-top: 48px; text-align: center; font-size: 12px; color: #5f7cb0; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 24px;">
            <i class="fas fa-shield-alt"></i> Locker.ID Secure System • Real-time Monitoring
        </div>
    </main>
</div>

<!-- script untuk live date & efek count up (opsional) -->
<script>
    // realtime date
    function updateDate() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const formatted = now.toLocaleDateString('id-ID', options);
        const dateSpan = document.getElementById('liveDate');
        if (dateSpan) dateSpan.innerText = formatted;
    }
    updateDate();

    // efek count-up sederhana (animasi angka)
    function animateNumber(element, target) {
        if (!element) return;
        let current = 0;
        const increment = Math.ceil(target / 40);
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.innerText = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.innerText = current.toLocaleString();
            }
        }, 20);
    }

    // Ambil angka dari php (sudah terisi)
    const totalPinjamElem = document.getElementById('totalPinjam');
    const totalMenungguElem = document.getElementById('totalMenunggu');
    const totalTitipElem = document.getElementById('totalTitip');

    if (totalPinjamElem) {
        const rawPinjam = <?= json_encode(intval($total_pinjam ?? 0)) ?>;
        animateNumber(totalPinjamElem, rawPinjam);
    }
    if (totalMenungguElem) {
        const rawMenunggu = <?= json_encode(intval($total_menunggu ?? 0)) ?>;
        animateNumber(totalMenungguElem, rawMenunggu);
    }
    if (totalTitipElem) {
        const rawTitip = <?= json_encode(intval($total_titip ?? 0)) ?>;
        animateNumber(totalTitipElem, rawTitip);
    }
</script>
</body>
</html>