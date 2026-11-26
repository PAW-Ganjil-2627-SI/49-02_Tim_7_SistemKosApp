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
        Schema::create('penghunis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('ktp', 16)->unique();
            $table->string('pekerjaan', 100);
            $table->string('hp', 20);
            $table->string('kamar', 20)->nullable();
            $table->string('kd_nama', 150);
            $table->string('kd_hubungan', 30);
            $table->string('kd_hp', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penghunis');
    }
};
