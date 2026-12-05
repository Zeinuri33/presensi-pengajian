<?php

namespace App\Http\Controllers;

use App\Models\Asrama;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index()
    {
        $asramas = Asrama::query()
            ->select('asramas.*')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->with('daerah')
            ->orderBy('daerahs.nama_daerah')
            ->orderBy('asramas.no_urut')
            ->get();

        return view('kunjungan', compact('asramas'));
    }

    public function store(Request $request)
    {
        $asramaNames = Asrama::with('daerah')->get()->map->asrama->all();

        $request->validate([
            'nama' => 'required|string|max:255',
            'wali_santri' => 'required|string|max:255',
            'asrama' => ['required', 'string', Rule::in($asramaNames)],
            'tujuan' => 'required|in:kepesantrenan,pendidikan_dasar,pendidikan_tinggi,usaha,pekerjaan_umum,keamanan,layanan_santri',
            'isi_saran' => 'nullable|string|max:5000',
        ], [
            'nama.required' => 'Nama wali santri wajib diisi.',
            'wali_santri.required' => 'Wali santri dari ananda wajib diisi.',
            'asrama.required' => 'Asrama wajib dipilih.',
            'asrama.in' => 'Asrama tidak valid.',
            'tujuan.required' => 'Tujuan saran wajib dipilih.',
            'tujuan.in' => 'Tujuan saran tidak valid.',
            'isi_saran.max' => 'Isi saran maksimal 5000 karakter.',
        ]);

        Kunjungan::create($request->only('nama', 'wali_santri', 'asrama', 'tujuan', 'isi_saran'));

        return redirect()->route('kunjungan')->with('success', 'Terima kasih! Data kunjungan wali santri telah berhasil disimpan.');
    }

    public function admin()
    {
        $kunjungan = Kunjungan::latest()->get();
        return view('kunjungan.index', compact('kunjungan'));
    }

    public function exportPdf()
    {
        $kunjungan = Kunjungan::latest()->get();
        $pdf = Pdf::loadView('kunjungan.export-pdf', compact('kunjungan'));
        return $pdf->stream('daftar-kunjungan-wali-santri-' . now()->format('d-m-Y') . '.pdf');
    }

    public function exportExcel()
    {
        $kunjungan = Kunjungan::latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="daftar-kunjungan-wali-santri-' . now()->format('d-m-Y') . '.csv"',
        ];

        $callback = function () use ($kunjungan) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['No', 'Nama Wali Santri', 'Wali Santri Dari Ananda', 'Asrama', 'Tujuan Saran', 'Isi Saran', 'Tanggal']);

            foreach ($kunjungan as $i => $item) {
                fputcsv($file, [
                    $i + 1,
                    $item->nama,
                    $item->wali_santri,
                    $item->asrama,
                    $item->tujuan_label,
                    $item->isi_saran ?? '-',
                    $item->created_at->translatedFormat('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function hapus($id)
    {
        $item = Kunjungan::findOrFail($id);
        $item->delete();

        return redirect()->route('kunjungan.admin')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
