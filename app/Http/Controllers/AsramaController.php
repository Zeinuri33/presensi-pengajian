<?php

namespace App\Http\Controllers;

use App\Models\Asrama;
use App\Models\Daerah;
use App\Models\Pembinaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AsramaController extends Controller
{
    //
    public function index(Request $request)
    {
        $asrama = $this->queryAsrama($request)->get();

        $daerah = Daerah::ordered()->get();

        return view('asrama.index', compact('asrama', 'daerah'));
    }

    public function cetakPDF(Request $request)
    {
        $asrama = $this->queryAsrama($request)->get();
        $daerah = $request->filled('daerah_id') ? Daerah::find($request->daerah_id) : null;

        $pdf = Pdf::loadView('asrama.cetak', compact('asrama', 'daerah'))
            ->setPaper('A4', 'landscape');

        $namaFile = 'data-asrama';

        if ($daerah) {
            $namaFile .= '-' . \Illuminate\Support\Str::slug($daerah->nama_daerah);
        }

        return $pdf->stream($namaFile . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $asrama = $this->queryAsrama($request)->get();
        $daerah = $request->filled('daerah_id') ? Daerah::find($request->daerah_id) : null;

        $namaFile = 'data-asrama';

        if ($daerah) {
            $namaFile .= '-' . \Illuminate\Support\Str::slug($daerah->nama_daerah);
        }

        $namaFile .= '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ];

        $callback = function () use ($asrama) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'Kode Asrama',
                'Daerah',
                'Wilayah',
                'Kepala Kamar',
                'NIS Kepala Kamar',
                'Wakil Kepala Kamar',
                'NIS Wakil Kepala Kamar',
            ]);

            foreach ($asrama as $i => $item) {
                $kepala = $item->kepalakamar->firstWhere('jabatan', 'Kepala Kamar');
                $wakil = $item->kepalakamar->firstWhere('jabatan', 'Wakil Kamar');

                fputcsv($file, [
                    $i + 1,
                    $item->kode,
                    $item->daerah?->nama_daerah,
                    $item->daerah?->wilayah,
                    $kepala?->nama ?? '-',
                    $kepala?->nis ?? '-',
                    $wakil?->nama ?? '-',
                    $wakil?->nis ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function queryAsrama(Request $request)
    {
        return Asrama::query()
            ->select('asramas.*')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->with(['daerah', 'kepalakamar'])
            ->when($request->filled('daerah_id'), function ($query) use ($request) {
                $query->where('asramas.daerah_id', $request->daerah_id);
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
            ->orderBy('asramas.no_urut');
    }




    public function store(Request $request)
    {
        $request->validate([
            'daerah_id' => 'required|exists:daerahs,id',
            'nomor' => 'required|numeric|min:1',
        ]);

        $daerah = Daerah::findOrFail($request->daerah_id);
        $nomor = $request->nomor;

        Asrama::create([
            'daerah_id' => $daerah->id,
            'no_urut' => $nomor,
        ]);

        return back()->with('success', 'Data berhasil disimpan');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'daerah_id' => 'required|exists:daerahs,id',
            'nomor' => 'required|numeric|min:1',
        ]);

        $daerah = Daerah::findOrFail($request->daerah_id);
        $nomor = $request->nomor;

        $asrama = Asrama::findOrFail($id);

        $asrama->update([
            'daerah_id' => $daerah->id,
            'no_urut' => $nomor,
        ]);

        return back()->with('success', 'Data berhasil diperbarui');
    }


    public function hapus($id)
    {
        $asrama = Asrama::findOrFail($id);

        $asrama->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function pembinaan()
    {
        $pembinaan = Pembinaan::latest()->get();

        return view('absensi.pembinaan.index', compact('pembinaan'));
    }
}
