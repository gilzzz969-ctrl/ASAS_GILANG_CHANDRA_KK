<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Mapel;

class JurusanController extends Controller
{
   public function index(Request $request)
{
    $keyword = $request->cari;
    $mapelId = $request->mapel;

    $query = Guru::with('mapel');

    if (!empty($keyword)) {
        $query->where(function ($q) use ($keyword) {
            $q->where('nama_guru', 'like', "%{$keyword}%")
              ->orWhere('nip', 'like', "%{$keyword}%")
              ->orWhereHas('mapel', function ($m) use ($keyword) {
                  $m->where('nama_mapel', 'like', "%{$keyword}%");
              });
        });
    }

    if (!empty($mapelId)) {
        $query->where('id_mapel', $mapelId);
    }

    $gurus = $query->get();
    $mapels = Mapel::all();

    return view('guru', compact('gurus', 'mapels', 'keyword', 'mapelId'));
}

    public function guru(Request $request)
    {
        $keyword = $request->input('cari');
        $mapelId = $request->input('mapel');

        $mapels = Mapel::orderBy('id_mapel', 'asc')->get();

        $gurus = Guru::with('mapel')
            ->when($mapelId, function ($query, $mapelId) {
                $query->where('id_mapel', $mapelId);
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_guru', 'like', "%{$keyword}%")
                        ->orWhere('nip', 'like', "%{$keyword}%")
                        ->orWhereHas('mapel', function ($m) use ($keyword) {
                            $m->where('nama_mapel', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('id_guru', 'asc')
            ->get();

        return view('guru', compact('gurus', 'mapels', 'keyword', 'mapelId'));
    }

    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'nip'           => 'required|string|max:30',
            'nama_guru'     => 'required|string|max:120',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'id_mapel'      => 'required|exists:tbl_mapel,id_mapel',
            'foto_guru'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $namaFileFoto = null;

        if ($request->hasFile('foto_guru')) {
            $file = $request->file('foto_guru');
            $namaFileFoto = time() . '_' . preg_replace('/\s+/', '_', strtolower($file->getClientOriginalName()));
            $file->move(public_path('foto_guru'), $namaFileFoto);
        }

        Guru::create([
            'nip'           => $validated['nip'],
            'nama_guru'     => $validated['nama_guru'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'id_mapel'      => $validated['id_mapel'],
            'foto_guru'     => $namaFileFoto,
        ]);

        return redirect()
            ->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan ke database db_jurusan.');
    }

    public function about()
    {
        $profil = [
            'nama'    => 'Gilang Chandra Algifari',
            'kelas'   => 'XI PPLG 2',
            'sekolah' => 'SMKN 4 Tasikmalaya',
            'email'   => 'gilang.chandra@student.smk.sch.id',
            'github'  => 'github.com/gilzzz969-ctrl',
            'bio'     => 'Siswa konsentrasi keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) yang fokus pada pengembangan aplikasi web, perancangan basis data relasional, dan desain antarmuka pengguna.',
        ];

        return view('about', compact('profil'));
    }
}