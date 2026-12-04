@extends('layouts.app')

@section('title', 'Dashboard - Jurusan PPLG')

@section('content')
    <div class="container my-5">
        <div class="hero-section mb-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-light text-primary mb-2 px-3 py-2 fw-semibold">Kompetensi Keahlian</span>
                    <h1 class="fw-bold display-6 mb-3">Pengembangan Perangkat Lunak dan Gim (PPLG)</h1>
                    <p class="lead mb-4 opacity-90">
                        Mencetak talenta digital unggul di bidang rekayasa perangkat lunak, pengembangan aplikasi web,
                        mobile, basis data, serta produksi gim interaktif berbasis standar industri.
                    </p>
                    <a href="{{ route('admin.guru.index') }}"
                        class="btn btn-light text-primary fw-semibold px-4 py-2 rounded-3">
                        Lihat Daftar Pengajar &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-7">
                <div class="card card-custom p-4 h-100">
                    <h4 class="fw-bold text-primary mb-3">Profil Singkat Jurusan</h4>
                    <p class="text-secondary mb-3">
                        Jurusan PPLG membekali peserta didik dengan keterampilan analisis kebutuhan sistem, perancangan
                        antarmuka pengguna (UI/UX), pemrograman terstruktur dan berorientasi objek, manajemen basis data
                        relasional, hingga pengembangan gim 2D/3D.
                    </p>
                    <p class="text-secondary mb-0">
                        Lulusan PPLG dipersiapkan untuk menjadi <strong>Fullstack Web Developer, Mobile App Developer, Game
                            Developer, Database Administrator,</strong> maupun melanjutkan studi ke perguruan tinggi bidang
                        informatika.
                    </p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card card-custom p-4 h-100 bg-primary text-white">
                    <h4 class="fw-bold mb-3">Fokus Kompetensi</h4>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <li>Pemrograman Web & Perangkat Bergerak</li>
                        <li>Perancangan & Administrasi Basis Data</li>
                        <li>Pemrograman Berorientasi Objek (PBO)</li>
                        <li>Desain UI/UX & Prototyping</li>
                        <li>Pengembangan Gim (Game Development)</li>
                    </ul>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Fasilitas & Laboratorium Praktik</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-custom p-4 h-100">
                    <span class="badge bg-primary-subtle text-primary w-25 mb-3 py-2">LAB 01</span>
                    <h5 class="fw-bold">Lab Rekayasa Perangkat Lunak</h5>
                    <p class="text-secondary small mb-0">
                        Dilengkapi PC praktik, jaringan internet, dan lingkungan pengembangan aplikasi web & mobile modern.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-4 h-100">
                    <span class="badge bg-success-subtle text-success w-25 mb-3 py-2">LAB 02</span>
                    <h5 class="fw-bold">Lab Pengembangan Gim & UI/UX</h5>
                    <p class="text-secondary small mb-0">
                        Workstation untuk desain aset gim, game engine, serta perancangan antarmuka pengguna (UI/UX).
                    </p>

                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-4 h-100">
                    <span class="badge bg-warning-subtle text-warning-emphasis w-25 mb-3 py-2">LAB 03</span>
                    <h5 class="fw-bold">Lab Basis Data & Server Lokal</h5>
                    <p class="text-secondary small mb-0">
                        Fasilitas praktik perancangan basis data relasional, relasi tabel, serta pengujian aplikasi server
                        lokal.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
