<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table      = 'pendidikan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'jenjang', 'instansi', 'tahun_mulai',
        'tahun_selesai', 'keterangan', 'ipk'
    ];

    /**
     * Fungsi untuk mengambil semua data pendidikan.
     */
    public function getAllPendidikan()
    {
        // Pastikan query ini tidak ada typo
        return $this->select("
                        instansi AS institusi,
                        keterangan AS deskripsi,
                        ipk,
                        CONCAT(tahun_mulai, ' - ', tahun_selesai) AS tahun,
                        CASE
                            WHEN jenjang LIKE 'S1%' THEN 'S1'
                            ELSE 'SMK'
                        END AS level,
                        CASE
                            WHEN jenjang LIKE 'S1%' THEN TRIM(SUBSTR(jenjang, 3))
                            ELSE jenjang
                        END AS jurusan
                    ")
                    ->orderBy('tahun_selesai', 'DESC') // Urutkan terbaru dulu
                    ->findAll();
    }
}