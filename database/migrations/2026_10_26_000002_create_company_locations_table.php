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
        Schema::create('company_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Coffee Carakita Yogyakarta');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->default(-7.79560000); // Titik Pusat Yogyakarta (Default)
            $table->decimal('longitude', 11, 8)->default(110.36950000);
            $table->integer('radius_meters')->default(100); // Radius geofencing absensi (100 meter)
            $table->time('work_start_time')->default('08:00:00'); // Jam masuk kerja
            $table->time('work_end_time')->default('17:00:00'); // Jam pulang kerja
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_locations');
    }
};
