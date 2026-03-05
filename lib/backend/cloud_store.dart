import 'dart:convert';

import 'package:shared_preferences/shared_preferences.dart';
import 'package:supabase_flutter/supabase_flutter.dart';

/// Cloud-first key/value storage with local fallback.
///
/// Existing modules can continue to use SharedPreferences directly.
/// This class periodically syncs all local keys to Supabase and hydrates
/// local keys from Supabase on startup/resume.
class CloudStore {
  CloudStore._();

  static const _phoneKey = 'phone';
  static const _projectUrl = String.fromEnvironment('SUPABASE_URL');
  static const _anonKey = String.fromEnvironment('SUPABASE_ANON_KEY');

  static bool _initialized = false;
  static bool _supabaseEnabled = false;

  static bool get isSupabaseEnabled => _supabaseEnabled;

  static Future<void> initialize() async {
    if (_initialized) return;
    _initialized = true;

    if (_projectUrl.isEmpty || _anonKey.isEmpty) {
      _supabaseEnabled = false;
      return;
    }

    await Supabase.initialize(url: _projectUrl, anonKey: _anonKey);
    _supabaseEnabled = true;
  }

  static Future<void> writeJson(String key, Object value) async {
    final prefs = await SharedPreferences.getInstance();
    final encoded = jsonEncode(value);
    await prefs.setString(key, encoded);

    if (!_supabaseEnabled) return;

    final phone = prefs.getString(_phoneKey);
    if (phone == null || phone.isEmpty) return;

    await _upsertCloud(phone, key, {'type': 'string', 'value': encoded});
  }

  static Future<T?> readJson<T>(
    String key,
    T Function(dynamic json) parser,
  ) async {
    final prefs = await SharedPreferences.getInstance();

    if (_supabaseEnabled) {
      final phone = prefs.getString(_phoneKey);
      if (phone != null && phone.isNotEmpty) {
        final row = await Supabase.instance.client
            .from('app_data')
            .select('data_value')
            .eq('phone', phone)
            .eq('data_key', key)
            .maybeSingle();

        if (row != null && row['data_value'] != null) {
          final envelope = jsonDecode(row['data_value'] as String);
          final rawValue = _readEnvelopeValue(envelope);

          if (rawValue is String) {
            await prefs.setString(key, rawValue);
            return parser(jsonDecode(rawValue));
          }

          if (rawValue != null) {
            return parser(rawValue);
          }
        }
      }
    }

    final localString = prefs.getString(key);
    if (localString == null) return null;
    return parser(jsonDecode(localString));
  }

  static Future<void> syncCloudSnapshotToLocal() async {
    if (!_supabaseEnabled) return;

    final prefs = await SharedPreferences.getInstance();
    final phone = prefs.getString(_phoneKey);
    if (phone == null || phone.isEmpty) return;

    final rows = await Supabase.instance.client
        .from('app_data')
        .select('data_key, data_value')
        .eq('phone', phone);

    for (final row in rows) {
      final key = row['data_key'] as String;
      final envelope = jsonDecode(row['data_value'] as String);
      await _setLocalValueFromEnvelope(prefs, key, envelope);
    }
  }

  static Future<void> syncLocalSnapshotToCloud() async {
    if (!_supabaseEnabled) return;

    final prefs = await SharedPreferences.getInstance();
    final phone = prefs.getString(_phoneKey);
    if (phone == null || phone.isEmpty) return;

    final keys = prefs.getKeys();
    for (final key in keys) {
      if (key == _phoneKey) continue;
      final envelope = _buildEnvelopeForKey(prefs, key);
      if (envelope == null) continue;

      await _upsertCloud(phone, key, envelope);
    }
  }

  static Future<void> _upsertCloud(
    String phone,
    String key,
    Map<String, dynamic> envelope,
  ) async {
    await Supabase.instance.client.from('app_data').upsert({
      'phone': phone,
      'data_key': key,
      'data_value': jsonEncode(envelope),
      'updated_at': DateTime.now().toIso8601String(),
    }, onConflict: 'phone,data_key');
  }

  static Map<String, dynamic>? _buildEnvelopeForKey(
    SharedPreferences prefs,
    String key,
  ) {
    final dynamic value = prefs.get(key);
    if (value is String) {
      return {'type': 'string', 'value': value};
    }
    if (value is int) {
      return {'type': 'int', 'value': value};
    }
    if (value is double) {
      return {'type': 'double', 'value': value};
    }
    if (value is bool) {
      return {'type': 'bool', 'value': value};
    }
    if (value is List<String>) {
      return {'type': 'stringList', 'value': value};
    }
    return null;
  }

  static dynamic _readEnvelopeValue(dynamic envelope) {
    if (envelope is Map<String, dynamic>) {
      return envelope['value'];
    }
    return envelope;
  }

  static Future<void> _setLocalValueFromEnvelope(
    SharedPreferences prefs,
    String key,
    dynamic envelope,
  ) async {
    if (envelope is! Map<String, dynamic>) {
      if (envelope is String) {
        await prefs.setString(key, envelope);
      }
      return;
    }

    final type = envelope['type'];
    final value = envelope['value'];

    switch (type) {
      case 'string':
        if (value is String) await prefs.setString(key, value);
        break;
      case 'int':
        if (value is int) await prefs.setInt(key, value);
        break;
      case 'double':
        if (value is num) await prefs.setDouble(key, value.toDouble());
        break;
      case 'bool':
        if (value is bool) await prefs.setBool(key, value);
        break;
      case 'stringList':
        if (value is List) {
          await prefs.setStringList(
            key,
            value.map((e) => e.toString()).toList(),
          );
        }
        break;
      default:
        if (value is String) {
          await prefs.setString(key, value);
        }
    }
  }
}
