<?php

namespace Tests\Feature;

use App\Models\Gudang;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoDanPesananTest extends TestCase
{
    private $produk = ['nama_laptop' => 'Laptop Uji', 'harga' => 1500000, 'stok' => 3, 'spesifikasi' => 'RAM 8 GB'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'uji', 'database.connections.uji' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        foreach (['2014_10_12_000000_create_users_table', '2026_11_10_053841_create_gudangs_table',
                  '2026_12_08_135539_create_pesanans_table'] as $migration) {
            (require database_path("migrations/$migration.php"))->up();
        }
        Storage::fake('local');
    }

    private function akun($role, $id = 1)
    {
        $user = new User(['name' => 'Uji', 'role' => $role]);
        $user->id = $id;

        return $user;
    }

    public function test_foto_produk_bisa_diunggah_diganti_dan_dihapus()
    {
        $this->actingAs($this->akun('admin_gudang'));
        $jpg = file_get_contents(public_path('images/laptops/acer-swift-go-14-oled.jpg'));
        $this->post('/gudang', $this->produk + ['gambar' => UploadedFile::fake()->createWithContent('uji.jpg', $jpg)])
            ->assertSessionHasNoErrors()->assertRedirect('/gudang');
        $item = Gudang::firstOrFail();
        $this->assertFileExists($item->lokasiFoto());
        $this->get('/gudang')->assertOk()->assertSee('multipart/form-data')->assertSee($item->gambar_url);
        $this->get('/')->assertOk()->assertSee($item->gambar_url);
        $this->get($item->gambar_url)->assertOk()->assertHeader('Content-Type', 'image/jpeg');

        $baru = ['nama_laptop' => 'Nama Baru'] + $this->produk;
        $this->put("/gudang/$item->id", $baru)->assertSessionHasNoErrors();
        $this->assertSame($jpg, file_get_contents($item->fresh()->lokasiFoto()));

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $this->put("/gudang/$item->id", $baru + ['gambar' => UploadedFile::fake()->createWithContent('baru.png', $png)])
            ->assertSessionHasNoErrors();
        $this->assertSame($png, file_get_contents($item->lokasiFoto()));
        $this->delete("/gudang/$item->id")->assertRedirect('/gudang');
        $this->assertFileDoesNotExist($item->lokasiFoto());
    }

    public function test_foto_tidak_valid_ditolak_dan_foto_opsional()
    {
        $this->actingAs($this->akun('bos'));
        foreach ([UploadedFile::fake()->createWithContent('palsu.jpg', 'bukan foto'),
                  UploadedFile::fake()->create('besar.jpg', 2049, 'image/jpeg')] as $file) {
            $this->post('/gudang', $this->produk + ['gambar' => $file])->assertSessionHasErrors('gambar');
        }
        $this->assertDatabaseCount('gudangs', 0);
        $this->post('/gudang', $this->produk)->assertSessionHasNoErrors();
        $this->assertStringEndsWith('default.svg', Gudang::firstOrFail()->gambar_url);
    }

    public function test_status_hanya_untuk_pemilik_dan_mengikuti_pengiriman()
    {
        $this->getJson('/pesanan-saya/status')->assertUnauthorized();
        $this->actingAs($this->akun('kasir'))->getJson('/pesanan-saya/status')->assertForbidden();
        $this->actingAs($this->akun('pelanggan'));
        $this->get('/pesanan-saya')->assertOk()->assertSee('Belum ada pesanan');
        $barang = Gudang::create($this->produk);
        $detail = ['gudang_id' => $barang->id, 'jumlah' => 1, 'ekspedisi' => 'JNE Reguler',
            'total_harga' => 1528000, 'alamat' => 'Alamat contoh', 'metode_pembayaran' => 'COD',
            'status' => 'Pesanan Dikonfirmasi'];
        $milik = Pesanan::create(['kode_pesanan' => 'ORD-1', 'user_id' => 1] + $detail);
        Pesanan::create(['kode_pesanan' => 'ORD-2', 'user_id' => 2] + $detail);
        $this->get('/pesanan-saya')->assertOk()->assertSee('ORD-1')->assertDontSee('ORD-2')->assertSee('Batalkan Pesanan');
        foreach (array_keys(Pesanan::TAHAP) as $status) {
            $milik->update(['status' => $status]);
            $this->getJson('/pesanan-saya/status')->assertOk()->assertExactJson([$milik->id => $status]);
        }
        $this->get('/pesanan-saya')->assertOk()->assertDontSee('Batalkan Pesanan');
        $this->post("/pesanan-saya/$milik->id/batal")->assertSessionHasErrors('status');
        $this->assertSame(3, $barang->fresh()->stok);
    }
}
