<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KartuStok;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardwareStoreTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $kasir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->owner = User::where('username', 'owner')->firstOrFail();
        $this->kasir = User::where('username', 'kasir')->firstOrFail();
    }

    public function test_login_and_inactive_user_protection(): void
    {
        $this->get('/login')->assertOk()->assertSee('TB. Karya Mandiri');

        $this->post('/login', [
            'username' => 'owner',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('username');

        $this->post('/login', [
            'username' => 'owner',
            'password' => 'owner123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->owner);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->kasir->update(['is_active' => false]);
        $this->post('/login', [
            'username' => 'kasir',
            'password' => 'kasir123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_kasir_cannot_access_owner_routes_or_see_cost_profit_data(): void
    {
        $this->actingAs($this->kasir);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Laba Kotor Hari Ini')
            ->assertDontSee('Estimasi Nilai Aset Gudang');

        $this->get(route('kasir.index'))->assertOk()->assertSee('Semen Portland 50kg');
        $this->get(route('penjualan.index'))
            ->assertOk()
            ->assertDontSee('<th class="text-right font-medium px-4 py-3">Modal</th>', false)
            ->assertDontSee('Rp 905.000');
        $this->get(route('pembelian.index'))->assertOk()->assertDontSee('Harga Beli Satuan');
        $this->get(route('stok.index'))->assertOk()->assertDontSee('Margin/Unit');
        $this->get(route('mitra.index'))->assertOk();

        // Owner-only endpoints return 403
        $this->get(route('laporan.index'))->assertForbidden();
        $this->get(route('akun.index'))->assertForbidden();
        $this->post(route('barang.store'), [])->assertForbidden();
        $this->post(route('kategori.store'), [])->assertForbidden();
        $this->post(route('supplier.store'), [])->assertForbidden();
    }

    public function test_owner_can_access_all_pages_including_profit_report_and_accounts(): void
    {
        $this->actingAs($this->owner);

        $this->get(route('dashboard'))->assertOk()->assertSee('Laba Kotor Hari Ini');
        $this->get(route('laporan.index'))->assertOk()->assertSee('Laporan Laba & Margin');
        $this->get(route('akun.index'))->assertOk()->assertSee('Manajemen Akun');
        $this->get(route('akun.index', ['tab' => 'skema']))->assertOk()->assertSee('Arsitektur 10 Tabel Relasional');
    }

    public function test_atomic_penjualan_deducts_stock_creates_kartu_stok_and_hides_profit_for_kasir(): void
    {
        $barang = Barang::where('kode_sku', 'SMN-001')->firstOrFail();
        $initialStok = $barang->stok;
        $pelanggan = Pelanggan::firstOrFail();

        $res = $this->actingAs($this->kasir)->postJson(route('penjualan.store'), [
            'pelanggan_id' => $pelanggan->id,
            'metode_bayar' => 'Tunai',
            'bayar'        => 200000,
            'catatan'      => 'Tes kasir',
            'items'        => [
                ['barang_id' => $barang->id, 'qty' => 2],
            ],
        ]);

        $res->assertCreated()
            ->assertJsonPath('data.total_jual', $barang->harga_jual * 2)
            ->assertJsonPath('data.kembalian', 200000 - ($barang->harga_jual * 2))
            ->assertJsonMissingPath('data.total_modal')
            ->assertJsonMissingPath('data.laba_kotor')
            ->assertJsonMissingPath('data.items.0.harga_beli_satuan');

        $barang->refresh();
        $this->assertSame($initialStok - 2, $barang->stok);

        $notaId = $res->json('data.id');
        $this->assertDatabaseHas('kartu_stok', [
            'barang_id'      => $barang->id,
            'tipe'           => 'KELUAR',
            'qty_perubahan'  => -2,
            'stok_sebelum'   => $initialStok,
            'stok_sesudah'   => $initialStok - 2,
            'referensi_tipe' => 'PENJUALAN',
            'referensi_id'   => $notaId,
        ]);

        // Nota detail page hides laba_kotor for kasir, shows for owner
        $nota = Penjualan::findOrFail($notaId);
        $this->actingAs($this->kasir)->get(route('penjualan.show', $nota))
            ->assertOk()
            ->assertDontSee('Estimasi Laba Kotor');
        $this->actingAs($this->owner)->get(route('penjualan.show', $nota))
            ->assertOk()
            ->assertSee('Estimasi Laba Kotor');
    }

    public function test_penjualan_rejects_insufficient_stock_without_partial_changes(): void
    {
        $barang = Barang::where('kode_sku', 'CAT-003')->firstOrFail();
        $initialStok = $barang->stok;
        $countBefore = Penjualan::count();

        $this->actingAs($this->kasir)->postJson(route('penjualan.store'), [
            'metode_bayar' => 'Tunai',
            'bayar'        => 99999999,
            'items'        => [
                ['barang_id' => $barang->id, 'qty' => $initialStok + 5],
            ],
        ])->assertStatus(422);

        $this->assertSame($initialStok, $barang->fresh()->stok);
        $this->assertSame($countBefore, Penjualan::count());
    }

    public function test_pembelian_kasir_cannot_override_harga_beli_while_owner_can(): void
    {
        $barang = Barang::where('kode_sku', 'SMN-002')->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $originalCost = $barang->harga_beli;
        $originalStok = $barang->stok;

        // Kasir attempts to pass harga_beli_satuan & update_harga_beli -> must be ignored
        $this->actingAs($this->kasir)->post(route('pembelian.store'), [
            'supplier_id'       => $supplier->id,
            'update_harga_beli' => true,
            'items'             => [
                ['barang_id' => $barang->id, 'qty' => 5, 'harga_beli_satuan' => 1],
            ],
        ])->assertRedirect(route('pembelian.index'));

        $barang->refresh();
        $this->assertSame($originalStok + 5, $barang->stok);
        $this->assertSame($originalCost, $barang->harga_beli);

        // Owner updates harga_beli
        $this->actingAs($this->owner)->post(route('pembelian.store'), [
            'supplier_id'       => $supplier->id,
            'update_harga_beli' => true,
            'items'             => [
                ['barang_id' => $barang->id, 'qty' => 10, 'harga_beli_satuan' => 76000],
            ],
        ])->assertRedirect(route('pembelian.index'));

        $barang->refresh();
        $this->assertSame($originalStok + 15, $barang->stok);
        $this->assertSame(76000, $barang->harga_beli);
    }

    public function test_owner_crud_barang_kategori_and_user_management(): void
    {
        $this->actingAs($this->owner);
        $kat = Kategori::firstOrFail();

        $this->post(route('barang.store'), [
            'kode_sku'    => 'TST-001',
            'nama'        => 'Palu Besi Uji',
            'kategori_id' => $kat->id,
            'satuan'      => 'pcs',
            'harga_beli'  => 25000,
            'harga_jual'  => 35000,
            'stok'        => 12,
            'stok_min'    => 3,
        ])->assertRedirect(route('stok.index'));

        $created = Barang::where('kode_sku', 'TST-001')->firstOrFail();
        $this->assertSame(12, $created->stok);
        $this->assertSame(1, KartuStok::where('barang_id', $created->id)->where('referensi_tipe', 'STOK_AWAL')->count());

        $this->getJson(route('barang.kartu-stok', $created))
            ->assertOk()
            ->assertJsonPath('data.0.referensi_tipe', 'STOK_AWAL');

        // Cannot deactivate own account
        $this->patch(route('akun.toggle', $this->owner))
            ->assertRedirect(route('akun.index'))
            ->assertSessionHasErrors('akun');
        $this->assertTrue($this->owner->fresh()->is_active);

        // Create new kasir account
        $this->post(route('akun.store'), [
            'name'     => 'Kasir Baru',
            'username' => 'kasir2',
            'password' => 'rahasia123',
            'role'     => 'kasir',
        ])->assertRedirect(route('akun.index'));
        $this->assertDatabaseHas('users', ['username' => 'kasir2', 'role' => 'kasir']);
    }
}
