<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SertifikatModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $sertifikatModel = new SertifikatModel();
        $userModel = new UserModel();

        $sertifikat = $sertifikatModel->findAll();

        $valid = 0;
        $rusak = 0;

        foreach ($sertifikat as $s) {

            $hashBaru = hash(
                'sha256',
                $s['nomor_sertifikat'] .
                $s['nama_peserta'] .
                $s['nama_pelatihan'] .
                $s['tanggal_pelatihan'] .
                $s['penyelenggara']
            );

            if ($hashBaru === $s['hash_code']) {

                $valid++;

            } else {

                $rusak++;

            }
        }

        $data = [
            'totalSertifikat' => count($sertifikat),
            'totalUser' => $userModel->countAll(),
            'valid' => $valid,
            'rusak' => $rusak
        ];

        return view('dashboard/index', $data);
    }
}


