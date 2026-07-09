class ApiConfig {
  // Change this to your local XAMPP URL
  static const String baseUrl = 'http://10.0.2.2/RCC/public/api'; // For Android emulator
  // static const String baseUrl = 'http://localhost/RCC/public/api'; // For web/desktop
  // static const String baseUrl = 'http://192.168.1.x/RCC/public/api'; // For physical device (replace x with your IP)
  
  static const String login = '$baseUrl/login';
  static const String register = '$baseUrl/register';
  static const String logout = '$baseUrl/logout';
  static const String user = '$baseUrl/user';
  static const String dashboard = '$baseUrl/dashboard';
  static const String events = '$baseUrl/events';
  static const String certificates = '$baseUrl/certificates';
  static const String booklet = '$baseUrl/booklet';
  static const String profile = '$baseUrl/profile';
  static const String notifications = '$baseUrl/notifications';
}
