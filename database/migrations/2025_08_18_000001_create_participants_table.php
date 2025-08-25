<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('mentors')->onDelete('cascade');
            $table->enum('type', ['Mahasiswa','Siswa'])->default('Mahasiswa'); // ✅ Kolom sudah benar
            $table->string('name', 120);
            $table->string('email')->unique();
            $table->enum('gender', ['Laki-laki','Perempuan']);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('school_or_university');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
