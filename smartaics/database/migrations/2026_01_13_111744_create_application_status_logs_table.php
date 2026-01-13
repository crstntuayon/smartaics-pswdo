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
        Schema::create('application_status_logs', function (Blueprint $table) {
           $table->id();
    $table->foreignId('application_id')->constrained()->onDelete('cascade');
    $table->foreignId('changed_by')->constrained('users')->onDelete('cascade');
    $table->string('status');
    $table->timestamp('changed_at')->useCurrent();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_status_logs');
    }
};
