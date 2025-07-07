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
        Schema::create('t_coba', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->integer('umur');
            $table->date('tanggal_lahir');
            $table->boolean('is_aktif');
            $table->float('tinggi_badan');
            $table->double('berat_badan', 5, 2);
            $table->char('jenis_kelamin', 1);
            $table->text('alamat');
            $table->time('jam_masuk');
            $table->timestamp('created_on')->nullable();
            $table->bigInteger('penghasilan');
            $table->uuid('kode_unik');
            $table->enum('status', ['aktif', 'nonaktif']);
            $table->json('riwayat');
            $table->binary('foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_coba');
    }
};
