import 'dart:convert';
import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:provider/provider.dart';
import 'package:intl/intl.dart';
import 'package:syncfusion_flutter_pdfviewer/pdfviewer.dart';
import '../services/auth_service.dart';
import '../config/api_config.dart';
import '../models/certificate.dart';

class CertificatesScreen extends StatefulWidget {
  const CertificatesScreen({super.key});

  @override
  State<CertificatesScreen> createState() => _CertificatesScreenState();
}

class _CertificatesScreenState extends State<CertificatesScreen> {
  bool _isLoading = true;
  List<Certificate> _certificates = [];

  @override
  void initState() {
    super.initState();
    _loadCertificates();
  }

  Future<void> _loadCertificates() async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse(ApiConfig.certificates),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body) as List;
        setState(() {
          _certificates = data.map((e) => Certificate.fromJson(e)).toList();
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() => _isLoading = false);
      debugPrint('Certificates error: $e');
    }
  }

  Future<void> _downloadCertificate(int id) async {
    try {
      final auth = context.read<AuthService>();
      final response = await http.get(
        Uri.parse('${ApiConfig.certificates}/$id/download'),
        headers: auth.getHeaders(),
      );

      if (response.statusCode == 200 && mounted) {
        final data = jsonDecode(response.body);
        final pdfBytes = base64Decode(data['pdf_base64']);
        _showPdfViewer(pdfBytes, data['filename']);
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Download failed'), backgroundColor: Colors.red),
        );
      }
    }
  }

  void _showPdfViewer(Uint8List pdfBytes, String filename) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => Scaffold(
          appBar: AppBar(title: Text(filename)),
          body: SfPdfViewer.memory(pdfBytes),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Certificates'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () {
              setState(() => _isLoading = true);
              _loadCertificates();
            },
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadCertificates,
              child: _certificates.isEmpty
                  ? const Center(child: Text('No certificates yet'))
                  : ListView.builder(
                      padding: const EdgeInsets.all(16),
                      itemCount: _certificates.length,
                      itemBuilder: (context, index) {
                        final cert = _certificates[index];
                        return Card(
                          margin: const EdgeInsets.only(bottom: 12),
                          child: ListTile(
                            contentPadding: const EdgeInsets.all(16),
                            leading: const CircleAvatar(child: Icon(Icons.card_membership)),
                            title: Text(cert.eventTitle, style: const TextStyle(fontWeight: FontWeight.bold)),
                            subtitle: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const SizedBox(height: 4),
                                Text('Issued: ${DateFormat('MMM dd, yyyy').format(cert.createdAt)}'),
                                const SizedBox(height: 4),
                                Chip(
                                  label: Text(
                                    cert.hasFile ? 'Ready' : 'Processing',
                                    style: const TextStyle(fontSize: 11),
                                  ),
                                  backgroundColor: cert.hasFile ? Colors.green[100] : Colors.orange[100],
                                ),
                              ],
                            ),
                            trailing: cert.hasFile
                                ? IconButton(
                                    icon: const Icon(Icons.download),
                                    onPressed: () => _downloadCertificate(cert.id),
                                  )
                                : const Icon(Icons.hourglass_empty, color: Colors.orange),
                          ),
                        );
                      },
                    ),
            ),
    );
  }
}
