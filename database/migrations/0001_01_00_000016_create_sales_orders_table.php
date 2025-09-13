<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->string('trans_code')->default('SALE');
            $table->integer('control_no');
            $table->integer('invoice_no');
            $table->date('invoice_date');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->integer('terms')->default(0);
            $table->date('terms_due_date')->nullable();
            $table->foreignId('mode_of_payment_id')->constrained()->onDelete('cascade');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('remarks')->nullable();
            $table->foreignId('cc_terminal_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('cc_bank_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('cc_term_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('bank_rate', 8, 2)->default(0);
            $table->decimal('bank_rate_amount', 8, 2)->default(0);
            $table->decimal('cwt_rate', 8, 2)->default(0);
            $table->decimal('cwt_amount', 8, 2)->default(0);
            $table->string('charge_slip_no')->nullable();
            $table->decimal('cash_receive', 8, 2)->default(0);
            $table->foreignId('third_party_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('tp_term_id')->nullable()->constrained('cc_terms')->onDelete('cascade');
            $table->decimal('tp_rate', 8, 2)->default(0);
            $table->decimal('tp_rate_amount', 8, 2)->default(0);
            $table->decimal('tp_cwt', 8, 2)->default(0);
            $table->decimal('tp_cwt_amount', 8, 2)->default(0);
            $table->foreignId('ti_item_id')->nullable()->constrained('items')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
