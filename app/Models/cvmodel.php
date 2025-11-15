<?php

/**
 * Class CvModel
 * * Model ini bertanggung jawab untuk mengelola dan menyediakan semua data CV 
 * yang akan ditampilkan di View.
 */
class CvModel {

    /**
     * Metode untuk mengambil semua data pribadi dan profesional CV.
     * * @return array Mengembalikan array asosiatif yang berisi seluruh data CV.
     */
    public function getDataCv() {
        // Data disusun dalam bentuk array asosiatif agar mudah diakses di Controller/View
        $data = [
            'pribadi' => [
                'nama'          => 'Firginia Lahwa Sakira',
                'profesi'       => 'Mahasiswa S1 Teknik Informatika',
                'spesialisasi'  => 'UI/UX & Web Developer', // BARU: Tambahkan spesialisasi
                'tagline'       => 'Mahasiswa Teknik Informatika S1 yang berdedikasi tinggi dengan fokus mendalam pada pengembangan sistem yang berpusat pada pengguna (user-centric), khususnya dalam ranah UI/UX Design dan Data Analysis. Didukung pengalaman sebagai pengurus organisasi, saya mampu menerjemahkan kebutuhan bisnis menjadi fitur aplikasi yang intuitif, efektif, dan memiliki dampak nyata pada produktivitas tim.',
                'ttl'           => 'Bandung, 26 Juli 2005',
                'alamat'        => 'Perum Pesona Limbangan GG.melati No A4, sukaraja Sukabumi',
                'email'         => 'Lahwasakirafirginia@gmail.com',
                'no_hp'         => '081381596579',
                'foto_url'      => 'public/image/firginia_profil..jpg', // URL foto placeholder
                'linkedin_url'  => '#', // Ganti dengan URL LinkedIn asli
                'github_url'    => '#',   // Ganti dengan URL GitHub asli
            ],

            'pendidikan' => [
                [
                    'level'     => 'S1',
                    'institusi' => 'Universitas Muhammadiyah Sukabumi',
                    'jurusan'   => 'Teknik Informatika',
                    'tahun'     => '2023–2027',
                    'deskripsi' => 'Mahasiswa aktif tingkat awal.',
                ],
                [
                    'level'     => 'SMK',
                    'institusi' => 'SMK Yasti 1 Cisaat',
                    'jurusan'   => 'Teknik Komputer Jaringan',
                    'tahun'     => 'Lulus',
                    'deskripsi' => 'Aktif di OSIS SMK.',
                ],
            ],

            'pengalaman' => [
                [
                    'posisi'    => 'Sekretaris Umum',
                    'institusi' => 'Acara Hari Teknik Informatika 2025',
                    'tahun'     => '2025',
                    'tipe'      => 'Kepanitiaan',
                    'deskripsi' => 'Bertanggung jawab atas seluruh administrasi dan dokumentasi acara.',
                ],
                [
                    'posisi'    => 'Sekretaris 1',
                    'institusi' => 'Himpunan Mahasiswa Teknik Informatika (HMTI)',
                    'tahun'     => 'Saat Ini',
                    'tipe'      => 'Organisasi',
                    'deskripsi' => 'Mengelola surat-menyurat dan arsip internal himpunan.',
                ],
            ],

            'keahlian' => [
                [
                    'nama'  => 'UI/UX Design',
                    'level' => 'Menengah',
                    'badge' => 'bg-info text-dark',
                ],
                [
                    'nama'  => 'Komunikasi & Presentasi',
                    'level' => 'Baik',
                    'badge' => 'bg-secondary',
                ],
                [
                    'nama'  => 'HTML & CSS',
                    'level' => 'Dasar',
                    'badge' => 'bg-secondary',
                ],
            ]
        ];

        return $data;
    }
}