import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../config/api_config.dart';
import '../models/user.dart';

class AuthService with ChangeNotifier {
  final SharedPreferences _prefs;
  String? _token;
  User? _user;

  AuthService(this._prefs) {
    _loadToken();
  }

  bool get isAuthenticated => _token != null;
  String? get token => _token;
  User? get user => _user;

  void _loadToken() {
    _token = _prefs.getString('token');
    final userJson = _prefs.getString('user');
    if (userJson != null) {
      _user = User.fromJson(jsonDecode(userJson));
    }
  }

  Future<bool> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.login),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({'email': email, 'password': password}),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        _token = data['token'];
        _user = User.fromJson(data['user']);
        
        await _prefs.setString('token', _token!);
        await _prefs.setString('user', jsonEncode(data['user']));
        
        notifyListeners();
        return true;
      }
      return false;
    } catch (e) {
      debugPrint('Login error: $e');
      return false;
    }
  }

  Future<bool> register(Map<String, dynamic> data) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.register),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode(data),
      );

      if (response.statusCode == 201) {
        final responseData = jsonDecode(response.body);
        _token = responseData['token'];
        _user = User.fromJson(responseData['user']);
        
        await _prefs.setString('token', _token!);
        await _prefs.setString('user', jsonEncode(responseData['user']));
        
        notifyListeners();
        return true;
      }
      return false;
    } catch (e) {
      debugPrint('Register error: $e');
      return false;
    }
  }

  Future<void> logout() async {
    if (_token != null) {
      try {
        await http.post(
          Uri.parse(ApiConfig.logout),
          headers: {
            'Authorization': 'Bearer $_token',
            'Content-Type': 'application/json',
          },
        );
      } catch (e) {
        debugPrint('Logout error: $e');
      }
    }

    _token = null;
    _user = null;
    await _prefs.remove('token');
    await _prefs.remove('user');
    notifyListeners();
  }

  Map<String, String> getHeaders() {
    return {
      'Authorization': 'Bearer $_token',
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
  }
}
