
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan kolom harga_sewa
     * pada tabel contracts.
     */
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('harga_sewa', 12, 2)
                ->nullable()
                ->after('end_date');
        });

        /*
         * Mengisi harga_sewa untuk kontrak lama
         * berdasarkan harga kamar yang tersedia sekarang.
         *
         * Catatan:
         * Ini bukan harga historis apabila harga kamar
         * pernah diubah sebelumnya.
         */
        DB::statement("
            UPDATE contracts
            INNER JOIN rooms
                ON contracts.room_id = rooms.id
            SET contracts.harga_sewa = rooms.harga
            WHERE contracts.harga_sewa IS NULL
        ");
    }

    /**
     * Membatalkan perubahan migration.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('harga_sewa');
        });
    }
};
