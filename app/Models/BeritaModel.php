<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'isi', 'penulis', 'tanggal', 'kategori', 'gambar'];

    public function getBeritaTerbaru($limit = 5)
    {
        return $this->orderBy('tanggal', 'DESC')->findAll($limit);
    }

    public function getBeritaByKategori($kategori)
    {
        return $this->where('kategori', $kategori)->orderBy('tanggal', 'DESC')->findAll();
    }
}
