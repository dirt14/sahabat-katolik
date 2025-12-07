<?php

namespace App\Controllers;

use App\Models\ArtikelModel;

class Artikel extends BaseController
{
    protected $artikelModel;

    public function __construct()
    {
        $this->artikelModel = new ArtikelModel();
    }

    public function index(): string
    {
        $data = [
            'title' => 'Sahabat Katolik - Artikel Rohani',
            'artikel' => $this->artikelModel->findAll()
        ];

        return view('artikel', $data);
    }

    public function detail($id): string
    {
        $artikel = $this->artikelModel->find($id);

        if (!$artikel) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Artikel dengan ID $id tidak ditemukan");
        }

        $data = [
            'title' => 'Sahabat Katolik - ' . $artikel['judul'],
            'artikel' => $artikel
        ];

        return view('artikel_detail', $data);
    }
}
