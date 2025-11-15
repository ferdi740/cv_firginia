<?php 
namespace App\Controllers;

// Panggil KETIGA model
use App\Models\CvModel; 
use App\Models\PengalamanModel; 
use App\Models\PendidikanModel;

class CvController extends BaseController
{
    public function index()
    {
        // 1. Buat "koneksi" ke semua Model
        $bioModel = new CvModel();
        $pengalamanModel = new PengalamanModel(); 
        $pendidikanModel = new PendidikanModel();
        
        // 2. Ambil data biodata dari database
        $biodata = $bioModel->getBiodata(1);

        if (!$biodata) {
            $biodata = [
                'nama' => 'Data Tidak Ditemukan', 'profesi' => '', 'deskripsi' => '',
                'email' => '', 'telepon' => '', 'alamat' => 'Kota Tidak Ditemukan',
            ];
        }

        // 3. DATA PRIBADI (Header) - DINAMIS
        $data['pribadi'] = [
            'nama'         => $biodata['nama'],
            'profesi'      => $biodata['profesi'], 
            'spesialisasi' => $biodata['profesi'], 
            'tagline'      => $biodata['deskripsi'],
            'email'        => $biodata['email'],     
            'no_hp'        => $biodata['telepon'],   
            'alamat'       => $biodata['alamat'], // Ini nampilin alamat lengkap (sesuai request lo)
            'foto_url'     => base_url('image/firginia_profil..jpg') 
        ];
        
        // 4. DATA PENGALAMAN (01 - Work Experiences) - DINAMIS
        $data['pengalaman'] = $pengalamanModel->getAllPengalaman();
        
        // 5. DATA PENDIDIKAN (02 - Education) - DINAMIS
        $data['pendidikan'] = $pendidikanModel->getAllPendidikan();
        
        

        
        // ===============================================================
        // DATA DI BAWAH INI MASIH DUMMY 
        // ===============================================================

        // 6. DATA KEAHLIAN (03 - Skills & Expertise)
        $data['keahlian'] = [
            ['nama' => 'HTML & CSS'],
            ['nama' => 'PHP Codeigniter'],
            ['nama' => 'JavaScript'],
            ['nama' => 'Figma (UI/UX)'],
            ['nama' => 'MySQL/Database'],
            ['nama' => 'Teamwork'],
            ['nama' => 'Communication'],
        ];

        // 7. DATA PROYEK (04 - Projects & Portfolio)
        $data['proyek'] = [
            [
                'nama' => 'Sistem Informasi Akademik Web',
                'tahun' => '2024',
                'deskripsi' => 'Pengembangan dashboard akademik menggunakan CodeIgniter 4 dan MySQL, bertujuan mempermudah administrasi nilai.'
            ],
            [
                'nama' => 'Aplikasi Mobile E-commerce UI/UX',
                'tahun' => '2023',
                'deskripsi' => 'Perancangan antarmuka pengguna (UI/UX) untuk aplikasi belanja online menggunakan Figma dengan fokus pada user journey yang intuitif.'
            ]
        ];
        
        // Kirim data ke view
        // ... kode data proyek ...

// Kirim data ke view
return view('cv_online_view', $data);
    }
}