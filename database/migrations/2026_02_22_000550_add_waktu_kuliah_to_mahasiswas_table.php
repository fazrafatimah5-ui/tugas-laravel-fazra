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
    Schema::table('mahasiswas', function (Blueprint $table) {
        // Menggunakan enum agar pilihan hanya bisa Pagi atau Sore
        $table->enum('waktu_kuliah', ['Pagi', 'Sore'])->default('Pagi')->after('jurusan');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            //
        });
    }
};
