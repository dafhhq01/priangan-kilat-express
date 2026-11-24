<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\PaketRiwayat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class KurirApiController extends Controller
{
    // Login apk pake kode atau email
    public function login(Request $request)
    {
        $request->validate([
            'identitas' => 'required|string',
            'password' => 'required|string',
        ]);

        $identitas = trim($request->identitas);
        $user = null;

        if (str_contains($identitas, '@')) {
            $user = User::where('email', strtolower($identitas))
                ->where('peran', 'kurir')
                ->first();
        } else {
            $kurir = Kurir::where('kode', strtoupper($identitas))->first();
            $user = $kurir?->user;
        }

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Kode kurir/email atau password salah.',
            ], 401);
        }

        $kurir = Kurir::where('user_id', $user->id)->first();
        if (! $kurir || ! $kurir->aktif) {
            return response()->json([
                'message' => 'Akun kurir sedang nonaktif. Hubungi Admin loket.',
            ], 403);
        }

        $token = $user->createToken('apk-kurir')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'wajib_ganti_password' => (bool) $user->wajib_ganti_password,
                'kode_kurir' => $kurir->kode,
                'telepon' => $kurir->telepon,
            ],
        ]);
    }

    // Ganti password awal
    public function gantiPassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (! Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        $user->update([
            'password' => $request->password_baru,
            'wajib_ganti_password' => false,
        ]);

        return response()->json([
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    // Tambah / ubah email 
    public function updateEmail(Request $request)
    {
        $user = $request->user();
        $email = trim((string) $request->email) ?: null;
        $request->merge(['email' => $email]);

        $validated = $request->validate([
            'email' => [
                'nullable',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update(['email' => $validated['email']]);

        return response()->json([
            'message' => 'Email berhasil disimpan.',
            'email' => $user->email,
        ]);
    }

    // Request kode reset password 6 digit via email ke mailpit
    public function lupaPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->where('peran', 'kurir')->first();

        if (! $user) {
            return response()->json([
                'message' => 'Email tidak terdaftar pada akun kurir mana pun.',
            ], 404);
        }

        $kodeOtp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($kodeOtp),
                'created_at' => now(),
            ]
        );

        Mail::raw(
            "Halo {$user->nama},\n\nKode reset password APK Kurir Priangan Kilat Express Anda adalah: {$kodeOtp}\nKode ini berlaku selama 15 menit.\n\nAbaikan email ini jika Anda tidak meminta reset password.",
            function ($message) use ($email) {
                $message->to($email)
                    ->subject('Kode Reset Password — Priangan Kilat Express');
            }
        );

        return response()->json([
            'message' => 'Kode reset password telah dikirim ke email Anda.',
        ]);
    }

    // Verifikasi kode otp & simpan password baru
    public function resetPasswordEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'kode' => 'required|string|size:6',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        $email = strtolower(trim($request->email));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || now()->diffInMinutes($record->created_at) > 15 || ! Hash::check($request->kode, $record->token)) {
            return response()->json([
                'message' => 'Kode reset tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $user = User::where('email', $email)->where('peran', 'kurir')->firstOrFail();
        $user->update([
            'password' => $request->password_baru,
            'wajib_ganti_password' => false,
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return response()->json([
            'message' => 'Password berhasil direset. Silakan login kembali.',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    // Daftar tugas & tugas selesai hari ini
    public function tugasSaya(Request $request)
    {
        $kurir = Kurir::where('user_id', $request->user()->id)->firstOrFail();

        $tugasAktif = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->where('status', 'Dikirim')
            ->orderByRaw("CASE WHEN layanan = 'express' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();

        $riwayatSelesai = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->whereIn('status', ['Terkirim', 'Gagal Kirim'])
            ->latest('updated_at')
            ->limit(20)
            ->get();

        return response()->json([
            'kurir' => [
                'kode' => $kurir->kode,
                'nama' => $kurir->nama,
                'muatan_aktif' => $tugasAktif->count(),
                'batas_paket' => $kurir->batas_paket ?: 20,
            ],
            'tugas_aktif' => $tugasAktif,
            'riwayat_selesai' => $riwayatSelesai,
        ]);
    }

    // Detail paket 
    public function detailTugas(Request $request, int $id)
    {
        $kurir = Kurir::where('user_id', $request->user()->id)->firstOrFail();

        $paket = Paket::with(['pengirim', 'riwayat'])
            ->where('kurir_id', $kurir->id)
            ->findOrFail($id);

        return response()->json(['paket' => $paket]);
    }

    // Tanda terkirim 
    public function terkirim(Request $request, int $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        $user = $request->user();
        $kurir = Kurir::where('user_id', $user->id)->firstOrFail();
        $paket = Paket::where('kurir_id', $kurir->id)->findOrFail($id);

        if ($paket->status !== 'Dikirim') {
            return response()->json([
                'message' => "Paket berstatus '{$paket->status}' tidak dapat ditandai Terkirim.",
            ], 422);
        }

        $catatan = trim((string) $request->catatan) ?: "Paket diterima oleh penerima (konfirmasi kurir {$kurir->kode}).";

        DB::transaction(function () use ($paket, $user, $kurir, $catatan) {
            $paket->update(['status' => 'Terkirim']);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => 'Dikirim',
                'status' => 'Terkirim',
                'pelaku_id' => $user->id,
                'pelaku_peran' => 'kurir',
                'kurir_tujuan_id' => $kurir->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return response()->json(['message' => 'Paket berhasil ditandai Terkirim.']);
    }

    // Gagal kirim + catatan wajib 
    public function gagal(Request $request, int $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:255',
        ], [
            'catatan.required' => 'Alasan gagal kirim wajib diisi.',
        ]);

        $user = $request->user();
        $kurir = Kurir::where('user_id', $user->id)->firstOrFail();
        $paket = Paket::where('kurir_id', $kurir->id)->findOrFail($id);

        if ($paket->status !== 'Dikirim') {
            return response()->json([
                'message' => "Paket berstatus '{$paket->status}' tidak dapat ditandai Gagal Kirim.",
            ], 422);
        }

        $catatan = trim($request->catatan);

        DB::transaction(function () use ($paket, $user, $kurir, $catatan) {
            $paket->update([
                'status' => 'Gagal Kirim',
                'jumlah_gagal' => $paket->jumlah_gagal + 1,
            ]);

            PaketRiwayat::create([
                'paket_id' => $paket->id,
                'status_dari' => 'Dikirim',
                'status' => 'Gagal Kirim',
                'pelaku_id' => $user->id,
                'pelaku_peran' => 'kurir',
                'kurir_tujuan_id' => $kurir->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return response()->json(['message' => 'Status Gagal Kirim berhasil dicatat.']);
    }

    // Rekap cod kurir
    public function codSaya(Request $request)
    {
        $kurir = Kurir::where('user_id', $request->user()->id)->firstOrFail();

        $paketCod = Paket::with('pengirim')
            ->where('kurir_id', $kurir->id)
            ->where('status', 'Terkirim')
            ->where('nilai_cod', '>', 0)
            ->orderByRaw('CASE WHEN disetor_at IS NULL THEN 0 ELSE 1 END')
            ->latest('updated_at')
            ->get();

        $belumDisetor = (int) $paketCod->whereNull('disetor_at')->sum('nilai_cod');
        $sudahDisetor = (int) $paketCod->whereNotNull('disetor_at')->sum('nilai_cod');

        return response()->json([
            'total_belum_disetor' => $belumDisetor,
            'total_sudah_disetor' => $sudahDisetor,
            'daftar_paket' => $paketCod,
        ]);
    }
}
