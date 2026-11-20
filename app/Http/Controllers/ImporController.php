<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use App\Services\ImporAwalService;
use App\Services\ZonaManualPerluDitentukanException;
use RuntimeException;

class ImporController extends Controller
{
    public function index(Request $request)
    {
        $tempDir = storage_path('app/temp_impor/' . $request->session()->getId());
        $hasTempFiles = File::isDirectory($tempDir) && count(File::files($tempDir)) > 0;

        return view('admin.impor.index', compact('hasTempFiles'));
    }

    public function store(Request $request, ImporAwalService $imporService)
    {
        $request->validate([
            'file_kurir' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'file_pelanggan' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'file_paket' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'zona_kota' => ['nullable', 'array'],
            'zona_kota.*' => ['nullable', 'in:1,2,3'],
        ]);

        $sessionId = $request->session()->getId();
        $tempDir = storage_path('app/temp_impor/' . $sessionId);

        // Reset
        if ($request->has('reset_impor')) {
            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
            }
            return redirect()->route('admin.impor.index')->with('success', 'Unggahan berkas sementara telah dibatalkan.');
        }

        if (! File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        // Simpen file ke direktori sementara kalo ada upload baru
        if ($request->hasFile('file_kurir')) {
            $request->file('file_kurir')->move($tempDir, 'kurir.csv');
        }
        if ($request->hasFile('file_pelanggan')) {
            $request->file('file_pelanggan')->move($tempDir, 'pelanggan.csv');
        }
        if ($request->hasFile('file_paket')) {
            $request->file('file_paket')->move($tempDir, 'paket.csv');
        }

        // Ambil berkas dari upload langsung atau dari direktori sementara
        $fileKurir = $this->resolveFile($request->file('file_kurir'), $tempDir . '/kurir.csv');
        $filePelanggan = $this->resolveFile($request->file('file_pelanggan'), $tempDir . '/pelanggan.csv');
        $filePaket = $this->resolveFile($request->file('file_paket'), $tempDir . '/paket.csv');

        if (! $fileKurir && ! $filePelanggan && ! $filePaket) {
            return back()->withErrors([
                'file_kurir' => 'Pilih minimal satu berkas CSV untuk diimpor.',
            ]);
        }

        try {
            $zonaKota = $request->input('zona_kota', []);

            $laporan = $imporService->proses(
                $fileKurir,
                $filePelanggan,
                $filePaket,
                $zonaKota,
            );

            // Bersihin berkas sementara kalo dah beres
            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
            }

            return redirect()
                ->route('admin.impor.index')
                ->with('success', 'Proses impor CSV selesai dijalankan.')
                ->with('laporan_impor', $laporan);
        } catch (ZonaManualPerluDitentukanException $e) {
            return back()
                ->withInput()
                ->with('kota_perlu_zona', $e->daftarKota)
                ->with('has_temp_files', true)
                ->withErrors([
                    'zona_kota' => 'Layanan Pusat Wilayah tidak dapat menentukan zona untuk kota tujuan berikut. Silakan tentukan zona untuk setiap kota.',
                ]);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors([
                'impor' => $e->getMessage(),
            ]);
        }
    }

    private function resolveFile(?UploadedFile $uploaded, string $tempPath): ?UploadedFile
    {
        if ($uploaded && $uploaded->isValid()) {
            return $uploaded;
        }

        if (File::exists($tempPath)) {
            return new UploadedFile(
                $tempPath,
                basename($tempPath),
                'text/csv',
                null,
                true
            );
        }

        return null;
    }
}
