<?php 
// app/Controllers/CvController.php - Controller Lengkap

namespace App\Controllers;

// Jika Anda menggunakan CodeIgniter 4 standard/default:
class CvController extends BaseController
{
    public function index()
    {
        // 1. DATA PRIBADI (Header)
        $data['pribadi'] = [
            'nama' => 'Firginia Lahwa Sakira',
            'profesi' => 'Mahasiswa S1 Teknik Informatika',
            'spesialisasi' => 'Web Development | UI/UX Design',
            'tagline' => 'Saya merupakan Mahasiswa Teknik Informatika S1 yang berdedikasi tinggi dengan fokus mendalam pada pengembangan sistem yang berpusat pada pengguna (user-centric), khususnya dalam ranah UI/UX Design dan Data Analysis. Didukung pengalaman sebagai pengurus organisasi, saya mampu menerjemahkan kebutuhan bisnis menjadi fitur aplikasi yang intuitif, efektif, dan memiliki dampak nyata pada produktivitas tim.',
            'email' => 'lahwasakirafriginia@gmail.com',
            'no_hp' => '081381596579',
            'alamat' => 'Sukabumi, Jawa Barat', 
            // PASTIKAN FOTO INI ADA DI FOLDER public/images/
            'foto_url' => base_url('image/firginia_profil..jpg') 
        ];
        
        // 2. DATA PENGALAMAN (01 - Work Experiences)
        $data['pengalaman'] = [
            [
                'tahun' => '2024-2025',
                'posisi' => 'Sekretaris 1',
                'institusi' => 'Himpunan Mahasiswa Teknik Informatika (HMTI)',
                'deskripsi' => 'Mengelola surat-menyurat dan arsip internal himpunan. Memastikan semua dokumen tercatat rapi.'
            ],
            [
                'tahun' => '2025',
                'posisi' => 'Sekretaris Umum',
                'institusi' => 'Acara Hari Teknik Informatika',
                'deskripsi' => 'Bertanggung jawab atas seluruh administrasi, jadwal rapat, dan dokumentasi acara besar.'
            ],
        ];

        // 3. DATA PENDIDIKAN (02 - Education)
        $data['pendidikan'] = [
            [
                'tahun' => '2023-2027',
                'level' => 'S1',
                'institusi' => 'Universitas Muhammadiyah Sukabumi',
                'jurusan' => 'Teknik Informatika',
                'deskripsi' => 'Mahasiswa aktif tingkat awal dengan IPK yang memuaskan dan fokus pada pengembangan web.'
            ],
            [
                'tahun' => '2020-2023',
                'level' => 'SMK',
                'institusi' => 'SMK Yasti 1 Cilant',
                'jurusan' => 'Teknik Komputer Jaringan',
                'deskripsi' => 'Aktif di OSIS SMK dan berhasil meraih nilai terbaik di bidang jaringan komputer.'
            ]
        ];

        // 4. DATA KEAHLIAN (03 - Skills & Expertise)
        $data['keahlian'] = [
            ['nama' => 'HTML & CSS'],
            ['nama' => 'PHP Codeigniter'],
            ['nama' => 'JavaScript'],
            ['nama' => 'Figma (UI/UX)'],
            ['nama' => 'MySQL/Database'],
            ['nama' => 'Teamwork'],
            ['nama' => 'Communication'],
        ];

        // 5. DATA PROYEK (04 - Projects & Portfolio)
        // INI PENTING: JANGAN SAMPAI ARRAY INI KOSONG ATAU HILANG!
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
        return view('cv_online_view', $data);
    }
}