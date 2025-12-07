<?php

namespace App\Models;

use CodeIgniter\Model;

class DoaModel extends Model
{
    protected $table = 'doa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'isi', 'tanggal', 'kategori'];

    public function getDoaHarian()
    {
        // Mengambil doa harian berdasarkan tanggal hari ini
        return $this->where('tanggal', date('Y-m-d'))->first();
    }

    public function getDoaByKategori($kategori)
    {
        return $this->where('kategori', $kategori)->findAll();
    }
}
