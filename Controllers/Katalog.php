<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $data['barang'] = $db->table('barang')->get()->getResultArray();
        return view('katalog/index', $data);
    }

    public function formPinjam()
    {
        $keranjang = json_decode($this->request->getPost('keranjang'), true);

        if (empty($keranjang)) {
            return redirect()->to('/katalog');
        }

        $items = array_values($keranjang);
        return view('katalog/form_pinjam', ['items' => $items, 'keranjang' => $this->request->getPost('keranjang')]);
    }

    public function prosesPinjam()
    {
        $nama       = $this->request->getPost('nama');
        $kelas      = $this->request->getPost('kelas');
        $no_telp    = $this->request->getPost('no_telp');
        $tgl_pinjam = $this->request->getPost('tgl_pinjam');
        $tgl_kembali= $this->request->getPost('tgl_kembali');
        $tujuan     = $this->request->getPost('tujuan');
        $barang_nama  = $this->request->getPost('barang_nama');
        $barang_jumlah= $this->request->getPost('barang_jumlah');

        if (empty($nama) || empty($kelas) || empty($tgl_pinjam) || empty($tgl_kembali) || empty($tujuan)) {
            return redirect()->back()->with('error', 'Semua field harus diisi!');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            for ($i = 0; $i < count($barang_nama); $i++) {
                $barang = $barang_nama[$i];
                $jumlah = $barang_jumlah[$i];

                // Cek stok
                $stok = $db->table('barang')->where('nama_barang', $barang)->get()->getRowArray();

                if ($stok['stok'] < $jumlah) {
                    throw new \Exception("Stok $barang tidak mencukupi! Tersedia: {$stok['stok']}");
                }

                // Simpan peminjaman
                $db->table('peminjaman')->insert([
                    'nama_peminjam' => $nama,
                    'kelas'         => $kelas,
                    'no_telp'       => $no_telp,
                    'barang'        => $barang,
                    'jumlah'        => $jumlah,
                    'tgl_pinjam'    => $tgl_pinjam,
                    'tgl_kembali'   => $tgl_kembali,
                    'tujuan'        => $tujuan,
                    'status'        => 'Menunggu',
                ]);

                // Kurangi stok
                $db->table('barang')->where('nama_barang', $barang)->set('stok', "stok - $jumlah", false)->update();
            }

            $db->transComplete();
            return redirect()->to('/')->with('success', 'Peminjaman berhasil diajukan!');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}