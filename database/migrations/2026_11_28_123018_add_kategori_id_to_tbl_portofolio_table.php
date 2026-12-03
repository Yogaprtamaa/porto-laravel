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
        Schema::table('tbl_portofolio', function (Blueprint $table): void {
            $table->unsignedInteger('kategori_id')->nullable()->after('id_portofolio');
            $table->foreign('kategori_id')
                ->references('id_kategori')
                ->on('tbl_kategori')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_portofolio', function (Blueprint $table): void {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};
