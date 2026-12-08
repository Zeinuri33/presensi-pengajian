<?php

namespace App\Http\Controllers;

use App\Models\Asrama;
use App\Models\Daerah;
use App\Models\Santri;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KepalaKamarController extends Controller
{
    //
    public function index(Request $request)
    {
        $kepalakamar = Santri::query()
            ->select('santris.*')
            ->join('asramas', 'asramas.id', '=', 'santris.asrama_id')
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
            ->orderBy('santris.nama')
            ->get();

        $asrama = Asrama::all();
        $daerah = Daerah::ordered()->get();
        $daerahList = Daerah::ordered()->pluck('nama_daerah')->unique()->values();
        $daerahFilter = Daerah::ordered()->get();
        $santriTersedia = $this->santriTanpaJabatan();

        return view('asrama.kepalakamar.index', compact('kepalakamar' , 'asrama', 'daerah', 'daerahList', 'daerahFilter', 'santriTersedia'));
    }

    public function wakil(Request $request)
    {
        $wakilkamar = Santri::query()
            ->select('santris.*')
            ->join('asramas', 'asramas.id', '=', 'santris.asrama_id')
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
            ->orderBy('santris.nama')
            ->get();

        $asrama = Asrama::all();
        $daerah = Daerah::ordered()->get();
        $daerahList = Daerah::ordered()->pluck('nama_daerah')->unique()->values();
        $daerahFilter = Daerah::ordered()->get();
        $santriTersedia = $this->santriTanpaJabatan();

        return view('asrama.wakilkamar.index', compact('wakilkamar' , 'asrama', 'daerah', 'daerahList', 'daerahFilter', 'santriTersedia'));
    }

    private function santriTanpaJabatan()
    {
        return Santri::query()
            ->with('asrama.daerah')
            ->where(function ($query) {
                $query->whereNull('jabatan')
                    ->orWhereNotIn('jabatan', ['Kepala Kamar', 'Wakil Kamar']);
            })
            ->orderBy('nama')
            ->get();
    }

    public function santri(Request $request)
    {
        $santri = Santri::query()
            ->select('santris.*')
            ->leftJoin('asramas', 'asramas.id', '=', 'santris.asrama_id')
            ->leftJoin('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->with('asrama.daerah')
            ->when($request->filled('daerah_id'), function ($query) use ($request) {
                $query->where('daerahs.id', $request->daerah_id);
            })
            ->when($request->filled('asrama_id'), function ($query) use ($request) {
                $query->where('santris.asrama_id', $request->asrama_id);
            })
            ->orderBy('daerahs.kode_daerah')
            ->orderBy('asramas.no_urut')
            ->orderBy('santris.nama')
            ->get();

        $daerahFilter = Daerah::ordered()->get();
        $asramaFilter = Asrama::query()
            ->with('daerah')
            ->orderBy('daerah_id')
            ->orderBy('no_urut')
            ->get();
        $daerah = $daerahFilter;
        $asrama = Asrama::all();

        return view('asrama.santri.index', compact('santri', 'daerahFilter', 'asramaFilter', 'daerah', 'asrama'));
    }

    public function santriStore(Request $request)
    {
        if (!$request->asrama_id) {
            return back()->with('error', 'Silakan pilih daerah dan asrama terlebih dahulu.');
        }

        if ($request->nokartu) {
            $cekKTS = Santri::where('nokartu', $request->nokartu)->first();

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

        $data = array_merge([
            'nokartu' => $request->nokartu,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jabatan' => null,
            'asrama_id' => $request->asrama_id ?: null,
            'foto' => $namafoto,
        ], $this->detailFields($request));

        unset($data['tahun_diangkat']);

        Santri::create($data);

        return back()->with('success', 'Data santri berhasil disimpan');
    }

    public function santriEdit($id)
    {
        $santri = Santri::findOrFail($id);
        $asrama = Asrama::all();
        $daerah = Daerah::ordered()->get();

        return view('asrama.santri.edit', compact('santri', 'asrama', 'daerah'));
    }

    public function santriUpdate(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        if ($request->nokartu) {
            $cekKTS = Santri::where('nokartu', $request->nokartu)
                ->where('id', '!=', $id)
                ->first();

            if ($cekKTS) {
                return back()->with('error', 'KTS ini sudah digunakan.');
            }
        }

        $data = array_merge([
            'nokartu' => $request->nokartu,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'asrama_id' => $request->asrama_id ?: $santri->asrama_id,
        ], $this->detailFields($request));

        unset($data['tahun_diangkat']);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $foto->storeAs('public/kepalakamar', $foto->hashName());

            if ($santri->foto) {
                Storage::delete('public/kepalakamar/' . $santri->foto);
            }

            $data['foto'] = $foto->hashName();
        }

        $santri->update($data);

        return redirect('/santri')->with('success', 'Data santri berhasil diperbarui');
    }

    public function santriHapus($id)
    {
        $santri = Santri::findOrFail($id);

        Storage::delete('public/kepalakamar/' . $santri->foto);

        $santri->delete();

        return back()->with('success', 'Data santri berhasil dihapus');
    }

    public function store(Request $request)
    {
        if (!$request->asrama_id) {
            return back()->with('error', 'Silakan pilih daerah dan asrama terlebih dahulu.');
        }

        // Santri lama yang dipilih untuk diangkat (opsional).
        $dariDataSantri = $request->filled('santri_id')
            ? Santri::find($request->santri_id)
            : null;

        if ($request->filled('santri_id') && !$dariDataSantri) {
            return back()->with('error', 'Data santri yang dipilih tidak ditemukan.');
        }

        // Cek apakah NIS sudah ada di tabel kepala_kamars
        if ($request->nokartu) {
            $cekKTS = Santri::where('nokartu', $request->nokartu)
                ->when($dariDataSantri, function ($query) use ($dariDataSantri) {
                    $query->where('id', '!=', $dariDataSantri->id);
                })
                ->first();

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
            ->when($dariDataSantri, function ($query) use ($dariDataSantri) {
                $query->where('id', '!=', $dariDataSantri->id);
            })
            ->first();

        if ($existing) {
            return back()->with('error', "Asrama ini sudah memiliki santri dengan jabatan {$request->jabatan}.");
        }

        $data = [
            'nokartu' => $request->nokartu,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'asrama_id' => $request->asrama_id,
        ];

        if ($dariDataSantri) {
            // Isian lanjutan yang dikosongkan tidak menimpa data santri yang sudah ada.
            $data = array_merge($data, array_filter(
                $this->detailFields($request),
                fn ($nilai) => $nilai !== null
            ));

            if ($namafoto) {
                $data['foto'] = $namafoto;
            }

            $dariDataSantri->update($data);

            return back()->with('success', 'Santri berhasil diangkat sebagai ' . $request->jabatan . '.');
        }

        $data = array_merge($data, $this->detailFields($request), ['foto' => $namafoto]);

        Santri::create($data);

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $kepalakamar = Santri::findOrFail($id);
        $asrama = Asrama::all();
        $daerah = Daerah::ordered()->get();

        return view('asrama.kepalakamar.edit', compact('kepalakamar', 'asrama', 'daerah'));
    }

    public function update(Request $request, $id)
    {
        if (!$request->asrama_id) {
            return back()->with('error', 'Silakan pilih daerah dan asrama terlebih dahulu.');
        }

        $kepalakamar = Santri::findOrFail($id);

        // Cek apakah ada NIS yang sama di entri lain
        if ($request->nokartu) {
            $cekKTS = Santri::where('nokartu', $request->nokartu)
                ->where('id', '!=', $id)
                ->first();

            if ($cekKTS) {
                return back()->with('error', 'KTS ini sudah digunakan.');
            }
        }


        // Validasi jabatan duplikat di asrama yang sama, kecuali jika baris yang sama
        $cekDuplikat = Santri::where('asrama_id', $request->asrama_id)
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

            $kepalakamar->update(array_merge([
                'foto' => $foto->hashName(),
                'nokartu' => $request->nokartu,
                'nis' => $request->nis,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'asrama_id' => $request->asrama_id
            ], $this->detailFields($request)));
        } else {
            $kepalakamar->update(array_merge([
                'nis' => $request->nis,
                'nokartu' => $request->nokartu,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'asrama_id' => $request->asrama_id
            ], $this->detailFields($request)));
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

    /**
     * Isian lanjutan santri (semua nullable / boleh kosong).
     */
    private function detailFields(Request $request): array
    {
        return [
            'tempat_lahir' => $request->tempat_lahir ?: null,
            'wali' => $request->wali ?: null,
            'desa' => $request->desa ?: null,
            'kecamatan' => $request->kecamatan ?: null,
            'kabupaten' => $request->kabupaten ?: null,
            'provinsi' => $request->provinsi ?: null,
            'pagi' => $request->pagi ?: null,
            'sore' => $request->sore ?: null,
            'malam' => $request->malam ?: null,
            'tahun_masuk' => $request->tahun_masuk ?: null,
            'tahun_diangkat' => $request->tahun_diangkat ?: null,
        ];
    }

    public function hapus($id)
    {
        $kepalakamar = Santri::findOrFail($id);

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
        return Santri::query()
            ->select('santris.*')
            ->join('asramas', 'asramas.id', '=', 'santris.asrama_id')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->where('santris.jabatan', $jabatan)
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
            ->orderBy('santris.nama');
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

        $kepalakamar = Santri::where('nokartu', $request->nokartu)->first();
        if (!$kepalakamar) {
            return back()
                ->with('error', 'KTS/El-Santri tidak terdaftar sebagai Kepala Kamar atau Wakil Kepala Kamar.');
        }

        return redirect()
            ->route('postel.verifikasi')
            ->with('kepalakamar', $kepalakamar);
    }

}
