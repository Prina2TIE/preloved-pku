<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Kategori (fokus kebutuhan harian mahasiswa) ----
        $cats = [
            ['Atasan (Kaos & Kemeja)', 'atasan', 'bx-closet'],
            ['Jaket & Sweater', 'jaket-sweater', 'bxs-t-shirt'],
            ['Celana & Rok', 'celana-rok', 'bx-shape-square'],
            ['Sepatu & Tas', 'sepatu-tas', 'bx-shopping-bag'],
            ['Elektronik', 'elektronik', 'bx-plug'],
            ['Buku & Alat Kuliah', 'buku-kuliah', 'bx-book-open'],
            ['Perabot Kos', 'perabot-kos', 'bx-bed'],
            ['Dapur & Rumah', 'dapur-rumah', 'bx-bowl-hot'],
            ['Olahraga & Hobi', 'olahraga-hobi', 'bx-dumbbell'],
        ];
        foreach ($cats as [$name, $slug, $icon]) {
            Category::create(compact('name', 'slug', 'icon'));
        }
        $cat = Category::pluck('id', 'slug');

        // ---- Pengguna (kata sandi semua: password) ----
        User::create(['name' => 'Admin Preloved', 'email' => 'admin@preloved.test', 'password' => 'password',
            'phone' => '081200000000', 'kecamatan' => 'Tampan', 'is_admin' => true]);

        $sellers = [];
        foreach ([
            ['Aulia Rahma', 'aulia@preloved.test', 'Binawidya', 'Universitas Riau', true],
            ['Dimas Pratama', 'dimas@preloved.test', 'Tampan', 'UIN Suska Riau', true],
            ['Salsabila Putri', 'salsa@preloved.test', 'Marpoyan Damai', 'Universitas Lancang Kuning', true],
            ['Rizky Hidayat', 'rizky@preloved.test', 'Sukajadi', 'Universitas Islam Riau', false],
            ['Nadia Safitri', 'nadia@preloved.test', 'Tenayan Raya', 'UMRI', true],
        ] as $i => [$name, $email, $kec, $campus, $qris]) {
            $sellers[] = User::create([
                'name' => $name, 'email' => $email, 'password' => 'password',
                'phone' => '08127'.str_pad((string) ($i + 1), 7, '0', STR_PAD_LEFT),
                'kecamatan' => $kec, 'campus' => $campus,
                'bio' => 'Mahasiswa yang lagi beberes lemari & kos. Barang dijamin jujur sesuai deskripsi.',
                'qris_path' => $qris ? 'images/qris-contoh.png' : null,
            ]);
        }
        User::create(['name' => 'Budi Pembeli', 'email' => 'budi@preloved.test', 'password' => 'password',
            'phone' => '081299990000', 'kecamatan' => 'Binawidya', 'campus' => 'Universitas Riau']);

        // ---- Barang: [judul, kategori, harga, kondisi, ukuran, merek, kecamatan, titik temu, nego, [gambar], deskripsi, indeks penjual]
        $img = fn (string ...$n) => array_map(fn ($x) => "images/products/p$x.jpg", $n);
        $ph = fn (string $slug) => ["images/placeholder/$slug.svg"];
        $mp = [
            'unri' => 'Gerbang Universitas Riau (Kampus Bina Widya)', 'uin' => 'Gerbang UIN Suska Riau (Panam)',
            'unilak' => 'Universitas Lancang Kuning (Unilak)', 'uir' => 'Universitas Islam Riau (UIR)',
            'umri' => 'Universitas Muhammadiyah Riau (UMRI)', 'caltex' => 'Politeknik Caltex Riau',
            'mal' => 'Mal Pekanbaru / Jl. Sudirman', 'ska' => 'Mal SKA / Jl. Soekarno-Hatta',
        ];

        $items = [
            ['Blouse Floral Ungu Off-Shoulder', 'atasan', 45000, 'seperti_baru', 'M', 'Zara', 'Binawidya', $mp['unri'], true, $img('1'), 'Blouse motif bunga, bahan adem tidak menerawang. Dipakai 2x saja, tidak ada noda.', 0],
            ['Polo Shirt Peach Oversize', 'atasan', 60000, 'baik', 'L', 'H&M', 'Tampan', $mp['uin'], true, $img('2', '2_2', '2_3', '2_4'), 'Polo oversize warna peach, nyaman buat ngampus. Kerah masih rapi, tidak melar.', 1],
            ['Kaos Hitam Logo Grafis', 'atasan', 35000, 'baik', 'M', 'Puma', 'Binawidya', $mp['unri'], true, $img('4'), 'Kaos katun hitam, sablon masih utuh. Cocok buat harian.', 0],
            ['Kaos Putih Polos Basic', 'atasan', 25000, 'baik', 'L', 'Uniqlo', 'Marpoyan Damai', $mp['unilak'], true, $img('12'), 'Putih polos basic, bahan tebal. Sedikit kekuningan di bagian ketiak kiri (lihat foto).', 2],
            ['Kaos Raglan Kuning Kombinasi Maroon', 'atasan', 40000, 'seperti_baru', 'M', null, 'Sukajadi', $mp['mal'], false, $img('11'), 'Kaos raglan gaya retro, nyaris baru. Harga pas.', 3],
            ['Kaos V-Neck Abu Wanita', 'atasan', 30000, 'baik', 'S', null, 'Tenayan Raya', $mp['umri'], true, $img('34'), 'V-neck abu, lembut dan tidak gerah.', 4],
            ['Kaos Navy Print Depan', 'atasan', 28000, 'baik', 'L', null, 'Tampan', $mp['uir'], true, $img('41'), 'Navy, warna belum pudar.', 1],
            ['Kaos Putih Grafis Biru', 'atasan', 38000, 'baik', 'M', 'Puma', 'Tampan', $mp['uin'], true, $img('31'), 'Kaos putih sablon biru, ori. Ada sedikit bekas lipatan.', 1],
            ['Kemeja Biru Muda Wanita', 'atasan', 50000, 'seperti_baru', 'S', null, 'Binawidya', $mp['caltex'], true, $img('13'), 'Cocok buat presentasi atau sidang. Disetrika rapi, siap pakai.', 0],
            ['Kemeja Motif Krem Lengan Panjang', 'atasan', 55000, 'baik', 'L', null, 'Marpoyan Damai', $mp['unilak'], true, $img('39'), 'Kemeja motif kecil warna krem, ringan.', 2],
            ['Sweater Colorblock Krem-Hijau', 'jaket-sweater', 65000, 'baik', 'M', null, 'Sukajadi', $mp['mal'], true, $img('8'), 'Sweater tebal, enak buat ruang kelas ber-AC dingin.', 3],
            ['Fleece Zip Maroon', 'jaket-sweater', 70000, 'baik', 'M', null, 'Binawidya', $mp['unri'], true, $img('21'), 'Fleece hangat, resleting lancar.', 0],
            ['Jaket Denim Light Wash', 'jaket-sweater', 110000, 'baik', 'S', 'Levi\'s', 'Tampan', $mp['uin'], true, $img('26'), 'Jaket jeans pudar cantik, kancing lengkap.', 1],
            ['Jaket Puffer Kuning', 'jaket-sweater', 125000, 'seperti_baru', 'L', null, 'Tenayan Raya', $mp['umri'], true, $img('28'), 'Puffer tipis, cocok buat naik motor malam hari.', 4],
            ['Jaket Puffer Pink Pastel', 'jaket-sweater', 120000, 'baik', 'S', null, 'Marpoyan Damai', $mp['unilak'], true, $img('36'), 'Pink pastel, tidak bulukan.', 2],
            ['Jaket Bomber Pink', 'jaket-sweater', 95000, 'baik', 'M', null, 'Sukajadi', $mp['mal'], true, $img('44'), 'Bomber ringan, lapisan dalam utuh.', 3],
            ['Puffer Abu-Hijau Kombinasi', 'jaket-sweater', 135000, 'baik', 'L', null, 'Binawidya', $mp['unri'], true, $img('45'), 'Hangat dan ringan, ada tudung.', 0],
            ['Jaket Denim Biru Tua', 'jaket-sweater', 105000, 'baik', 'M', null, 'Tampan', $mp['uir'], true, $img('46', '52'), 'Denim tebal, kuat dipakai harian.', 1],
            ['Jaket Jeans Biru Medium', 'jaket-sweater', 100000, 'cukup', 'L', null, 'Tenayan Raya', $mp['umri'], true, $img('48'), 'Ada sedikit luntur di siku, harga sudah disesuaikan.', 4],
            ['Rompi Hitam Resleting', 'jaket-sweater', 55000, 'baik', 'M', null, 'Sukajadi', $mp['mal'], true, $img('40'), 'Rompi hitam, bagus buat layering.', 3],
            ['Track Jacket Biru Teal', 'jaket-sweater', 85000, 'baik', 'M', null, 'Binawidya', $mp['caltex'], true, $img('35'), 'Jaket olahraga, bahan dry-fit.', 0],
            ['Celana Chino Navy', 'celana-rok', 65000, 'baik', '30', null, 'Marpoyan Damai', $mp['unilak'], true, $img('7'), 'Chino navy slim fit, pas buat kuliah dan kerja part-time.', 2],
            ['Celana Cargo Jogger Abu', 'celana-rok', 70000, 'baik', 'M', null, 'Tampan', $mp['uin'], true, $img('10'), 'Banyak kantong, karet pinggang masih kencang.', 1],
            ['Celana Kulot Biru', 'celana-rok', 45000, 'seperti_baru', 'All size', null, 'Tenayan Raya', $mp['umri'], true, $img('22'), 'Kulot longgar, adem dipakai seharian.', 4],
            // ---- bukan pakaian (foto contoh) ----
            ['Kipas Angin Mini Meja', 'elektronik', 55000, 'baik', null, 'Miyako', 'Binawidya', $mp['unri'], true, $ph('elektronik'), 'Kipas meja 3 kecepatan, anginnya kencang, cocok buat kos. Berfungsi normal.', 0],
            ['Rice Cooker 1 Liter', 'dapur-rumah', 85000, 'baik', null, 'Cosmos', 'Tampan', $mp['uin'], true, $ph('dapur-rumah'), 'Rice cooker kecil untuk 1-2 orang, pelapis anti lengket masih bagus.', 1],
            ['Lampu Belajar LED', 'elektronik', 30000, 'seperti_baru', null, null, 'Marpoyan Damai', $mp['unilak'], true, $ph('elektronik'), 'Lampu meja LED, ada 3 mode cahaya.', 2],
            ['Buku Kalkulus Jilid 1 (Purcell)', 'buku-kuliah', 60000, 'baik', null, 'Erlangga', 'Binawidya', $mp['unri'], true, $ph('buku-kuliah'), 'Ada sedikit coretan pensil di bab 2, selebihnya bersih.', 0],
            ['Kalkulator Scientific Casio', 'buku-kuliah', 75000, 'baik', null, 'Casio', 'Sukajadi', $mp['mal'], true, $ph('buku-kuliah'), 'Casio fx-991, semua tombol normal, baterai baru.', 3],
            ['Rak Buku Susun 3 Tingkat', 'perabot-kos', 90000, 'baik', null, null, 'Tampan', $mp['uir'], true, $ph('perabot-kos'), 'Rak knock-down mudah dirakit, kuat. Ambil sendiri (COD) saja.', 1],
            ['Kasur Lipat Busa 90x200', 'perabot-kos', 150000, 'baik', null, null, 'Tenayan Raya', $mp['umri'], true, $ph('perabot-kos'), 'Kasur lipat busa tebal, sudah dijemur, bebas bau.', 4],
            ['Raket Badminton Yonex', 'olahraga-hobi', 80000, 'baik', null, 'Yonex', 'Marpoyan Damai', $mp['unilak'], true, $ph('olahraga-hobi'), 'Raket + sarung, senar baru diganti bulan lalu.', 2],
            ['Sepatu Sneakers Putih No. 41', 'sepatu-tas', 90000, 'baik', '41', null, 'Binawidya', $mp['unri'], true, $ph('sepatu-tas'), 'Sneakers putih, sol masih tebal, sudah dicuci bersih.', 0],
        ];

        foreach ($items as [$title, $slug, $price, $cond, $size, $brand, $kec, $meet, $nego, $images, $desc, $si]) {
            $p = Product::create([
                'user_id' => $sellers[$si]->id, 'category_id' => $cat[$slug], 'title' => $title, 'description' => $desc,
                'price' => $price, 'condition' => $cond, 'size' => $size, 'brand' => $brand, 'kecamatan' => $kec,
                'meeting_point' => $meet, 'negotiable' => $nego, 'status' => 'available', 'views' => random_int(5, 180),
            ]);
            foreach ($images as $pos => $path) {
                $p->images()->create(['path' => $path, 'position' => $pos]);
            }
        }
    }
}
