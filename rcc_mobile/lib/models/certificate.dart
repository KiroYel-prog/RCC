class Certificate {
  final int id;
  final String eventTitle;
  final String? eventDate;
  final bool hasFile;
  final DateTime createdAt;

  Certificate({
    required this.id,
    required this.eventTitle,
    this.eventDate,
    required this.hasFile,
    required this.createdAt,
  });

  factory Certificate.fromJson(Map<String, dynamic> json) {
    return Certificate(
      id: json['id'],
      eventTitle: json['event_title'] ?? 'Certificate',
      eventDate: json['event_date'],
      hasFile: json['has_file'] == true || json['has_file'] == 1,
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
