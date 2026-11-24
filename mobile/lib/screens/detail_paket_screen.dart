import 'package:flutter/material.dart';
import '../services/api_service.dart';

class DetailPaketScreen extends StatefulWidget {
  final int paketId;
  const DetailPaketScreen({super.key, required this.paketId});

  @override
  State<DetailPaketScreen> createState() => _DetailPaketScreenState();
}

class _DetailPaketScreenState extends State<DetailPaketScreen> {
  Map<String, dynamic>? _paket;
  bool _loading = true;
  bool _submitting = false;

  @override
  void initState() {
    super.initState();
    _muatDetail();
  }

  Future<void> _muatDetail() async {
    setState(() => _loading = true);
    try {
      final res = await ApiService.getDetailTugas(widget.paketId);
      if (!mounted) return;
      setState(() => _paket = res['paket'] as Map<String, dynamic>);
    } catch (e) {
      if (!mounted) return;
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _konfirmasiTerkirim() async {
    final catatanCtrl = TextEditingController();
    final lanjut = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: Colors.white,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
          side: const BorderSide(color: Colors.black),
        ),
        title: const Text('Konfirmasi Terkirim', style: TextStyle(fontWeight: FontWeight.bold)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              'Pastikan paket sudah diterima dan uang COD (jika ada) sudah ditagih.',
              style: TextStyle(fontSize: 13),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: catatanCtrl,
              decoration: const InputDecoration(
                labelText: 'Nama Penerima / Catatan (Opsional)',
                hintText: 'Contoh: Diterima langsung oleh Ybs',
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal', style: TextStyle(color: Colors.black54)),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Ya, Terkirim'),
          ),
        ],
      ),
    );

    if (lanjut != true) return;

    setState(() => _submitting = true);
    try {
      await ApiService.tandaiTerkirim(widget.paketId, catatan: catatanCtrl.text.trim());
      if (!mounted) return;
      _tampilPesan('Paket berhasil ditandai Terkirim.');
      Navigator.pop(context, true);
    } catch (e) {
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  Future<void> _konfirmasiGagal() async {
    final alasanCtrl = TextEditingController();
    final lanjut = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: Colors.white,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
          side: const BorderSide(color: Colors.black),
        ),
        title: const Text('Catat Gagal Kirim', style: TextStyle(fontWeight: FontWeight.bold)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              'Tuliskan alasan kegagalan pengiriman secara jelas (wajib diisi).',
              style: TextStyle(fontSize: 13),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: alasanCtrl,
              maxLines: 2,
              decoration: const InputDecoration(
                labelText: 'Alasan Gagal Kirim *',
                hintText: 'Contoh: Rumah kosong / penerima tidak dapat dihubungi',
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal', style: TextStyle(color: Colors.black54)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red.shade700),
            onPressed: () {
              if (alasanCtrl.text.trim().isEmpty) {
                ScaffoldMessenger.of(ctx).showSnackBar(
                  const SnackBar(content: Text('Alasan gagal kirim wajib diisi.')),
                );
                return;
              }
              Navigator.pop(ctx, true);
            },
            child: const Text('Simpan Gagal Kirim'),
          ),
        ],
      ),
    );

    if (lanjut != true) return;

    setState(() => _submitting = true);
    try {
      await ApiService.tandaiGagal(widget.paketId, alasanCtrl.text.trim());
      if (!mounted) return;
      _tampilPesan('Status Gagal Kirim berhasil dicatat.');
      Navigator.pop(context, true);
    } catch (e) {
      _tampilPesan(e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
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
  Widget build(BuildContext context) {
    final p = _paket;
    final status = p?['status']?.toString() ?? '';
    final bisaAksi = status == 'Dikirim';
    final nilaiCod = int.tryParse(p?['nilai_cod']?.toString() ?? '0') ?? 0;
    final riwayat = (p?['riwayat'] as List?) ?? [];

    return Scaffold(
      appBar: AppBar(
        title: Text(p?['no_resi'] ?? 'Detail Tugas'),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: Colors.black))
          : p == null
              ? const Center(child: Text('Data paket tidak ditemukan.'))
              : RefreshIndicator(
                  color: Colors.black,
                  onRefresh: _muatDetail,
                  child: ListView(
                    padding: const EdgeInsets.all(16),
                    children: [
                      // Card status & layanan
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
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Text(
                                  p['no_resi'] ?? '-',
                                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                                ),
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                  decoration: BoxDecoration(
                                    border: Border.all(color: Colors.black),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Text(
                                    status.toUpperCase(),
                                    style: const TextStyle(fontSize: 11, fontWeight: FontWeight.bold),
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 8),
                            Text(
                              'Layanan: ${(p['layanan'] ?? '-').toString().toUpperCase()} • Berat Tagih: ${p['berat_tagih'] ?? '-'} kg',
                              style: const TextStyle(fontSize: 13, color: Colors.black87),
                            ),
                            if ((p['jumlah_gagal'] ?? 0) > 0) ...[
                              const SizedBox(height: 6),
                              Text(
                                'Riwayat Gagal Sebelumnya: ${p['jumlah_gagal']} kali',
                                style: const TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.bold,
                                  color: Colors.red,
                                ),
                              ),
                            ],
                          ],
                        ),
                      ),
                      const SizedBox(height: 14),

                      // Card penerima & cod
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
                            const Text(
                              'TUJUAN PENGIRIMAN',
                              style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: Colors.black54),
                            ),
                            const SizedBox(height: 6),
                            Text(
                              p['penerima_nama'] ?? '-',
                              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                            ),
                            const SizedBox(height: 2),
                            Text(
                              p['penerima_telepon'] ?? '-',
                              style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600),
                            ),
                            const SizedBox(height: 6),
                            Text(
                              '${p['penerima_alamat'] ?? '-'}, ${p['kota_tujuan'] ?? '-'} (Zona ${p['zona'] ?? '-'})',
                              style: const TextStyle(fontSize: 13, color: Colors.black87),
                            ),
                            const Divider(height: 24, color: Colors.black26),
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                const Text('Tagihan COD ke Penerima', style: TextStyle(fontSize: 13)),
                                Text(
                                  nilaiCod > 0 ? _rupiah(nilaiCod) : 'NON-COD (Lunas)',
                                  style: TextStyle(
                                    fontSize: 15,
                                    fontWeight: FontWeight.bold,
                                    color: nilaiCod > 0 ? Colors.red.shade700 : Colors.black,
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 14),

                      // Riwayat status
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
                            const Text(
                              'RIWAYAT STATUS',
                              style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: Colors.black54),
                            ),
                            const SizedBox(height: 10),
                            if (riwayat.isEmpty)
                              const Text('Belum ada riwayat.', style: TextStyle(fontSize: 13))
                            else
                              ...riwayat.map((item) {
                                return Padding(
                                  padding: const EdgeInsets.only(bottom: 10),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        item['status'] ?? '-',
                                        style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
                                      ),
                                      if (item['catatan'] != null)
                                        Text(
                                          item['catatan'].toString(),
                                          style: const TextStyle(fontSize: 12, color: Colors.black87),
                                        ),
                                    ],
                                  ),
                                );
                              }),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
      bottomNavigationBar: bisaAksi
          ? Container(
              padding: const EdgeInsets.fromLTRB(16, 12, 16, 20),
              decoration: const BoxDecoration(
                color: Colors.white,
                border: Border(top: BorderSide(color: Colors.black)),
              ),
              child: Row(
                children: [
                  Expanded(
                    child: OutlinedButton(
                      style: OutlinedButton.styleFrom(
                        foregroundColor: Colors.red.shade700,
                        side: BorderSide(color: Colors.red.shade700, width: 1.5),
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
                      ),
                      onPressed: _submitting ? null : _konfirmasiGagal,
                      child: const Text('Gagal Kirim', style: TextStyle(fontWeight: FontWeight.bold)),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    flex: 2,
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 14),
                      ),
                      onPressed: _submitting ? null : _konfirmasiTerkirim,
                      child: Text(_submitting ? 'Memproses...' : 'Tandai Terkirim'),
                    ),
                  ),
                ],
              ),
            )
          : null,
    );
  }
}