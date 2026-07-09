class Event {
  final int id;
  final String title;
  final String? description;
  final String? location;
  final DateTime startsAt;
  final DateTime? endsAt;
  final bool isActive;
  final double? latitude;
  final double? longitude;

  Event({
    required this.id,
    required this.title,
    this.description,
    this.location,
    required this.startsAt,
    this.endsAt,
    required this.isActive,
    this.latitude,
    this.longitude,
  });

  factory Event.fromJson(Map<String, dynamic> json) {
    return Event(
      id: json['id'],
      title: json['title'],
      description: json['description'],
      location: json['location'],
      startsAt: DateTime.parse(json['starts_at']),
      endsAt: json['ends_at'] != null ? DateTime.parse(json['ends_at']) : null,
      isActive: json['is_active'] == 1 || json['is_active'] == true,
      latitude: json['latitude'] != null ? double.tryParse(json['latitude'].toString()) : null,
      longitude: json['longitude'] != null ? double.tryParse(json['longitude'].toString()) : null,
    );
  }
}

class Registration {
  final int id;
  final int userId;
  final int eventId;
  final String status;
  final Event? event;

  Registration({
    required this.id,
    required this.userId,
    required this.eventId,
    required this.status,
    this.event,
  });

  factory Registration.fromJson(Map<String, dynamic> json) {
    return Registration(
      id: json['id'],
      userId: json['user_id'],
      eventId: json['event_id'],
      status: json['status'],
      event: json['event'] != null ? Event.fromJson(json['event']) : null,
    );
  }
}
