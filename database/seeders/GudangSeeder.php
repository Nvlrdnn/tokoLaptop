<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GudangSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            [
                'nama_laptop' => 'ASUS ROG Strix G16 G614JU',
                'merek'       => 'ASUS',
                'spesifikasi' => 'Intel Core i7-13650HX • RAM 16GB DDR5 • SSD 512GB NVMe • RTX 4050 6GB • Layar 16" FHD+ 165Hz',
                'harga'       => 19499000,
                'stok'        => 5,
            ],
            [
                'nama_laptop' => 'Lenovo LOQ 15IRX9 Gaming',
                'merek'       => 'Lenovo',
                'spesifikasi' => 'Intel Core i5-13450HX • RAM 12GB DDR5 • SSD 512GB NVMe • RTX 3050 6GB • Layar 15.6" FHD 144Hz',
                'harga'       => 13299000,
                'stok'        => 7,
            ],
            [
                'nama_laptop' => 'Acer Swift Go 14 OLED',
                'merek'       => 'Acer',
                'spesifikasi' => 'Intel Core Ultra 7 155H • RAM 16GB LPDDR5X • SSD 1TB NVMe • Intel Arc Graphics • Layar 14" 2.8K OLED',
                'harga'       => 14999000,
                'stok'        => 4,
            ],
            [
                'nama_laptop' => 'HP Pavilion Aero 13-be2002AU',
                'merek'       => 'HP',
                'spesifikasi' => 'AMD Ryzen 7 7735U • RAM 16GB LPDDR5 • SSD 512GB NVMe • AMD Radeon Graphics • Bobot Ultra Ringan 990g',
                'harga'       => 12499000,
                'stok'        => 6,
            ],
            [
                'nama_laptop' => 'Apple MacBook Air M2 13-inch',
                'merek'       => 'Apple',
                'spesifikasi' => 'Apple M2 Chip (8-Core CPU, 8-Core GPU) • Unified Memory 8GB • SSD 256GB • Layar 13.6" Liquid Retina',
                'harga'       => 16499000,
                'stok'        => 3,
            ],
        ];

        // Nama, spesifikasi, dan harga contoh. Stok awal hanya untuk produk baru.
        $laptopTambahan = [
            ['ASUS Vivobook Go 14 E410KA', 'Intel Celeron N4500 • RAM 8GB • SSD 256GB • Layar 14 inci FHD • Praktis untuk tugas harian.', 4799000],
            ['Acer Aspire Lite 14 AL14-32P', 'Intel N150 • RAM 8GB DDR5 • SSD 512GB • Layar 14 inci WUXGA • Bobot 1,1 kg.', 5349000],
            ['HP 14 Athlon Silver', 'AMD Athlon Silver 7120U • RAM 4GB • Penyimpanan 128GB • Layar 14 inci • Windows 11.', 6499000],
            ['Lenovo IdeaPad Slim 3 15 N100', 'Intel N100 • RAM 4GB • Penyimpanan 128GB • Layar 15,6 inci FHD untuk belajar dan mengetik.', 6999000],
            ['ASUS Vivobook Go 14 E1404FA', 'Ryzen 3 7320U • RAM 8GB • SSD 256GB • Layar 14 inci FHD • Sensor sidik jari.', 8499000],
            ['Lenovo IdeaPad Slim 3 14', 'Ryzen 3 7320U • RAM 8GB • SSD 512GB • Layar 14 inci FHD • Keyboard dengan lampu latar.', 8999000],
            ['HP 245 G10', 'Ryzen 5 7520U • RAM 8GB • SSD 512GB • Layar 14 inci FHD • Login dengan sidik jari.', 9299000],
            ['Dell Latitude 5430', 'Core i3-1215U • RAM 16GB • SSD 256GB • Layar 14 inci FHD IPS • Windows 11 Pro.', 9499000],
            ['ASUS ExpertBook P1 P1403CVA', 'Intel Core 3 100U • RAM 8GB DDR5 • SSD 512GB • Layar 14 inci FHD • Sensor sidik jari.', 10299000],
            ['Dell 15 DC15255', 'Ryzen 7 7730U • RAM 16GB • SSD 512GB • Layar sentuh 15,6 inci FHD IPS.', 11799000],
            ['HP OmniBook 3 15', 'Ryzen AI 5 330 • RAM 16GB • SSD 512GB • Layar sentuh 15,6 inci FHD • Sensor sidik jari.', 12699000],
            ['MSI Thin 15 B13UC', 'Core i7-13620H • RAM 8GB • SSD 512GB • RTX 3050 4GB • Layar 15,6 inci FHD 144Hz.', 15400000],
            ['Apple MacBook Air M4 13-inch', 'Apple M4 • CPU 10 inti dan GPU 8 inti • Memori 16GB • SSD 256GB • Layar Liquid Retina 13,6 inci.', 15999000],
            ['HP Victus 15 FA2666TX', 'Core i5-13420H • RAM 16GB • SSD 512GB • RTX 3050 6GB • Layar 15,6 inci FHD 144Hz.', 16799000],
            ['Lenovo IdeaPad Slim 5 16', 'Ryzen AI 7 350 • RAM 16GB • SSD 1TB • Radeon 860M • Layar sentuh 16 inci WUXGA.', 17999000],
            ['Acer Nitro V 15 ANV15-52', 'Intel Core 7 240H • RAM 16GB • SSD 512GB • RTX 4050 6GB • Layar 15,6 inci FHD 180Hz.', 18999000],
            ['ASUS Vivobook S 14 OLED S5406SA', 'Core Ultra 7 258V • RAM 32GB • SSD 1TB • Intel Arc 140V • Layar OLED 14 inci WUXGA.', 20499000],
            ['ASUS TUF Gaming F16 FX608JMR', 'Core i7-14650HX • RAM 16GB • SSD 512GB • RTX 5060 8GB • Layar 16 inci WUXGA 165Hz.', 27999000],
            ['Lenovo ThinkPad X1 Carbon Gen 13', 'Core Ultra 7 258V • RAM 32GB • SSD 1TB • Layar sentuh 14 inci WUXGA • Windows 11 Pro.', 38999000],
            ['Lenovo Legion Pro 5i 16', 'Core Ultra 9 275HX • RAM 32GB • SSD 1TB • RTX 5060 8GB • Layar 16 inci untuk gaming.', 39999000],
        ];

        foreach ($laptopTambahan as [$nama, $spesifikasi, $harga]) {
            $produk[] = [
                'nama_laptop' => $nama,
                'merek'       => explode(' ', $nama, 2)[0],
                'spesifikasi' => $spesifikasi,
                'harga'       => $harga,
                'stok'        => 5,
            ];
        }


        // Nama, kategori, spesifikasi, dan harga aksesori.
        $aksesori = [
            ['Razer DeathAdder Essential', 'mouse', 'Sensor optik 6.400 DPI • 5 tombol • Bentuk ergonomis untuk tangan kanan.', 299000],
            ['ASUS Marshmallow KW100', 'keyboard', 'Tombol senyap • Bluetooth • Beralih di antara tiga perangkat tanpa ganti keyboard.', 699000],
            ['Logitech Desk Mat Studio Series', 'mousepad', 'Permukaan kain halus • Alas antiselip • Lapisan tahan percikan untuk meja kerja.', 349000],
            ['Soundcore Q20i', 'headphone', 'Peredam bising aktif hibrida • Bluetooth • Dengarkan musik hingga 40 jam dengan ANC.', 649000],
            ['ASUS Marshmallow MD100', 'mouse', 'Klik senyap • Bluetooth dan USB 2,4 GHz • Desain tipis untuk dibawa ke kampus.', 429000],
            ['Keychron K2 Ultra 8K', 'keyboard', 'Keyboard mekanis 75% • Polling rate hingga 8.000 Hz • Lebih banyak ruang untuk mouse.', 2199000],
            ['Razer Gigantus V2 Medium', 'mousepad', 'Kain tenun mikro • Alas karet • Ukuran 360 × 275 mm untuk kontrol mouse yang presisi.', 199000],
            ['Logitech H151', 'headphone', 'Audio stereo • Jack 3,5 mm • Atur volume dan mikrofon lewat tombol di kabel.', 229000],
            ['Xiaomi Wireless Mouse Lite 2', 'mouse', 'Koneksi nirkabel 2,4 GHz • Bentuk ringkas • Praktis untuk belajar dan bekerja.', 129000],
            ['SteelSeries Apex 3', 'keyboard', 'Tombol gaming rendah suara • RGB 10 zona • Sandaran tangan magnetis.', 999000],
            ['IKEA SUSIG', 'mousepad', 'Alas meja dari gabus • Membantu meredam suara ketikan dan melindungi permukaan meja.', 249000],
            ['Razer BlackShark V2 X', 'headphone', 'Driver 50 mm • Mikrofon terarah • Bantalan empuk untuk sesi bermain yang panjang.', 699000],
            ['SteelSeries Rival 3 Wireless', 'mouse', 'Sensor TrueMove Air • Bluetooth dan 2,4 GHz • Bisa dipakai untuk main dan kerja.', 749000],
            ['Logitech Wave Keys', 'keyboard', 'Bentuk bergelombang • Sandaran tangan empuk • Posisi mengetik lebih alami.', 1099000],
            ['ASUS TUF Gaming P1', 'mousepad', 'Permukaan kain tahan air • Tepi dijahit • Alas karet menjaga posisi saat bermain.', 159000],
            ['Sennheiser HD 560S', 'headphone', 'Desain terbuka • Koneksi kabel • Suara natural untuk menikmati detail musik di rumah.', 2999000],
            ['Logitech M196', 'mouse', 'Bluetooth tanpa dongle • Bentuk simetris • Nyaman untuk pengguna tangan kanan dan kiri.', 149000],
            ['Razer Ornata V3 X', 'keyboard', 'Tombol membran senyap • Profil rendah • Sandaran tangan dan pencahayaan RGB.', 649000],
            ['Keychron Desk Mat', 'mousepad', 'Alas lebar untuk keyboard dan mouse • Permukaan halus dengan dasar karet antiselip.', 399000],
            ['SteelSeries Arctis Nova 1', 'headphone', 'Mikrofon tarik • Jack 3,5 mm • Bantalan ringan untuk bermain di PC dan konsol.', 1099000],
            ['Logitech C270 HD', 'webcam', 'HD 720p 30 fps • Koreksi cahaya otomatis • Praktis untuk kelas daring dan panggilan video.', 329000],
            ['Razer Iskur V2 X', 'kursi gaming', 'Penyangga pinggang terintegrasi • Dudukan lebar • Sandaran lengan bisa disesuaikan.', 4999000],
            ['ASUS Webcam C3', 'webcam', 'Full HD 1080p • Mikrofon peredam bising • Kamera bisa diputar 360° untuk rapat tim.', 749000],
            ['IKEA MATCHSPEL', 'kursi gaming', 'Sandaran jaring • Tinggi kursi dan penopang kepala bisa diatur untuk bekerja dan bermain.', 2799000],
            ['Razer Kiyo V2 X', 'webcam', 'Video 1440p 60 fps • Fokus otomatis • Gerakan terlihat mulus saat siaran langsung.', 1799000],
            ['MSI MAG CH120 X', 'kursi gaming', 'Roda PU senyap • Rangka baja • Sandaran lengan 4D untuk menyesuaikan posisi bermain.', 3899000],
            ['Creative Live! Cam Sync V3', 'webcam', 'Resolusi 2K QHD • Zoom digital 4× • Atur tampilan wajah tanpa menggeser kamera.', 899000],
            ['ASUS ROG Chariot Core', 'kursi gaming', 'Sandaran hingga 155° • Bantalan pinggang busa memori • Sandaran lengan 4D.', 6499000],
            ['Elgato Facecam MK.2', 'webcam', 'Full HD 1080p 60 fps • HDR • Penutup lensa bawaan untuk privasi setelah streaming.', 2499000],
            ['COUGAR Armor One', 'kursi gaming', 'Sandaran hingga 180° • Bantal kepala dan pinggang • Atur kemiringan untuk beristirahat.', 3199000],
        ];

        foreach ($aksesori as [$nama, $kategori, $spesifikasi, $harga]) {
            $produk[] = [
                'nama_laptop' => $nama,
                'merek'       => explode(' ', $nama, 2)[0],
                'kategori'    => $kategori,
                'spesifikasi' => $spesifikasi,
                'harga'       => $harga,
                'stok'        => 5,
            ];
        }

        $kolom = array_flip(Schema::getColumnListing('gudangs'));
        $baru = DB::transaction(function () use ($produk, $kolom) {
            $jumlah = 0;
            $waktu = now();
            foreach ($produk as $item) {
                $nama = $item['nama_laptop'];
                $kategori = $item['kategori'] ?? 'laptop';
                $lama = DB::table('gudangs')->where('nama_laptop', $nama)->first();
                if ($lama) {
                    if ($lama->stok <= 0) {
                        $this->command?->warn("Stok {$nama} kosong. Periksa stok di gudang.");
                    }
                    if (isset($kolom['kategori']) && $lama->kategori !== $kategori) {
                        $this->command?->warn("Periksa kategori {$nama}. Kategori yang sesuai adalah {$kategori}.");
                    }
                    continue;
                }

                $data = $item + [
                    'kategori'   => $kategori,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ];
                if (isset($kolom['harga_jual'])) {
                    $data['harga_jual'] = $item['harga'];
                }
                if (isset($kolom['harga_beli'])) {
                    $data['harga_beli'] = max(0, $item['harga'] - 1500000);
                }

                DB::table('gudangs')->insert(array_intersect_key($data, $kolom));
                $jumlah++;
            }
            return $jumlah;
        });

        $this->command?->info("Produk baru yang ditambahkan ke gudang sebanyak {$baru}.");
    }
}
