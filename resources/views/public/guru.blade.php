@extends('layouts.app')

@section('title', 'Data Guru & Mata Pelajaran - Jurusan PPLG')

@section('content')
<div class="container my-5">
    <div class="card card-custom p-4 p-md-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Data Guru &amp; Mata Pelajaran</h2>
                <p class="text-secondary small mb-0">
                    Daftar tenaga pendidik produktif jurusan PPLG beserta mata pelajaran yang diampu.
                </p>
            </div>

            <form action="{{ route('public.guru') }}" method="GET" class="d-flex gap-2">
                @if(request('mapel_id'))
                    <input type="hidden" name="mapel_id" value="{{ request('mapel_id') }}">
                @endif
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari nama / NIP...">
                <button type="submit" class="btn btn-primary px-4">Cari</button>
            </form>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('public.guru', ['search' => request('search')]) }}"
               class="btn btn-sm rounded-pill px-3 {{ !request('mapel_id') ? 'btn-primary' : 'btn-light text-secondary' }}">
                Semua Mapel ({{ $gurus->count() }})
            </a>

            @foreach($mapels as $mapel)
                <a href="{{ route('public.guru', ['mapel_id' => $mapel->id_mapel ?? $mapel->id, 'search' => request('search')]) }}"
                   class="btn btn-sm rounded-pill px-3 {{ (string) request('mapel_id') === (string) ($mapel->id_mapel ?? $mapel->id) ? 'btn-primary' : 'btn-light text-secondary' }}">
                    {{ $mapel->nama_mapel }}
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 70px;">Foto</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jenis Kelamin</th>
                        <th>Mata Pelajaran yang Diampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $index => $guru)
                        <tr>
                            <td class="text-secondary">{{ $index + 1 }}</td>
                            <td>
                                @if(!empty($guru->foto_guru) && file_exists(public_path('foto_guru/' . $guru->foto_guru)))
                                    <img src="{{ asset('foto_guru/' . $guru->foto_guru) }}"
                                         alt="{{ $guru->nama_guru }}"
                                         class="rounded-circle object-fit-cover"
                                         width="34" height="34">
                                @else
                                    <span class="badge rounded-circle bg-primary d-inline-flex align-items-center justify-content-center"
                                          style="width: 34px; height: 34px;">
                                        {{ strtoupper(substr($guru->nama_guru, 0, 1)) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-secondary small">{{ $guru->nip }}</td>
                            <td class="fw-semibold">{{ $guru->nama_guru }}</td>
                            <td class="text-secondary">{{ $guru->jenis_kelamin }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                    {{ $guru->mapel->nama_mapel ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Data guru belum tersedia atau tidak sesuai pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
