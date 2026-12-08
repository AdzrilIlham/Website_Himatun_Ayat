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
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('nomor')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('badge_text', 100)->default('Resmi Terverifikasi');
            $table->string('badge_variant', 20)->default('success');
            $table->string('icon', 30)->default('notary');
            $table->string('footer_text')->nullable();
            $table->string('sertifikat_path')->nullable();
            $table->json('sertifikat_cloudinary')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
