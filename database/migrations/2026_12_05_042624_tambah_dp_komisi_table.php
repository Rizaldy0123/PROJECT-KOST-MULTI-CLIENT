
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->unsignedTinyInteger('persentase_dp')
                ->default(30);

            $table->decimal('persentase_komisi', 5, 2)
                ->default(10);
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'persentase_dp',
                'persentase_komisi',
            ]);
        });
    }
};
