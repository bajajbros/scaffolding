import 'package:flutter/material.dart';

class Purchase {
  final String purchaseNo;
  final String invoiceNo;
  final String partyName;
  final String taxType;
  final DateTime date;
  final String hsnCode;
  final List<Item> items;
  final double totalAmount;
  final double cgst;
  final double sgst;
  final double igst;
  final double grandTotal;

  Purchase({
    required this.purchaseNo,
    required this.invoiceNo,
    required this.partyName,
    required this.taxType,
    required this.date,
    required this.hsnCode,
    required this.items,
    this.cgst = 0,
    this.sgst = 0,
    this.igst = 0,
  })  : totalAmount = items.fold(0, (sum, item) => sum + item.amount),
        grandTotal =
            items.fold(0, (sum, item) => sum + item.amount) + cgst + sgst + igst;

  Map<String, dynamic> toJson() => {
        'purchaseNo': purchaseNo,
        'invoiceNo': invoiceNo,
        'partyName': partyName,
        'taxType': taxType,
        'date': date.toIso8601String(),
        'hsnCode': hsnCode,
        'items': items.map((e) => e.toJson()).toList(),
        'cgst': cgst,
        'sgst': sgst,
        'igst': igst,
      };

  factory Purchase.fromJson(Map<String, dynamic> json) => Purchase(
        purchaseNo: json['purchaseNo'] as String,
        invoiceNo: json['invoiceNo'] as String,
        partyName: json['partyName'] as String,
        taxType: json['taxType'] as String,
        date: DateTime.parse(json['date'] as String),
        hsnCode: json['hsnCode'] as String,
        items: (json['items'] as List<dynamic>)
            .map((item) => Item.fromJson(item as Map<String, dynamic>))
            .toList(),
        cgst: (json['cgst'] as num?)?.toDouble() ?? 0,
        sgst: (json['sgst'] as num?)?.toDouble() ?? 0,
        igst: (json['igst'] as num?)?.toDouble() ?? 0,
      );
}

class Item {
  final String name;
  final String? unit;
  final String? size;
  final int quantity;
  final double rate;
  final double amount;

  Item({
    required this.name,
    this.size,
    this.unit,
    required this.quantity,
    required this.rate,
  }) : amount = quantity * rate;

  Map<String, dynamic> toJson() => {
        'name': name,
        'unit': unit,
        'size': size,
        'quantity': quantity,
        'rate': rate,
      };

  factory Item.fromJson(Map<String, dynamic> json) => Item(
        name: json['name'] as String,
        unit: json['unit'] as String?,
        size: json['size'] as String?,
        quantity: json['quantity'] as int,
        rate: (json['rate'] as num).toDouble(),
      );
}

class Party {
  final String name;
  final String address;
  final String gst;
  final String mobile;

  Party({
    required this.name,
    required this.address,
    required this.gst,
    required this.mobile,
  });

  Map<String, dynamic> toJson() => {
        'name': name,
        'address': address,
        'gst': gst,
        'mobile': mobile,
      };

  factory Party.fromJson(Map<String, dynamic> json) => Party(
        name: json['name'] as String,
        address: json['address'] as String,
        gst: json['gst'] as String,
        mobile: json['mobile'] as String,
      );
}

class PaymentEntry {
  final String id;
  final String partyName;
  final DateTime date;
  final double amount;
  final String mode;

  PaymentEntry({
    required this.id,
    required this.partyName,
    required this.date,
    required this.amount,
    required this.mode,
  });

  Map<String, dynamic> toJson() => {
        'id': id,
        'partyName': partyName,
        'date': date.toIso8601String(),
        'amount': amount,
        'mode': mode,
      };

  factory PaymentEntry.fromJson(Map<String, dynamic> json) => PaymentEntry(
        id: json['id'] as String,
        partyName: json['partyName'] as String,
        date: DateTime.parse(json['date'] as String),
        amount: (json['amount'] as num).toDouble(),
        mode: json['mode'] as String,
      );
}

class PartyDueSummary {
  final String partyName;
  final double totalPurchased;
  final double totalPaid;
  final double balanceDue;

  PartyDueSummary({
    required this.partyName,
    required this.totalPurchased,
    required this.totalPaid,
  }) : balanceDue = totalPurchased - totalPaid;
}

class LedgerEntry {
  final DateTime date;
  final String type;
  final String referenceNo;
  final double debit;
  final double credit;
  final double balance;

  LedgerEntry({
    required this.date,
    required this.type,
    required this.referenceNo,
    required this.debit,
    required this.credit,
    required this.balance,
  });
}
