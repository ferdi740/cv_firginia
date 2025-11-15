<?php

namespace App\Controllers;

// MODEL YANG DIPAKE (SUDAH TIDAK ADA UserModel)
use App\Models\CvModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\ProyekModel;
// Kita HAPUS 'use App\Models\UserModel;'

class AdminController extends BaseController
{
    protected $cvModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $keahlianModel;
    protected $proyekModel;
    // Kita HAPUS 'protected $userModel;'

    public function __construct()
    {
        $this->cvModel = new CvModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->keahlianModel = new KeahlianModel();
        $this->proyekModel = new ProyekModel();
        // Kita HAPUS '$this->userModel = new UserModel();'
    }

    // ==========================================================
    // FUNGSI login(), attemptLogin(), dan logout()
    // SEMUA DIHAPUS.
    // Ini semua sudah di-handle OTOMATIS oleh Shield.
    // ==========================================================

    public function logout()
    {
        auth()->logout();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    // ✅ DASHBOARD (Ini tetap ada)
    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Admin',
            'total_pendidikan' => $this->pendidikanModel->countAll(),
            'total_pengalaman' => $this->pengalamanModel->countAll(),
            'total_keahlian' => $this->keahlianModel->countAll(),
            'total_proyek' => $this->proyekModel->countAll(),
            'biodata' => $this->cvModel->find(1)
        ];

        return view('admin/dashboard', $data);
    }

    // ✅ BIODATA MANAGEMENT (Ini tetap ada)
    public function biodata()
    {
        $data = [
            'title' => 'Kelola Biodata',
            'biodata' => $this->cvModel->find(1)
        ];

        return view('admin/biodata', $data);
    }

    public function updateBiodata()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'profesi' => $this->request->getPost('profesi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'email' => $this->request->getPost('email'),
            'telepon' => $this->request->getPost('telepon')
        ];

        $this->cvModel->update(1, $data);
        return redirect()->to('/admin/biodata')->with('success', 'Biodata berhasil diperbarui!');
    }

    // ✅ PENDIDIKAN MANAGEMENT (Ini tetap ada)
    public function pendidikan()
    {
        $data = [
            'title' => 'Kelola Pendidikan',
            'pendidikan' => $this->pendidikanModel->findAll()
        ];

        return view('admin/pendidikan', $data);
    }

    public function addPendidikan()
    {
        $data = [
            'jenjang' => $this->request->getPost('jenjang'),
            'instansi' => $this->request->getPost('instansi'),
            'tahun_mulai' => $this->request->getPost('tahun_mulai'),
            'tahun_selesai' => $this->request->getPost('tahun_selesai'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        $this->pendidikanModel->insert($data);
        return redirect()->to('/admin/pendidikan')->with('success', 'Data pendidikan berhasil ditambahkan!');
    }

    public function updatePendidikan($id)
    {
        $data = [
            'jenjang' => $this->request->getPost('jenjang'),
            'instansi' => $this->request->getPost('instansi'),
            'tahun_mulai' => $this->request->getPost('tahun_mulai'),
            'tahun_selesai' => $this->request->getPost('tahun_selesai'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        $this->pendidikanModel->update($id, $data);
        return redirect()->to('/admin/pendidikan')->with('success', 'Data pendidikan berhasil diperbarui!');
    }

    public function deletePendidikan($id)
    {
        $this->pendidikanModel->delete($id);
        return redirect()->to('/admin/pendidikan')->with('success', 'Data pendidikan berhasil dihapus!');
    }

    // ✅ PENGALAMAN MANAGEMENT - LENGKAP (Ini tetap ada)
    public function pengalaman()
    {
        $data = [
            'title' => 'Kelola Pengalaman',
            'pengalaman' => $this->pengalamanModel->findAll()
        ];

        return view('admin/pengalaman', $data);
    }

    public function addPengalaman()
    {
        $data = [
            'posisi' => $this->request->getPost('posisi'),
            'tempat' => $this->request->getPost('tempat'),
            'tahun' => $this->request->getPost('tahun'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $this->pengalamanModel->insert($data);
        return redirect()->to('/admin/pengalaman')->with('success', 'Data pengalaman berhasil ditambahkan!');
    }

    public function updatePengalaman($id)
    {
        $data = [
            'posisi' => $this->request->getPost('posisi'),
            'tempat' => $this->request->getPost('tempat'),
            'tahun' => $this->request->getPost('tahun'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $this->pengalamanModel->update($id, $data);
        return redirect()->to('/admin/pengalaman')->with('success', 'Data pengalaman berhasil diperbarui!');
    }

    public function deletePengalaman($id)
    {
        $this->pengalamanModel->delete($id);
        return redirect()->to('/admin/pengalaman')->with('success', 'Data pengalaman berhasil dihapus!');
    }

    // ✅ KEAHLIAN MANAGEMENT - LENGKAP (Ini tetap ada)
    public function keahlian()
    {
        $data = [
            'title' => 'Kelola Keahlian',
            'keahlian' => $this->keahlianModel->findAll()
        ];

        return view('admin/keahlian', $data);
    }

    public function addKeahlian()
    {
        $data = [
            'nama_keahlian' => $this->request->getPost('nama_keahlian'),
            'tingkat' => $this->request->getPost('tingkat')
        ];

        $this->keahlianModel->insert($data);
        return redirect()->to('/admin/keahlian')->with('success', 'Data keahlian berhasil ditambahkan!');
    }

    public function updateKeahlian($id)
    {
        $data = [
            'nama_keahlian' => $this->request->getPost('nama_keahlian'),
            'tingkat' => $this->request->getPost('tingkat')
        ];

        $this->keahlianModel->update($id, $data);
        return redirect()->to('/admin/keahlian')->with('success', 'Data keahlian berhasil diperbarui!');
    }

    public function deleteKeahlian($id)
    {
        $this->keahlianModel->delete($id);
        return redirect()->to('/admin/keahlian')->with('success', 'Data keahlian berhasil dihapus!');
    }

    // ✅ PROYEK MANAGEMENT - LENGKAP (Ini tetap ada)
    public function proyek()
    {
        $data = [
            'title' => 'Kelola Proyek & Portfolio',
            'proyek' => $this->proyekModel->findAll()
        ];

        return view('admin/proyek', $data);
    }

    public function addProyek()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'tahun' => $this->request->getPost('tahun'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'teknologi' => $this->request->getPost('teknologi'),
            'link' => $this->request->getPost('link')
        ];

        $this->proyekModel->insert($data);
        return redirect()->to('/admin/proyek')->with('success', 'Data proyek berhasil ditambahkan!');
    }

    public function updateProyek($id)
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'tahun' => $this->request->getPost('tahun'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'teknologi' => $this->request->getPost('teknologi'),
            'link' => $this->request->getPost('link')
        ];

        $this->proyekModel->update($id, $data);
        return redirect()->to('/admin/proyek')->with('success', 'Data proyek berhasil diperbarui!');
    }

    public function deleteProyek($id)
    {
        $this->proyekModel->delete($id);
        return redirect()->to('/admin/proyek')->with('success', 'Data proyek berhasil dihapus!');
    }

    // ✅ SETTINGS/UPDATE PASSWORD (Ini tetap ada)
    public function settings()
    {
        $data = [
            'title' => 'Pengaturan'
        ];

        return view('admin/settings', $data);
    }

    // HAPUS FUNGSI updatePassword() YANG LAMA (karena masih manual)
}