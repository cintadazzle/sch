<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Locker.ID | Pengembalian Barang</title>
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
            overflow-x: auto;
        }

        /* animated orbs */
        .orb-bg {
            position: fixed;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, #3b82f6, #1e3a8a);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            top: -20vh;
            left: -20vw;
            pointer-events: none;
            z-index: 0;
        }
        .orb-bg2 {
            position: fixed;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, #10b981, #047857);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.2;
            bottom: -30vh;
            right: -15vw;
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            display: flex;
            position: relative;
            z-index: 2;
        }

        /* SIDEBAR PREMIUM (konsisten dengan halaman lain) */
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

        /* MAIN CONTENT */
        .main {
            flex: 1;
            padding: 28px 36px;
            overflow-x: auto;
        }

        /* header glass */
        .page-header {
            background: rgba(15, 25, 45, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 20px 28px;
            margin-bottom: 32px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #94a3f8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .page-header p {
            color: #9cb2e0;
            margin-top: 6px;
        }
        .info-badge {
            background: rgba(0,0,0,0.4);
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 14px;
            font-weight: 600;
        }

        /* flash success */
        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            backdrop-filter: blur(8px);
            border-left: 4px solid #10b981;
            padding: 16px 20px;
            border-radius: 24px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #a7f3d0;
            animation: fadeSlide 0.4s ease;
        }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* TABLE MODERN */
        .table-container {
            background: rgba(12, 22, 40, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 4px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            overflow-x: auto;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.3);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 800px;
        }
        th {
            text-align: left;
            padding: 18px 16px;
            background: rgba(0, 0, 0, 0.3);
            color: #facc15;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        td {
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #e2edff;
            vertical-align: middle;
        }
        tr:hover td {
            background: rgba(37, 99, 235, 0.15);
        }

        /* tombol return */
        .btn-return {
            background: linear-gradient(95deg, #10b981, #047857);
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            color: white;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(16,185,129,0.3);
        }
        .btn-return:hover {
            transform: translateY(-2px);
            background: linear-gradient(95deg, #34d399, #10b981);
            box-shadow: 0 8px 18px rgba(16,185,129,0.4);
        }
        .empty-state {
            text-align: center;
            padding: 48px;
            color: #7e9ad0;
        }
        .empty-state i {
            font-size: 56px;
            margin-bottom: 16px;
            opacity: 0.5;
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
            }
            .logo-area { margin-bottom: 0; border: none; width: auto; }
            .nav-menu { flex-direction: row; flex-wrap: wrap; justify-content: center; width: auto; margin-top: 0; gap: 6px; }
            .nav-item { padding: 8px 16px; font-size: 13px; }
            .logout-item { margin-top: 0; }
            .main { padding: 20px; }
        }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #0a0f1a; }
        ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 8px; }
    </style>
</head>
<body>
<div class="orb-bg"></div>
<div class="orb-bg2"></div>

<div class="wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo-area">
            <i class="fas fa-cube"></i>
            <h2>Locker<span style="color:#facc15;">.ID</span></h2>
        </div>
        <div class="nav-menu">
            <a href="<?= base_url('dashboard') ?>" class="nav-item">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="<?= base_url('peminjaman') ?>" class="nav-item">
                <i class="fas fa-book-open"></i> <span>Data Peminjaman</span>
            </a>
            <a href="<?= base_url('penitipan') ?>" class="nav-item">
                <i class="fas fa-boxes"></i> <span>Data Penitipan</span>
            </a>
            <a href="<?= base_url('pengembalian') ?>" class="nav-item active">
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
        <div class="page-header">
            <div>
                <h1><i class="fas fa-arrow-left"></i> Pencatatan Pengembalian</h1>
                <p>Catat pengembalian barang yang sedang dipinjam oleh siswa</p>
            </div>
            <div class="info-badge">
                <i class="fas fa-chart-simple"></i> Aktif: <?= count($peminjaman ?? []) ?> peminjaman berjalan
            </div>
        </div>

        <!-- Flash message sukses -->
        <?php if(session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <i class="fas fa-check-circle" style="font-size: 20px;"></i>
            <span><?= htmlspecialchars(session()->getFlashdata('success')) ?></span>
        </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($peminjaman) && is_array($peminjaman)): ?>
                        <?php foreach($peminjaman as $row): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars($row['id']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                            <td><?= htmlspecialchars($row['barang']) ?></td>
                            <td><?= (int)$row['jumlah'] ?> unit</td>
                            <td><?= htmlspecialchars($row['tgl_pinjam']) ?></td>
                            <td><?= htmlspecialchars($row['tgl_kembali']) ?></td>
                            <td>
                                <form method="POST" action="<?= base_url('pengembalian') ?>" onsubmit="return confirm('Kembalikan barang ini? Stok akan otomatis bertambah.')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="kembalikan" class="btn-return">
                                        <i class="fas fa-check-circle"></i> Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-box-open"></i>
                                <p>Tidak ada peminjaman aktif yang perlu dikembalikan saat ini.</p>
                                <small style="opacity:0.7;">Semua barang sudah kembali atau belum ada peminjaman disetujui.</small>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- footer note -->
        <div style="margin-top: 28px; text-align: right; font-size: 12px; color: #5f7cb0;">
            <i class="fas fa-shield-alt"></i> Sistem pencatatan real-time • Stok otomatis diperbarui
        </div>
    </main>
</div>

<!-- optional script untuk konfirmasi sudah pakai confirm bawaan -->
<script>
    // Tidak ada intervensi besar, hanya memastikan user friendly
    console.log("Halaman pengembalian siap");
</script>
</body>
</html>