
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus kolom bawaan Laravel jika memang tersedia
        foreach ([
            'name',
            'email_verified_at',
            'password',
            'remember_token'
        ] as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        // Tambahkan kolom hanya jika belum tersedia
        if (!Schema::hasColumn('users', 'nama')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nama', 100)->after('id');
            });
        }

        if (!Schema::hasColumn('users', 'password_hash')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('password_hash', 255)->after('email');
            });
        }

        if (!Schema::hasColumn('users', 'no_hp')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('no_hp', 20)
                    ->nullable()
                    ->after('password_hash');
            });
        }

        if (!Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('status', [
                    'aktif',
                    'nonaktif',
                    'pending'
                ])->default('aktif')->after('no_hp');
            });
        }
    }

    public function down(): void
    {
        // Tidak melakukan rollback otomatis.
    }
};
