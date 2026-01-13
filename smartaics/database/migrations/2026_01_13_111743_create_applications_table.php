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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
    $table->foreignId('beneficiary_id')->constrained()->onDelete('cascade');
    $table->foreignId('assistance_type_id')->constrained()->onDelete('cascade');
    $table->decimal('amount_requested', 10, 2);
    $table->string('status')->default('pending');
    $table->text('remarks')->nullable();
    $table->timestamp('applied_at')->useCurrent();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
