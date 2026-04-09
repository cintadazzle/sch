<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Locker.ID | Katalog Barang</title>
    <!-- Google Fonts & Font Awesome -->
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
            background: radial-gradient(circle at 10% 20%, #0a0f2a, #020617);
            min-height: 100vh;
            padding: 32px 24px;
            position: relative;
            color: #eef5ff;
        }

        /* animated background orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
            animation: floatOrb 20s infinite alternate ease-in-out;
        }
        .orb1 { width: 60vw; height: 60vw; background: #3b82f6; top: -20vh; left: -20vw; }
        .orb2 { width: 50vw; height: 50vw; background: #f59e0b; bottom: -30vh; right: -15vw; animation-duration: 25s; }
        .orb3 { width: 40vw; height: 40vw; background: #10b981; top: 40vh; right: 5vw; animation-duration: 18s; opacity: 0.25; }
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(5%, 8%) scale(1.2); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* header glass */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(16px);
            padding: 16px 28px;
            border-radius: 80px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .back-btn {
            background: linear-gradient(95deg, #f59e0b, #ea580c);
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            color: #0f172a;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
            box-shadow: 0 4px 12px rgba(245,158,11,0.3);
        }
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245,158,11,0.4);
        }
        .header h1 {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #facc15);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        .search-box {
            background: rgba(255,255,255,0.08);
            border-radius: 60px;
            padding: 4px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .search-box i {
            color: #facc15;
        }
        .search-box input {
            background: transparent;
            border: none;
            padding: 12px 8px;
            font-size: 14px;
            color: white;
            outline: none;
            width: 220px;
            font-family: inherit;
        }
        .search-box input::placeholder {
            color: #9cb2e6;
        }

        /* katalog grid */
        .katalog {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 28px;
            margin: 30px 0 40px;
        }
        .card {
            background: rgba(12, 22, 40, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 28px 20px;
            text-align: center;
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 0%, rgba(245,158,11,0.2), transparent);
            opacity: 0;
            transition: opacity 0.5s;
        }
        .card:hover::before {
            opacity: 1;
        }
        .card:hover {
            transform: translateY(-8px);
            border-color: rgba(245, 158, 11, 0.5);
            box-shadow: 0 25px 40px -12px rgba(0,0,0,0.5);
        }
        .card h3 {
            font-size: 22px;
            font-weight: 700;
            margin: 12px 0 8px;
            background: linear-gradient(135deg, #fff, #cbd5f0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .stok {
            display: inline-block;
            background: rgba(16, 185, 129, 0.2);
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
            color: #6ee7b7;
            margin: 12px 0;
        }
        .counter {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 20px 0 10px;
        }
        .counter button {
            width: 44px;
            height: 44px;
            font-size: 20px;
            font-weight: bold;
            border: none;
            background: rgba(255,255,255,0.1);
            color: #facc15;
            border-radius: 60px;
            cursor: pointer;
            transition: all 0.2s;
            backdrop-filter: blur(4px);
        }
        .counter button:hover {
            background: #f59e0b;
            color: #0f172a;
            transform: scale(1.05);
        }
        .jumlah {
            font-size: 24px;
            font-weight: 800;
            min-width: 40px;
            color: white;
        }
        /* aksi pinjam */
        .aksi {
            text-align: center;
            margin: 20px 0 30px;
        }
        .btn-pinjam {
            background: linear-gradient(105deg, #f59e0b, #ea580c);
            border: none;
            padding: 16px 42px;
            border-radius: 80px;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            box-shadow: 0 8px 24px rgba(245,158,11,0.4);
            font-family: inherit;
        }
        .btn-pinjam:hover {
            transform: scale(1.02) translateY(-3px);
            box-shadow: 0 20px 32px rgba(245,158,11,0.6);
            background: linear-gradient(105deg, #fbbf24, #f97316);
        }
        /* selected items box */
        .selected-items {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(16px);
            border-radius: 32px;
            padding: 18px 24px;
            margin-top: 20px;
            border: 1px solid rgba(245,158,11,0.4);
            color: #eef5ff;
            font-size: 14px;
            display: none;
            animation: fadeSlideUp 0.3s ease;
        }
        .selected-items strong {
            color: #facc15;
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* empty state */
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            padding: 60px;
            background: rgba(0,0,0,0.3);
            border-radius: 48px;
            color: #9cb2e6;
        }
        /* responsif */
        @media (max-width: 680px) {
            body { padding: 20px 16px; }
            .header { flex-direction: column; align-items: stretch; border-radius: 40px; }
            .search-box { width: 100%; }
            .search-box input { width: 100%; }
            .katalog { gap: 20px; }
        }
        /* scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0a0f1a; }
        ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 8px; }
    </style>
</head>
<body>
<div class="orb orb1"></div>
<div class="orb orb2"></div>
<div class="orb orb3"></div>

<div class="container">
    <div class="header">
        <a href="<?= base_url('/') ?>" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
        <h1><i class="fas fa-cube"></i> KATALOG BARANG</h1>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="search" placeholder="Cari barang...">
        </div>
    </div>

    <div class="katalog" id="katalog">
        <?php if (!empty($barang) && is_array($barang)): ?>
            <?php foreach($barang as $row): ?>
            <div class="card" data-nama="<?= strtolower(htmlspecialchars($row['nama_barang'])) ?>">
                <div style="font-size: 48px; margin-bottom: 8px;">📦</div>
                <h3><?= htmlspecialchars($row['nama_barang']) ?></h3>
                <div class="stok"><i class="fas fa-boxes"></i> Stok: <span id="stok-<?= $row['id'] ?>"><?= (int)$row['stok'] ?></span></div>
                <div class="counter">
                    <button class="minus" data-id="<?= $row['id'] ?>" data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"><i class="fas fa-minus"></i></button>
                    <span class="jumlah" id="jml-<?= $row['id'] ?>">0</span>
                    <button class="plus" data-id="<?= $row['id'] ?>" data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"><i class="fas fa-plus"></i></button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state"><i class="fas fa-box-open" style="font-size: 48px;"></i><p>Belum ada barang tersedia</p></div>
        <?php endif; ?>
    </div>

    <div class="aksi">
        <button class="btn-pinjam" id="btnPinjam"><i class="fas fa-hand-holding-heart"></i> PINJAM BARANG</button>
    </div>

    <div class="selected-items" id="selectedItems"></div>
</div>

<script>
    let keranjang = {};

    function updateTampilan() {
        let total = Object.keys(keranjang).length;
        let btn = document.getElementById('btnPinjam');
        let selectedDiv = document.getElementById('selectedItems');

        if (total > 0) {
            btn.innerHTML = `<i class="fas fa-shopping-cart"></i> PINJAM (${total} item)`;
            btn.style.background = "linear-gradient(105deg, #10b981, #047857)";
            btn.style.boxShadow = "0 8px 24px rgba(16,185,129,0.4)";
            let html = '<strong><i class="fas fa-clipboard-list"></i> Barang dipilih:</strong><ul style="margin-top: 12px; list-style: none;">';
            for (let id in keranjang) {
                html += `<li style="margin-bottom: 8px;">📌 ${keranjang[id].nama} : <strong>${keranjang[id].jumlah}</strong> unit</li>`;
            }
            html += '</ul><small style="opacity:0.7;">Klik pinjam untuk melanjutkan</small>';
            selectedDiv.innerHTML = html;
            selectedDiv.style.display = 'block';
        } else {
            btn.innerHTML = `<i class="fas fa-hand-holding-heart"></i> PINJAM BARANG`;
            btn.style.background = "linear-gradient(105deg, #f59e0b, #ea580c)";
            btn.style.boxShadow = "0 8px 24px rgba(245,158,11,0.4)";
            selectedDiv.style.display = 'none';
        }
    }

    // event binding untuk plus/minus (dynamic jika barang ditambah via ajax, tapi kita pasang dari awal)
    function bindEvents() {
        document.querySelectorAll('.plus').forEach(btn => {
            btn.removeEventListener('click', plusHandler);
            btn.addEventListener('click', plusHandler);
        });
        document.querySelectorAll('.minus').forEach(btn => {
            btn.removeEventListener('click', minusHandler);
            btn.addEventListener('click', minusHandler);
        });
    }

    function plusHandler(e) {
        let btn = e.currentTarget;
        let id = btn.dataset.id;
        let nama = btn.dataset.nama;
        let stokElem = document.getElementById('stok-' + id);
        if (!stokElem) return;
        let stok = parseInt(stokElem.innerText);
        let span = document.getElementById('jml-' + id);
        let jumlah = parseInt(span.innerText);
        if (jumlah < stok) {
            let baru = jumlah + 1;
            span.innerText = baru;
            if (keranjang[id]) {
                keranjang[id].jumlah = baru;
            } else {
                keranjang[id] = { id: id, nama: nama, jumlah: baru };
            }
            updateTampilan();
        } else {
            // efek notifikasi kustom ringan
            let notif = document.createElement('div');
            notif.innerText = '⚠️ Stok tidak mencukupi!';
            notif.style.position = 'fixed';
            notif.style.bottom = '20px';
            notif.style.left = '50%';
            notif.style.transform = 'translateX(-50%)';
            notif.style.background = '#e74c3c';
            notif.style.color = 'white';
            notif.style.padding = '12px 24px';
            notif.style.borderRadius = '60px';
            notif.style.zIndex = '999';
            notif.style.backdropFilter = 'blur(8px)';
            notif.style.fontWeight = 'bold';
            document.body.appendChild(notif);
            setTimeout(() => notif.remove(), 2000);
        }
    }

    function minusHandler(e) {
        let btn = e.currentTarget;
        let id = btn.dataset.id;
        let span = document.getElementById('jml-' + id);
        let jumlah = parseInt(span.innerText);
        if (jumlah > 0) {
            let baru = jumlah - 1;
            span.innerText = baru;
            if (baru === 0) {
                delete keranjang[id];
            } else {
                keranjang[id].jumlah = baru;
            }
            updateTampilan();
        }
    }

    bindEvents();

    // search filter dengan animasi smooth
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            document.querySelectorAll('.card').forEach(card => {
                let nama = card.getAttribute('data-nama') || '';
                if (nama.includes(value)) {
                    card.style.display = '';
                    card.style.animation = 'fadeSlideUp 0.2s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // proses pinjam: kirim form dengan data keranjang
    document.getElementById('btnPinjam').onclick = function() {
        if (Object.keys(keranjang).length === 0) {
            let notif = document.createElement('div');
            notif.innerText = '📭 Silakan pilih barang terlebih dahulu!';
            notif.style.position = 'fixed';
            notif.style.bottom = '20px';
            notif.style.left = '50%';
            notif.style.transform = 'translateX(-50%)';
            notif.style.background = '#f97316';
            notif.style.color = '#0f172a';
            notif.style.padding = '12px 24px';
            notif.style.borderRadius = '60px';
            notif.style.fontWeight = 'bold';
            notif.style.zIndex = '999';
            document.body.appendChild(notif);
            setTimeout(() => notif.remove(), 2000);
            return;
        }
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('form-pinjam') ?>';
        let input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'keranjang';
        input.value = JSON.stringify(keranjang);
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    };
</script>
</body>
</html>