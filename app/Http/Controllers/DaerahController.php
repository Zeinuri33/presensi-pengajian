<?php

namespace App\Http\Controllers;

use App\Models\Daerah;
use Illuminate\Http\Request;

class DaerahController extends Controller
{
    public function index()
    {
        $daerah = Daerah::query()
            ->withCount('asramas')
            ->ordered()
            ->get();

        return view('daerah.index', compact('daerah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_daerah' => 'required|string|max:255',
            'kode_daerah' => 'required|string|max:50',
            'wilayah' => 'nullable|string|max:50',
        ]);

        Daerah::create($request->only('nama_daerah', 'kode_daerah', 'wilayah'));

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_daerah' => 'required|string|max:255',
            'kode_daerah' => 'required|string|max:50',
            'wilayah' => 'nullable|string|max:50',
        ]);

        $daerah = Daerah::findOrFail($id);
        $daerah->update($request->only('nama_daerah', 'kode_daerah', 'wilayah'));

        return back()->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $daerah = Daerah::findOrFail($id);
        $daerah->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}
