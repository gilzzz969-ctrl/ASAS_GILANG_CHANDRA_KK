@extends('layouts.app')

@section('title', 'Data Guru - Jurusan PPLG')

@section('content')
<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Data Guru & Mata Pelajaran</h2>
            <p class="text-secondary mb-0">Daftar tenaga pendidik produktif jurusan PPLG beserta mata pelajaran yang diampu.</p>
        </div>
        <form method="GET" action="{{ route('guru.index') }}" class="d-flex gap-2">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama / NIP / mapel..." value="{{ $keyword }}">
            <button type="submit" class="btn btn-primary px-3">Cari</button>
            @if(!empty($keyword))
                <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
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
                        <th width="12%">Gender</th>
                        <th width="30%">Mata Pelajaran yang Diampu</th>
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
@endsection
