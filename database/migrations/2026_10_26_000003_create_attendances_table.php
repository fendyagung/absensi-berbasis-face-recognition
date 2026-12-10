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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            
            // Masuk (Check-in)
            $table->time('check_in_time')->nullable();
            $table->string('check_in_photo')->nullable(); // Foto saat scan wajah
            $table->decimal('check_in_lat', 10, 8)->nullable();
            $table->decimal('check_in_lng', 11, 8)->nullable();

            // Pulang (Check-out)
            $table->time('check_out_time')->nullable();
            $table->string('check_out_photo')->nullable();
            $table->decimal('check_out_lat', 10, 8)->nullable();
            $table->decimal('check_out_lng', 11, 8)->nullable();

            // Status Presensi
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->float('face_matched_score')->nullable(); // Skor kemiripan wajah (Face Recognition AI)
            $table->boolean('is_location_valid')->default(true); // Validasi radius geofence
            $table->text('notes')->nullable();

            $table->timestamps();

            // 1 user hanya punya 1 record absensi per tanggal
            $table->unique(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
