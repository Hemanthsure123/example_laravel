<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();  // Auto-incrementing ID (primary key)
        $table->decimal('amount', 10, 2);  // Amount, e.g., 100.50 (10 digits total, 2 after decimal)
        $table->string('category');  // Category like 'Food', 'Rent', etc.
        $table->date('date');  // Date, e.g., '2023-10-01'
        $table->text('notes')->nullable();  // Notes/Description, optional
        $table->timestamps();  // created_at and updated_at columns
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
