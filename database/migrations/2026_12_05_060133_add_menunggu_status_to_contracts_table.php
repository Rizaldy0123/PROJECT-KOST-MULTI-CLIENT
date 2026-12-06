
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE contracts
            MODIFY status ENUM(
                'menunggu',
                'aktif',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'menunggu'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE contracts
            MODIFY status ENUM(
                'aktif',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'aktif'
        ");
    }
};
