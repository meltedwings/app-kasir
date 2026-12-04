<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ensure role & status columns exist on users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique();
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['owner', 'kasir'])->default('kasir');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        // 2. Kategori barang (cat, semen, besi, pipa, dll)
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 3. Master barang
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sku', 40)->unique();
            $table->string('nama');
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('satuan', 30);
            $table->unsignedBigInteger('harga_jual');
            $table->unsignedBigInteger('harga_beli'); // Rahasia Owner
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_min')->default(5);
            $table->timestamps();

            $table->index('kategori_id', 'idx_barang_kategori');
        });

        // 4. Pelanggan (tukang & kontraktor langganan)
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp', 30);
            $table->enum('tipe', ['Tukang', 'Kontraktor', 'Umum'])->default('Tukang');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // 5. Supplier
        Schema::create('supplier', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kontak_person')->nullable();
            $table->string('no_hp', 30);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // 6. Header Transaksi Penjualan (Nota Jual)
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 40)->unique();
            $table->dateTime('tanggal');
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggan')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('metode_bayar', ['Tunai', 'Transfer', 'QRIS', 'Tempo'])->default('Tunai');
            $table->unsignedBigInteger('total_jual');
            $table->unsignedBigInteger('total_modal'); // Snapshot HPP saat transaksi
            $table->bigInteger('laba_kotor');          // total_jual - total_modal
            $table->unsignedBigInteger('bayar');
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('tanggal', 'idx_penjualan_tanggal');
        });

        // 7. Detail Item Penjualan
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualan')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('harga_jual_satuan');
            $table->unsignedBigInteger('harga_beli_satuan');
            $table->unsignedBigInteger('subtotal_jual');
            $table->unsignedBigInteger('subtotal_modal');
        });

        // 8. Header Transaksi Pembelian (Barang Masuk dari Supplier)
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id();
            $table->string('no_faktur', 40)->unique();
            $table->dateTime('tanggal');
            $table->foreignId('supplier_id')->constrained('supplier')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedBigInteger('total_beli');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('tanggal', 'idx_pembelian_tanggal');
        });

        // 9. Detail Item Pembelian
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembelian_id')->constrained('pembelian')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('harga_beli_satuan');
            $table->unsignedBigInteger('subtotal_beli');
        });

        // 10. Kartu Stok (Audit Trail Mutasi Otomatis)
        Schema::create('kartu_stok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('tipe', ['MASUK', 'KELUAR', 'PENYESUAIAN']);
            $table->integer('qty_perubahan');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->string('referensi_tipe', 30); // PENJUALAN, PEMBELIAN, STOK_AWAL, OPNAME
            $table->unsignedBigInteger('referensi_id');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->index(['barang_id', 'created_at'], 'idx_kartu_stok_barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_stok');
        Schema::dropIfExists('detail_pembelian');
        Schema::dropIfExists('pembelian');
        Schema::dropIfExists('detail_penjualan');
        Schema::dropIfExists('penjualan');
        Schema::dropIfExists('supplier');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
    }
};
