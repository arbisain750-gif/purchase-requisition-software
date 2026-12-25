<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('departments', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('code')->unique(); $t->timestamps();
        });
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('employee');
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_active')->default(true);
        });
        Schema::create('budgets', function (Blueprint $t) {
            $t->id(); $t->foreignId('department_id')->constrained()->cascadeOnDelete();
            $t->string('budget_code')->unique(); $t->string('period')->default('2026-27');
            $t->decimal('allocated_amount', 14, 2)->default(0);
            $t->decimal('committed_amount', 14, 2)->default(0);
            $t->decimal('spent_amount', 14, 2)->default(0);
            $t->timestamps();
        });
        Schema::create('vendors', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('contact_person')->nullable();
            $t->string('email')->nullable(); $t->string('phone')->nullable();
            $t->string('address')->nullable(); $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('requisitions', function (Blueprint $t) {
            $t->id(); $t->string('requisition_number')->unique();
            $t->foreignId('requester_id')->constrained('users');
            $t->foreignId('department_id')->constrained();
            $t->string('category')->default('General');
            $t->string('budget_code'); $t->text('justification');
            $t->date('required_by_date')->nullable();
            $t->decimal('total_amount', 14, 2)->default(0);
            $t->string('status')->default('draft'); // draft pending returned rejected approved po_created completed cancelled
            $t->unsignedTinyInteger('current_level')->default(0); // 1 dept head 2 finance 3 procurement
            $t->boolean('over_budget')->default(false);
            $t->timestamps();
        });
        Schema::create('requisition_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('requisition_id')->constrained()->cascadeOnDelete();
            $t->string('item_name'); $t->string('description')->nullable();
            $t->unsignedInteger('quantity'); $t->decimal('unit_price', 14, 2);
            $t->decimal('line_total', 14, 2); $t->timestamps();
        });
        Schema::create('approvals', function (Blueprint $t) {
            $t->id(); $t->foreignId('requisition_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('level'); $t->foreignId('approver_id')->constrained('users');
            $t->string('decision'); // approved rejected returned
            $t->text('comments')->nullable(); $t->timestamp('decided_at')->nullable();
            $t->timestamps();
        });
        Schema::create('purchase_orders', function (Blueprint $t) {
            $t->id(); $t->string('po_number')->unique();
            $t->foreignId('requisition_id')->unique()->constrained();
            $t->foreignId('vendor_id')->constrained();
            $t->date('order_date'); $t->date('expected_delivery_date')->nullable();
            $t->decimal('total_amount', 14, 2); $t->string('status')->default('created');
            $t->timestamps();
        });
        Schema::create('anomaly_flags', function (Blueprint $t) {
            $t->id(); $t->foreignId('requisition_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('score')->default(0); $t->boolean('is_flagged')->default(false);
            $t->text('reason')->nullable(); $t->string('source')->default('php');
            $t->timestamp('checked_at')->nullable(); $t->timestamps();
        });
        Schema::create('app_notifications', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title'); $t->string('message');
            $t->foreignId('requisition_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action'); $t->string('record_type')->nullable();
            $t->unsignedBigInteger('record_id')->nullable(); $t->text('details')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['audit_logs','app_notifications','anomaly_flags','purchase_orders','approvals','requisition_items','requisitions','vendors','budgets'] as $table) Schema::dropIfExists($table);
        Schema::table('users', function (Blueprint $t) { $t->dropConstrainedForeignId('department_id'); $t->dropColumn(['role','is_active']); });
        Schema::dropIfExists('departments');
    }
};
