<?php

namespace App\Controllers;

class Pengembalian extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        if ($this->request->getPost('kembalikan')) {
            $id = $this->request->getPost('id');

            // Ambil data dulu SEBELUM update status
            $data = $db->table('peminjaman')->where('id', $id)->get()->getRowArray();

            // Update status jadi Kembali
            $db->table('peminjaman')->where('id', $id)->update(['status' => 'Kembali']);

            // Tambah stok barang
            $db->query("UPDATE barang SET stok = stok + {$data['jumlah']} WHERE nama_barang = '{$data['barang']}'");

            return redirect()->to('/pengembalian')->with('success', 'Pengembalian dicatat!');
        }

        $data['peminjaman'] = $db->table('peminjaman')
                                 ->where('status', 'Disetujui')
                                 ->orderBy('tgl_kembali', 'ASC')
                                 ->get()
                                 ->getResultArray();

        return view('pengembalian/index', $data);
    }
}