import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:dropdown_search/dropdown_search.dart';
import 'package:scaffolding_sale/screens/purchase/model.dart';
import 'package:scaffolding_sale/screens/purchase/service.dart';

// ── Global item catalogue (persists for the app session) ────────────────────
// Replace with SharedPreferences / Hive / your DB for true persistence.
final Map<String, List<String>> globalItemSizes = {
  'Scaffolding Pipe': ['1.5m', '2.0m', '2.5m', '3.0m'],
  'Coupler': ['Fixed Coupler', 'Swivel Coupler'],
  'Base Jack': ['350mm', '450mm', '600mm'],
  'U-Head Jack': ['350mm', '450mm'],
  'Walkway Plank': ['8 feet', '10 feet'],
  'Shuttering Plate': ['2x3 feet', '3x4 feet'],
};

// Common units for scaffolding/construction items
const List<String> kUnits = [
  'Pcs',
  'Nos',
  'Kg',
  'Ton',
  'Meter',
  'Feet',
  'Set',
  'Pair',
  'Box',
  'Bundle',
];
// ────────────────────────────────────────────────────────────────────────────

class AddPurchaseScreen extends StatefulWidget {
  final Party party;
  const AddPurchaseScreen({super.key, required this.party});

  @override
  State<AddPurchaseScreen> createState() => _AddPurchaseScreenState();
}

class _AddPurchaseScreenState extends State<AddPurchaseScreen> {
  int _currentStep = 0;
  final _formKey = GlobalKey<FormState>();

  final _purchaseNoController = TextEditingController();
  final _invoiceNoController = TextEditingController();
  final _hsnCodeController = TextEditingController();
  final _dateController = TextEditingController();

  String? _selectedTaxType;
  DateTime? _selectedDate;
  final List<Item> _items = [];

  final PurchaseService _purchaseService = PurchaseService();
  final List<String> _taxTypes = ['No Tax', 'CGST/SGST', 'IGST'];

  // ── Tax helpers ─────────────────────────────────────────────────────────────
  double get _taxRate {
    switch (_selectedTaxType) {
      case 'CGST/SGST':
        return 18.0;
      case 'IGST':
        return 18.0;
      default:
        return 0.0;
    }
  }

  double get _subTotal => _items.fold(0.0, (s, i) => s + i.amount);
  double get _taxAmount => _subTotal * _taxRate / 100;
  double get _grandTotal => _subTotal + _taxAmount;

  @override
  void dispose() {
    _purchaseNoController.dispose();
    _invoiceNoController.dispose();
    _hsnCodeController.dispose();
    _dateController.dispose();
    super.dispose();
  }

  // ── Create-New-Item dialog ──────────────────────────────────────────────────
  void _showCreateItemDialog({VoidCallback? onCreated}) {
    final nameController = TextEditingController();
    final sizeInputController = TextEditingController();
    final List<String> sizes = [];
    final createFormKey = GlobalKey<FormState>();

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setDialogState) {
          void addSizeChip() {
            final s = sizeInputController.text.trim();
            if (s.isNotEmpty && !sizes.contains(s)) {
              setDialogState(() => sizes.add(s));
              sizeInputController.clear();
            }
          }

          return AlertDialog(
            title: const Text(
              'Create New Item',
              style: TextStyle(fontWeight: FontWeight.bold),
            ),
            content: SingleChildScrollView(
              child: Form(
                key: createFormKey,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Item name
                    TextFormField(
                      controller: nameController,
                      textCapitalization: TextCapitalization.words,
                      decoration: const InputDecoration(
                        labelText: 'Item Name',
                        hintText: 'e.g. Ledger Beam',
                        prefixIcon: Icon(Icons.inventory_2_outlined),
                      ),
                      validator: (v) {
                        if (v == null || v.trim().isEmpty) {
                          return 'Please enter item name';
                        }
                        if (globalItemSizes.containsKey(v.trim())) {
                          return 'Item already exists';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 20),

                    // Sizes label
                    const Text(
                      'Sizes (optional)',
                      style:
                          TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
                    ),
                    const SizedBox(height: 8),

                    // Size input row
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: sizeInputController,
                            textCapitalization: TextCapitalization.words,
                            decoration: const InputDecoration(
                              hintText: 'Type a size & press +',
                              isDense: true,
                              contentPadding: EdgeInsets.symmetric(
                                  horizontal: 12, vertical: 10),
                              border: OutlineInputBorder(),
                            ),
                            onSubmitted: (_) => addSizeChip(),
                          ),
                        ),
                        const SizedBox(width: 8),
                        FilledButton(
                          style: FilledButton.styleFrom(
                            backgroundColor: Colors.teal,
                            minimumSize: const Size(44, 44),
                            padding: EdgeInsets.zero,
                          ),
                          onPressed: addSizeChip,
                          child: const Icon(Icons.add),
                        ),
                      ],
                    ),
                    const SizedBox(height: 10),

                    // Size chips
                    if (sizes.isNotEmpty)
                      Wrap(
                        spacing: 8,
                        runSpacing: 4,
                        children: sizes
                            .map((s) => Chip(
                                  label: Text(s),
                                  backgroundColor: Colors.teal.withOpacity(0.1),
                                  side: const BorderSide(color: Colors.teal),
                                  deleteIcon: const Icon(Icons.close,
                                      size: 16, color: Colors.teal),
                                  onDeleted: () =>
                                      setDialogState(() => sizes.remove(s)),
                                ))
                            .toList(),
                      )
                    else
                      Text(
                        'No sizes added — item will have no size option.',
                        style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                      ),
                  ],
                ),
              ),
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.of(ctx).pop(),
                child: const Text('Cancel'),
              ),
              ElevatedButton(
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.teal,
                  foregroundColor: Colors.white,
                ),
                onPressed: () {
                  if (createFormKey.currentState!.validate()) {
                    final newName = nameController.text.trim();
                    globalItemSizes[newName] = List.from(sizes);
                    setState(() {});
                    Navigator.of(ctx).pop();
                    onCreated?.call();
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Text('"$newName" added to item list!'),
                        backgroundColor: Colors.teal,
                      ),
                    );
                  }
                },
                child: const Text('Save Item'),
              ),
            ],
          );
        },
      ),
    );
  }

  // ── Add-item-to-purchase bottom sheet ───────────────────────────────────────
  void _addItem() {
    String? selectedItemName;
    String? selectedSize;
    String? selectedUnit;
    final quantityController = TextEditingController();
    final rateController = TextEditingController();
    final itemFormKey = GlobalKey<FormState>();

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (BuildContext context, StateSetter setModalState) {
            final List<String> currentSizes = selectedItemName != null
                ? (globalItemSizes[selectedItemName] ?? [])
                : [];
            final bool hasSizes = currentSizes.isNotEmpty;

            return Padding(
              padding: EdgeInsets.only(
                bottom: MediaQuery.of(context).viewInsets.bottom,
                top: 20,
                left: 20,
                right: 20,
              ),
              child: Form(
                key: itemFormKey,
                child: SingleChildScrollView(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // ── Header ──────────────────────────────────────────
                      const Text(
                        'Add Item to Purchase',
                        style: TextStyle(
                            fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      const Divider(),
                      const SizedBox(height: 8),

                      // ── Searchable Item Dropdown ─────────────────────────
                      // Uses dropdown_search package for built-in search.
                      // "Add New Item" is pinned as the first entry.
                      DropdownSearch<String>(
                        items: (filter, _) => globalItemSizes.keys
                            .where((e) =>
                                filter.isEmpty ||
                                e.toLowerCase().contains(filter.toLowerCase()))
                            .toList(),
                        selectedItem: selectedItemName,
                        compareFn: (a, b) => a == b,
                        decoratorProps: const DropDownDecoratorProps(
                          decoration: InputDecoration(
                            labelText: 'Item',
                            hintText: 'Search or select item',
                            prefixIcon: Icon(Icons.search),
                          ),
                        ),
                        popupProps: PopupProps.menu(
                          showSearchBox: true,
                          searchFieldProps: TextFieldProps(
                            decoration: InputDecoration(
                              hintText: 'Search items...',
                              prefixIcon: const Icon(Icons.search),
                              suffixIcon: IconButton(
                                tooltip: 'Add New Item',
                                icon: const Icon(Icons.add_circle,
                                    color: Colors.teal),
                                onPressed: () {
                                  // Close popup + bottom sheet, open dialog
                                  Navigator.of(ctx).pop();
                                  _showCreateItemDialog(onCreated: _addItem);
                                },
                              ),
                              border: const OutlineInputBorder(),
                              contentPadding: const EdgeInsets.symmetric(
                                  horizontal: 12, vertical: 10),
                            ),
                          ),
                          itemBuilder:
                              (context, item, isDisabled, isSelected) =>
                                  ListTile(
                            title: Text(item),
                            selected: isSelected,
                            selectedTileColor: Colors.teal.withOpacity(0.1),
                          ),
                        ),
                        onChanged: (value) {
                          setModalState(() {
                            selectedItemName = value;
                            selectedSize = null;
                          });
                        },
                        validator: (value) =>
                            value == null ? 'Please select an item' : null,
                      ),

                      // ── Size chips ───────────────────────────────────────
                      if (selectedItemName != null && hasSizes) ...[
                        const SizedBox(height: 16),
                        const Text(
                          'Select Size',
                          style: TextStyle(
                              fontSize: 13, fontWeight: FontWeight.w600),
                        ),
                        const SizedBox(height: 8),
                        Wrap(
                          spacing: 8,
                          runSpacing: 6,
                          children: currentSizes.map((size) {
                            final isSelected = selectedSize == size;
                            return ChoiceChip(
                              label: Text(size),
                              selected: isSelected,
                              selectedColor: Colors.teal,
                              labelStyle: TextStyle(
                                color:
                                    isSelected ? Colors.white : Colors.black87,
                                fontWeight: isSelected
                                    ? FontWeight.bold
                                    : FontWeight.normal,
                              ),
                              side: BorderSide(
                                color: isSelected
                                    ? Colors.teal
                                    : Colors.grey.shade400,
                              ),
                              onSelected: (_) =>
                                  setModalState(() => selectedSize = size),
                            );
                          }).toList(),
                        ),
                        if (selectedSize == null)
                          Padding(
                            padding: const EdgeInsets.only(top: 4),
                            child: Text(
                              'Please select a size',
                              style: TextStyle(
                                  fontSize: 12, color: Colors.red[400]),
                            ),
                          ),
                      ],

                      const SizedBox(height: 16),

                      // ── Unit dropdown ────────────────────────────────────
                      DropdownButtonFormField<String>(
                        value: selectedUnit,
                        hint: const Text('Select Unit'),
                        isExpanded: true,
                        decoration: const InputDecoration(
                          labelText: 'Unit',
                          prefixIcon: Icon(Icons.straighten),
                        ),
                        items: kUnits
                            .map((u) => DropdownMenuItem<String>(
                                value: u, child: Text(u)))
                            .toList(),
                        onChanged: (v) => setModalState(() => selectedUnit = v),
                        validator: (v) =>
                            v == null ? 'Please select a unit' : null,
                      ),

                      const SizedBox(height: 16),

                      // ── Quantity & Rate ──────────────────────────────────
                      Row(
                        children: [
                          Expanded(
                            child: TextFormField(
                              controller: quantityController,
                              decoration:
                                  const InputDecoration(labelText: 'Quantity'),
                              keyboardType: TextInputType.number,
                              validator: (v) =>
                                  v == null || v.isEmpty ? 'Enter Qty' : null,
                            ),
                          ),
                          const SizedBox(width: 16),
                          Expanded(
                            child: TextFormField(
                              controller: rateController,
                              decoration:
                                  const InputDecoration(labelText: 'Rate (₹)'),
                              keyboardType:
                                  const TextInputType.numberWithOptions(
                                      decimal: true),
                              validator: (v) =>
                                  v == null || v.isEmpty ? 'Enter Rate' : null,
                            ),
                          ),
                        ],
                      ),

                      const SizedBox(height: 20),

                      // ── Add button ───────────────────────────────────────
                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton.icon(
                          icon: const Icon(Icons.check),
                          label: const Text('Add Item to Purchase'),
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.teal,
                            foregroundColor: Colors.white,
                            padding: const EdgeInsets.symmetric(vertical: 14),
                          ),
                          onPressed: () {
                            if (itemFormKey.currentState!.validate()) {
                              if (hasSizes && selectedSize == null) {
                                setModalState(() {});
                                return;
                              }
                              setState(() {
                                _items.add(Item(
                                  name: selectedItemName!,
                                  size: selectedSize,
                                  unit: selectedUnit,
                                  quantity: int.parse(quantityController.text),
                                  rate: double.parse(rateController.text),
                                ));
                              });
                              Navigator.of(ctx).pop();
                            }
                          },
                        ),
                      ),
                      const SizedBox(height: 20),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  // ── Save purchase ───────────────────────────────────────────────────────────
  void _savePurchase() {
    if (_formKey.currentState!.validate()) {
      if (_items.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
              content: Text('Please add at least one item.'),
              backgroundColor: Colors.red),
        );
        return;
      }

      // Subtotal calculate karo
      final double subtotal = _items.fold(0, (sum, item) => sum + item.amount);

      // taxType ke hisaab se tax calculate karo
      double cgst = 0, sgst = 0, igst = 0;
      final String taxType = _selectedTaxType!.toUpperCase();

      if (taxType.contains('CGST') || taxType.contains('SGST')) {
        // CGST/SGST — 9% + 9% = 18% total
        cgst = subtotal * 0.09;
        sgst = subtotal * 0.09;
      } else if (taxType.contains('IGST')) {
        // IGST — 18%
        igst = subtotal * 0.18;
      }
      // 'Exempt' / 'None' / kuch aur — sab 0 rahega

      final newPurchase = Purchase(
        purchaseNo: _purchaseNoController.text,
        invoiceNo: _invoiceNoController.text,
        partyName: widget.party.name,
        taxType: _selectedTaxType!,
        date: _selectedDate!,
        hsnCode: _hsnCodeController.text,
        items: _items,
        cgst: cgst,
        sgst: sgst,
        igst: igst,
      );

      _purchaseService.addPurchase(newPurchase);
      Navigator.of(context).pop();
    }
  }

  // ── Build ───────────────────────────────────────────────────────────────────
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Create New Purchase'),
        leading: IconButton(
          icon: const Icon(Icons.close),
          onPressed: () => Navigator.of(context).pop(),
        ),
      ),
      body: Form(
        key: _formKey,
        child: Stepper(
          type: StepperType.vertical,
          currentStep: _currentStep,
          onStepContinue: () {
            if (_currentStep < 2) {
              setState(() => _currentStep += 1);
            } else {
              _savePurchase();
            }
          },
          onStepCancel: () {
            if (_currentStep > 0) setState(() => _currentStep -= 1);
          },
          onStepTapped: (step) => setState(() => _currentStep = step),
          steps: [_buildStep1(), _buildStep2(), _buildStep3()],
          controlsBuilder: (context, details) => Padding(
            padding: const EdgeInsets.only(top: 16.0),
            child: Row(
              children: [
                ElevatedButton(
                  onPressed: details.onStepContinue,
                  style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.teal,
                      foregroundColor: Colors.white),
                  child: Text(_currentStep == 2 ? 'SAVE PURCHASE' : 'NEXT'),
                ),
                const SizedBox(width: 12),
                if (_currentStep > 0)
                  TextButton(
                    onPressed: details.onStepCancel,
                    child: const Text('Back'),
                  ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  // ── Steps ───────────────────────────────────────────────────────────────────
  Step _buildStep1() {
    return Step(
      title: const Text('Purchase Details'),
      isActive: _currentStep >= 0,
      state: _currentStep > 0 ? StepState.complete : StepState.indexed,
      content: Column(
        children: [
          Card(
            margin: const EdgeInsets.only(bottom: 16),
            child: ListTile(
              leading: const Icon(Icons.business, color: Colors.teal),
              title: Text(widget.party.name,
                  style: const TextStyle(fontWeight: FontWeight.bold)),
              subtitle: Text(widget.party.address),
            ),
          ),
          TextFormField(
            controller: _invoiceNoController,
            decoration: const InputDecoration(labelText: 'Invoice No.'),
            validator: (v) =>
                v == null || v.isEmpty ? 'Please enter Invoice No.' : null,
          ),
          const SizedBox(height: 16),
          DropdownButtonFormField<String>(
            value: _selectedTaxType,
            hint: const Text('Select Tax Type'),
            items: _taxTypes
                .map((v) => DropdownMenuItem<String>(value: v, child: Text(v)))
                .toList(),
            onChanged: (v) => setState(() => _selectedTaxType = v),
            validator: (v) => v == null ? 'Please select a tax type' : null,
            decoration: const InputDecoration(labelText: 'Tax Type'),
          ),
          const SizedBox(height: 16),
          TextFormField(
            controller: _dateController,
            decoration: const InputDecoration(
                labelText: 'Purchase Date', hintText: 'Select a date'),
            readOnly: true,
            onTap: () async {
              final pickedDate = await showDatePicker(
                context: context,
                initialDate: DateTime.now(),
                firstDate: DateTime(2000),
                lastDate: DateTime(3000),
              );
              if (pickedDate != null) {
                setState(() {
                  _selectedDate = pickedDate;
                  _dateController.text = DateFormat.yMMMd().format(pickedDate);
                });
              }
            },
            validator: (v) =>
                v == null || v.isEmpty ? 'Please select a date' : null,
          ),
          const SizedBox(height: 16),
          TextFormField(
            controller: _hsnCodeController,
            decoration: const InputDecoration(labelText: 'HSN / SAC Code'),
            validator: (v) =>
                v == null || v.isEmpty ? 'Please enter HSN/SAC Code' : null,
          ),
        ],
      ),
    );
  }

  Step _buildStep2() {
    return Step(
      title: const Text('Add Items'),
      isActive: _currentStep >= 1,
      state: _currentStep > 1 ? StepState.complete : StepState.indexed,
      content: Column(
        children: [
          if (_items.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 24.0),
              child: Center(
                child: Text('No items added yet.',
                    style: TextStyle(color: Colors.grey, fontSize: 16)),
              ),
            )
          else
            ListView.builder(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: _items.length,
              itemBuilder: (context, index) {
                final item = _items[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 8),
                  child: ListTile(
                    title: Text(item.name),
                    subtitle: Text(
                      'Size: ${item.size ?? "N/A"} | '
                      'Unit: ${item.unit ?? "N/A"} | '
                      'Qty: ${item.quantity} | '
                      'Rate: ₹${item.rate}',
                    ),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text('₹${item.amount.toStringAsFixed(2)}',
                            style:
                                const TextStyle(fontWeight: FontWeight.bold)),
                        IconButton(
                          icon: Icon(Icons.delete, color: Colors.red[400]),
                          onPressed: () =>
                              setState(() => _items.removeAt(index)),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          const SizedBox(height: 16),
          OutlinedButton.icon(
            icon: const Icon(Icons.add),
            label: const Text('Add Item'),
            onPressed: _addItem,
            style: OutlinedButton.styleFrom(
              foregroundColor: Colors.teal,
              side: const BorderSide(color: Colors.teal),
              minimumSize: const Size(double.infinity, 44),
            ),
          ),
        ],
      ),
    );
  }

  Step _buildStep3() {
    return Step(
      title: const Text('Review & Save'),
      isActive: _currentStep >= 2,
      content: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Review your purchase details before saving.',
              style: TextStyle(fontSize: 16)),
          const Divider(height: 30),
          Text('Party: ${widget.party.name}',
              style: const TextStyle(fontSize: 16)),
          const SizedBox(height: 8),
          Text('Purchase No: ${_purchaseNoController.text}',
              style: const TextStyle(fontSize: 16)),
          const SizedBox(height: 8),
          Text('Date: ${_dateController.text}',
              style: const TextStyle(fontSize: 16)),
          const SizedBox(height: 16),
          const Text('Items:',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
          ..._items.map((item) => ListTile(
                dense: true,
                title: Text(item.name),
                subtitle: Text(
                    'Size: ${item.size ?? "N/A"} | Unit: ${item.unit ?? "N/A"}'),
                trailing: Text(
                  '${item.quantity} x ₹${item.rate} = ₹${item.amount.toStringAsFixed(2)}',
                ),
              )),
          const Divider(),
          _buildSummaryRow('Sub Total', _subTotal),
          const SizedBox(height: 4),
          if (_selectedTaxType == 'CGST/SGST') ...[
            _buildSummaryRow('CGST (9%)', _taxAmount / 2,
                color: Colors.grey[700]),
            const SizedBox(height: 4),
            _buildSummaryRow('SGST (9%)', _taxAmount / 2,
                color: Colors.grey[700]),
          ] else if (_selectedTaxType == 'IGST') ...[
            _buildSummaryRow('IGST (18%)', _taxAmount, color: Colors.grey[700]),
          ] else ...[
            _buildSummaryRow('Tax', 0.0,
                label2: 'No Tax', color: Colors.grey[700]),
          ],
          const Divider(thickness: 1.5),
          _buildSummaryRow('Grand Total', _grandTotal,
              isBold: true, color: Colors.teal, fontSize: 18),
        ],
      ),
    );
  }

  Widget _buildSummaryRow(
    String label,
    double amount, {
    String? label2,
    bool isBold = false,
    Color? color,
    double fontSize = 15,
  }) {
    final style = TextStyle(
      fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
      fontSize: fontSize,
      color: color,
    );
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 2),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: style),
          Text(label2 ?? '₹${amount.toStringAsFixed(2)}', style: style),
        ],
      ),
    );
  }
}
