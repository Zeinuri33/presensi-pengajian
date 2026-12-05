<?php

namespace App\Http\Controllers;

use App\Models\Asrama;
use App\Models\Daerah;
use App\Models\Kepalakamar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KepalaKamarController extends Controller
{
    //
    public function index(Request $request)
    {
        $kepalakamar = Kepalakamar::query()
            ->select('kepalakamars.*')
            ->join('asramas', 'asramas.id', '=', 'kepalakamars.asrama_id')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->with('asrama.daerah')
            ->when($request->filled('daerah_id'), function ($query) use ($request) {
                $query->where('daerahs.id', $request->daerah_id);
            })
            ->orderByRaw("
                CASE
                    WHEN daerahs.wilayah = 'Pusat' THEN 1
                    WHEN daerahs.wilayah = 'Cabang' THEN 2
                    ELSE 3
                END
            ")
            ->orderByRaw("CASE WHEN daerahs.kode_daerah IN ('ABS', 'ASB') THEN 1 ELSE 0 END")
            ->orderBy('daerahs.kode_daerah')
            ->orderBy('asramas.no_urut')
            ->orderBy('kepalakamars.nama')
            ->get();

        $asrama = Asrama::all();
        $daerahList = Daerah::ordered()->pluck('nama_daerah')->unique()->values();
        $daerahFilter = Daerah::ordered()->get();

        return view('asrama.kepalakamar.index', compact('kepalakamar' , 'asrama', 'daerahList', 'daerahFilter'));
    }

    public function wakil(Request $request)
    {
        $wakilkamar = Kepalakamar::query()
            ->select('kepalakamars.*')
            ->join('asramas', 'asramas.id', '=', 'kepalakamars.asrama_id')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->with('asrama.daerah')
            ->when($request->filled('daerah_id'), function ($query) use ($request) {
                $query->where('daerahs.id', $request->daerah_id);
            })
            ->orderByRaw("
                CASE
                    WHEN daerahs.wilayah = 'Pusat' THEN 1
                    WHEN daerahs.wilayah = 'Cabang' THEN 2
                    ELSE 3
                END
            ")
            ->orderByRaw("CASE WHEN daerahs.kode_daerah IN ('ABS', 'ASB') THEN 1 ELSE 0 END")
            ->orderBy('daerahs.kode_daerah')
            ->orderBy('asramas.no_urut')
            ->orderBy('kepalakamars.nama')
            ->get();

        $asrama = Asrama::all();
        $daerahList = Daerah::ordered()->pluck('nama_daerah')->unique()->values();
        $daerahFilter = Daerah::ordered()->get();

        return view('asrama.wakilkamar.index', compact('wakilkamar' , 'asrama', 'daerahList', 'daerahFilter'));
    }

    public function store(Request $request)
    {
        // Cek apakah NIS sudah ada di tabel kepala_kamars
        if ($request->nokartu) {
            $cekKTS = Kepalakamar::where('nokartu', $request->nokartu)->first();

            if ($cekKTS) {
                return back()->with('error', 'KTS ini sudah digunakan.');
            }
        }

        $namafoto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $foto->storeAs('public/kepalakamar', $foto->hashName());
            $namafoto = $foto->hashName();
        }

        $asrama = Asrama::findOrFail($request->asrama_id);

        $existing = $asrama->kepalakamar()
            ->where('jabatan', $request->jabatan)
            ->first();

        if ($existing) {
            return back()->with('error', "Asrama ini sudah memiliki santri dengan jabatan {$request->jabatan}.");
        }

        Kepalakamar::create([
            'nokartu' => $request->nokartu,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'asrama_id' => $request->asrama_id,
            'foto' => $namafoto
        ]);

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $kepalakamar = Kepalakamar::findOrFail($id);
        $asrama = Asrama::all();

        return view('asrama.kepalakamar.edit', compact('kepalakamar', 'asrama'));
    }

    public function update(Request $request, $id)
    {
        $kepalakamar = KepalaKamar::findOrFail($id);

        // Cek apakah ada NIS yang sama di entri lain
        if ($request->nokartu) {
            $cekKTS = Kepalakamar::where('nokartu', $request->nokartu)
                ->where('id', '!=', $id)
                ->first();

            if ($cekKTS) {
                return back()->with('error', 'KTS ini sudah digunakan.');
            }
        }


        // Validasi jabatan duplikat di asrama yang sama, kecuali jika baris yang sama
        $cekDuplikat = KepalaKamar::where('asrama_id', $request->asrama_id)
            ->where('jabatan', $request->jabatan)
            ->where('id', '!=', $kepalakamar->id)
            ->exists();

        if ($cekDuplikat) {
            return back()->with('error', "Asrama ini sudah memiliki santri dengan jabatan {$request->jabatan}.");
        }

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $foto->storeAs('public/kepalakamar', $foto->hashName());

            // Hapus foto lama jika ada
            if ($kepalakamar->foto) {
                Storage::delete('public/kepalakamar/' . $kepalakamar->foto);
            }

            $kepalakamar->update([
                'foto' => $foto->hashName(),
                'nokartu' => $request->nokartu,
                'nis' => $request->nis,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'asrama_id' => $request->asrama_id
            ]);
        } else {
            $kepalakamar->update([
                'nis' => $request->nis,
                'nokartu' => $request->nokartu,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'asrama_id' => $request->asrama_id
            ]);
        }

        // Redirect sesuai jabatan
        if ($request->jabatan == 'Kepala Kamar') {
            return redirect('/kepalakamar')->with('success', 'Data berhasil diperbarui');
        } elseif ($request->jabatan == 'Wakil Kamar') {
            return redirect('/wakilkamar')->with('success', 'Data berhasil diperbarui');
        }

        // Fallback jika jabatan tidak dikenali
        return redirect()->back()->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $kepalakamar = Kepalakamar::findOrFail($id);

        Storage::delete('public/kepalakamar/'. $kepalakamar->foto);

        $kepalakamar->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function cetakKA(Request $request)
    {
        $kepalakamar = $this->queryPetugas($request, 'Kepala Kamar')->get();

        $pdf = Pdf::loadView(
            'asrama.kepalakamar.cetak',
            compact('kepalakamar')
        )->setPaper('A4', 'portrait');

        $namaFile = 'data-kepala-kamar';

        if ($request->wilayah) {
            $namaFile .= '-asrama-' . strtolower($request->wilayah);
        } elseif ($request->daerah) {
            $namaFile .= '-asrama-' . str_replace(' ', '-', strtolower($request->daerah));
        }

        $namaFile .= '.pdf';

        return $pdf->stream($namaFile);
    }

    public function exportKA(Request $request)
    {
        return $this->exportPetugas($request, 'Kepala Kamar', 'data-kepala-kamar');
    }

    public function cetakWK(Request $request)
    {
        $kepalakamar = $this->queryPetugas($request, 'Wakil Kamar')->get();

        $pdf = Pdf::loadView(
            'asrama.wakilkamar.cetak',
            compact('kepalakamar')
        )->setPaper('A4', 'portrait');

        $namaFile = 'data-wakil-kepala-kamar';

        if ($request->wilayah) {
            $namaFile .= '-asrama-' . strtolower($request->wilayah);
        } elseif ($request->daerah) {
            $namaFile .= '-asrama-' . str_replace(' ', '-', strtolower($request->daerah));
        }

        $namaFile .= '.pdf';

        return $pdf->stream($namaFile);
    }

    public function exportWK(Request $request)
    {
        return $this->exportPetugas($request, 'Wakil Kamar', 'data-wakil-kepala-kamar');
    }

    private function queryPetugas(Request $request, string $jabatan)
    {
        return Kepalakamar::query()
            ->select('kepalakamars.*')
            ->join('asramas', 'asramas.id', '=', 'kepalakamars.asrama_id')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->where('kepalakamars.jabatan', $jabatan)
            ->with('asrama.daerah')
            ->when($request->filled('daerah_id'), function ($query) use ($request) {
                $query->where('daerahs.id', $request->daerah_id);
            })
            ->when($request->filled('wilayah'), function ($query) use ($request) {
                $query->where('daerahs.wilayah', $request->wilayah);
            })
            ->when($request->filled('daerah'), function ($query) use ($request) {
                $query->where('daerahs.nama_daerah', $request->daerah);
            })
            ->orderByRaw("
                CASE
                    WHEN daerahs.wilayah = 'Pusat' THEN 1
                    WHEN daerahs.wilayah = 'Cabang' THEN 2
                    ELSE 3
                END
            ")
            ->orderByRaw("CASE WHEN daerahs.kode_daerah IN ('ABS', 'ASB') THEN 1 ELSE 0 END")
            ->orderBy('daerahs.kode_daerah')
            ->orderBy('asramas.no_urut')
            ->orderBy('kepalakamars.nama');
    }

    private function exportPetugas(Request $request, string $jabatan, string $namaFile)
    {
        $kepalakamar = $this->queryPetugas($request, $jabatan)->get();

        if ($request->wilayah) {
            $namaFile .= '-asrama-' . strtolower($request->wilayah);
        } elseif ($request->daerah) {
            $namaFile .= '-asrama-' . str_replace(' ', '-', strtolower($request->daerah));
        }

        $namaFile .= '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ];

        $callback = function () use ($kepalakamar) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'NIS',
                'Nama',
                'Jabatan',
                'Kode Asrama',
                'Asrama',
                'Daerah',
                'Wilayah',
            ]);

            foreach ($kepalakamar as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->nis,
                    $item->nama,
                    $item->jabatan,
                    $item->asrama?->kode,
                    $item->asrama?->asrama,
                    $item->asrama?->daerah?->nama_daerah,
                    $item->asrama?->daerah?->wilayah,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function verifikasi()
    {
        // HALAMAN SELALU KOSONG
        return view('postel.verifikasi', [
            'kepalakamar' => null
        ]);
    }

    public function verifikasiCari(Request $request)
    {
        $request->validate([
            'nokartu' => 'required'
        ]);

        $kepalakamar = Kepalakamar::where('nokartu', $request->nokartu)->first();
        if (!$kepalakamar) {
            return back()
                ->with('error', 'KTS/El-Santri tidak terdaftar sebagai Kepala Kamar atau Wakil Kepala Kamar.');
        }

        return redirect()
            ->route('postel.verifikasi')
            ->with('kepalakamar', $kepalakamar);
    }

}
