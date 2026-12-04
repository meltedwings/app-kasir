<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPembelian;
use App\Models\DetailPenjualan;
use App\Models\KartuStok;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::count() > 0) {
            return;
        }

        DB::transaction(function () {
            $owner = User::create([
                'name'      => 'Pak Hendra (Owner)',
                'username'  => 'owner',
                'email'     => 'owner@karyamandiri.local',
                'password'  => Hash::make('owner123'),
                'role'      => 'owner',
                'is_active' => true,
            ]);

            $kasir = User::create([
                'name'      => 'Mbak Sari (Admin Kasir)',
                'username'  => 'kasir',
                'email'     => 'kasir@karyamandiri.local',
                'password'  => Hash::make('kasir123'),
                'role'      => 'kasir',
                'is_active' => true,
            ]);

            $katSemen = Kategori::create(['nama' => 'Semen & Mortar', 'deskripsi' => 'Semen zak, mortar perekat, plesteran instan']);
            $katCat = Kategori::create(['nama' => 'Cat & Pelapis', 'deskripsi' => 'Cat tembok interior/eksterior, cat kayu & besi, kuas']);
            $katBesi = Kategori::create(['nama' => 'Besi & Baja', 'deskripsi' => 'Besi beton, hollow galvanis, siku, kawat bendrat']);
            $katPipa = Kategori::create(['nama' => 'Pipa & Sanitasi', 'deskripsi' => 'Pipa PVC, sambungan knee/tee, kran air, lem pipa']);
            $katKeramik = Kategori::create(['nama' => 'Keramik & Granit', 'deskripsi' => 'Keramik lantai, keramik dinding, granit tile']);
            $katAlat = Kategori::create(['nama' => 'Alat & Pengencang', 'deskripsi' => 'Paku, sekrup, palu, sekop, meteran tukang']);

            $items = [
                ['SMN-001', 'Semen Portland 50kg (Dummy)', $katSemen->id, 'sak', 65000, 56000, 120, 25],
                ['SMN-002', 'Mortar Perekat Bata Ringan 40kg', $katSemen->id, 'sak', 88000, 74000, 42, 15],
                ['CAT-001', 'Cat Tembok Interior Putih 5kg', $katCat->id, 'kaleng', 145000, 118000, 34, 8],
                ['CAT-002', 'Cat Kayu & Besi Gloss 1kg', $katCat->id, 'kaleng', 72000, 57000, 19, 6],
                ['CAT-003', 'Thinner A Spesial 1 Liter', $katCat->id, 'kaleng', 36000, 27500, 4, 10],
                ['BSI-001', 'Besi Beton Polos 10mm (12m)', $katBesi->id, 'batang', 82000, 69000, 85, 20],
                ['BSI-002', 'Besi Hollow Galvanis 4x4 (6m)', $katBesi->id, 'batang', 115000, 96000, 38, 10],
                ['BSI-003', 'Kawat Bendrat Ikat Bangunan', $katBesi->id, 'kg', 24000, 18500, 45, 10],
                ['PIP-001', 'Pipa PVC Tipe AW 3/4" (4m)', $katPipa->id, 'batang', 38000, 29500, 64, 15],
                ['PIP-002', 'Pipa PVC Tipe D 3" (4m)', $katPipa->id, 'batang', 92000, 75000, 27, 10],
                ['PIP-003', 'Kran Air Kuningan 1/2"', $katPipa->id, 'pcs', 48000, 35000, 5, 8],
                ['KRM-001', 'Keramik Lantai 40x40 Motif Polos', $katKeramik->id, 'dus', 68000, 54000, 52, 12],
                ['ALT-001', 'Paku Beton Hitam 5cm', $katAlat->id, 'kg', 28000, 21000, 30, 8],
                ['ALT-002', 'Sekop Pasir Gagang Kayu', $katAlat->id, 'pcs', 78000, 59000, 14, 5],
            ];

            $barangMap = [];
            foreach ($items as [$sku, $nama, $katId, $satuan, $hj, $hb, $stok, $stokMin]) {
                $barangMap[$sku] = Barang::create([
                    'kode_sku'    => $sku,
                    'nama'        => $nama,
                    'kategori_id' => $katId,
                    'satuan'      => $satuan,
                    'harga_jual'  => $hj,
                    'harga_beli'  => $hb,
                    'stok'        => $stok,
                    'stok_min'    => $stokMin,
                ]);
            }

            $pel1 = Pelanggan::create(['nama' => 'Pak Agus (Mandor Proyek)', 'no_hp' => '081234567890', 'tipe' => 'Tukang', 'alamat' => 'Jl. Kenanga No. 14']);
            $pel2 = Pelanggan::create(['nama' => 'CV. Bangun Sejahtera', 'no_hp' => '081398765432', 'tipe' => 'Kontraktor', 'alamat' => 'Komplek Ruko Niaga Blok B4']);
            $pel3 = Pelanggan::create(['nama' => 'Mas Budi (Tukang Cat)', 'no_hp' => '085711223344', 'tipe' => 'Tukang', 'alamat' => 'Perum Griya Asri Tahap 2']);
            Pelanggan::create(['nama' => 'PT. Graha Karya Konstruksi', 'no_hp' => '081122334455', 'tipe' => 'Kontraktor', 'alamat' => 'Jl. Raya Industri KM 8']);
            Pelanggan::create(['nama' => 'Pembeli Umum / Walk-in', 'no_hp' => '-', 'tipe' => 'Umum', 'alamat' => '-']);

            $sup1 = Supplier::create(['nama' => 'PT. Semen Nusantara Abadi', 'kontak_person' => 'Bpk. Rudi', 'no_hp' => '081200001111', 'alamat' => 'Kawasan Gudang Timur']);
            Supplier::create(['nama' => 'UD. Warna Indah Paint', 'kontak_person' => 'Ibu Ratna', 'no_hp' => '081200002222', 'alamat' => 'Jl. Ahmad Yani No. 88']);
            $sup3 = Supplier::create(['nama' => 'CV. Baja Jaya Sentosa', 'kontak_person' => 'Bpk. Darmawan', 'no_hp' => '081200003333', 'alamat' => 'Jl. Pelabuhan Baru No. 5']);
            Supplier::create(['nama' => 'PT. Tirta Pipa Utama', 'kontak_person' => 'Mas Andre', 'no_hp' => '081200004444', 'alamat' => 'Kawasan Pergudangan Barat']);

            // Seed 2 incoming purchases
            $tPb1 = now()->subDays(3);
            $pb1 = Pembelian::create([
                'no_faktur'   => 'PB-' . $tPb1->format('Ymd') . '-0001',
                'tanggal'     => $tPb1,
                'supplier_id' => $sup1->id,
                'user_id'     => $owner->id,
                'total_beli'  => 2800000,
                'catatan'     => 'Kulakan rutin semen awal minggu',
            ]);
            DetailPembelian::create([
                'pembelian_id'      => $pb1->id,
                'barang_id'         => $barangMap['SMN-001']->id,
                'qty'               => 50,
                'harga_beli_satuan' => 56000,
                'subtotal_beli'     => 2800000,
            ]);
            $ks = KartuStok::create([
                'barang_id'      => $barangMap['SMN-001']->id,
                'user_id'        => $owner->id,
                'tipe'           => 'MASUK',
                'qty_perubahan'  => 50,
                'stok_sebelum'   => 70,
                'stok_sesudah'   => 120,
                'referensi_tipe' => 'PEMBELIAN',
                'referensi_id'   => $pb1->id,
                'keterangan'     => "Faktur {$pb1->no_faktur}",
            ]);
            $ks->created_at = $tPb1;
            $ks->save();

            $tPb2 = now()->subDays(2);
            $pb2 = Pembelian::create([
                'no_faktur'   => 'PB-' . $tPb2->format('Ymd') . '-0002',
                'tanggal'     => $tPb2,
                'supplier_id' => $sup3->id,
                'user_id'     => $kasir->id,
                'total_beli'  => 1380000,
                'catatan'     => 'Pengiriman besi beton 10mm',
            ]);
            DetailPembelian::create([
                'pembelian_id'      => $pb2->id,
                'barang_id'         => $barangMap['BSI-001']->id,
                'qty'               => 20,
                'harga_beli_satuan' => 69000,
                'subtotal_beli'     => 1380000,
            ]);
            $ks2 = KartuStok::create([
                'barang_id'      => $barangMap['BSI-001']->id,
                'user_id'        => $kasir->id,
                'tipe'           => 'MASUK',
                'qty_perubahan'  => 20,
                'stok_sebelum'   => 65,
                'stok_sesudah'   => 85,
                'referensi_tipe' => 'PEMBELIAN',
                'referensi_id'   => $pb2->id,
                'keterangan'     => "Faktur {$pb2->no_faktur}",
            ]);
            $ks2->created_at = $tPb2;
            $ks2->save();

            // Seed 4 historical sales
            $this->seedSale($pel1->id, $kasir->id, 'Tunai', 1100000, 'Proyek renovasi Jl. Melati', now()->subDays(2), '0001', [
                [$barangMap['SMN-001'], 10, 130, 120],
                [$barangMap['BSI-001'], 5, 90, 85],
            ]);

            $this->seedSale($pel3->id, $kasir->id, 'Transfer', null, 'Pengecatan rumah Blok C', now()->subDay(), '0002', [
                [$barangMap['CAT-001'], 4, 38, 34],
                [$barangMap['CAT-002'], 3, 22, 19],
            ]);

            $this->seedSale($pel2->id, $kasir->id, 'Transfer', null, 'Pesanan CV. Bangun Sejahtera', now()->subHours(3), '0003', [
                [$barangMap['KRM-001'], 12, 64, 52],
                [$barangMap['PIP-001'], 8, 72, 64],
            ]);

            $this->seedSale($pel1->id, $owner->id, 'Tunai', 500000, '', now()->subHour(), '0004', [
                [$barangMap['SMN-001'], 6, 126, 120],
                [$barangMap['ALT-001'], 2, 32, 30],
            ]);
        });
    }

    private function seedSale(
        ?int $pelangganId,
        int $userId,
        string $metode,
        ?int $bayarOverride,
        string $catatan,
        \Illuminate\Support\Carbon $tanggal,
        string $suffix,
        array $lines
    ): void {
        $totalJual = 0;
        $totalModal = 0;
        foreach ($lines as [$barang, $qty]) {
            $totalJual += $barang->harga_jual * $qty;
            $totalModal += $barang->harga_beli * $qty;
        }
        $bayar = $bayarOverride ?? $totalJual;
        $noNota = 'NJ-' . $tanggal->format('Ymd') . '-' . $suffix;

        $pj = Penjualan::create([
            'no_nota'      => $noNota,
            'tanggal'      => $tanggal,
            'pelanggan_id' => $pelangganId,
            'user_id'      => $userId,
            'metode_bayar' => $metode,
            'total_jual'   => $totalJual,
            'total_modal'  => $totalModal,
            'laba_kotor'   => $totalJual - $totalModal,
            'bayar'        => $bayar,
            'kembalian'    => max(0, $bayar - $totalJual),
            'catatan'      => $catatan,
        ]);

        foreach ($lines as [$barang, $qty, $stokSebelum, $stokSesudah]) {
            DetailPenjualan::create([
                'penjualan_id'      => $pj->id,
                'barang_id'         => $barang->id,
                'qty'               => $qty,
                'harga_jual_satuan' => $barang->harga_jual,
                'harga_beli_satuan' => $barang->harga_beli,
                'subtotal_jual'     => $barang->harga_jual * $qty,
                'subtotal_modal'    => $barang->harga_beli * $qty,
            ]);

            $ks = KartuStok::create([
                'barang_id'      => $barang->id,
                'user_id'        => $userId,
                'tipe'           => 'KELUAR',
                'qty_perubahan'  => -$qty,
                'stok_sebelum'   => $stokSebelum,
                'stok_sesudah'   => $stokSesudah,
                'referensi_tipe' => 'PENJUALAN',
                'referensi_id'   => $pj->id,
                'keterangan'     => "Nota {$noNota}",
            ]);
            $ks->created_at = $tanggal;
            $ks->save();
        }
    }
}
