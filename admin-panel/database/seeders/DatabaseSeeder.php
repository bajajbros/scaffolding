<?php

namespace Database\Seeders;

use App\Models\AttendanceLog;
use App\Models\AuditLog;
use App\Models\BankAccount;
use App\Models\Challan;
use App\Models\DailyEntry;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\GatePass;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Reminder;
use App\Models\RentalSite;
use App\Models\SalaryPayment;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use App\Models\Staff;
use App\Models\StockItem;
use App\Models\Transporter;
use App\Models\Vehicle;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Vendors / Clients
        $v1 = Vendor::create([
            'vendor_code' => 'VND-101',
            'name' => 'India Home Furnishings Pvt Ltd',
            'contact_person' => 'Sunil Bajaj',
            'email' => 'sunil@indiahomefurnishings.com',
            'phone' => '+91 98765 43210',
            'gst_number' => '09AAAF1234A1Z5',
            'billing_address' => 'Plot 45, Sector 63, Industrial Area, Noida, UP - 201301',
            'account_type' => 'Scaffolding Vendor',
            'status' => 'Active',
            'is_verified' => true,
            'credit_limit' => 1500000.00,
            'security_deposit' => 150000.00,
            'registered_at' => Carbon::now()->subMonths(6),
        ]);

        $v2 = Vendor::create([
            'vendor_code' => 'VND-102',
            'name' => 'R.A. Scaffoldings & Contractors',
            'contact_person' => 'Ramesh Agrawal',
            'email' => 'ramesh@rascaffoldings.in',
            'phone' => '+91 98112 34567',
            'gst_number' => '09APLPK5918B1ZU',
            'billing_address' => 'Khasra No 122, Gali No 41, Sector 45, Noida, UP - 201303',
            'account_type' => 'Contractor',
            'status' => 'Active',
            'is_verified' => true,
            'credit_limit' => 2500000.00,
            'security_deposit' => 250000.00,
            'registered_at' => Carbon::now()->subMonths(4),
        ]);

        $v3 = Vendor::create([
            'vendor_code' => 'VND-103',
            'name' => 'Apex Infra Projects Ltd',
            'contact_person' => 'Vikram Choudhary',
            'email' => 'billing@apexinfra.com',
            'phone' => '+91 98450 67890',
            'gst_number' => '09ABPCA4455C1Z9',
            'billing_address' => 'Commercial Complex, Greater Noida West, UP - 201318',
            'account_type' => 'Contractor',
            'status' => 'Blocked',
            'block_reason' => 'Payment default on invoice INV-1004 exceeding 90 days credit limit.',
            'is_verified' => true,
            'credit_limit' => 800000.00,
            'security_deposit' => 75000.00,
            'registered_at' => Carbon::now()->subMonths(8),
        ]);

        $v4 = Vendor::create([
            'vendor_code' => 'VND-104',
            'name' => 'Shree Ram Shuttering Works',
            'contact_person' => 'Manoj Sharma',
            'email' => 'info@shreeramshuttering.com',
            'phone' => '+91 99990 12345',
            'gst_number' => '07AAACD9876B1Z2',
            'billing_address' => 'DLF Phase 5, Gurugram, HR - 122002',
            'account_type' => 'Individual',
            'status' => 'Pending',
            'block_reason' => 'Awaiting GST document upload & verification.',
            'is_verified' => false,
            'credit_limit' => 300000.00,
            'security_deposit' => 30000.00,
            'registered_at' => Carbon::now()->subDays(3),
        ]);

        // 2. Transporters, Fleet & Drivers
        $t1 = Transporter::create([
            'transporter_code' => 'TRP-001',
            'company_name' => 'Express Cargo Logistics',
            'owner_name' => 'Harpal Singh',
            'phone' => '+91 98100 11223',
            'gst_number' => '09AAECE9988A1Z2',
            'status' => 'Active',
            'pending_freight_balance' => 12500.00,
        ]);

        $t2 = Transporter::create([
            'transporter_code' => 'TRP-002',
            'company_name' => 'Speed Cargo Roadways',
            'owner_name' => 'Gurmeet Singh',
            'phone' => '+91 98188 33445',
            'gst_number' => '09ABSCS4455C1Z7',
            'status' => 'Active',
            'pending_freight_balance' => 8400.00,
        ]);

        Vehicle::create([
            'transporter_id' => $t1->id,
            'vehicle_number' => 'UP16 AB 4589',
            'vehicle_type' => 'Eicher Truck 14ft',
            'capacity_tons' => 7.5,
        ]);

        Vehicle::create([
            'transporter_id' => $t2->id,
            'vehicle_number' => 'UP14 CD 9821',
            'vehicle_type' => 'Tata 407 Pickup',
            'capacity_tons' => 3.5,
        ]);

        Driver::create([
            'transporter_id' => $t1->id,
            'driver_name' => 'Ramesh Kumar',
            'phone' => '+91 97112 00998',
            'license_no' => 'DL-14201800912',
        ]);

        Driver::create([
            'transporter_id' => $t2->id,
            'driver_name' => 'Suresh Singh',
            'phone' => '+91 98711 44556',
            'license_no' => 'UP-16201900451',
        ]);

        // 3. Stock Items
        $stockItems = [
            [
                'item_id' => 'STK-001',
                'title' => 'Cuplock Vertical 3.0M Heavy',
                'category' => 'Scaffolding Items',
                'size' => '3.0M',
                'quantity' => 2500,
                'available' => 1800,
                'dispatch' => 700,
                'rate' => 45.00,
                'sale_rate' => 650.00,
                'weight' => 12.50,
                'value' => 1625000.00,
            ],
            [
                'item_id' => 'STK-002',
                'title' => 'Cuplock Ledger 1.5M Standard',
                'category' => 'Scaffolding Items',
                'size' => '1.5M',
                'quantity' => 4000,
                'available' => 3200,
                'dispatch' => 800,
                'rate' => 25.00,
                'sale_rate' => 380.00,
                'weight' => 6.20,
                'value' => 1520000.00,
            ],
            [
                'item_id' => 'STK-003',
                'title' => 'Base Jack 450mm Solid Thread',
                'category' => 'Scaffolding Items',
                'size' => '450mm',
                'quantity' => 1500,
                'available' => 1200,
                'dispatch' => 300,
                'rate' => 18.00,
                'sale_rate' => 280.00,
                'weight' => 3.50,
                'value' => 420000.00,
            ],
            [
                'item_id' => 'STK-004',
                'title' => 'Telescopic Prop 2.0M - 3.75M Outer 60mm',
                'category' => 'Shuttering Items',
                'size' => '2.0M - 3.75M',
                'quantity' => 1800,
                'available' => 1100,
                'dispatch' => 700,
                'rate' => 55.00,
                'sale_rate' => 850.00,
                'weight' => 18.00,
                'value' => 1530000.00,
            ],
            [
                'item_id' => 'STK-005',
                'title' => 'Steel Shuttering Plate 3ft x 2ft (14 Gauge)',
                'category' => 'Shuttering Items',
                'size' => '3ft x 2ft',
                'quantity' => 3000,
                'available' => 2100,
                'dispatch' => 900,
                'rate' => 30.00,
                'sale_rate' => 520.00,
                'weight' => 14.00,
                'value' => 1560000.00,
            ],
            [
                'item_id' => 'STK-006',
                'title' => 'Swivel Coupler 48mm Drop Forged',
                'category' => 'Accessories',
                'size' => '48mm',
                'quantity' => 5000,
                'available' => 4500,
                'dispatch' => 500,
                'rate' => 5.00,
                'sale_rate' => 110.00,
                'weight' => 1.20,
                'value' => 550000.00,
            ],
        ];

        foreach ($stockItems as $item) {
            StockItem::create($item);
        }

        // 4. Rental Sites
        $site1 = RentalSite::create([
            'vendor_id' => $v1->id,
            'site_id' => 'SITE-001',
            'party_name' => 'India Home Furnishings - Noida Sec 63 Site',
            'phone' => '+91 98765 43210',
            'gst_number' => '09AAAF1234A1Z5',
            'billing_address' => 'Plot 45, Sector 63, Industrial Area, Noida, UP',
            'shifting_address' => 'Khasra No 122, Gali No 4, Sadarpur Colony, Noida',
            'account_type' => 'Rent & Sale',
            'gst_type' => 'split',
            'security_deposit' => 50000.00,
        ]);

        $site2 = RentalSite::create([
            'vendor_id' => $v2->id,
            'site_id' => 'SITE-002',
            'party_name' => 'R.A. Scaffoldings - Sector 45 Project',
            'phone' => '+91 98112 34567',
            'gst_number' => '09APLPK5918B1ZU',
            'billing_address' => 'Khasra No 122, Gali No 41, Sector 45, Noida',
            'shifting_address' => 'Plot No 120 Khasra No 372M, Haibatpur, Noida',
            'account_type' => 'Rent & Sale',
            'gst_type' => 'split',
            'security_deposit' => 100000.00,
        ]);

        // 5. Gate Passes
        GatePass::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'transporter_id' => $t1->id,
            'pass_no' => 'GP001',
            'type' => 'Outward',
            'date' => Carbon::now()->subDays(12),
            'vehicle_no' => 'UP16 AB 4589',
            'driver_name' => 'Ramesh Kumar',
            'transporter_name' => 'Express Cargo Logistics',
            'transport_amount' => 4500.00,
            'is_paid_by_client' => true,
            'eway_bill_no' => '121045892341',
            'total_items_count' => 450,
            'total_weight_kgs' => 4200.50,
        ]);

        GatePass::create([
            'vendor_id' => $v2->id,
            'rental_site_id' => $site2->id,
            'transporter_id' => $t2->id,
            'pass_no' => 'GP002',
            'type' => 'Outward',
            'date' => Carbon::now()->subDays(5),
            'vehicle_no' => 'UP14 CD 9821',
            'driver_name' => 'Suresh Singh',
            'transporter_name' => 'Speed Cargo Roadways',
            'transport_amount' => 6000.00,
            'is_paid_by_client' => false,
            'eway_bill_no' => '121045899988',
            'total_items_count' => 620,
            'total_weight_kgs' => 6850.00,
        ]);

        // 6. Sale Invoices
        $pi14 = SaleInvoice::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'invoice_no' => 'PI-14',
            'gate_pass_no' => 'GP001',
            'date' => Carbon::now()->subDays(3),
            'status' => 'Performa',
            'buyer_name' => $v1->name,
            'buyer_address' => $v1->billing_address,
            'buyer_gst' => $v1->gst_number,
            'buyer_phone' => $v1->phone,
            'gst_type' => 'CGST+SGST',
            'taxable_value' => 480000.00,
            'gst_amount' => 43200.00,
            'discount_amount' => 0.00,
            'grand_total' => 523200.00,
            'vehicle_number' => 'UP16 AB 4589',
            'driver_name' => 'Ramesh Kumar',
            'transporter_name' => 'Express Cargo',
            'eway_bill_no' => '121045900112',
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $pi14->id,
            'item_name' => 'Cuplock Vertical 3.0M Heavy',
            'hsn_code' => '73084000',
            'qty' => 400,
            'unit' => 'Pcs',
            'rate' => 650.00,
            'weight' => 5000.00,
            'amount' => 260000.00,
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $pi14->id,
            'item_name' => 'Cuplock Ledger 1.5M Standard',
            'hsn_code' => '73084000',
            'qty' => 578,
            'unit' => 'Pcs',
            'rate' => 380.00,
            'weight' => 3583.60,
            'amount' => 219640.00,
        ]);

        $inv1001 = SaleInvoice::create([
            'vendor_id' => $v2->id,
            'rental_site_id' => $site2->id,
            'invoice_no' => 'INV-1001',
            'gate_pass_no' => 'GP002',
            'date' => Carbon::now()->subDays(8),
            'status' => 'Tax',
            'buyer_name' => $v2->name,
            'buyer_address' => $v2->billing_address,
            'buyer_gst' => $v2->gst_number,
            'buyer_phone' => $v2->phone,
            'gst_type' => 'CGST+SGST',
            'taxable_value' => 850000.00,
            'gst_amount' => 153000.00,
            'discount_amount' => 0.00,
            'grand_total' => 1003000.00,
            'vehicle_number' => 'UP14 CD 9821',
            'driver_name' => 'Suresh Singh',
            'transporter_name' => 'Speed Cargo',
            'eway_bill_no' => '121045899988',
        ]);

        SaleInvoiceItem::create([
            'sale_invoice_id' => $inv1001->id,
            'item_name' => 'Steel Shuttering Plate 3ft x 2ft',
            'hsn_code' => '73084000',
            'qty' => 1500,
            'unit' => 'Pcs',
            'rate' => 520.00,
            'weight' => 21000.00,
            'amount' => 780000.00,
        ]);

        // 7. Purchases (Supplier POs)
        $po1 = Purchase::create([
            'vendor_id' => $v1->id,
            'po_number' => 'PO-2026/001',
            'supplier_name' => 'Jindal Steel & Power Ltd',
            'supplier_phone' => '+91 98111 88990',
            'supplier_gst' => '07AAACJ8890B1Z8',
            'date' => Carbon::now()->subDays(15),
            'taxable_value' => 1200000.00,
            'gst_amount' => 216000.00,
            'grand_total' => 1416000.00,
            'status' => 'Received',
        ]);

        PurchaseItem::create([
            'purchase_id' => $po1->id,
            'item_name' => 'Raw MS Pipe 40 NB Heavy (12 Tonnes)',
            'qty' => 500,
            'rate' => 2400.00,
            'amount' => 1200000.00,
        ]);

        // 8. Payments
        Payment::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'receipt_number' => 'PAY-8001',
            'date' => Carbon::now()->subDays(6),
            'charge_type' => 'Bill Payment',
            'mode' => 'NEFT/RTGS',
            'amount' => 250000.00,
            'notes' => 'Part payment received via HDFC Bank RTGS #HDFC009871',
        ]);

        Payment::create([
            'vendor_id' => $v2->id,
            'rental_site_id' => $site2->id,
            'receipt_number' => 'PAY-8002',
            'date' => Carbon::now()->subDays(10),
            'charge_type' => 'Security Deposit',
            'mode' => 'Cheque',
            'amount' => 100000.00,
            'notes' => 'ICICI Bank Cheque #459012 received for security deposit',
        ]);

        Payment::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'receipt_number' => 'PAY-8003',
            'date' => Carbon::now()->subDays(4),
            'charge_type' => 'TDS Deduct',
            'mode' => 'Bank',
            'amount' => 10464.00,
            'notes' => '2% TDS deducted under 194C',
        ]);

        // 9. Staff, Attendance & Salary Payments
        $st1 = Staff::create([
            'name' => 'Rajesh Sharma',
            'role' => 'Site Supervisor',
            'phone' => '+91 97110 55443',
            'daily_rate' => 850.00,
            'status' => 'Active',
        ]);

        $st2 = Staff::create([
            'name' => 'Amit Verma',
            'role' => 'Scaffolding Fitter',
            'phone' => '+91 98101 22334',
            'daily_rate' => 650.00,
            'status' => 'Active',
        ]);

        AttendanceLog::create([
            'staff_id' => $st1->id,
            'date' => Carbon::now()->subDays(1),
            'status' => 'Present',
            'check_in' => '09:00:00',
            'check_out' => '18:30:00',
            'location_site' => 'Noida Sec 63 Site',
        ]);

        AttendanceLog::create([
            'staff_id' => $st2->id,
            'date' => Carbon::now()->subDays(1),
            'status' => 'Present',
            'check_in' => '09:15:00',
            'check_out' => '18:00:00',
            'location_site' => 'Sector 45 Project',
        ]);

        SalaryPayment::create([
            'staff_id' => $st1->id,
            'date' => Carbon::now()->subDays(5),
            'amount' => 15000.00,
            'payment_type' => 'Salary',
            'mode' => 'GPay',
            'notes' => 'Monthly salary payout for June 2026',
        ]);

        DailyEntry::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'date' => Carbon::now()->subDays(4),
            'slip_no' => 'SLIP-2026/001',
            'total_staff' => 4,
            'total_area' => 1250.00,
            'total_amount' => 18500.00,
        ]);

        // 10. Expenses
        Expense::create([
            'vendor_id' => $v1->id,
            'title' => 'Diesel Fuel for Eicher Truck UP16 AB 4589',
            'category' => 'Fuel & Transport',
            'amount' => 4200.00,
            'date' => Carbon::now()->subDays(3),
            'payment_mode' => 'Card',
            'notes' => 'HPCL Petrol Pump Sector 63 Noida',
        ]);

        Expense::create([
            'vendor_id' => $v2->id,
            'title' => 'Scaffolding Pipe Welding & Coupler Maintenance',
            'category' => 'Maintenance',
            'amount' => 3500.00,
            'date' => Carbon::now()->subDays(6),
            'payment_mode' => 'Cash',
            'notes' => 'Repairing 80 damaged cuplocks',
        ]);

        // 11. Bank Accounts
        BankAccount::create([
            'bank_name' => 'HDFC Bank Ltd',
            'account_name' => 'Scaffolding Rental & Sale Services',
            'account_number' => '50200045891234',
            'ifsc_code' => 'HDFC0000123',
            'branch' => 'Sector 63 Noida Branch',
            'upi_id' => 'scaffolding@hdfcbank',
            'is_primary' => true,
        ]);

        BankAccount::create([
            'bank_name' => 'ICICI Bank Ltd',
            'account_name' => 'Scaffolding Rental Services Current A/c',
            'account_number' => '003405011982',
            'ifsc_code' => 'ICIC0000034',
            'branch' => 'Sector 18 Noida',
            'upi_id' => 'scaffold@icici',
            'is_primary' => false,
        ]);

        // 12. Delivery & Return Challans
        Challan::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'challan_no' => 'CHN-2026/001',
            'type' => 'Delivery',
            'date' => Carbon::now()->subDays(10),
            'status' => 'Completed',
            'damaged_cost' => 0.00,
            'notes' => '450 pcs materials delivered cleanly',
        ]);

        Challan::create([
            'vendor_id' => $v1->id,
            'rental_site_id' => $site1->id,
            'challan_no' => 'CHN-2026/002',
            'type' => 'Return',
            'date' => Carbon::now()->subDays(2),
            'status' => 'Completed',
            'damaged_cost' => 1200.00,
            'notes' => '2 bent cuplock verticals charged for repair penalty',
        ]);

        // 13. Reminders
        Reminder::create([
            'vendor_id' => $v3->id,
            'title' => 'Overdue Bill Payment Reminder (INV-1004)',
            'due_date' => Carbon::now()->addDays(2),
            'reminder_type' => 'Payment Due',
            'status' => 'Pending',
        ]);

        Reminder::create([
            'vendor_id' => $v1->id,
            'title' => 'Equipment Return Due Date Reminder (Site 1)',
            'due_date' => Carbon::now()->addDays(5),
            'reminder_type' => 'Return Due',
            'status' => 'Pending',
        ]);

        // 14. Audit Logs
        AuditLog::create([
            'admin_name' => 'Super Admin',
            'action' => 'Blocked Vendor',
            'target' => 'Apex Infra Projects Ltd (VND-103)',
            'details' => 'Blocked account due to overdue payment of ₹4,50,000 exceeding credit term limits.',
            'ip_address' => '127.0.0.1',
        ]);

        AuditLog::create([
            'admin_name' => 'Super Admin',
            'action' => 'Verified KYC',
            'target' => 'India Home Furnishings Pvt Ltd (VND-101)',
            'details' => 'Verified GSTIN 09AAAF1234A1Z5 and bank authorization letter.',
            'ip_address' => '127.0.0.1',
        ]);
    }
}
