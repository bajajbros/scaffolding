<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Vendors / Clients Table
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code')->unique();
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('gst_number')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('account_type')->default('Scaffolding Vendor');
            $table->string('status')->default('Active');
            $table->string('block_reason')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->decimal('credit_limit', 12, 2)->default(500000.00);
            $table->decimal('security_deposit', 12, 2)->default(50000.00);
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();
        });

        // 2. Stock Items Table
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_id')->unique();
            $table->string('title');
            $table->string('category')->default('Scaffolding Items');
            $table->string('size')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('available')->default(0);
            $table->integer('dispatch')->default(0);
            $table->decimal('rate', 10, 2)->default(0.00);
            $table->decimal('sale_rate', 10, 2)->default(0.00);
            $table->decimal('weight', 10, 2)->default(0.00);
            $table->decimal('value', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 3. Rental Sites Table
        Schema::create('rental_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->string('site_id')->unique();
            $table->string('party_name');
            $table->string('phone')->nullable();
            $table->string('gst_number')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('shifting_address')->nullable();
            $table->string('account_type')->default('Rent & Sale');
            $table->string('gst_type')->default('split');
            $table->decimal('security_deposit', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 4. Transporters Table
        Schema::create('transporters', function (Blueprint $table) {
            $table->id();
            $table->string('transporter_code')->unique(); // e.g. TRP-001
            $table->string('company_name');
            $table->string('owner_name')->nullable();
            $table->string('phone');
            $table->string('gst_number')->nullable();
            $table->string('status')->default('Active');
            $table->decimal('pending_freight_balance', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 5. Fleet Vehicles & Drivers
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transporter_id')->constrained('transporters')->onDelete('cascade');
            $table->string('vehicle_number')->unique();
            $table->string('vehicle_type')->default('Truck 14ft');
            $table->decimal('capacity_tons', 8, 2)->default(5.0);
            $table->timestamps();
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transporter_id')->constrained('transporters')->onDelete('cascade');
            $table->string('driver_name');
            $table->string('phone');
            $table->string('license_no')->nullable();
            $table->timestamps();
        });

        // 6. Gate Passes Table
        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->foreignId('rental_site_id')->nullable()->constrained('rental_sites')->onDelete('cascade');
            $table->foreignId('transporter_id')->nullable()->constrained('transporters')->onDelete('set null');
            $table->string('pass_no')->unique();
            $table->string('type')->default('Outward');
            $table->dateTime('date');
            $table->string('vehicle_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('transporter_name')->nullable();
            $table->decimal('transport_amount', 10, 2)->default(0.00);
            $table->boolean('is_paid_by_client')->default(false);
            $table->string('eway_bill_no')->nullable();
            $table->integer('total_items_count')->default(0);
            $table->decimal('total_weight_kgs', 10, 2)->default(0.00);
            $table->timestamps();
        });

        // 7. Sale Invoices Table
        Schema::create('sale_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->foreignId('rental_site_id')->nullable()->constrained('rental_sites')->onDelete('set null');
            $table->string('invoice_no')->unique();
            $table->string('gate_pass_no')->default('-');
            $table->dateTime('date');
            $table->string('status')->default('Performa');
            $table->string('buyer_name');
            $table->text('buyer_address')->nullable();
            $table->string('buyer_gst')->nullable();
            $table->string('buyer_phone')->nullable();
            $table->string('gst_type')->default('CGST+SGST');
            $table->decimal('taxable_value', 12, 2)->default(0.00);
            $table->decimal('gst_amount', 12, 2)->default(0.00);
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->string('vehicle_number')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('transporter_name')->nullable();
            $table->string('eway_bill_no')->nullable();
            $table->boolean('is_cancelled')->default(false);
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('sale_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_invoice_id')->constrained('sale_invoices')->onDelete('cascade');
            $table->string('item_name');
            $table->string('hsn_code')->nullable();
            $table->integer('qty')->default(1);
            $table->string('unit')->default('Pcs');
            $table->decimal('rate', 10, 2)->default(0.00);
            $table->decimal('weight', 10, 2)->default(0.00);
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 8. Purchases & Procurement Table
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->string('po_number')->unique(); // e.g. PO-2026/001
            $table->string('supplier_name');
            $table->string('supplier_phone')->nullable();
            $table->string('supplier_gst')->nullable();
            $table->dateTime('date');
            $table->decimal('taxable_value', 12, 2)->default(0.00);
            $table->decimal('gst_amount', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->string('status')->default('Received'); // Ordered, Received, Paid
            $table->timestamps();
        });

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->string('item_name');
            $table->integer('qty')->default(1);
            $table->decimal('rate', 10, 2)->default(0.00);
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 9. Payments Table
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->foreignId('rental_site_id')->nullable()->constrained('rental_sites')->onDelete('set null');
            $table->string('receipt_number')->unique();
            $table->dateTime('date');
            $table->string('charge_type')->default('Bill Payment');
            $table->string('mode')->default('NEFT/RTGS');
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 10. Staff, Attendance & Payroll
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->default('Worker');
            $table->string('phone')->nullable();
            $table->decimal('daily_rate', 10, 2)->default(500.00);
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->date('date');
            $table->string('status')->default('Present'); // Present, Absent, Half Day, Leave
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('location_site')->nullable();
            $table->timestamps();
        });

        Schema::create('salary_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->date('date');
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->string('payment_type')->default('Salary'); // Salary, Advance, Bonus
            $table->string('mode')->default('Cash');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('daily_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->foreignId('rental_site_id')->nullable()->constrained('rental_sites')->onDelete('cascade');
            $table->dateTime('date');
            $table->string('slip_no')->nullable();
            $table->integer('total_staff')->default(1);
            $table->decimal('total_area', 10, 2)->default(0.00);
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // 11. Expenses Table
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->string('title');
            $table->string('category')->default('Fuel & Transport'); // Fuel, Repair, Office, Maintenance, Snacks
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->dateTime('date');
            $table->string('payment_mode')->default('Cash');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 12. Bank Accounts Table
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');
            $table->string('account_name');
            $table->string('account_number');
            $table->string('ifsc_code');
            $table->string('branch');
            $table->string('upi_id')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // 13. Delivery & Return Challans
        Schema::create('challans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->foreignId('rental_site_id')->nullable()->constrained('rental_sites')->onDelete('cascade');
            $table->string('challan_no')->unique(); // e.g. CHN-101
            $table->string('type')->default('Delivery'); // Delivery, Return
            $table->dateTime('date');
            $table->string('status')->default('Completed');
            $table->decimal('damaged_cost', 10, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 14. Reminders Table
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->onDelete('cascade');
            $table->string('title');
            $table->date('due_date');
            $table->string('reminder_type')->default('Payment Due'); // Payment Due, Return Due, GST Filing
            $table->string('status')->default('Pending'); // Pending, Sent, Completed
            $table->timestamps();
        });

        // 15. Audit Logs Table
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('admin_name')->default('Admin');
            $table->string('action');
            $table->string('target');
            $table->text('details')->nullable();
            $table->string('ip_address')->default('127.0.0.1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('challans');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('daily_entries');
        Schema::dropIfExists('salary_payments');
        Schema::dropIfExists('attendance_logs');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('sale_invoice_items');
        Schema::dropIfExists('sale_invoices');
        Schema::dropIfExists('gate_passes');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('transporters');
        Schema::dropIfExists('rental_sites');
        Schema::dropIfExists('stock_items');
        Schema::dropIfExists('vendors');
    }
};
