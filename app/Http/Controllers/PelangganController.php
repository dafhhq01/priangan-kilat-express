<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pelanggan;
use App\Services\Telepon;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::withCount('Paket')->orderBy('nama');

        if ($request->filled('cari')) {
            $cari = trim((string) $request->cari);
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('telepon', 'like', "%{$cari}%")
                  ->orWhere('kota', 'like', "%{$cari}%");
            });
        }

        $pelanggans = $query->paginate(15)->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $teleponNormal = Telepon::normalisasi((string) $request->telepon);
        $request->merge(['telepon' => $teleponNormal]);

        $validated = $request->validate([
            'nama'    => 'required|string|max:120',
            'telepon' => [
                'required',
                'string',
                'unique:pelanggans,telepon',
                function ($attribute, $value, $fail) {
                    if (! Telepon::valid($value)) {
                        $fail('Format nomor telepon tidak valid (gunakan nomor seluler 08..., 10–13 digit).');
                    }
                },
            ],
            'alamat' => 'required|string|max:255',
            'kota'   => 'required|string|max:100',
        ], [
            'telepon.unique' => 'Nomor telepon pelanggan ini sudah terdaftar.',
        ]);

        Pelanggan::create($validated);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', "Pelanggan {$validated['nama']} berhasil ditambahkan.");
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $teleponNormal = Telepon::normalisasi((string) $request->telepon);
        $request->merge(['telepon' => $teleponNormal]);

        $validated = $request->validate([
            'nama'    => 'required|string|max:120',
            'telepon' => [
                'required',
                'string',
                Rule::unique('pelanggans', 'telepon')->ignore($pelanggan->id),
                function ($attribute, $value, $fail) {
                    if (! Telepon::valid($value)) {
                        $fail('Format nomor telepon tidak valid (gunakan nomor seluler 08..., 10–13 digit).');
                    }
                },
            ],
            'alamat' => 'required|string|max:255',
            'kota'   => 'required|string|max:100',
        ], [
            'telepon.unique' => 'Nomor telepon tersebut sudah digunakan pelanggan lain.',
        ]);

        $pelanggan->update($validated);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', "Data pelanggan {$pelanggan->nama} berhasil diperbarui.");
    }

    private function normalisasiTelepon(string $telepon): string
    {
        $angka = preg_replace('/\D+/', '', $telepon);

        if (str_starts_with($angka, '0')) {
            return '62' . substr($angka, 1);
        }

        if (str_starts_with($angka, '8')) {
            return '62' . $angka;
        }

        return $angka;
    }
}
