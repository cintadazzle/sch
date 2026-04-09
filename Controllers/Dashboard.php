<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // Total peminjaman keseluruhan
        $total_pinjam = $db->table('peminjaman')->countAll();

        // Total peminjaman hari ini
        $total_pinjam_hari_ini = $db->table('peminjaman')
                                    ->where('DATE(created_at)', $today)
                                    ->countAllResults();

        // Menunggu persetujuan
        $total_menunggu = $db->table('peminjaman')
                             ->where('status', 'Menunggu')
                             ->countAllResults();

        // Menunggu penitipan
        $total_titip = $db->table('penitipan')
                          ->where('status', 'Menunggu')
                          ->countAllResults();

        // Total dikembalikan hari ini
        $total_kembali_hari_ini = $db->table('peminjaman')
                                     ->where('status', 'Kembali')
                                     ->where('DATE(created_at)', $today)
                                     ->countAllResults();

        $data = [
            'total_pinjam'          => $total_pinjam,
            'total_pinjam_hari_ini' => $total_pinjam_hari_ini,
            'total_menunggu'        => $total_menunggu,
            'total_titip'           => $total_titip,
            'total_kembali_hari_ini'=> $total_kembali_hari_ini,
        ];

        return view('dashboard/index', $data);
    }
}