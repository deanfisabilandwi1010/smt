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
        Schema::create('download_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_id')->unique();
            $table->string('filename')->nullable();
            $table->string('status')->default('pending'); // pending, processing, completed, failed
            $table->integer('total_pegawai')->default(0);
            $table->integer('processed_pegawai')->default(0);
            $table->integer('total_files')->default(0);
            $table->integer('missing_files')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_jobs');
    }
};
