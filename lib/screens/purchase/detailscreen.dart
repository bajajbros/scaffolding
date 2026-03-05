import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:scaffolding_sale/screens/purchase/model.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:path_provider/path_provider.dart';
import 'package:open_file/open_file.dart';
import 'dart:io';

class PurchaseDetailScreen extends StatelessWidget {
  final Purchase purchase;

  const PurchaseDetailScreen({super.key, required this.purchase});

  // ── taxType se decide karo ───────────────────────────────────────────────
  bool get _isCGST =>
      purchase.taxType.toUpperCase().contains('CGST') ||
      purchase.taxType.toUpperCase().contains('SGST');

  double get _totalTax => purchase.cgst + purchase.sgst + purchase.igst;

  double get _cgstRate => purchase.totalAmount > 0
      ? (purchase.cgst / purchase.totalAmount) * 100
      : 0;
  double get _sgstRate => purchase.totalAmount > 0
      ? (purchase.sgst / purchase.totalAmount) * 100
      : 0;
  double get _igstRate => purchase.totalAmount > 0
      ? (purchase.igst / purchase.totalAmount) * 100
      : 0;

  Future<void> _openPdf(BuildContext context) async {
    try {
      final pdf = pw.Document();

      pdf.addPage(
        pw.MultiPage(
          pageFormat: PdfPageFormat.a4,
          margin: const pw.EdgeInsets.all(36),
          build: (pw.Context ctx) => [
            // ── Header: Company (left) + Invoice Info (right) ──────────
            pw.Row(
              crossAxisAlignment: pw.CrossAxisAlignment.start,
              children: [
                // Company details – left
                pw.Expanded(
                  child: pw.Column(
                    crossAxisAlignment: pw.CrossAxisAlignment.start,
                    children: [
                      pw.Text(
                        'Sharma Scaffolding Pvt. Ltd.',
                        style: pw.TextStyle(
                          fontSize: 14,
                          fontWeight: pw.FontWeight.bold,
                        ),
                      ),
                      pw.SizedBox(height: 3),
                      pw.Container(
                        width: 40,
                        height: 1.5,
                        color: PdfColors.grey500,
                      ),
                      pw.SizedBox(height: 6),
                      pw.Text(
                        'Plot No. 14, Industrial Area, Sector 6',
                        style:
                            pw.TextStyle(fontSize: 9, color: PdfColors.grey700),
                      ),
                      pw.Text(
                        'Noida, Uttar Pradesh – 201301',
                        style:
                            pw.TextStyle(fontSize: 9, color: PdfColors.grey700),
                      ),
                      pw.SizedBox(height: 3),
                      pw.Text(
                        'Ph: +91 98100 00000',
                        style:
                            pw.TextStyle(fontSize: 9, color: PdfColors.grey700),
                      ),
                      pw.Text(
                        'GSTIN: 09AAACS0000A1Z5',
                        style:
                            pw.TextStyle(fontSize: 9, color: PdfColors.grey700),
                      ),
                    ],
                  ),
                ),

                // Invoice details – right
                pw.Column(
                  mainAxisAlignment: pw.MainAxisAlignment.end,
                  crossAxisAlignment: pw.CrossAxisAlignment.end,
                  children: [
                    pw.SizedBox(height: 50),
                    _pdfLabelValue('Invoice No', purchase.invoiceNo),
                    pw.SizedBox(height: 3),
                    _pdfLabelValue(
                      'Date',
                      DateFormat('dd-MM-yyyy').format(purchase.date),
                    ),
                    pw.SizedBox(height: 3),
                  ],
                ),
              ],
            ),

            pw.SizedBox(height: 10),
            pw.Divider(thickness: 0.8),
            pw.SizedBox(height: 6),

            // Party name

            // ── Items Table ─────────────────────────────────────────────
            pw.Table(
              border: pw.TableBorder.all(color: PdfColors.grey400, width: 0.5),
              columnWidths: {
                0: const pw.FlexColumnWidth(2.5), // Item
                1: const pw.FlexColumnWidth(1.5), // HSN Code
                2: const pw.FlexColumnWidth(1.0), // Qty
                3: const pw.FlexColumnWidth(1.0), // Unit
                4: const pw.FlexColumnWidth(1.4), // Rate
                5: const pw.FlexColumnWidth(1.6), // Amount
              },
              children: [
                // Header row
                pw.TableRow(
                  decoration: const pw.BoxDecoration(color: PdfColors.grey200),
                  children: [
                    _pdfCell('Item', bold: true),
                    _pdfCell('HSN Code', bold: true, center: true),
                    _pdfCell('Qty', bold: true, center: true),
                    _pdfCell('Unit', bold: true, center: true),
                    _pdfCell('Rate', bold: true, right: true),
                    _pdfCell('Amount', bold: true, right: true),
                  ],
                ),
                // Data rows
                ...purchase.items.map((item) => pw.TableRow(
                      children: [
                        pw.Padding(
                          padding: const pw.EdgeInsets.all(6),
                          child: pw.Column(
                            crossAxisAlignment: pw.CrossAxisAlignment.start,
                            children: [
                              pw.Text(item.name,
                                  style: pw.TextStyle(fontSize: 9)),
                              if (item.size != null)
                                pw.Text(
                                  'Size: ${item.size}',
                                  style: pw.TextStyle(
                                      fontSize: 8, color: PdfColors.grey600),
                                ),
                            ],
                          ),
                        ),
                        _pdfCell(purchase.hsnCode, center: true),
                        _pdfCell(item.quantity.toString(), center: true),
                        _pdfCell(item.unit ?? '-', center: true),
                        _pdfCell(item.rate.toStringAsFixed(2), right: true),
                        _pdfCell(item.amount.toStringAsFixed(2), right: true),
                      ],
                    )),
              ],
            ),

            pw.SizedBox(height: 12),

            // ── Amount Summary ───────────────────────────────────────────
            pw.Align(
              alignment: pw.Alignment.centerRight,
              child: pw.SizedBox(
                width: 250,
                child: pw.Column(
                  children: [
                    _pdfAmountRow(
                      'Item Total',
                      purchase.totalAmount.toStringAsFixed(2),
                    ),
                    pw.Divider(color: PdfColors.grey300, thickness: 0.5),
                    if (_isCGST) ...[
                      if (purchase.cgst > 0)
                        _pdfAmountRow(
                          'CGST @ ${_cgstRate.toStringAsFixed(0)}%',
                          purchase.cgst.toStringAsFixed(2),
                          small: true,
                        ),
                      if (purchase.sgst > 0)
                        _pdfAmountRow(
                          'SGST @ ${_sgstRate.toStringAsFixed(0)}%',
                          purchase.sgst.toStringAsFixed(2),
                          small: true,
                        ),
                    ] else ...[
                      if (purchase.igst > 0)
                        _pdfAmountRow(
                          'IGST @ ${_igstRate.toStringAsFixed(0)}%',
                          purchase.igst.toStringAsFixed(2),
                          small: true,
                        ),
                    ],
                    if (_totalTax > 0)
                      _pdfAmountRow(
                        'Total Tax',
                        _totalTax.toStringAsFixed(2),
                        small: true,
                        italic: true,
                      ),
                    pw.Divider(thickness: 0.8),
                    _pdfAmountRow(
                      'Grand Total',
                      purchase.grandTotal.toStringAsFixed(2),
                      bold: true,
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      );

      final output = await getTemporaryDirectory();
      final file = File(
        '${output.path}/purchase_${purchase.invoiceNo}_${DateTime.now().millisecondsSinceEpoch}.pdf',
      );
      await file.writeAsBytes(await pdf.save());

      final result = await OpenFile.open(file.path);
      if (result.type != ResultType.done) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('PDF open nahi hua: ${result.message}')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }

  // ── Helper: label value pair ─────────────────────────────────────────────
  pw.Widget _pdfLabelValue(String label, String value) {
    return pw.Row(
      mainAxisSize: pw.MainAxisSize.min,
      children: [
        pw.Text(
          '$label: ',
          style: pw.TextStyle(fontSize: 9, color: PdfColors.grey600),
        ),
        pw.Text(
          value,
          style: pw.TextStyle(fontSize: 9, fontWeight: pw.FontWeight.bold),
        ),
      ],
    );
  }

  // ── Helper: table cell ───────────────────────────────────────────────────
  pw.Widget _pdfCell(String text,
      {bool bold = false, bool right = false, bool center = false}) {
    return pw.Padding(
      padding: const pw.EdgeInsets.all(6),
      child: pw.Text(
        text,
        style: pw.TextStyle(
          fontSize: 9,
          fontWeight: bold ? pw.FontWeight.bold : pw.FontWeight.normal,
        ),
        textAlign: right
            ? pw.TextAlign.right
            : center
                ? pw.TextAlign.center
                : pw.TextAlign.left,
      ),
    );
  }

  // ── Helper: amount summary row ───────────────────────────────────────────
  pw.Widget _pdfAmountRow(
    String label,
    String amount, {
    bool bold = false,
    bool small = false,
    bool italic = false,
  }) {
    final style = pw.TextStyle(
      fontSize: bold ? 11 : (small ? 9 : 10),
      fontWeight: bold ? pw.FontWeight.bold : pw.FontWeight.normal,
      fontStyle: italic ? pw.FontStyle.italic : pw.FontStyle.normal,
      color: small ? PdfColors.grey700 : PdfColors.black,
    );
    return pw.Padding(
      padding: const pw.EdgeInsets.symmetric(vertical: 2),
      child: pw.Row(
        mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
        children: [
          pw.Text(label, style: style),
          pw.Text(amount, style: style),
        ],
      ),
    );
  }

  // Label: Value row (right aligned optional)

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Purchase Details'),
        backgroundColor: Colors.teal,
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: const Icon(Icons.picture_as_pdf),
            onPressed: () => _openPdf(context),
            tooltip: 'Open PDF',
          ),
        ],
      ),
      body: SingleChildScrollView(
        child: Column(
          children: [
            // ── Header Card ──────────────────────────────────────────
            Card(
              margin: const EdgeInsets.all(16),
              elevation: 4,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Invoice: ${purchase.invoiceNo}',
                          style: const TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: Colors.teal),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 12, vertical: 6),
                          decoration: BoxDecoration(
                            color: Colors.teal.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Text(
                            purchase.taxType,
                            style: const TextStyle(
                                color: Colors.teal,
                                fontWeight: FontWeight.bold),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text('Purchase No: ${purchase.purchaseNo}',
                        style: TextStyle(color: Colors.grey[600])),
                    const Divider(height: 24),
                    // _buildInfoRow('Party Name', purchase.partyName),
                    const SizedBox(height: 8),
                    _buildInfoRow(
                        'Date', DateFormat.yMMMd().format(purchase.date)),
                    const SizedBox(height: 8),
                    _buildInfoRow('HSN Code', purchase.hsnCode),
                  ],
                ),
              ),
            ),

            // ── Items ────────────────────────────────────────────────
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Items',
                      style:
                          TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 12),
                  ...purchase.items.map((item) => _buildItemCard(item)),
                ],
              ),
            ),

            // ── Amount Summary ───────────────────────────────────────
            Card(
              margin: const EdgeInsets.all(16),
              elevation: 4,
              color: Colors.teal.shade50,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  children: [
                    // Item Total
                    _buildAmountRow('Item Total', purchase.totalAmount),
                    const Divider(height: 20, thickness: 0.5),

                    // Tax breakdown
                    if (_isCGST) ...[
                      if (purchase.cgst > 0)
                        _buildTaxRow('CGST', _cgstRate.toStringAsFixed(0),
                            purchase.cgst),
                      if (purchase.sgst > 0) ...[
                        const SizedBox(height: 6),
                        _buildTaxRow('SGST', _sgstRate.toStringAsFixed(0),
                            purchase.sgst),
                      ],
                    ] else ...[
                      if (purchase.igst > 0)
                        _buildTaxRow('IGST', _igstRate.toStringAsFixed(0),
                            purchase.igst),
                    ],

                    // Total Tax
                    if (_totalTax > 0) ...[
                      const SizedBox(height: 6),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('Total Tax',
                              style: TextStyle(
                                  fontSize: 13,
                                  color: Colors.grey[600],
                                  fontStyle: FontStyle.italic)),
                          Text('₹${_totalTax.toStringAsFixed(2)}',
                              style: TextStyle(
                                  fontSize: 13,
                                  color: Colors.grey[600],
                                  fontStyle: FontStyle.italic)),
                        ],
                      ),
                    ],

                    const Divider(height: 24),
                    _buildAmountRow('Grand Total', purchase.grandTotal,
                        isBold: true),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  // Tax row with % badge
  Widget _buildTaxRow(String taxName, String rate, double amount) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Row(
          children: [
            Text(taxName, style: const TextStyle(fontSize: 14)),
            const SizedBox(width: 6),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
              decoration: BoxDecoration(
                color: Colors.teal.withOpacity(0.11),
                borderRadius: BorderRadius.circular(6),
              ),
              child: Text('$rate%',
                  style: const TextStyle(
                      fontSize: 11,
                      color: Colors.teal,
                      fontWeight: FontWeight.w600)),
            ),
          ],
        ),
        Text('₹${amount.toStringAsFixed(2)}',
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600)),
      ],
    );
  }

  Widget _buildInfoRow(String label, String value) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 100,
          child: Text(label,
              style: TextStyle(
                  color: Colors.grey[600], fontWeight: FontWeight.w500)),
        ),
        Expanded(
          child:
              Text(value, style: const TextStyle(fontWeight: FontWeight.w600)),
        ),
      ],
    );
  }

  Widget _buildItemCard(Item item) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Text(item.name,
                      style: const TextStyle(
                          fontSize: 16, fontWeight: FontWeight.bold)),
                ),
                if (item.unit != null)
                  Container(
                    padding:
                        const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                      color: Colors.teal.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Text(item.unit!,
                        style: const TextStyle(
                            fontSize: 11,
                            color: Colors.teal,
                            fontWeight: FontWeight.w600)),
                  ),
              ],
            ),
            if (item.size != null) ...[
              const SizedBox(height: 4),
              Text('Size: ${item.size}',
                  style: TextStyle(color: Colors.grey[600], fontSize: 13)),
            ],
            const SizedBox(height: 8),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('Qty: ${item.quantity}'),
                Text('Rate: ₹${item.rate.toStringAsFixed(2)}'),
                Text('Amount: ₹${item.amount.toStringAsFixed(2)}',
                    style: const TextStyle(
                        fontWeight: FontWeight.bold, color: Colors.black)),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAmountRow(String label, double amount, {bool isBold = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label,
            style: TextStyle(
                fontSize: isBold ? 17 : 15,
                fontWeight: isBold ? FontWeight.bold : FontWeight.normal)),
        Text('₹${amount.toStringAsFixed(2)}',
            style: TextStyle(
                fontSize: isBold ? 18 : 15,
                fontWeight: isBold ? FontWeight.bold : FontWeight.w600,
                color: isBold ? Colors.teal : Colors.black87)),
      ],
    );
  }
}
