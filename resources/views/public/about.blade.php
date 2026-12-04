@extends('layouts.app')

@section('title', 'About / Profil Pembuat - Jurusan PPLG')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">Profil Pembuat Aplikasi</h2>
                <p class="text-secondary">Informasi pengembang Portal Informasi Jurusan PPLG (ASAS 2026)</p>
            </div>

            <div class="card card-custom p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold fs-2" style="width: 90px; height: 90px;">
                    {{ substr($profil['nama'], 0, 1) }}
                </div>

                <h3 class="fw-bold mb-1">{{ $profil['nama'] }}</h3>
                <p class="text-primary fw-semibold mb-3">{{ $profil['kelas'] }}</p>
                
                <p class="text-secondary mb-4 px-md-3">
                    {{ $profil['bio'] }}
                </p>

                <hr class="my-4">

                <div class="row text-start g-3">
                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Kompetensi Keahlian</small>
                        <span class="fw-semibold">Pengembangan Perangkat Lunak & Gim</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Instansi Sekolah</small>
                        <span class="fw-semibold">{{ $profil['sekolah'] }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Email Kontak</small>
                        <span class="fw-semibold">{{ $profil['email'] }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Portofolio / GitHub</small>
                        <span class="fw-semibold">{{ $profil['github'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
