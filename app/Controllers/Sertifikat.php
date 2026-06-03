<?php

namespace App\Controllers;


use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SertifikatModel;

class Sertifikat extends BaseController
{
    protected $sertifikatModel;

    public function __construct()
    {
        $this->sertifikatModel = new SertifikatModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $sertifikat = $this->sertifikatModel
                ->like('nama_peserta', $keyword)
                ->paginate(5);
        } else {
            $sertifikat = $this->sertifikatModel
                ->paginate(5);
        }

        foreach ($sertifikat as &$s) {

    $hashBaru = hash(
        'sha256',
        $s['nomor_sertifikat'] .
        $s['nama_peserta'] .
        $s['nama_pelatihan'] .
        $s['tanggal_pelatihan'] .
        $s['penyelenggara']
    );

    $s['status_integrity'] =
        ($hashBaru === $s['hash_code'])
        ? 'VALID'
        : 'DIMANIPULASI';
}

        $data = [
            'sertifikat' => $sertifikat,
            'pager' => $this->sertifikatModel->pager
        ];

        return view('sertifikat/index', $data);
    }

    public function create()
    {
        return view('sertifikat/create');
    }

    public function store()
    {
        $nomor = $this->request->getPost('nomor_sertifikat');
        $nama = $this->request->getPost('nama_peserta');
        $pelatihan = $this->request->getPost('nama_pelatihan');
        $tanggal = $this->request->getPost('tanggal_pelatihan');
        $penyelenggara = $this->request->getPost('penyelenggara');

        $hash = hash(
            'sha256',
            $nomor .
            $nama .
            $pelatihan .
            $tanggal .
            $penyelenggara
        );

        $this->sertifikatModel->save([
            'nomor_sertifikat' => $nomor,
            'nama_peserta' => $nama,
            'nama_pelatihan' => $pelatihan,
            'tanggal_pelatihan' => $tanggal,
            'penyelenggara' => $penyelenggara,
            'hash_code' => $hash
        ]);

        return redirect()->to('/sertifikat')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['sertifikat'] = $this->sertifikatModel->find($id);

        return view('sertifikat/edit', $data);
    }

    public function update($id)
    {
        $nomor = $this->request->getPost('nomor_sertifikat');
        $nama = $this->request->getPost('nama_peserta');
        $pelatihan = $this->request->getPost('nama_pelatihan');
        $tanggal = $this->request->getPost('tanggal_pelatihan');
        $penyelenggara = $this->request->getPost('penyelenggara');

        $hash = hash(
            'sha256',
            $nomor .
            $nama .
            $pelatihan .
            $tanggal .
            $penyelenggara
        );

        $this->sertifikatModel->update($id, [
            'nomor_sertifikat' => $nomor,
            'nama_peserta' => $nama,
            'nama_pelatihan' => $pelatihan,
            'tanggal_pelatihan' => $tanggal,
            'penyelenggara' => $penyelenggara,
            'hash_code' => $hash
        ]);

        return redirect()->to('/sertifikat')->with('success','Data berhasil diupdate');
    }

    public function delete($id)
    {
        $this->sertifikatModel->delete($id);

        return redirect()->to('/sertifikat')->with('success','Data berhasil dihapus');
    }

    public function verify($id)
{
    $data = $this->sertifikatModel->find($id);

    $hashBaru = hash(
        'sha256',
        $data['nomor_sertifikat'] .
        $data['nama_peserta'] .
        $data['nama_pelatihan'] .
        $data['tanggal_pelatihan'] .
        $data['penyelenggara']
    );

    if ($hashBaru === $data['hash_code']) {

        $status = 'VALID';

    } else {

        $status = 'DIMANIPULASI';

    }

    return view('sertifikat/verify', [
        'sertifikat' => $data,
        'status' => $status
    ]);
}
}

