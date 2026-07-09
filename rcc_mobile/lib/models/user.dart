class User {
  final int id;
  final String name;
  final String? firstName;
  final String? lastName;
  final String? middleName;
  final String email;
  final String? phone;
  final String? birthdate;
  final String? gender;
  final String? address;
  final String? city;
  final String? province;
  final String? zipCode;
  final String role;

  User({
    required this.id,
    required this.name,
    this.firstName,
    this.lastName,
    this.middleName,
    required this.email,
    this.phone,
    this.birthdate,
    this.gender,
    this.address,
    this.city,
    this.province,
    this.zipCode,
    required this.role,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      firstName: json['first_name'],
      lastName: json['last_name'],
      middleName: json['middle_name'],
      email: json['email'],
      phone: json['phone'],
      birthdate: json['birthdate'],
      gender: json['gender'],
      address: json['address'],
      city: json['city'],
      province: json['province'],
      zipCode: json['zip_code'],
      role: json['role'],
    );
  }
}
