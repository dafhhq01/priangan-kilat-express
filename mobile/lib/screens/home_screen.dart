import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'detail_paket_screen.dart';
import 'ganti_password_screen.dart';
import 'login_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _tabIndex = 0;
  bool _loading = true;

  Map<String, dynamic>? _user;
  Map<String, dynamic>? _infoKurir;
  List<dynamic> _tugasAktif = [];
  List<dynamic> _riwayatSelesai = [];

  int _codBelumSetor = 0;
  int _codSudahSetor = 0;
  List<dynamic> _daftarCod = [];

  final _emailCtrl = TextEditingController();
  bool _savingEmail = false;

  @override
  void initState() {
    super.initState();
    _muatSemuaData();
  }

  Future<void> _muatSemuaData() async {
    setState(() => _loading = true);
    try {
      final userLocal = await ApiService.getUser();
      final resTugas = await ApiService.getTugasSaya();
      final resCod = await ApiService.getCodSaya();

      if (!mounted) return;
      setState(() {
        _user = userLocal;
        _emailCtrl.text = userLocal?['email']?.toString() ?? '';
        _infoKurir = resTugas['kurir'] as Map<String, dynamic>?;
        _tugasAktif = (resTugas['tugas_aktif'] as List?) ?? [];
        _riwayatSelesai = (resTugas['riwayat_selesai'] as List?) ?? [];

        _codBelumSetor = int.tryParse(resCod['total_belum_disetor']?.toString() ?? '0') ?? 0;
        _codSudahSetor = int.tryParse(resCod['total_sudah_disetor']?.toString() ?? '0') ?? 0;
        _daftarCod = (resCod['daftar_paket'] as List?) ?? [];
      });
    } catch (e) {
      if (!mounted) return;
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _simpanEmail() async {
    setState(() => _savingEmail = true);
    try {
      final emailBaru = await ApiService.updateEmail(_emailCtrl.text.trim());
      if (_user != null) {
        _user!['email'] = emailBaru;
        await ApiService.updateUserLocal(_user!);
      }
      if (!mounted) return;
      _tampilPesan('Email akun berhasil diperbarui.');
    } catch (e) {
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _savingEmail = false);
    }
  }

  Future<void> _logout() async {
    await ApiService.logout();
    if (!mounted) return;
    Navigator.pushAndRemoveUntil(
      context,
      MaterialPageRoute(builder: (_) => const LoginScreen()),
      (_) => false,
    );
  }

  String _rupiah(dynamic nominal) {
    final angka = int.tryParse(nominal.toString()) ?? 0;
    final str = angka.toString().replaceAllMapped(
      RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'),
      (m) => '${m[1]}.',
    );
    return 'Rp$str';
  }

  void _tampilPesan(String pesan) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(pesan)));
  }

  @override
  void dispose() {
    _emailCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final judulAppBar = ['Tugas Pengantaran', 'Rekap Setoran COD', 'Profil Kurir'][_tabIndex];

    return Scaffold(
      appBar: AppBar(
        title: Text(judulAppBar, style: const TextStyle(fontWeight: FontWeight.bold)),
        actions: [
          IconButton(
            onPressed: _muatSemuaData,
            icon: const Icon(Icons.refresh),
            tooltip: 'Muat Ulang',
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: Colors.black))
          : IndexedStack(
              index: _tabIndex,
              children: [
                _buildTabTugas(),
                _buildTabCod(),
                _buildTabProfil(),
              ],
            ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: Colors.black, width: 1)),
        ),
        child: NavigationBar(
          backgroundColor: Colors.white,
          indicatorColor: Colors.black12,
          selectedIndex: _tabIndex,
          onDestinationSelected: (idx) => setState(() => _tabIndex = idx),
          destinations: const [
            NavigationDestination(
              icon: Icon(Icons.local_shipping_outlined),
              selectedIcon: Icon(Icons.local_shipping),
              label: 'Tugas Saya',
            ),
            NavigationDestination(
              icon: Icon(Icons.payments_outlined),
              selectedIcon: Icon(Icons.payments),
              label: 'COD Saya',
            ),
            NavigationDestination(
              icon: Icon(Icons.person_outline),
              selectedIcon: Icon(Icons.person),
              label: 'Profil',
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTabTugas() {
    final muatan = _infoKurir?['muatan_aktif'] ?? _tugasAktif.length;
    final batas = _infoKurir?['batas_paket'] ?? 20;

    return RefreshIndicator(
      color: Colors.black,
      onRefresh: _muatSemuaData,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white,
              border: Border.all(color: Colors.black),
              borderRadius: BorderRadius.circular(16),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      '${_infoKurir?['kode'] ?? '-'} • ${_infoKurir?['nama'] ?? '-'}',
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                    ),
                    const SizedBox(height: 4),
                    const Text('Muatan Paket Aktif Saat Ini', style: TextStyle(fontSize: 12, color: Colors.black54)),
                  ],
                ),
                Text(
                  '$muatan / $batas',
                  style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),
          const Text(
            'PAKET SEDANG DIKIRIM',
            style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, letterSpacing: 0.8),
          ),
          const SizedBox(height: 10),
          if (_tugasAktif.isEmpty)
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.black26),
                borderRadius: BorderRadius.circular(16),
              ),
              child: const Center(
                child: Text('Tidak ada paket aktif yang perlu diantar.', style: TextStyle(color: Colors.black54)),
              ),
            )
          else
            ..._tugasAktif.map((p) => _kartuPaket(p as Map<String, dynamic>)),
          if (_riwayatSelesai.isNotEmpty) ...[
            const SizedBox(height: 20),
            const Text(
              'RIWAYAT TERBARU (TERKIRIM / GAGAL)',
              style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, letterSpacing: 0.8),
            ),
            const SizedBox(height: 10),
            ..._riwayatSelesai.map((p) => _kartuPaket(p as Map<String, dynamic>)),
          ],
        ],
      ),
    );
  }

  Widget _kartuPaket(Map<String, dynamic> p) {
    final isExpress = (p['layanan']?.toString().toLowerCase() ?? '') == 'express';
    final nilaiCod = int.tryParse(p['nilai_cod']?.toString() ?? '0') ?? 0;
    final status = p['status']?.toString() ?? '';

    return GestureDetector(
      onTap: () async {
        final berubah = await Navigator.push<bool>(
          context,
          MaterialPageRoute(builder: (_) => DetailPaketScreen(paketId: p['id'] as int)),
        );
        if (berubah == true) {
          _muatSemuaData();
        }
      },
      child: Container(
        margin: const EdgeInsets.only(bottom: 10),
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: Colors.white,
          border: Border.all(color: Colors.black),
          borderRadius: BorderRadius.circular(14),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  children: [
                    Text(
                      p['no_resi'] ?? '-',
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                    ),
                    if (isExpress) ...[
                      const SizedBox(width: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: Colors.black,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Text(
                          'EXPRESS',
                          style: TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.bold),
                        ),
                      ),
                    ],
                  ],
                ),
                Text(
                  status,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                    color: status == 'Terkirim'
                        ? Colors.green.shade700
                        : (status == 'Gagal Kirim' ? Colors.red.shade700 : Colors.black),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 6),
            Text(
              '${p['penerima_nama'] ?? '-'} • ${p['kota_tujuan'] ?? '-'}',
              style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
            ),
            const SizedBox(height: 2),
            Text(
              p['penerima_alamat'] ?? '-',
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 12, color: Colors.black54),
            ),
            if (nilaiCod > 0) ...[
              const SizedBox(height: 8),
              Text(
                'Tagih COD: ${_rupiah(nilaiCod)}',
                style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.red.shade700),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildTabCod() {
    return RefreshIndicator(
      color: Colors.black,
      onRefresh: _muatSemuaData,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Row(
            children: [
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    border: Border.all(color: Colors.black),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('BELUM DISETOR', style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: Colors.black54)),
                      const SizedBox(height: 6),
                      Text(
                        _rupiah(_codBelumSetor),
                        style: TextStyle(fontSize: 17, fontWeight: FontWeight.bold, color: Colors.red.shade700),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    border: Border.all(color: Colors.black),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('SUDAH DISETOR', style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: Colors.black54)),
                      const SizedBox(height: 6),
                      Text(
                        _rupiah(_codSudahSetor),
                        style: TextStyle(fontSize: 17, fontWeight: FontWeight.bold, color: Colors.green.shade700),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 18),
          const Text(
            'RINCIAN PAKET COD TERKIRIM',
            style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, letterSpacing: 0.8),
          ),
          const SizedBox(height: 10),
          if (_daftarCod.isEmpty)
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: Colors.white,
                border: Border.all(color: Colors.black26),
                borderRadius: BorderRadius.circular(16),
              ),
              child: const Center(
                child: Text('Belum ada paket COD yang terkirim.', style: TextStyle(color: Colors.black54)),
              ),
            )
          else
            ..._daftarCod.map((item) {
              final p = item as Map<String, dynamic>;
              final sudahSetor = p['disetor_at'] != null;
              return Container(
                margin: const EdgeInsets.only(bottom: 10),
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: Colors.white,
                  border: Border.all(color: Colors.black),
                  borderRadius: BorderRadius.circular(14),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(p['no_resi'] ?? '-', style: const TextStyle(fontWeight: FontWeight.bold)),
                        const SizedBox(height: 2),
                        Text(p['penerima_nama'] ?? '-', style: const TextStyle(fontSize: 12, color: Colors.black54)),
                      ],
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        Text(_rupiah(p['nilai_cod']), style: const TextStyle(fontWeight: FontWeight.bold)),
                        const SizedBox(height: 4),
                        Text(
                          sudahSetor ? 'Sudah Disetor' : 'Belum Disetor',
                          style: TextStyle(
                            fontSize: 11,
                            fontWeight: FontWeight.bold,
                            color: sudahSetor ? Colors.green.shade700 : Colors.red.shade700,
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              );
            }),
        ],
      ),
    );
  }

  Widget _buildTabProfil() {
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            border: Border.all(color: Colors.black),
            borderRadius: BorderRadius.circular(16),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                _user?['nama'] ?? '-',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 4),
              Text(
                'Kode Kurir: ${_user?['kode_kurir'] ?? '-'} • Telp: ${_user?['telepon'] ?? '-'}',
                style: const TextStyle(fontSize: 13, color: Colors.black54),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),

        // Pengaturan email opsional untuk reset password
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            border: Border.all(color: Colors.black),
            borderRadius: BorderRadius.circular(16),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Text(
                'EMAIL PEMULIHAN AKUN (OPSIONAL)',
                style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 6),
              const Text(
                'Tambahkan email agar Anda dapat meminta kode reset password jika lupa kata sandi.',
                style: TextStyle(fontSize: 12, color: Colors.black54),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _emailCtrl,
                keyboardType: TextInputType.emailAddress,
                decoration: const InputDecoration(
                  labelText: 'Alamat Email',
                  hintText: 'kurir@priangankilat.test',
                ),
              ),
              const SizedBox(height: 12),
              SizedBox(
                height: 44,
                child: ElevatedButton(
                  onPressed: _savingEmail ? null : _simpanEmail,
                  child: Text(_savingEmail ? 'Menyimpan...' : 'Simpan Email'),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),

        OutlinedButton(
          style: OutlinedButton.styleFrom(
            foregroundColor: Colors.black,
            side: const BorderSide(color: Colors.black),
            padding: const EdgeInsets.symmetric(vertical: 14),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
          ),
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => const GantiPasswordScreen(wajib: false)),
            );
          },
          child: const Text('Ganti Password', style: TextStyle(fontWeight: FontWeight.bold)),
        ),
        const SizedBox(height: 10),
        OutlinedButton(
          style: OutlinedButton.styleFrom(
            foregroundColor: Colors.red.shade700,
            side: BorderSide(color: Colors.red.shade700),
            padding: const EdgeInsets.symmetric(vertical: 14),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
          ),
          onPressed: _logout,
          child: const Text('Keluar dari Akun', style: TextStyle(fontWeight: FontWeight.bold)),
        ),
      ],
    );
  }
}