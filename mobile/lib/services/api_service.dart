import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

typedef JsonMap = Map<String, dynamic>;
typedef HeaderMap = Map<String, String>;

class ApiService {
  // Emulator Android pakai 10.0.2.2, kalau HP fisik ganti ke IP Wi-Fi laptop (misal 192.168.1.10)
  static const String baseUrl = 'http://10.0.2.2:8000/api';

  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('token');
  }

  static Future<JsonMap?> getUser() async {
    final prefs = await SharedPreferences.getInstance();
    final raw = prefs.getString('user');
    if (raw == null) return null;
    return jsonDecode(raw) as JsonMap;
  }

  static Future<void> simpanSesi(String token, JsonMap user) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('token', token);
    await prefs.setString('user', jsonEncode(user));
  }

  static Future<void> updateUserLocal(JsonMap user) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('user', jsonEncode(user));
  }

  static Future<void> hapusSesi() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    await prefs.remove('user');
  }

  static Future<HeaderMap> _headers({bool auth = true}) async {
    final headers = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };
    if (auth) {
      final token = await getToken();
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }
    }
    return headers;
  }

  static JsonMap _parseResponse(http.Response res) {
    final body = res.body.isNotEmpty ? jsonDecode(res.body) : <String, dynamic>{};
    if (res.statusCode >= 200 && res.statusCode < 300) {
      return body as JsonMap;
    }
    String pesan = body['message'] ?? 'Terjadi kesalahan (${res.statusCode})';
    if (body['errors'] is Map) {
      final firstList = (body['errors'] as Map).values.first;
      if (firstList is List && firstList.isNotEmpty) {
        pesan = firstList.first.toString();
      }
    }
    throw Exception(pesan);
  }

  // Autentikasi & Lupa Password (O5)
  static Future<JsonMap> login(String identitas, String password) async {
    final res = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: await _headers(auth: false),
      body: jsonEncode({'identitas': identitas, 'password': password}),
    );
    final data = _parseResponse(res);
    await simpanSesi(data['token'], data['user']);
    return data;
  }

  static Future<void> gantiPassword(String lama, String baru, String konfirmasi) async {
    final res = await http.put(
      Uri.parse('$baseUrl/ganti-password'),
      headers: await _headers(),
      body: jsonEncode({
        'password_lama': lama,
        'password_baru': baru,
        'password_baru_confirmation': konfirmasi,
      }),
    );
    _parseResponse(res);
  }

  static Future<String?> updateEmail(String email) async {
    final res = await http.put(
      Uri.parse('$baseUrl/profil/email'),
      headers: await _headers(),
      body: jsonEncode({'email': email}),
    );
    final data = _parseResponse(res);
    return data['email'] as String?;
  }

  static Future<String> lupaPassword(String email) async {
    final res = await http.post(
      Uri.parse('$baseUrl/lupa-password'),
      headers: await _headers(auth: false),
      body: jsonEncode({'email': email}),
    );
    final data = _parseResponse(res);
    return data['message'] ?? 'Kode dikirim.';
  }

  static Future<String> resetPasswordEmail(
    String email,
    String kode,
    String baru,
    String konfirmasi,
  ) async {
    final res = await http.post(
      Uri.parse('$baseUrl/reset-password-email'),
      headers: await _headers(auth: false),
      body: jsonEncode({
        'email': email,
        'kode': kode,
        'password_baru': baru,
        'password_baru_confirmation': konfirmasi,
      }),
    );
    final data = _parseResponse(res);
    return data['message'] ?? 'Password berhasil direset.';
  }

  static Future<void> logout() async {
    try {
      await http.post(Uri.parse('$baseUrl/logout'), headers: await _headers());
    } catch (_) {}
    await hapusSesi();
  }

  // Tugas & COD Kurir
  static Future<JsonMap> getTugasSaya() async {
    final res = await http.get(Uri.parse('$baseUrl/tugas-saya'), headers: await _headers());
    return _parseResponse(res);
  }

  static Future<JsonMap> getDetailTugas(int id) async {
    final res = await http.get(Uri.parse('$baseUrl/tugas-saya/$id'), headers: await _headers());
    return _parseResponse(res);
  }

  static Future<void> tandaiTerkirim(int id, {String catatan = ''}) async {
    final res = await http.patch(
      Uri.parse('$baseUrl/tugas-saya/$id/terkirim'),
      headers: await _headers(),
      body: jsonEncode({'catatan': catatan}),
    );
    _parseResponse(res);
  }

  static Future<void> tandaiGagal(int id, String catatan) async {
    final res = await http.patch(
      Uri.parse('$baseUrl/tugas-saya/$id/gagal'),
      headers: await _headers(),
      body: jsonEncode({'catatan': catatan}),
    );
    _parseResponse(res);
  }

  static Future<JsonMap> getCodSaya() async {
    final res = await http.get(Uri.parse('$baseUrl/cod-saya'), headers: await _headers());
    return _parseResponse(res);
  }
}