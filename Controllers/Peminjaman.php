<?php

namespace App\Controllers;

class Peminjaman extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Approve / Reject
        $action = $this->request->getGet('action');
        $id     = $this->request->getGet('id');

        if ($action && $id) {
            $status = $action == 'approve' ? 'Disetujui' : 'Ditolak';
            $db->table('peminjaman')->where('id', $id)->update(['status' => $status]);
            return redirect()->to('/peminjaman');
        }

        $data['peminjaman'] = $db->table('peminjaman')->orderBy('created_at', 'DESC')->get()->getResultArray();
        return view('peminjaman/index', $data);
    }
}