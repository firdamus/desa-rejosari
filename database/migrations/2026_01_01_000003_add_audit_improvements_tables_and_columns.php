<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            if (! Schema::hasColumn('banners', 'content')) {
                $table->longText('content')->nullable()->after('description');
            }
        });

        Schema::table('pejabats', function (Blueprint $table) {
            if (! Schema::hasColumn('pejabats', 'period')) {
                $table->string('period', 100)->nullable()->after('position');
            }
            if (! Schema::hasColumn('pejabats', 'quote')) {
                $table->text('quote')->nullable()->after('profile');
            }
        });

        Schema::table('saran_masukans', function (Blueprint $table) {
            if (! Schema::hasColumn('saran_masukans', 'response')) {
                $table->text('response')->nullable()->after('status');
            }
            if (! Schema::hasColumn('saran_masukans', 'responded_at')) {
                $table->timestamp('responded_at')->nullable()->after('response');
            }
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->default('INFO DESA');
            $table->string('title');
            $table->text('subtitle');
            $table->string('image');
            $table->string('link_url')->default('/berita');
            $table->string('link_label')->default('Baca Selengkapnya');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('surat_requests', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 32)->unique();
            $table->string('jenis_surat');
            $table->string('nama_pemohon');
            $table->string('nik', 20);
            $table->string('no_hp', 30);
            $table->string('dusun', 50);
            $table->string('alamat');
            $table->text('keperluan');
            $table->text('keterangan')->nullable();
            $table->string('status')->default('Diajukan');
            $table->string('nomor_surat')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });

        Schema::create('apbdes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->string('kategori'); // Pendapatan, Belanja, Pembiayaan
            $table->string('uraian');
            $table->unsignedBigInteger('anggaran')->default(0);
            $table->unsignedBigInteger('realisasi')->default(0);
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdes');
        Schema::dropIfExists('surat_requests');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('settings');

        Schema::table('saran_masukans', function (Blueprint $table) {
            $table->dropColumn(['response', 'responded_at']);
        });

        Schema::table('pejabats', function (Blueprint $table) {
            $table->dropColumn(['period', 'quote']);
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['content']);
        });
    }
};
