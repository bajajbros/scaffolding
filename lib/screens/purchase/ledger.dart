import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:scaffolding_sale/screens/purchase/model.dart';
import 'package:scaffolding_sale/screens/purchase/service.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:printing/printing.dart';
import 'dart:io';
import 'package:path_provider/path_provider.dart';
import 'package:share_plus/share_plus.dart';
import 'package:open_file/open_file.dart';

// ─── Company Info – apni details yahan update karein ───────────────────────
const String kCompanyName = 'M/S Pal Scaffolding.';
const String kCompanyAddress =
    'PLOT NO 23, KHASRA NO 14/1,, RANI LAXMI BAI NAGAR, DUNDA HERA, GHAZIABAD, Ghaziabad, Uttar Pradesh, 201001';
const String kCompanyPhone = '+91 98765 43210';
const String kCompanyGST = 'GSTIN: 09ASJPP9292N1ZL';
// ───────────────────────────────────────────────────────────────────────────

class PartyLedgerScreen extends StatefulWidget {
  final String partyName;

  const PartyLedgerScreen({super.key, required this.partyName});

  @override
  State<PartyLedgerScreen> createState() => _PartyLedgerScreenState();
}

class _PartyLedgerScreenState extends State<PartyLedgerScreen> {
  final PurchaseService _purchaseService = PurchaseService();

  String _filterType = 'All';
  DateTime? _startDate;
  DateTime? _endDate;
  List<LedgerEntry> _filteredEntries = [];
  List<LedgerEntry> _allEntries = [];

  @override
  void initState() {
    super.initState();
    _loadLedgerData();
  }

  void _loadLedgerData() {
    _allEntries = _purchaseService.getPartyLedger(widget.partyName);
    _applyFilter();
  }

  void _applyFilter() {
    setState(() {
      if (_filterType == 'All') {
        _filteredEntries = List.from(_allEntries);
      } else if (_filterType == 'Today') {
        final today = DateTime.now();
        _filteredEntries = _allEntries.where((entry) {
          return entry.date.year == today.year &&
              entry.date.month == today.month &&
              entry.date.day == today.day;
        }).toList();
      } else if (_filterType == 'This Week') {
        final now = DateTime.now();
        final weekStart = now.subtract(Duration(days: now.weekday - 1));
        final weekEnd = weekStart.add(const Duration(days: 6));
        _filteredEntries = _allEntries.where((entry) {
          return entry.date
                  .isAfter(weekStart.subtract(const Duration(days: 1))) &&
              entry.date.isBefore(weekEnd.add(const Duration(days: 1)));
        }).toList();
      } else if (_filterType == 'This Month') {
        final now = DateTime.now();
        _filteredEntries = _allEntries.where((entry) {
          return entry.date.year == now.year && entry.date.month == now.month;
        }).toList();
      } else if (_filterType == 'Last Month') {
        final now = DateTime.now();
        final lastMonth = DateTime(now.year, now.month - 1);
        _filteredEntries = _allEntries.where((entry) {
          return entry.date.year == lastMonth.year &&
              entry.date.month == lastMonth.month;
        }).toList();
      } else if (_filterType == 'Custom' &&
          _startDate != null &&
          _endDate != null) {
        _filteredEntries = _allEntries.where((entry) {
          return entry.date
                  .isAfter(_startDate!.subtract(const Duration(days: 1))) &&
              entry.date.isBefore(_endDate!.add(const Duration(days: 1)));
        }).toList();
      }
    });
  }

  void _showFilterDialog() {
    showDialog(
      context: context,
      builder: (context) {
        String tempFilter = _filterType;
        DateTime? tempStartDate = _startDate;
        DateTime? tempEndDate = _endDate;

        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: const Text('Filter Transactions'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    RadioListTile<String>(
                      title: const Text('All'),
                      value: 'All',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    RadioListTile<String>(
                      title: const Text('Today'),
                      value: 'Today',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    RadioListTile<String>(
                      title: const Text('This Week'),
                      value: 'This Week',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    RadioListTile<String>(
                      title: const Text('This Month'),
                      value: 'This Month',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    RadioListTile<String>(
                      title: const Text('Last Month'),
                      value: 'Last Month',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    RadioListTile<String>(
                      title: const Text('Custom Range'),
                      value: 'Custom',
                      groupValue: tempFilter,
                      onChanged: (value) =>
                          setDialogState(() => tempFilter = value!),
                    ),
                    if (tempFilter == 'Custom') ...[
                      const SizedBox(height: 10),
                      ListTile(
                        title: Text(
                          tempStartDate == null
                              ? 'Select Start Date'
                              : 'From: ${DateFormat('dd-MM-yyyy').format(tempStartDate!)}',
                          style: const TextStyle(fontSize: 14),
                        ),
                        trailing: const Icon(Icons.calendar_today, size: 20),
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: tempStartDate ?? DateTime.now(),
                            firstDate: DateTime(2020),
                            lastDate: DateTime.now(),
                          );
                          if (date != null) {
                            setDialogState(() => tempStartDate = date);
                          }
                        },
                      ),
                      ListTile(
                        title: Text(
                          tempEndDate == null
                              ? 'Select End Date'
                              : 'To: ${DateFormat('dd-MM-yyyy').format(tempEndDate!)}',
                          style: const TextStyle(fontSize: 14),
                        ),
                        trailing: const Icon(Icons.calendar_today, size: 20),
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: tempEndDate ?? DateTime.now(),
                            firstDate: tempStartDate ?? DateTime(2020),
                            lastDate: DateTime.now(),
                          );
                          if (date != null) {
                            setDialogState(() => tempEndDate = date);
                          }
                        },
                      ),
                    ],
                  ],
                ),
              ),
              actions: [
                TextButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Cancel'),
                ),
                ElevatedButton(
                  onPressed: () {
                    setState(() {
                      _filterType = tempFilter;
                      _startDate = tempStartDate;
                      _endDate = tempEndDate;
                    });
                    _applyFilter();
                    Navigator.pop(context);
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.teal,
                    foregroundColor: Colors.white,
                  ),
                  child: const Text('Apply'),
                ),
              ],
            );
          },
        );
      },
    );
  }

// ── PDF build karta hai – company + party dono headers ke saath ──────────
  Future<pw.Document> _buildPdf() async {
    final pdf = pw.Document();

    double totalDebit = 0;
    double totalCredit = 0;
    for (var entry in _filteredEntries) {
      totalDebit += entry.debit;
      totalCredit += entry.credit;
    }
    double balance = totalDebit - totalCredit;

    pdf.addPage(
      pw.MultiPage(
        pageFormat: PdfPageFormat.a4,
        margin: const pw.EdgeInsets.symmetric(horizontal: 36, vertical: 32),
        header: (pw.Context ctx) => pw.Column(
          crossAxisAlignment: pw.CrossAxisAlignment.start,
          children: [
            // ── Top: Title + Date ──────────────────────────────────────
            pw.Row(
              mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
              crossAxisAlignment: pw.CrossAxisAlignment.start,
              children: [
                pw.Text(
                  'Party Ledger Statement',
                  style: pw.TextStyle(
                    fontSize: 16,
                    fontWeight: pw.FontWeight.bold,
                  ),
                ),
                pw.Text(
                  DateFormat('dd-MM-yyyy').format(DateTime.now()),
                  style: pw.TextStyle(fontSize: 10, color: PdfColors.grey700),
                ),
              ],
            ),
            pw.SizedBox(height: 10),
            pw.Divider(color: PdfColors.black, thickness: 0.8),
            pw.SizedBox(height: 8),

            // ── Our Company + Party side by side ──────────────────────
            pw.Row(
              crossAxisAlignment: pw.CrossAxisAlignment.start,
              children: [
                // Our Company (left)
                pw.Expanded(
                  child: pw.Column(
                    crossAxisAlignment: pw.CrossAxisAlignment.start,
                    children: [
                      pw.Text('From',
                          style: pw.TextStyle(
                              fontSize: 8, color: PdfColors.grey600)),
                      pw.SizedBox(height: 3),
                      pw.Text(kCompanyName,
                          style: pw.TextStyle(
                              fontSize: 11, fontWeight: pw.FontWeight.bold)),
                      pw.SizedBox(height: 4),
                      pw.Text(kCompanyAddress,
                          style: pw.TextStyle(
                              fontSize: 9, color: PdfColors.grey700)),
                      pw.Text('Ph: $kCompanyPhone',
                          style: pw.TextStyle(
                              fontSize: 9, color: PdfColors.grey700)),
                      pw.Text(kCompanyGST,
                          style: pw.TextStyle(
                              fontSize: 9, color: PdfColors.grey700)),
                    ],
                  ),
                ),

                // Vertical divider
                pw.Container(
                  width: 0.6,
                  height: 70,
                  margin: const pw.EdgeInsets.symmetric(horizontal: 14),
                  color: PdfColors.grey500,
                ),

                // Party (right)
                pw.Expanded(
                  child: pw.Column(
                    crossAxisAlignment: pw.CrossAxisAlignment.start,
                    children: [
                      pw.Text('To',
                          style: pw.TextStyle(
                              fontSize: 8, color: PdfColors.grey600)),
                      pw.SizedBox(height: 3),
                      pw.Text(widget.partyName,
                          style: pw.TextStyle(
                              fontSize: 11, fontWeight: pw.FontWeight.bold)),
                      pw.SizedBox(height: 4),
                      pw.Text(
                          "B 240 GRD FLOOR B NOIDA SECTOR 50 NOIDA, Uttar Pradesh, India - 201301",
                          style: pw.TextStyle(
                              fontSize: 9, color: PdfColors.grey700)),
                      pw.Text('Period: $_filterType',
                          style: pw.TextStyle(
                              fontSize: 9, color: PdfColors.grey700)),
                    ],
                  ),
                ),
              ],
            ),

            pw.SizedBox(height: 10),
            pw.Divider(color: PdfColors.black, thickness: 0.8),
            pw.SizedBox(height: 8),
          ],
        ),
        build: (pw.Context ctx) => [
          // ── Transactions Table ──────────────────────────────────────
          pw.Table(
            border: pw.TableBorder.all(color: PdfColors.grey400, width: 0.5),
            columnWidths: {
              0: const pw.FlexColumnWidth(1.8),
              1: const pw.FlexColumnWidth(1.6),
              2: const pw.FlexColumnWidth(2.2),
              3: const pw.FlexColumnWidth(1.8),
              4: const pw.FlexColumnWidth(1.8),
              5: const pw.FlexColumnWidth(1.8),
            },
            children: [
              // Header row
              pw.TableRow(
                decoration: const pw.BoxDecoration(color: PdfColors.grey200),
                children: [
                  _pdfHeaderCell('Date'),
                  _pdfHeaderCell('Type'),
                  _pdfHeaderCell('Ref No'),
                  _pdfHeaderCell('Debit', right: true),
                  _pdfHeaderCell('Credit', right: true),
                  _pdfHeaderCell('Balance', right: true),
                ],
              ),
              // Data rows
              ..._filteredEntries.map((entry) => pw.TableRow(
                    children: [
                      _pdfCell(DateFormat('dd/MM/yy').format(entry.date)),
                      _pdfCell(entry.type),
                      _pdfCell(entry.referenceNo),
                      _pdfCell(
                        entry.debit > 0 ? entry.debit.toStringAsFixed(0) : '-',
                        right: true,
                      ),
                      _pdfCell(
                        entry.credit > 0
                            ? entry.credit.toStringAsFixed(0)
                            : '-',
                        right: true,
                      ),
                      _pdfCell(
                        entry.balance.toStringAsFixed(0),
                        right: true,
                        bold: true,
                      ),
                    ],
                  )),
              // Total row
              pw.TableRow(
                decoration: const pw.BoxDecoration(color: PdfColors.grey200),
                children: [
                  _pdfCell('Total', bold: true),
                  _pdfCell(''),
                  _pdfCell(''),
                  _pdfCell(
                    totalDebit.toStringAsFixed(0),
                    right: true,
                    bold: true,
                  ),
                  _pdfCell(
                    totalCredit.toStringAsFixed(0),
                    right: true,
                    bold: true,
                  ),
                  _pdfCell(
                    balance.toStringAsFixed(0),
                    right: true,
                    bold: true,
                  ),
                ],
              ),
            ],
          ),
        ],
      ),
    );

    return pdf;
  }

  pw.Widget _pdfHeaderCell(String text, {bool right = false}) => pw.Padding(
        padding: const pw.EdgeInsets.all(6),
        child: pw.Text(
          text,
          style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 9),
          textAlign: right ? pw.TextAlign.right : pw.TextAlign.left,
        ),
      );

  pw.Widget _pdfCell(String text, {bool right = false, bool bold = false}) =>
      pw.Padding(
        padding: const pw.EdgeInsets.all(5),
        child: pw.Text(
          text,
          style: pw.TextStyle(
              fontSize: 9,
              fontWeight: bold ? pw.FontWeight.bold : pw.FontWeight.normal),
          textAlign: right ? pw.TextAlign.right : pw.TextAlign.left,
        ),
      );

  // ── Share as PDF ─────────────────────────────────────────────────────────
  Future<void> _generateAndSharePDF() async {
    try {
      final pdf = await _buildPdf();
      final output = await getTemporaryDirectory();
      final file = File(
          '${output.path}/ledger_${widget.partyName}_${DateTime.now().millisecondsSinceEpoch}.pdf');
      await file.writeAsBytes(await pdf.save());

      await Share.shareXFiles(
        [XFile(file.path)],
        text: 'Party Ledger - ${widget.partyName}',
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error generating PDF: $e')),
        );
      }
    }
  }

  // ── Preview PDF – file save karke open_file se open karo ────────────────
  Future<void> _previewPDF() async {
    try {
      final pdf = await _buildPdf();
      final output = await getTemporaryDirectory();
      final file =
          File('${output.path}/ledger_preview_${widget.partyName}.pdf');
      await file.writeAsBytes(await pdf.save());

      final result = await OpenFile.open(file.path);
      if (result.type != ResultType.done && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
              content: Text(
                  'PDF open nahi hua: ${result.message}\nKoi PDF viewer install karein.')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e')),
        );
      }
    }
  }

  void _showShareOptions() {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Text(
                'Share Ledger',
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 20),
              ListTile(
                leading: const Icon(Icons.picture_as_pdf, color: Colors.red),
                title: const Text('Share as PDF'),
                subtitle: const Text('Generate and share PDF document'),
                onTap: () {
                  Navigator.pop(context);
                  _generateAndSharePDF();
                },
              ),
              ListTile(
                leading: const Icon(Icons.preview, color: Colors.blue),
                title: const Text('Preview PDF'),
                subtitle: const Text('PDF viewer mein open karein'),
                onTap: () {
                  Navigator.pop(context);
                  _previewPDF();
                },
              ),
            ],
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    double totalDebit = 0;
    double totalCredit = 0;
    for (var entry in _filteredEntries) {
      totalDebit += entry.debit;
      totalCredit += entry.credit;
    }
    double balance = totalDebit - totalCredit;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Party Ledger'),
        backgroundColor: Colors.teal,
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: const Icon(Icons.filter_list),
            onPressed: _showFilterDialog,
            tooltip: 'Filter',
          ),
          IconButton(
            icon: const Icon(Icons.share),
            onPressed: _showShareOptions,
            tooltip: 'Share',
          ),
        ],
      ),
      body: Column(
        children: [
          // ── Our Company Card ────────────────────────────────────────
          // ── Our Company Info ─────────────────────────────────────
          Padding(
            padding:
                const EdgeInsets.only(left: 16, right: 16, top: 14, bottom: 6),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  widget.partyName,
                  style: const TextStyle(
                    fontSize: 15,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  "B 240 GRD FLOOR B NOIDA SECTOR 50 NOIDA, Uttar Pradesh, India - 201301",
                  style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                ),
                Text(
                  'Ph: $kCompanyPhone   GSTIN: 07AEVPG6683C2Z4',
                  style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                ),
              ],
            ),
          ),
          Divider(height: 1, thickness: 0.8, indent: 16, endIndent: 16),
          const SizedBox(height: 6),

          // ── Party Info Card ─────────────────────────────────────────
          Card(
            margin: const EdgeInsets.only(left: 16, right: 16, bottom: 16),
            elevation: 0,
            color: Colors.teal.shade50,
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      _buildSummaryColumn(
                          'Total Purchases', totalDebit, Colors.red),
                      _buildSummaryColumn(
                          'Total Payments', totalCredit, Colors.green),
                      _buildSummaryColumn('Balance', balance,
                          balance > 0 ? Colors.red : Colors.green),
                    ],
                  ),
                ],
              ),
            ),
          ),

          // ── Table Header ────────────────────────────────────────────
          Container(
            color: Colors.grey[200],
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            child: const Row(
              children: [
                Expanded(
                    flex: 2,
                    child: Text('Date',
                        style: TextStyle(fontWeight: FontWeight.bold))),
                Expanded(
                    flex: 2,
                    child: Text('Type',
                        style: TextStyle(fontWeight: FontWeight.bold))),
                Expanded(
                    flex: 2,
                    child: Text('Ref No',
                        style: TextStyle(fontWeight: FontWeight.bold))),
                Expanded(
                    flex: 2,
                    child: Text('Debit',
                        textAlign: TextAlign.right,
                        style: TextStyle(fontWeight: FontWeight.bold))),
                Expanded(
                    flex: 2,
                    child: Text('Credit',
                        textAlign: TextAlign.right,
                        style: TextStyle(fontWeight: FontWeight.bold))),
                Expanded(
                    flex: 2,
                    child: Text('Balance',
                        textAlign: TextAlign.right,
                        style: TextStyle(fontWeight: FontWeight.bold))),
              ],
            ),
          ),

          // ── Ledger Entries ──────────────────────────────────────────
          Expanded(
            child: _filteredEntries.isEmpty
                ? Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.inbox, size: 64, color: Colors.grey),
                        const SizedBox(height: 16),
                        Text(
                          'No transactions found',
                          style: TextStyle(
                              fontSize: 16, color: Colors.grey.shade600),
                        ),
                        const SizedBox(height: 8),
                        if (_filterType != 'All')
                          TextButton.icon(
                            onPressed: () {
                              setState(() => _filterType = 'All');
                              _applyFilter();
                            },
                            icon: const Icon(Icons.clear_all),
                            label: const Text('Clear Filter'),
                          ),
                      ],
                    ),
                  )
                : ListView.builder(
                    itemCount: _filteredEntries.length,
                    itemBuilder: (context, index) {
                      final entry = _filteredEntries[index];
                      return Container(
                        decoration: BoxDecoration(
                          color: index.isEven ? Colors.white : Colors.grey[50],
                          border: Border(
                            bottom: BorderSide(
                                color: Colors.grey[300]!, width: 0.5),
                          ),
                        ),
                        padding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 12),
                        child: Row(
                          children: [
                            Expanded(
                              flex: 2,
                              child: Text(
                                DateFormat('dd/MM/yy').format(entry.date),
                                style: const TextStyle(fontSize: 13),
                              ),
                            ),
                            Expanded(
                              flex: 2,
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 6, vertical: 2),
                                decoration: BoxDecoration(
                                  color: entry.type == 'Purchase'
                                      ? Colors.red.withOpacity(0.1)
                                      : Colors.green.withOpacity(0.1),
                                  borderRadius: BorderRadius.circular(4),
                                ),
                                child: Text(
                                  entry.type,
                                  style: TextStyle(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w600,
                                    color: entry.type == 'Purchase'
                                        ? Colors.red
                                        : Colors.green,
                                  ),
                                ),
                              ),
                            ),
                            Expanded(
                              flex: 2,
                              child: Text(
                                entry.referenceNo,
                                style: const TextStyle(fontSize: 12),
                              ),
                            ),
                            Expanded(
                              flex: 2,
                              child: Text(
                                entry.credit > 0
                                    ? '₹${entry.credit.toStringAsFixed(0)}'
                                    : '-',
                                textAlign: TextAlign.right,
                                style: TextStyle(
                                  fontSize: 13,
                                  color: Colors.red,
                                  fontWeight: entry.credit > 0
                                      ? FontWeight.w600
                                      : FontWeight.normal,
                                ),
                              ),
                            ),
                            Expanded(
                              flex: 2,
                              child: Text(
                                entry.debit > 0
                                    ? '₹${entry.debit.toStringAsFixed(0)}'
                                    : '-',
                                textAlign: TextAlign.right,
                                style: TextStyle(
                                  fontSize: 13,
                                  color: Colors.green,
                                  fontWeight: entry.debit > 0
                                      ? FontWeight.w600
                                      : FontWeight.normal,
                                ),
                              ),
                            ),
                            Expanded(
                              flex: 2,
                              child: Text(
                                '₹${entry.balance.toStringAsFixed(0)}',
                                textAlign: TextAlign.right,
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.bold,
                                  color: entry.balance > 0
                                      ? Colors.red
                                      : Colors.green,
                                ),
                              ),
                            ),
                          ],
                        ),
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }

  Widget _buildSummaryColumn(String label, double amount, Color color) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: TextStyle(fontSize: 12, color: Colors.grey[700])),
        const SizedBox(height: 4),
        Text(
          '₹${amount.toStringAsFixed(0)}',
          style: TextStyle(
              fontSize: 16, fontWeight: FontWeight.bold, color: color),
        ),
      ],
    );
  }
}
