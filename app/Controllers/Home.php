<?php

namespace App\Controllers;

use App\Models\DoaModel;
use App\Models\ArtikelModel;
use App\Models\BeritaModel;

class Home extends BaseController
{
    protected $doaModel;
    protected $artikelModel;
    protected $beritaModel;

    public function __construct()
    {
        $this->doaModel = new DoaModel();
        $this->artikelModel = new ArtikelModel();
        $this->beritaModel = new BeritaModel();
    }

    public function index(): string
    {
        $data = [
            'title' => 'Sahabat Katolik - Beranda',
            'doa_harian' => $this->doaModel->getDoaHarian(),
            'artikel_terbaru' => $this->artikelModel->getArtikelTerbaru(3),
            'berita_terbaru' => $this->beritaModel->getBeritaTerbaru(3)
        ];

        return view('home', $data);
    }
}
