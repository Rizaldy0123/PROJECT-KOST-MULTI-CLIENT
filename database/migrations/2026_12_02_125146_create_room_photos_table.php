<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('photo_path');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        // Pastikan kolom lantai & fasilitas tersedia di tabel rooms jika belum ada
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'lantai')) {
                $table->integer('lantai')->default(1)->after('nomor_kamar');
            }
            if (!Schema::hasColumn('rooms', 'fasilitas')) {
                $table->text('fasilitas')->nullable()->after('harga');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_photos');
    }
};