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
        Schema::create('tp_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('third_party_id')->constrained()->onDelete('cascade');
            $table->foreignId('cc_term_id')->constrained()->onDelete('cascade');
            $table->decimal('rate', 4, 2)->default(0);
            $table->decimal('cwt', 4, 2)->default(0);
            $table->boolean('active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tp_rates');
    }
};
