<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function dashboard()
    {
        return view('public.dashboard');
    }

    public function guru(Request $request)
    {
        $query = Guru::with('mapel');

        // Filter berdasarkan pencarian nama/NIP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori mata pelajaran
        if ($request->filled('mapel_id')) {
            $query->where('id_mapel', $request->mapel_id);
        }

        $gurus = $query->get();
        $mapels = Mapel::all();

        return view('public.guru', compact('gurus', 'mapels'));
    }

public function about()
{
    $profil = [
        'nama' => 'Gilang Chandra Algifari',
        'kelas' => 'XI PPLG 2',
        'bio' => 'Siswa konsentrasi keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) yang fokus pada pengembangan aplikasi web, perancangan basis data relasional, dan desain antarmuka pengguna.',
        'kompetensi' => 'Pengembangan Perangkat Lunak & Gim',
        'sekolah' => 'SMKN 4 Tasikmalaya',
        'email' => 'gilang.chandra@student.smk.sch.id',
        'github' => 'https://github.com/gilzzz969-ctrl',
    ];

    return view('public.about', compact('profil'));
}

}
