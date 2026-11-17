<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\User;
use App\Services\Telepon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KurirController extends Controller
{
    public function index()
    {
        $kurirs = Kurir::with('user')
            ->withCount(['pakets as muatan_aktif_count' => fn ($q) => $q->where('status', 'Dikirim')])
            ->orderBy('kode')
            ->get();

        return view('admin.kurir.index', compact('kurirs'));
    }

    public function create()
    {
        $kodeBerikutnya = $this->generateKodeKurir();
        return view('admin.kurir.create', compact('kodeBerikutnya'));
    }

    public function store(Request $request)
    {
        $teleponNormal = Telepon::normalisasi((string) $request->telepon);
        $emailBersih = trim((string) $request->email) ?: null;

        $request->merge([
            'kode' => strtoupper(trim((string) $request->kode)),
            'telepon' => $teleponNormal,
            'email' => $emailBersih,
        ]);

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:kurirs,kode',
            'nama' => 'required|string|max:120',
            'telepon' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (! Telepon::valid($value)) {
                        $fail('Format nomor telepon tidak valid (gunakan nomor seluler 08..., 10-13 digit).');
                    }
                },
            ],
            'email' => 'nullable|email|max:120|unique:users,email',
            'password_sementara' => 'nullable|string|min:8|max:50',
        ], [
            'kode.unique' => 'Kode kurir sudah digunakan.',
            'email.unique' => 'Email ini sudah terdaftar pada akun lain.',
            'password_sementara.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $passwordSementara = trim((string) ($validated['password_sementara'] ?? '')) ?: 'password';

        DB::transaction(function () use ($validated, $passwordSementara) {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $passwordSementara,
                'peran' => 'kurir',
                'wajib_ganti_password' => true,
            ]);

            Kurir::create([
                'user_id' => $user->id,
                'kode' => $validated['kode'],
                'nama' => $validated['nama'],
                'telepon' => $validated['telepon'],
                'aktif' => true,
                'batas_paket' => 20,
            ]);
        });

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', "Kurir {$validated['nama']} ({$validated['kode']}) berhasil dibuat. Login memakai kode {$validated['kode']} dengan password sementara: {$passwordSementara}");
    }

    public function edit(Kurir $kurir)
    {
        $kurir->load('user');
        return view('admin.kurir.edit', compact('kurir'));
    }

    public function update(Request $request, Kurir $kurir)
    {
        $kurir->load('user');
        $teleponNormal = Telepon::normalisasi((string) $request->telepon);
        $emailBersih = trim((string) $request->email) ?: null;

        $request->merge([
            'telepon' => $teleponNormal,
            'email' => $emailBersih,
        ]);

        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'telepon' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (! Telepon::valid($value)) {
                        $fail('Format nomor telepon tidak valid (gunakan nomor seluler 08..., 10-13 digit).');
                    }
                },
            ],
            'email' => [
                'nullable',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($kurir->user_id),
            ],
            'buat_akun' => 'nullable|boolean',
        ]);

        $infoAkun = '';

        DB::transaction(function () use ($kurir, $validated, $request, &$infoAkun) {
            $kurir->update([
                'nama' => $validated['nama'],
                'telepon' => $validated['telepon'],
            ]);

            if ($kurir->user) {
                $kurir->user->update([
                    'nama' => $validated['nama'],
                    'email' => $validated['email'],
                ]);
            } elseif ($request->boolean('buat_akun') || ! empty($validated['email'])) {
                $userBaru = User::create([
                    'nama' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => 'password',
                    'peran' => 'kurir',
                    'wajib_ganti_password' => true,
                ]);

                $kurir->update(['user_id' => $userBaru->id]);
                $infoAkun = " Akun login dibuat untuk {$kurir->kode} dengan password sementara: password";
            }
        });

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', "Data kurir {$kurir->kode} berhasil diperbarui.{$infoAkun}");
    }

    public function toggleStatus(Kurir $kurir)
    {
        if ($kurir->aktif) {
            $muatanAktif = Paket::where('kurir_id', $kurir->id)
                ->where('status', 'Dikirim')
                ->count();

            if ($muatanAktif > 0) {
                return back()->with('error', "Kurir {$kurir->nama} ({$kurir->kode}) tidak dapat dinonaktifkan karena masih membawa {$muatanAktif} paket berstatus Dikirim.");
            }
        }

        $kurir->update(['aktif' => ! $kurir->aktif]);
        $statusBaru = $kurir->aktif ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', "Kurir {$kurir->nama} ({$kurir->kode}) berhasil {$statusBaru}.");
    }

    public function resetPassword(Kurir $kurir)
    {
        $kurir->load('user');

        if (! $kurir->user) {
            return back()->with('error', 'Kurir ini belum memiliki akun login. Aktifkan akunnya terlebih dahulu di menu Ubah.');
        }

        $passwordBaru = 'password';

        $kurir->user->update([
            'password' => $passwordBaru,
            'wajib_ganti_password' => true,
        ]);

        return redirect()
            ->route('admin.kurir.index')
            ->with('success', "Password kurir {$kurir->nama} ({$kurir->kode}) direset. Password sementara baru: {$passwordBaru}");
    }

    private function generateKodeKurir(): string
    {
        $urutan = Kurir::count() + 1;
        do {
            $kode = 'KUR-' . str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);
            $urutan++;
        } while (Kurir::where('kode', $kode)->exists());

        return $kode;
    }
}
