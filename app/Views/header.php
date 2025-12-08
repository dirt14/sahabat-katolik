<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sahabat Katolik' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Style -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

    <style>
        body {
            font-family: 'Jost', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar */
        .navbar-custom {
            background: #807B70;
            padding: 12px 0;
        }

        .navbar-brand img {
            height: 40px;
            filter: drop-shadow(0px 0px 2px rgba(255,255,255,0.6));
        }

        .navbar-brand span {
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .navbar-nav .nav-link {
            color: #f7f7f7 !important;
            font-weight: 500;
            margin-left: 8px;
            padding: 8px 14px !important;
            border-radius: 6px;
            transition: 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: #D6B14A;
            color: #000 !important;
        }

        .navbar-nav .nav-link.active {
            background-color: #2C8B8B;
            color: #fff !important;
        }

        /* Mobile toggler icon */
        .navbar-toggler {
            border-color: #fff;
        }

        .navbar-toggler-icon {
            filter: invert(100%);
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="<?= base_url('images/logo_tanpa_judul.png') ?>" alt="Logo">
            <span class="ms-2 fw-bold text-white">Sahabat Katolik</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= service('uri')->getSegment(1) == '' ? 'active' : '' ?>" href="/">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= service('uri')->getSegment(1) == 'renungan' ? 'active' : '' ?>" href="/renungan">Renungan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= service('uri')->getSegment(1) == 'kalender' ? 'active' : '' ?>" href="/kalender">Kalender Liturgi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= service('uri')->getSegment(1) == 'madah-bakti' ? 'active' : '' ?>" href="/madah-bakti">Madah Bakti</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= service('uri')->getSegment(1) == 'puji-syukur' ? 'active' : '' ?>" href="/puji-syukur">Puji Syukur</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

