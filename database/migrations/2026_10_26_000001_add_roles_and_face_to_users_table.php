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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('staff')->after('email'); // 'owner', 'finance', 'staff'
            $table->string('phone_number')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone_number');
            $table->longText('face_descriptor')->nullable()->after('avatar'); // JSON/128-float embedding wajah
            $table->boolean('is_active')->default(true)->after('face_descriptor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone_number', 'avatar', 'face_descriptor', 'is_active']);
        });
    }
};
