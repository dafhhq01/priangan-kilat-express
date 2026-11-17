<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\ImporAwalService;
use RuntimeException;

class ImporController extends Controller
{
    public function index()
    {
        return view('admin.impor.index');
    }

    public function store(Request $request, ImporAwalService $imporService)
    {
        $request->validate([
            'file_kurir' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'file_pelanggan' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
            'file_paket' => ['nullable', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        if (
            ! $request->hasFile('file_kurir') &&
            ! $request->hasFile('file_pelanggan') &&
            ! $request->hasFile('file_paket')
        ) {
            return back()->withErrors([
                'file_kurir' => 'Pilih minimal satu berkas CSV untuk diimpor.',
            ]);
        }

        try {
            $laporan = $imporService->proses(
                $request->file('file_kurir'),
                $request->file('file_pelanggan'),
                $request->file('file_paket'),
            );

            return back()
                ->with('success', 'Proses impor CSV selesai dijalankan.')
                ->with('laporan_impor', $laporan);
        } catch (RuntimeException $e) {
            return back()->withErrors([
                'impor' => $e->getMessage(),
            ]);
        }
    }
}
