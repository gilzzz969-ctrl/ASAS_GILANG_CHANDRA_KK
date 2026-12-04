@extends('layouts.app')

@section('title', 'Data Guru - Jurusan PPLG')

@section('content')
<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Periksa kembali input data:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="fw-bold mb-0">Data Guru &amp; Mata Pelajaran</h2>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">INNER JOIN</span>
            </div>
            <p class="text-secondary mb-0">Daftar tenaga pendidik produktif jurusan PPLG beserta mata pelajaran yang diampu.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.guru.index') }}" class="d-flex gap-2">
                @if(!empty($mapelId))
                    <input type="hidden" name="mapel" value="{{ $mapelId }}">
                @endif
                <input type="text" name="cari" class="form-control" placeholder="Cari nama / NIP / mapel..." value="{{ $keyword }}">
                <button type="submit" class="btn btn-primary px-3">Cari</button>
                @if(!empty($keyword) || !empty($mapelId))
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>

            <button type="button" class="btn btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
                + Uji Tambah Data
            </button>
        </div>
    </div>

    {{-- Filter chip per mapel --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.guru.index', ['cari' => $keyword]) }}"
           class="btn btn-sm rounded-pill {{ empty($mapelId) ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
            Semua Mapel ({{ $gurus->count() }})
        </a>
        @foreach($mapels as $m)
            <a href="{{ route('admin.guru.index', ['mapel' => $m->id_mapel, 'cari' => $keyword]) }}"
               class="btn btn-sm rounded-pill {{ (string)$mapelId === (string)$m->id_mapel ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
                {{ $m->nama_mapel }}
            </a>
        @endforeach
    </div>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="6%">No</th>
                        <th width="10%">Foto</th>
                        <th width="18%">NIP</th>
                        <th width="24%">Nama Guru</th>
                        <th width="14%">Jenis Kelamin</th>
                        <th width="28%">Mata Pelajaran yang Diampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $index => $guru)
                        @php
                            $fotoPath = public_path('foto_guru/' . $guru->foto_guru);
                            $adaFoto = !empty($guru->foto_guru) && file_exists($fotoPath);
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                @if($adaFoto)
                                    <img src="{{ asset('foto_guru/' . $guru->foto_guru) }}" alt="{{ $guru->nama_guru }}" class="avatar-guru">
                                @else
                                    <div class="avatar-guru d-flex align-items-center justify-content-center bg-primary-subtle text-primary fw-bold">
                                        {{ strtoupper(substr($guru->nama_guru, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-secondary font-monospace">{{ $guru->nip }}</td>
                            <td class="fw-semibold text-dark">{{ $guru->nama_guru }}</td>
                            <td class="text-secondary">{{ $guru->jenis_kelamin }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-medium">
                                    {{ $guru->mapel->nama_mapel ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">
                                Data guru tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Uji Tambah Data Guru --}}
<div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-labelledby="modalTambahGuruLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ route('admin.guru.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTambahGuruLabel">Uji Tambah Data Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">NIP</label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" placeholder="Contoh: 199001012024011001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Guru</label>
                        <input type="text" name="nama_guru" class="form-control" value="{{ old('nama_guru') }}" placeholder="Nama lengkap &amp; gelar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Mata Pelajaran yang Diampu</label>
                        <select name="id_mapel" class="form-select" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel->id_mapel }}" {{ old('id_mapel') == $mapel->id_mapel ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-medium">Foto Guru (Opsional)</label>
                        <input type="file" name="foto_guru" class="form-control" accept="image/*">
                        <div class="form-text">Tersimpan ke folder <code>public/foto_guru/</code> dan nama filenya masuk ke kolom <code>foto_guru</code>.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('modalTambahGuru');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endif
@endsection