<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaketRequest;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Services\PaketService;
use Illuminate\Http\Request;
use RuntimeException;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $query = Paket::with(['pengirim', 'kurir'])->latest('id');

        if ($request->filled('resi')) {
            $query->where('no_resi', 'like', '%' . trim($request->resi) . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pakets = $query->paginate(15)->withQueryString();

        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('admin.paket.create', compact('pelanggans'));
    }

    public function store(StorePaketRequest $request, PaketService $paketService)
    {
        try {
            // Ambil data yang udah di validasi di StorePaketRequest dan ambil user sebagai pencatat
            $paket = $paketService->buat($request->validated(), $request->user());

            return redirect()
                ->route('paket.show', $paket)
                ->with('success', 'Paket berhasil dicatat dengan resi ' . $paket->no_resi);
        } catch (RuntimeException $e) {
            if ($e->getMessage() === 'ZONA_MANUAL_DIPERLUKAN') {
                return back()
                    ->withInput()
                    ->with('perlu_zona_manual', true)
                    ->withErrors([
                        'zona_manual' => 'Kota tujuan tidak dikenal atau layanan wilayah sedang mati. Silakan pilih zona secara manual.',
                    ]);
            }

            throw $e;
        }
    }

    public function show(Paket $paket)
    {
        // Akses ke tabel lain diluar paket
        $paket->load(['pengirim', 'kurir', 'riwayat.pelaku', 'riwayat.kurirTujuan']);

        return view('admin.paket.show', compact('paket'));
    }
}
