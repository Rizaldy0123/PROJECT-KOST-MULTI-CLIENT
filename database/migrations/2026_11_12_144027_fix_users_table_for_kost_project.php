
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'email_verified_at',
                'password',
                'remember_token',
            ]);

            $table->string('nama', 100)->after('id');
            $table->string('password_hash', 255)->after('email');
            $table->string('no_hp', 20)->nullable()->after('password_hash');
            $table->enum('status', ['aktif', 'nonaktif', 'pending'])
                ->default('aktif')->after('no_hp');
        });
    }

    public function down(): void
    {
        // Rollback belum disediakan.
    }
};
