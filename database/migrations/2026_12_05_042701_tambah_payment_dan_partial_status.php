
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('jenis_pembayaran', 30)
                ->default('pelunasan')
                ->after('jumlah');
        });

        DB::statement("
            ALTER TABLE invoices
            MODIFY status VARCHAR(30)
            NOT NULL DEFAULT 'belum_bayar'
        ");

        DB::statement("
            UPDATE invoices
            SET status = 'belum_bayar'
            WHERE status = 'belum_lunas'
        ");
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('jenis_pembayaran');
        });

        // Status invoice sengaja tidak dikembalikan
        // karena mungkin sudah memiliki data 'sebagian'.
    }
};
