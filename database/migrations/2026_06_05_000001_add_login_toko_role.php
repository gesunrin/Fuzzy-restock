<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('toko')) {
            Schema::create('toko', function (Blueprint $table) {
                $table->id('id_toko');
                $table->string('nama_toko', 100);
                $table->string('kode_toko', 30)->unique();
                $table->string('alamat')->nullable();
                $table->timestamps();
            });
        }

        $defaultTokoId = DB::table('toko')->where('kode_toko', 'PUSAT')->value('id_toko');
        if (!$defaultTokoId) {
            $defaultTokoId = DB::table('toko')->insertGetId([
                'nama_toko' => 'Toko Pusat',
                'kode_toko' => 'PUSAT',
                'alamat' => 'Data awal sistem',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'toko_id')) {
                    $table->foreignId('toko_id')->nullable()->after('id')->constrained('toko', 'id_toko')->nullOnDelete();
                }
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role', 30)->default('pemilik_toko')->after('email');
                }
            });

            DB::table('users')->whereNull('toko_id')->update(['toko_id' => $defaultTokoId]);
        }

        if (Schema::hasTable('barang')) {
            Schema::table('barang', function (Blueprint $table) {
                if (!Schema::hasColumn('barang', 'toko_id')) {
                    $table->foreignId('toko_id')->nullable()->after('id_barang')->constrained('toko', 'id_toko')->nullOnDelete();
                }
            });

            DB::table('barang')->whereNull('toko_id')->update(['toko_id' => $defaultTokoId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('barang') && Schema::hasColumn('barang', 'toko_id')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->dropConstrainedForeignId('toko_id');
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'toko_id')) {
                    $table->dropConstrainedForeignId('toko_id');
                }
                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
            });
        }

        Schema::dropIfExists('toko');
    }
};
