import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'home_screen.dart';
import 'login_screen.dart';

class GantiPasswordScreen extends StatefulWidget {
  final bool wajib;
  const GantiPasswordScreen({super.key, this.wajib = true});

  @override
  State<GantiPasswordScreen> createState() => _GantiPasswordScreenState();
}

class _GantiPasswordScreenState extends State<GantiPasswordScreen> {
  final _lamaCtrl = TextEditingController();
  final _baruCtrl = TextEditingController();
  final _konfirmasiCtrl = TextEditingController();
  bool _loading = false;

  Future<void> _simpan() async {
    if (_lamaCtrl.text.isEmpty || _baruCtrl.text.length < 8) {
      _tampilPesan('Isi password lama dan password baru minimal 8 karakter.');
      return;
    }
    if (_baruCtrl.text != _konfirmasiCtrl.text) {
      _tampilPesan('Konfirmasi password baru tidak sama.');
      return;
    }

    setState(() => _loading = true);
    try {
      await ApiService.gantiPassword(
        _lamaCtrl.text,
        _baruCtrl.text,
        _konfirmasiCtrl.text,
      );

      final user = await ApiService.getUser();
      if (user != null) {
        user['wajib_ganti_password'] = false;
        await ApiService.updateUserLocal(user);
      }

      if (!mounted) return;
      _tampilPesan('Password berhasil diperbarui.');

      if (widget.wajib) {
        Navigator.pushAndRemoveUntil(
          context,
          MaterialPageRoute(builder: (_) => const HomeScreen()),
          (_) => false,
        );
      } else {
        Navigator.pop(context);
      }
    } catch (e) {
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  void _tampilPesan(String pesan) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(pesan)));
  }

  @override
  void dispose() {
    _lamaCtrl.dispose();
    _baruCtrl.dispose();
    _konfirmasiCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Ganti Password'),
        automaticallyImplyLeading: !widget.wajib,
        actions: [
          if (widget.wajib)
            TextButton(
              onPressed: () async {
                await ApiService.logout();
                if (!context.mounted) return;
                Navigator.pushAndRemoveUntil(
                  context,
                  MaterialPageRoute(builder: (_) => const LoginScreen()),
                  (_) => false,
                );
              },
              child: const Text('Keluar', style: TextStyle(color: Colors.black)),
            ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          if (widget.wajib)
            Container(
              padding: const EdgeInsets.all(14),
              margin: const EdgeInsets.only(bottom: 18),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.black),
                borderRadius: BorderRadius.circular(14),
              ),
              child: const Text(
                'Demi keamanan akun, Anda wajib mengganti password sementara sebelum mengakses daftar tugas pengantaran.',
                style: TextStyle(fontSize: 13),
              ),
            ),
          TextField(
            controller: _lamaCtrl,
            obscureText: true,
            decoration: const InputDecoration(labelText: 'Password Lama'),
          ),
          const SizedBox(height: 14),
          TextField(
            controller: _baruCtrl,
            obscureText: true,
            decoration: const InputDecoration(labelText: 'Password Baru (min. 8 karakter)'),
          ),
          const SizedBox(height: 14),
          TextField(
            controller: _konfirmasiCtrl,
            obscureText: true,
            decoration: const InputDecoration(labelText: 'Ulangi Password Baru'),
          ),
          const SizedBox(height: 22),
          SizedBox(
            height: 48,
            child: ElevatedButton(
              onPressed: _loading ? null : _simpan,
              child: Text(_loading ? 'Menyimpan...' : 'Simpan Password Baru'),
            ),
          ),
        ],
      ),
    );
  }
}