<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Personal details
            $table->date('dob')->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('mobile', 50)->nullable();

            // Address
            $table->string('barangay')->nullable();
            $table->string('street')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();

            // School info
            $table->string('school_name')->nullable();
            $table->string('student_number')->nullable();
            $table->string('year_level')->nullable();
            $table->string('course')->nullable();
            $table->string('school_address')->nullable();

            // Proof of student status
            $table->string('certificate_url')->nullable();

            // Socials (new set used in NewcomerPage1.vue)
            $table->string('facebook')->nullable();
            $table->string('gmail')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'dob', 'gender', 'mobile',
                'barangay', 'street', 'city', 'province',
                'school_name', 'student_number', 'year_level', 'course', 'school_address',
                'certificate_url',
                'facebook', 'gmail', 'instagram', 'twitter',
            ]);
        });
    }
};
