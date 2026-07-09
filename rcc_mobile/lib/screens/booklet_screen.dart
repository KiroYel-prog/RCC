import 'dart:convert';
import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:provider/provider.dart';
import 'package:file_picker/file_picker.dart';
import 'package:intl/intl.dart';
import 'package:flutter_datetime_picker_plus/flutter_datetime_picker_plus.dart';
import 'package:syncfusion_flutter_pdfviewer/pdfviewer.dart';
import '../services/auth_service.dart';
import '../config/api_config.dart';

class BookletScreen extends StatefulWidget {
  const BookletScreen({super.key});

  @override
  State<BookletScreen> createState() => _BookletScreenState();
}

class _BookletScreenState extends State<BookletScreen> {
  bool _isLoading = true;
  bool _unlocked = false;
  Map<String, dynamic>? _medical;
  List<dynamic> _donations = [];
  String? _nextEligibleDate;
  int _totalDonations = 0;

  @override
  void initState() {
    super.initState();
    _loadBooklet();
  }

  Future<void> _loadBooklet() async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse(ApiConfig.booklet),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _unlocked = data['unlocked'] ?? false;
          _medical = data['medical'];
          _donations = data['donations'] ?? [];
          _nextEligibleDate = data['next_eligible_date'];
          _totalDonations = data['total_donations'] ?? 0;
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() => _isLoading = false);
      debugPrint('Booklet error: $e');
    }
  }

  Future<void> _uploadMedical() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png'],
    );

    if (result == null || !mounted) return;

    final file = result.files.first;
    if (file.bytes == null) return;

    _showUploadForm(file.bytes!, file.name);
  }

  void _showUploadForm(Uint8List fileBytes, String fileName) {
    final bloodTypeController = TextEditingController();
    final hemoglobinController = TextEditingController();
    final bloodPressureController = TextEditingController();
    final weightController = TextEditingController();
    final doctorController = TextEditingController();
    DateTime? examDate;

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Medical Record Details'),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: bloodTypeController, decoration: const InputDecoration(labelText: 'Blood Type (e.g., O+)')),
              TextField(controller: hemoglobinController, decoration: const InputDecoration(labelText: 'Hemoglobin (e.g., 14.5 g/dL)')),
              TextField(controller: bloodPressureController, decoration: const InputDecoration(labelText: 'Blood Pressure (e.g., 120/80)')),
              TextField(controller: weightController, decoration: const InputDecoration(labelText: 'Weight (e.g., 70 kg)')),
              TextField(controller: doctorController, decoration: const InputDecoration(labelText: 'Doctor Name')),
              const SizedBox(height: 12),
              InkWell(
                onTap: () {
                  DatePicker.showDatePicker(
                    context,
                    maxTime: DateTime.now(),
                    onConfirm: (date) => examDate = date,
                  );
                },
                child: InputDecorator(
                  decoration: const InputDecoration(labelText: 'Exam Date'),
                  child: Text(examDate == null ? 'Tap to select' : DateFormat('MMM dd, yyyy').format(examDate!)),
                ),
              ),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              if (examDate == null) return;
              Navigator.pop(context);

              final auth = context.read<AuthService>();
              final request = http.MultipartRequest('POST', Uri.parse('${ApiConfig.booklet}/upload-medical'));
              request.headers.addAll({'Authorization': 'Bearer ${auth.token}'});
              request.files.add(http.MultipartFile.fromBytes('medical_record', fileBytes, filename: fileName));
              request.fields['blood_type'] = bloodTypeController.text;
              request.fields['hemoglobin'] = hemoglobinController.text;
              request.fields['blood_pressure'] = bloodPressureController.text;
              request.fields['weight'] = weightController.text;
              request.fields['doctor_name'] = doctorController.text;
              request.fields['exam_date'] = DateFormat('yyyy-MM-dd').format(examDate!);

              final response = await request.send();
              if (response.statusCode == 201 && mounted) {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Medical record uploaded!'), backgroundColor: Colors.green),
                );
                _loadBooklet();
              }
            },
            child: const Text('Upload'),
          ),
        ],
      ),
    );
  }

  Future<void> _downloadBookletPdf() async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse('${ApiConfig.booklet}/download'),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200 && mounted) {
        final data = jsonDecode(response.body);
        final pdfBytes = base64Decode(data['pdf_base64']);
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => Scaffold(
              appBar: AppBar(title: Text(data['filename'])),
              body: SfPdfViewer.memory(pdfBytes),
            ),
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Download failed'), backgroundColor: Colors.red),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Blood Donor Booklet'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: () { setState(() => _isLoading = true); _loadBooklet(); }),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadBooklet,
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    if (!_unlocked) ...[
                      Card(
                        color: Colors.orange[50],
                        child: Padding(
                          padding: const EdgeInsets.all(16),
                          child: Column(
                            children: [
                              const Icon(Icons.lock, size: 60, color: Colors.orange),
                              const SizedBox(height: 12),
                              const Text('Booklet Locked', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                              const SizedBox(height: 8),
                              const Text('Upload your medical record to unlock your blood donor booklet', textAlign: TextAlign.center),
                              const SizedBox(height: 16),
                              ElevatedButton.icon(
                                onPressed: _uploadMedical,
                                icon: const Icon(Icons.upload_file),
                                label: const Text('Upload Medical Record'),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ] else ...[
                      Card(
                        color: Colors.green[50],
                        child: Padding(
                          padding: const EdgeInsets.all(16),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Row(
                                children: [
                                  Icon(Icons.check_circle, color: Colors.green),
                                  SizedBox(width: 8),
                                  Text('Booklet Unlocked', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                                ],
                              ),
                              const SizedBox(height: 12),
                              if (_medical != null) ...[
                                Text('Blood Type: ${_medical!['blood_type']}'),
                                Text('Hemoglobin: ${_medical!['hemoglobin']}'),
                                Text('Blood Pressure: ${_medical!['blood_pressure']}'),
                                Text('Weight: ${_medical!['weight']}'),
                              ],
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(child: _StatCard(title: 'Total Donations', value: _totalDonations.toString())),
                          const SizedBox(width: 12),
                          Expanded(
                            child: _StatCard(
                              title: 'Next Eligible',
                              value: _nextEligibleDate != null
                                  ? DateFormat('MMM dd').format(DateTime.parse(_nextEligibleDate!))
                                  : 'Now',
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      ElevatedButton.icon(
                        onPressed: _downloadBookletPdf,
                        icon: const Icon(Icons.download),
                        label: const Text('Download PDF Booklet'),
                        style: ElevatedButton.styleFrom(minimumSize: const Size(double.infinity, 50)),
                      ),
                      const SizedBox(height: 20),
                      const Text('Donation History', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      if (_donations.isEmpty)
                        const Card(child: Padding(padding: EdgeInsets.all(16), child: Text('No donations yet')))
                      else
                        ..._donations.map((d) => Card(
                              child: ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: d['status'] == 'completed' ? Colors.green : Colors.grey,
                                  child: const Icon(Icons.bloodtype, color: Colors.white),
                                ),
                                title: Text(d['venue'] ?? 'Donation'),
                                subtitle: Text(DateFormat('MMM dd, yyyy').format(DateTime.parse(d['donated_at']))),
                                trailing: Text(d['blood_type'] ?? '', style: const TextStyle(fontWeight: FontWeight.bold)),
                              ),
                            )),
                    ],
                  ],
                ),
              ),
            ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title;
  final String value;

  const _StatCard({required this.title, required this.value});

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            Text(value, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            Text(title, style: TextStyle(color: Colors.grey[600], fontSize: 12), textAlign: TextAlign.center),
          ],
        ),
      ),
    );
  }
}
