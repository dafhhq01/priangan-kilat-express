import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'ganti_password_screen.dart';
import 'home_screen.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _identitasCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  bool _loading = false;

  Future<void> _login() async {
    if (_identitasCtrl.text.trim().isEmpty || _passwordCtrl.text.isEmpty) {
      _tampilPesan('Isi kode kurir/email dan password terlebih dahulu.');
      return;
    }

    setState(() => _loading = true);
    try {
      final res = await ApiService.login(
        _identitasCtrl.text.trim(),
        _passwordCtrl.text,
      );

      if (!mounted) return;
      final wajibGanti = res['user']?['wajib_ganti_password'] == true;

      Navigator.pushReplacement(
        context,
        MaterialPageRoute(
          builder: (_) => wajibGanti
              ? const GantiPasswordScreen(wajib: true)
              : const HomeScreen(),
        ),
      );
    } catch (e) {
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  void _bukaModalLupaPassword() {
    final emailCtrl = TextEditingController();
    final kodeCtrl = TextEditingController();
    final baruCtrl = TextEditingController();
    final konfirmasiCtrl = TextEditingController();
    bool sudahKirimOtp = false;
    bool loadingModal = false;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (ctx, setModalState) {
            return Padding(
              padding: EdgeInsets.fromLTRB(
                20,
                20,
                20,
                MediaQuery.of(ctx).viewInsets.bottom + 24,
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const Text(
                      'Reset Password via Email',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      sudahKirimOtp
                          ? 'Masukkan 6 digit kode OTP yang masuk ke Mailpit dan password baru Anda.'
                          : 'Masukkan email yang terdaftar pada akun kurir untuk menerima kode reset.',
                      style: const TextStyle(fontSize: 13, color: Colors.black54),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: emailCtrl,
                      keyboardType: TextInputType.emailAddress,
                      enabled: !sudahKirimOtp,
                      decoration: const InputDecoration(labelText: 'Email Kurir'),
                    ),
                    if (sudahKirimOtp) ...[
                      const SizedBox(height: 12),
                      TextField(
                        controller: kodeCtrl,
                        keyboardType: TextInputType.number,
                        maxLength: 6,
                        decoration: const InputDecoration(
                          labelText: 'Kode OTP (6 Digit)',
                          counterText: '',
                        ),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: baruCtrl,
                        obscureText: true,
                        decoration: const InputDecoration(
                          labelText: 'Password Baru (min. 8 karakter)',
                        ),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: konfirmasiCtrl,
                        obscureText: true,
                        decoration: const InputDecoration(
                          labelText: 'Ulangi Password Baru',
                        ),
                      ),
                    ],
                    const SizedBox(height: 18),
                    SizedBox(
                      height: 46,
                      child: ElevatedButton(
                        onPressed: loadingModal
                            ? null
                            : () async {
                                setModalState(() => loadingModal = true);
                                try {
                                  if (!sudahKirimOtp) {
                                    final msg = await ApiService.lupaPassword(
                                      emailCtrl.text.trim(),
                                    );
                                    setModalState(() => sudahKirimOtp = true);
                                    _tampilPesan(msg);
                                  } else {
                                    if (baruCtrl.text != konfirmasiCtrl.text) {
                                      throw Exception('Konfirmasi password tidak cocok.');
                                    }
                                    final msg = await ApiService.resetPasswordEmail(
                                      emailCtrl.text.trim(),
                                      kodeCtrl.text.trim(),
                                      baruCtrl.text,
                                      konfirmasiCtrl.text,
                                    );
                                    if (!ctx.mounted) return;
                                    Navigator.pop(ctx);
                                    _tampilPesan(msg);
                                  }
                                } catch (e) {
                                  _tampilPesan(
                                    e.toString().replaceFirst('Exception: ', ''),
                                  );
                                } finally {
                                  if (ctx.mounted) {
                                    setModalState(() => loadingModal = false);
                                  }
                                }
                              },
                        child: Text(
                          loadingModal
                              ? 'Memproses...'
                              : (sudahKirimOtp
                                  ? 'Simpan Password Baru'
                                  : 'Kirim Kode Reset ke Email'),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );
  }

  void _tampilPesan(String pesan) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(pesan)));
  }

  @override
  void dispose() {
    _identitasCtrl.dispose();
    _passwordCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text(
                  'PRIANGAN KILAT EXPRESS',
                  style: TextStyle(
                    fontSize: 12,
                    letterSpacing: 1.5,
                    fontWeight: FontWeight.w600,
                    color: Colors.black54,
                  ),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Aplikasi Kurir',
                  style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 6),
                const Text(
                  'Masuk menggunakan Kode Kurir (contoh: KUR-01) atau Email terdaftar.',
                  style: TextStyle(fontSize: 13, color: Colors.black54),
                ),
                const SizedBox(height: 28),
                TextField(
                  controller: _identitasCtrl,
                  textCapitalization: TextCapitalization.characters,
                  decoration: const InputDecoration(
                    labelText: 'Kode Kurir / Email',
                    hintText: 'KUR-01',
                  ),
                ),
                const SizedBox(height: 14),
                TextField(
                  controller: _passwordCtrl,
                  obscureText: true,
                  decoration: const InputDecoration(labelText: 'Password'),
                ),
                const SizedBox(height: 20),
                SizedBox(
                  height: 48,
                  child: ElevatedButton(
                    onPressed: _loading ? null : _login,
                    child: Text(_loading ? 'Memproses...' : 'Masuk'),
                  ),
                ),
                const SizedBox(height: 12),
                TextButton(
                  onPressed: _bukaModalLupaPassword,
                  child: const Text(
                    'Lupa Password? Reset via Email',
                    style: TextStyle(
                      color: Colors.black,
                      decoration: TextDecoration.underline,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}