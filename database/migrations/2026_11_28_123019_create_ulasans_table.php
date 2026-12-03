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
        Schema::create('tbl_ulasan', function (Blueprint $table): void {
            $table->increments('id_ulasan');
            $table->unsignedInteger('portofolio_id');
            $table->foreign('portofolio_id')
                ->references('id_portofolio')
                ->on('tbl_portofolio')
                ->cascadeOnDelete();
            $table->string('nama_pengulas', 100);
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_ulasan');
    }
};
