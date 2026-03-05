import 'dart:async';

import 'package:scaffolding_sale/backend/cloud_store.dart';
import 'package:scaffolding_sale/screens/purchase/model.dart';

class PartyService {
  static final PartyService _instance = PartyService._internal();
  factory PartyService() => _instance;
  PartyService._internal() {
    _load();
  }

  static const _partiesKey = 'purchase_parties';
  final List<Party> _parties = [];

  Future<void> _load() async {
    final remoteParties = await CloudStore.readJson<List<Party>>(
      _partiesKey,
      (json) => (json as List<dynamic>)
          .map((item) => Party.fromJson(item as Map<String, dynamic>))
          .toList(),
    );

    if (remoteParties == null || remoteParties.isEmpty) {
      _parties
        ..clear()
        ..addAll(_defaultParties);
      await CloudStore.writeJson(
        _partiesKey,
        _parties.map((e) => e.toJson()).toList(),
      );
      return;
    }

    _parties
      ..clear()
      ..addAll(remoteParties);
  }

  List<Party> getParties() => _parties;

  static final List<Party> _defaultParties = [
    Party(
      name: 'Elatio By Gards LLP',
      address: 'A-388 Ground Floor Sudama Puri, Uttar Pradesh',
      gst: '07ABCDE1234F1Z5',
      mobile: '9876543210',
    ),
    Party(
      name: 'Sharma Steels Pvt Ltd',
      address: 'Industrial Area, Phase 1, Delhi',
      gst: '07XYZAB9876C1Z1',
      mobile: '9988776655',
    ),
    Party(
      name: 'Rajesh Enterprises',
      address: 'Sector 12, Noida, UP',
      gst: '09PQRST5678G2A3',
      mobile: '9123456789',
    ),
    Party(
      name: 'Kumar Trading Co',
      address: 'MG Road, Bangalore',
      gst: '29LMNOP4321H3B4',
      mobile: '9876501234',
    ),
  ];
}

class PurchaseService {
  static final PurchaseService _instance = PurchaseService._internal();
  factory PurchaseService() => _instance;

  static const _purchasesKey = 'purchase_entries';
  static const _paymentsKey = 'purchase_payment_entries';

  final _dataStreamController = StreamController<void>.broadcast();
  final List<Purchase> _purchases = [];
  final List<PaymentEntry> _payments = [];

  PurchaseService._internal() {
    _loadData();
  }

  Stream<void> get dataStream => _dataStreamController.stream;
  List<Purchase> get purchases => _purchases;
  List<PaymentEntry> get payments => _payments;

  Future<void> _loadData() async {
    final loadedPurchases = await CloudStore.readJson<List<Purchase>>(
      _purchasesKey,
      (json) => (json as List<dynamic>)
          .map((item) => Purchase.fromJson(item as Map<String, dynamic>))
          .toList(),
    );

    final loadedPayments = await CloudStore.readJson<List<PaymentEntry>>(
      _paymentsKey,
      (json) => (json as List<dynamic>)
          .map((item) => PaymentEntry.fromJson(item as Map<String, dynamic>))
          .toList(),
    );

    if ((loadedPurchases == null || loadedPurchases.isEmpty) &&
        (loadedPayments == null || loadedPayments.isEmpty)) {
      _loadDummyData();
      await _persist();
    } else {
      _purchases
        ..clear()
        ..addAll(loadedPurchases ?? []);
      _payments
        ..clear()
        ..addAll(loadedPayments ?? []);
    }

    _dataStreamController.add(null);
  }

  Future<void> _persist() async {
    await CloudStore.writeJson(
      _purchasesKey,
      _purchases.map((purchase) => purchase.toJson()).toList(),
    );
    await CloudStore.writeJson(
      _paymentsKey,
      _payments.map((payment) => payment.toJson()).toList(),
    );
  }

  void _loadDummyData() {
    _purchases
      ..clear()
      ..addAll([
        Purchase(
          purchaseNo: 'PUR-001',
          invoiceNo: 'INV-882',
          partyName: 'Elatio By Gards LLP',
          taxType: 'GST',
          date: DateTime(2024, 11, 15),
          hsnCode: '7308',
          items: [
            Item(name: 'Cuplock Vertical', size: '3M', quantity: 50, rate: 800),
            Item(name: 'Ledger', size: '2M', quantity: 100, rate: 400),
            Item(name: 'Base Jack', quantity: 25, rate: 200),
          ],
          cgst: 4050,
          sgst: 4050,
        ),
        Purchase(
          purchaseNo: 'PUR-002',
          invoiceNo: 'INV-990',
          partyName: 'Sharma Steels Pvt Ltd',
          taxType: 'GST',
          date: DateTime(2024, 11, 20),
          hsnCode: '7308',
          items: [
            Item(name: 'MS Pipe', size: '6M', quantity: 100, rate: 350),
            Item(name: 'Clamps', quantity: 200, rate: 50),
          ],
          cgst: 2385,
          sgst: 2385,
        ),
      ]);

    _payments
      ..clear()
      ..addAll([
        PaymentEntry(
          id: 'PAY-001',
          partyName: 'Elatio By Gards LLP',
          date: DateTime(2024, 11, 18),
          amount: 30000,
          mode: 'Bank Transfer',
        ),
      ]);
  }

  List<PartyDueSummary> getPartyDues() {
    final purchaseMap = <String, double>{};
    final paymentMap = <String, double>{};
    final allParties = <String>{};

    for (final p in _purchases) {
      purchaseMap[p.partyName] = (purchaseMap[p.partyName] ?? 0) + p.grandTotal;
      allParties.add(p.partyName);
    }

    for (final p in _payments) {
      paymentMap[p.partyName] = (paymentMap[p.partyName] ?? 0) + p.amount;
      allParties.add(p.partyName);
    }

    final summary = <PartyDueSummary>[];
    for (final party in allParties) {
      summary.add(PartyDueSummary(
        partyName: party,
        totalPurchased: purchaseMap[party] ?? 0,
        totalPaid: paymentMap[party] ?? 0,
      ));
    }

    summary.sort((a, b) => b.balanceDue.compareTo(a.balanceDue));
    return summary;
  }

  List<LedgerEntry> getPartyLedger(String partyName) {
    final entries = <LedgerEntry>[];
    var runningBalance = 0.0;
    final allTransactions = <Map<String, Object>>[];

    for (final purchase in _purchases) {
      if (purchase.partyName == partyName) {
        allTransactions.add({'type': 'purchase', 'data': purchase});
      }
    }

    for (final payment in _payments) {
      if (payment.partyName == partyName) {
        allTransactions.add({'type': 'payment', 'data': payment});
      }
    }

    allTransactions.sort((a, b) {
      final dateA = a['type'] == 'purchase'
          ? (a['data'] as Purchase).date
          : (a['data'] as PaymentEntry).date;
      final dateB = b['type'] == 'purchase'
          ? (b['data'] as Purchase).date
          : (b['data'] as PaymentEntry).date;
      return dateA.compareTo(dateB);
    });

    for (final transaction in allTransactions) {
      if (transaction['type'] == 'purchase') {
        final p = transaction['data'] as Purchase;
        runningBalance += p.grandTotal;
        entries.add(LedgerEntry(
          date: p.date,
          type: 'Purchase',
          referenceNo: p.invoiceNo,
          debit: p.grandTotal,
          credit: 0,
          balance: runningBalance,
        ));
      } else {
        final p = transaction['data'] as PaymentEntry;
        runningBalance -= p.amount;
        entries.add(LedgerEntry(
          date: p.date,
          type: 'Payment',
          referenceNo: p.id,
          debit: 0,
          credit: p.amount,
          balance: runningBalance,
        ));
      }
    }

    return entries;
  }

  void addPurchase(Purchase purchase) {
    _purchases.insert(0, purchase);
    _dataStreamController.add(null);
    unawaited(_persist());
  }

  void addPayment(PaymentEntry payment) {
    _payments.insert(0, payment);
    _dataStreamController.add(null);
    unawaited(_persist());
  }

  void dispose() {
    _dataStreamController.close();
  }
}
