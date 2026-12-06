
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_extensions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnDelete();

            $table->date('tanggal_akhir_lama');
            $table->date('tanggal_akhir_baru');

            $table->unsignedInteger('durasi_tambahan');

            $table->decimal('total_biaya', 12, 2);

            $table->enum('status', [
                'menunggu',
                'menunggu_pembayaran',
                'disetujui',
                'ditolak',
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_extensions');
    }
};
