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
    Schema::create('membership_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('club_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('membership_requests');
}
};
