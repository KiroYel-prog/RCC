import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:provider/provider.dart';
import 'package:intl/intl.dart';
import '../services/auth_service.dart';
import '../config/api_config.dart';
import '../models/event.dart';
import '../models/certificate.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  bool _isLoading = true;
  List<Registration> _registrations = [];
  List<Certificate> _certificates = [];
  List<dynamic> _notifications = [];

  @override
  void initState() {
    super.initState();
    _loadDashboard();
  }

  Future<void> _loadDashboard() async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse(ApiConfig.dashboard),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _registrations = (data['registrations'] as List)
              .map((e) => Registration.fromJson(e))
              .toList();
          _certificates = (data['certificates'] as List)
              .map((e) => Certificate.fromJson(e))
              .toList();
          _notifications = data['notifications'] as List;
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() => _isLoading = false);
      debugPrint('Dashboard error: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthService>().user;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Dashboard'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () {
              setState(() => _isLoading = true);
              _loadDashboard();
            },
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadDashboard,
              child: ListView(
                padding: const EdgeInsets.all(16),
                children: [
                  Card(
                    child: Padding(
                      padding: const EdgeInsets.all(16),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            children: [
                              const CircleAvatar(
                                radius: 30,
                                child: Icon(Icons.person, size: 35),
                              ),
                              const SizedBox(width: 16),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      'Welcome, ${user?.name ?? 'User'}!',
                                      style: const TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.bold,
                                      ),
                                    ),
                                    Text(
                                      user?.email ?? '',
                                      style: TextStyle(color: Colors.grey[600]),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      Expanded(
                        child: _StatCard(
                          icon: Icons.event,
                          title: 'Events',
                          count: _registrations.length,
                          color: Colors.blue,
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: _StatCard(
                          icon: Icons.card_membership,
                          title: 'Certificates',
                          count: _certificates.length,
                          color: Colors.green,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),
                  const Text(
                    'Recent Events',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  if (_registrations.isEmpty)
                    const Card(
                      child: Padding(
                        padding: EdgeInsets.all(16),
                        child: Text('No registered events yet'),
                      ),
                    )
                  else
                    ..._registrations.take(3).map((reg) => Card(
                          child: ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.event)),
                            title: Text(reg.event?.title ?? 'Event'),
                            subtitle: Text(
                              reg.event != null
                                  ? DateFormat('MMM dd, yyyy').format(reg.event!.startsAt)
                                  : '',
                            ),
                            trailing: Chip(
                              label: Text(reg.status),
                              backgroundColor: reg.status == 'completed'
                                  ? Colors.green[100]
                                  : Colors.blue[100],
                            ),
                          ),
                        )),
                  const SizedBox(height: 20),
                  const Text(
                    'Recent Certificates',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  if (_certificates.isEmpty)
                    const Card(
                      child: Padding(
                        padding: EdgeInsets.all(16),
                        child: Text('No certificates yet'),
                      ),
                    )
                  else
                    ..._certificates.take(3).map((cert) => Card(
                          child: ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.card_membership)),
                            title: Text(cert.eventTitle),
                            subtitle: Text(
                              DateFormat('MMM dd, yyyy').format(cert.createdAt),
                            ),
                            trailing: Icon(
                              cert.hasFile ? Icons.download : Icons.hourglass_empty,
                              color: cert.hasFile ? Colors.green : Colors.orange,
                            ),
                          ),
                        )),
                ],
              ),
            ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final IconData icon;
  final String title;
  final int count;
  final Color color;

  const _StatCard({
    required this.icon,
    required this.title,
    required this.count,
    required this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            Icon(icon, size: 40, color: color),
            const SizedBox(height: 8),
            Text(
              count.toString(),
              style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            Text(title, style: TextStyle(color: Colors.grey[600])),
          ],
        ),
      ),
    );
  }
}
