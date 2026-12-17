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
    Schema::create('notification_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tenant_id')->constrained();
        $table->foreignId('invoice_id')->constrained();
        $table->string('tujuan', 20);
        $table->string('jenis');
        $table->string('status')->default('menunggu');
        $table->unsignedTinyInteger('jumlah_percobaan')->default(0);
        $table->dateTime('waktu_kirim')->nullable();
        $table->string('pesan_galat')->nullable();
        $table->timestamps();
        $table->unique(['invoice_id', 'jenis']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
