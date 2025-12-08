<?php

namespace App\Controllers;

use App\Models\DoaModel;
use App\Models\ArtikelModel;
use App\Models\BeritaModel;
use App\Libraries\YouTubeService;

class Home extends BaseController
{
    protected $doaModel;
    protected $artikelModel;
    protected $beritaModel;
    protected $youtubeService;

    public function __construct()
    {
        $this->doaModel = new DoaModel();
        $this->artikelModel = new ArtikelModel();
        $this->beritaModel = new BeritaModel();
        $this->youtubeService = new YouTubeService();
    }

    public function index(): string
    {
        $data = [
            'title' => 'Sahabat Katolik - Beranda',
            'doa_harian' => $this->doaModel->getDoaHarian(),
            'artikel_terbaru' => $this->artikelModel->getArtikelTerbaru(3),
            'berita_terbaru' => $this->beritaModel->getBeritaTerbaru(3),
            'streams' => $this->youtubeService->getLiveStreams()
        ];

        return view('home', $data);
    }
}
