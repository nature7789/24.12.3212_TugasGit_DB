<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Cek apakah kolom 'google_id' sudah ada. Jika belum, baru tambahkan.
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->after('email');
            }

            // 2. Pastikan kolom 'role' ada (untuk menyimpan data 'admin' dari SSO)
            // Jika di database kamu belum punya kolom role, kode ini akan membuatnya.
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }

            // 3. Ubah kolom 'password' menjadi boleh kosong (nullable)
            // Ini dilakukan agar akun yang login lewat Google tidak perlu password.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom saat migrasi dibatalkan (rollback)
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropColumn('google_id');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            
            // Kembalikan password menjadi wajib diisi (not null)
            $table->string('password')->nullable(false)->change();
        });
    }
};