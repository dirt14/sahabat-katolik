<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'isi', 'penulis', 'tanggal', 'kategori'];

    public function getArtikelTerbaru($limit = 5)
    {
        return $this->orderBy('tanggal', 'DESC')->findAll($limit);
    }

    public function getArtikelByKategori($kategori)
    {
        return $this->where('kategori', $kategori)->orderBy('tanggal', 'DESC')->findAll();
    }
}
