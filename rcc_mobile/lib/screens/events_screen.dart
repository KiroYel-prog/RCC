import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:provider/provider.dart';
import 'package:intl/intl.dart';
import 'package:url_launcher/url_launcher.dart';
import '../services/auth_service.dart';
import '../config/api_config.dart';
import '../models/event.dart';

class EventsScreen extends StatefulWidget {
  const EventsScreen({super.key});

  @override
  State<EventsScreen> createState() => _EventsScreenState();
}

class _EventsScreenState extends State<EventsScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;
  bool _isLoading = true;
  List<Event> _upcomingEvents = [];
  List<Registration> _myEvents = [];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _loadEvents();
  }

  Future<void> _loadEvents() async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse(ApiConfig.events),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _upcomingEvents = (data['upcoming'] as List).map((e) => Event.fromJson(e)).toList();
          _myEvents = (data['my_events'] as List).map((e) => Registration.fromJson(e)).toList();
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() => _isLoading = false);
      debugPrint('Events error: $e');
    }
  }

  Future<void> _registerForEvent(int eventId) async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.post(
        Uri.parse('${ApiConfig.events}/$eventId/register'),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 201 && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Successfully registered!'), backgroundColor: Colors.green),
        );
        _loadEvents();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Registration failed'), backgroundColor: Colors.red),
        );
      }
    }
  }

  void _showEventDetails(Event event, {bool isRegistered = false}) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (context) => DraggableScrollableSheet(
        initialChildSize: 0.7,
        minChildSize: 0.5,
        maxChildSize: 0.95,
        expand: false,
        builder: (context, scrollController) {
          return SingleChildScrollView(
            controller: scrollController,
            padding: const EdgeInsets.all(24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Center(
                  child: Container(
                    width: 40,
                    height: 4,
                    decoration: BoxDecoration(
                      color: Colors.grey[300],
                      borderRadius: BorderRadius.circular(2),
                    ),
                  ),
                ),
                const SizedBox(height: 16),
                Text(event.title, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                const SizedBox(height: 16),
                _DetailRow(icon: Icons.calendar_today, text: DateFormat('MMMM dd, yyyy - hh:mm a').format(event.startsAt)),
                const SizedBox(height: 8),
                _DetailRow(icon: Icons.location_on, text: event.location ?? 'No location'),
                const SizedBox(height: 16),
                const Text('Description', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 8),
                Text(event.description ?? 'No description'),
                const SizedBox(height: 16),
                if (event.latitude != null && event.longitude != null)
                  ElevatedButton.icon(
                    onPressed: () async {
                      final url = 'https://www.google.com/maps?q=${event.latitude},${event.longitude}';
                      if (await canLaunchUrl(Uri.parse(url))) {
                        await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
                      }
                    },
                    icon: const Icon(Icons.map),
                    label: const Text('Open in Maps'),
                  ),
                const SizedBox(height: 16),
                if (!isRegistered)
                  SizedBox(
                    width: double.infinity,
                    height: 50,
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.pop(context);
                        _registerForEvent(event.id);
                      },
                      child: const Text('Register for Event', style: TextStyle(fontSize: 16)),
                    ),
                  ),
              ],
            ),
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Events'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () {
              setState(() => _isLoading = true);
              _loadEvents();
            },
          ),
        ],
        bottom: TabBar(
          controller: _tabController,
          tabs: const [
            Tab(text: 'Upcoming'),
            Tab(text: 'My Events'),
          ],
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : TabBarView(
              controller: _tabController,
              children: [
                // Upcoming Events
                RefreshIndicator(
                  onRefresh: _loadEvents,
                  child: _upcomingEvents.isEmpty
                      ? const Center(child: Text('No upcoming events'))
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _upcomingEvents.length,
                          itemBuilder: (context, index) {
                            final event = _upcomingEvents[index];
                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                contentPadding: const EdgeInsets.all(16),
                                leading: const CircleAvatar(child: Icon(Icons.event)),
                                title: Text(event.title, style: const TextStyle(fontWeight: FontWeight.bold)),
                                subtitle: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const SizedBox(height: 4),
                                    Text(DateFormat('MMM dd, yyyy').format(event.startsAt)),
                                    Text(event.location ?? '', style: const TextStyle(fontSize: 12)),
                                  ],
                                ),
                                trailing: const Icon(Icons.arrow_forward_ios, size: 16),
                                onTap: () => _showEventDetails(event),
                              ),
                            );
                          },
                        ),
                ),
                // My Events
                RefreshIndicator(
                  onRefresh: _loadEvents,
                  child: _myEvents.isEmpty
                      ? const Center(child: Text('No registered events'))
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _myEvents.length,
                          itemBuilder: (context, index) {
                            final reg = _myEvents[index];
                            final event = reg.event;
                            if (event == null) return const SizedBox.shrink();
                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                contentPadding: const EdgeInsets.all(16),
                                leading: const CircleAvatar(child: Icon(Icons.event)),
                                title: Text(event.title, style: const TextStyle(fontWeight: FontWeight.bold)),
                                subtitle: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const SizedBox(height: 4),
                                    Text(DateFormat('MMM dd, yyyy').format(event.startsAt)),
                                    Chip(
                                      label: Text(reg.status, style: const TextStyle(fontSize: 12)),
                                      backgroundColor: reg.status == 'completed' ? Colors.green[100] : Colors.blue[100],
                                    ),
                                  ],
                                ),
                                trailing: const Icon(Icons.arrow_forward_ios, size: 16),
                                onTap: () => _showEventDetails(event, isRegistered: true),
                              ),
                            );
                          },
                        ),
                ),
              ],
            ),
    );
  }
}

class _DetailRow extends StatelessWidget {
  final IconData icon;
  final String text;

  const _DetailRow({required this.icon, required this.text});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Icon(icon, size: 20, color: Colors.grey[600]),
        const SizedBox(width: 8),
        Expanded(child: Text(text)),
      ],
    );
  }
}
