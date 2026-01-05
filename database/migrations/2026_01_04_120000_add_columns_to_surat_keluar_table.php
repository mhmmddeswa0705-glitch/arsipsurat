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
        Schema::table('surat_keluar', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_keluar', 'no_surat')) {
                $table->string('no_surat')->after('id');
            }

            if (!Schema::hasColumn('surat_keluar', 'tujuan')) {
                $table->string('tujuan')->after('no_surat');
            }

            if (!Schema::hasColumn('surat_keluar', 'tanggal_surat')) {
                $table->date('tanggal_surat')->after('tujuan');
            }

            if (!Schema::hasColumn('surat_keluar', 'perihal')) {
                $table->string('perihal')->after('tanggal_surat');
            }

            if (!Schema::hasColumn('surat_keluar', 'file')) {
                $table->string('file')->nullable()->after('perihal');
            }

            if (!Schema::hasColumn('surat_keluar', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('file');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            if (Schema::hasColumn('surat_keluar', 'keterangan')) {
                $table->dropColumn('keterangan');
            }

            if (Schema::hasColumn('surat_keluar', 'file')) {
                $table->dropColumn('file');
            }

            if (Schema::hasColumn('surat_keluar', 'perihal')) {
                $table->dropColumn('perihal');
            }

            if (Schema::hasColumn('surat_keluar', 'tanggal_surat')) {
                $table->dropColumn('tanggal_surat');
            }

            if (Schema::hasColumn('surat_keluar', 'tujuan')) {
                $table->dropColumn('tujuan');
            }

            if (Schema::hasColumn('surat_keluar', 'no_surat')) {
                $table->dropColumn('no_surat');
            }
        });
    }
};