<?php

namespace App\Models;

use CodeIgniter\Model;

class SertifikatModel extends Model
{
    protected $table = 'sertifikat';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nomor_sertifikat',
        'nama_peserta',
        'nama_pelatihan',
        'tanggal_pelatihan',
        'penyelenggara',
        'hash_code'
    ];

    protected $useTimestamps = true;
}