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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->string('no_bon')->primary();
            $table->unsignedBigInteger('id_kasir');
            $table->foreign('id_kasir')->references('id_kasir')->on('users')->onDelete('restrict');
            $table->unsignedBigInteger('id_member');
            $table->foreign('id_member')->references('id_member')->on('members')->onDelete('restrict');
            $table->date('tgl');
            $table->decimal('diskon');
            $table->decimal('total',10,2);
            $table->decimal('bayar',10,2);
            $table->decimal('kembalian',10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
