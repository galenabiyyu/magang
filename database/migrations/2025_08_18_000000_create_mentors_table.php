<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('mentors')) {
            Schema::create('mentors', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('email')->unique();
                $table->string('photo_path')->nullable(); // disimpan di storage/app/public/mentors
                $table->enum('bidang', [
                    'Teknologi Informasi dan Komunikasi',
                    'Aplikasi dan Informatika',
                    'Statistik',
                    'Sekretariat',
                    'Informasi dan Komunikasi Publik',
                    'Penjabat Pengelola Informasi dan Dokumentasi',
                ])->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mentors');
    }
};
