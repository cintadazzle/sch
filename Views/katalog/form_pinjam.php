<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        .barang-list { background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .barang-item { padding: 8px; border-bottom: 1px solid #ddd; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; color: #333; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 15px; }
        button { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #45a049; }
        .back-btn { display: inline-block; margin-bottom: 15px; color: #2196F3; text-decoration: none; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= base_url('katalog') ?>" class="back-btn">← Kembali ke Katalog</a>
        <h2>📋 Form Peminjaman Barang</h2>

        <?php if(session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="barang-list">
            <strong>Barang yang dipinjam:</strong><br>
            <?php foreach($items as $item): ?>
            <div class="barang-item">
                ✅ <?= $item['nama'] ?> - <strong><?= $item['jumlah'] ?></strong> unit
            </div>
            <?php endforeach; ?>
        </div>

        <form action="<?= base_url('proses-pinjam') ?>" method="POST">
            <?= csrf_field() ?>
            <label>Nama Peminjam *</label>
            <input type="text" name="nama" required placeholder="Masukkan nama lengkap">

            <label>Kelas / NIS *</label>
            <input type="text" name="kelas" required placeholder="Masukkan kelas atau NIS">

            <label>No. Telepon</label>
            <input type="text" name="no_telp" placeholder="Contoh: 08123456789">

            <label>Tanggal Pinjam *</label>
            <input type="date" name="tgl_pinjam" required>

            <label>Tanggal Kembali *</label>
            <input type="date" name="tgl_kembali" required>

            <label>Tujuan Peminjaman *</label>
            <textarea name="tujuan" rows="3" required placeholder="Masukkan tujuan meminjam barang"></textarea>

            <?php foreach($items as $item): ?>
            <input type="hidden" name="barang_nama[]" value="<?= $item['nama'] ?>">
            <input type="hidden" name="barang_jumlah[]" value="<?= $item['jumlah'] ?>">
            <?php endforeach; ?>

            <button type="submit">AJUKAN PEMINJAMAN</button>
        </form>
    </div>

    <script>
        let today = new Date().toISOString().split('T')[0];
        let tglPinjam = document.querySelector('input[name="tgl_pinjam"]');
        let tglKembali = document.querySelector('input[name="tgl_kembali"]');
        tglPinjam.min = today;
        tglKembali.min = today;
        tglPinjam.onchange = function() {
            tglKembali.min = this.value;
            if (tglKembali.value < this.value) tglKembali.value = '';
        };
    </script>
</body>
</html>