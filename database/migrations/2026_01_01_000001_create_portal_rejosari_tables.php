<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('image');
            $table->string('release_date');
            $table->boolean('is_featured')->default(false);
            $table->string('tag')->default('UMUM');
            $table->timestamps();
        });

        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->longText('content');
            $table->string('image');
            $table->string('published_date');
            $table->string('category');
            $table->string('author')->default('Admin Desa');
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });

        Schema::create('pejabats', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('position');
            $table->string('type')->default('Staf'); // Pimpinan, Kasi / Kaur, Kepala Dusun, Staf
            $table->string('image');
            $table->string('contact')->nullable();
            $table->string('email')->nullable();
            $table->text('profile');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('date');
            $table->string('time');
            $table->string('location');
            $table->text('description');
            $table->string('organizer');
            $table->string('status')->default('Akan Datang'); // Akan Datang, Sedang Berlangsung, Selesai
            $table->timestamps();
        });

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('image');
            $table->string('category'); // Fasilitas, Pariwisata, Kegiatan, UMKM, Budaya, Kesehatan
            $table->string('date');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('pelapaks', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('phone');
            $table->string('address');
            $table->string('avatar');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('pelapak_id')->constrained('pelapaks')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('price');
            $table->string('unit');
            $table->boolean('is_available')->default(true);
            $table->text('description');
            $table->string('image');
            $table->string('category');
            $table->timestamps();
        });

        Schema::create('saran_masukans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Warga Desa');
            $table->string('email');
            $table->string('category')->default('Saran'); // Aspirasi, Kritik, Saran, Aduan
            $table->text('message');
            $table->string('status')->default('Diterima'); // Diterima, Diproses, Selesai
            $table->string('submitted_date')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamps();
        });

        Schema::create('monografis', function (Blueprint $table) {
            $table->id();
            $table->string('section')->unique(); // kependudukan, sosial_ekonomi, sarana_prasarana
            $table->json('data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monografis');
        Schema::dropIfExists('newsletters');
        Schema::dropIfExists('saran_masukans');
        Schema::dropIfExists('products');
        Schema::dropIfExists('pelapaks');
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('kegiatans');
        Schema::dropIfExists('pejabats');
        Schema::dropIfExists('beritas');
        Schema::dropIfExists('banners');
    }
};
