<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * 8 berita: 4 ditandai tampil di slider, 1 berita masih draft.
     * Gambar disalin dari database/seeders/assets ke storage/app/public/posts.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $posts = [
            ['Festival Budaya Nusantara Meriahkan Kota Tua', 'Nasional', true, true, 'festival-budaya-nusantara.jpg',
                'Ribuan warga memadati kawasan Kota Tua pada akhir pekan lalu.',
                "Ribuan warga memadati kawasan Kota Tua pada akhir pekan lalu untuk menyaksikan Festival Budaya Nusantara.\n\nAcara yang digelar selama tiga hari ini menampilkan tari tradisional, musik daerah, dan pameran kuliner dari 12 provinsi.\n\nPanitia mencatat lebih dari 25 ribu pengunjung hadir pada malam puncak. Pemerintah kota berharap festival ini menjadi agenda tahunan."],
            ['Startup Lokal Rilis Aplikasi AI untuk UMKM', 'Teknologi', true, true, 'startup-ai-umkm.jpg',
                'Aplikasi ini membantu pemilik usaha kecil menyusun katalog produk secara otomatis.',
                "Sebuah startup asal Bandung merilis aplikasi berbasis kecerdasan buatan yang ditujukan untuk pelaku UMKM.\n\nAplikasi tersebut dapat membuat deskripsi produk, katalog digital, dan caption media sosial dalam hitungan detik.\n\nPada tahap awal, layanan ini dibuka gratis untuk 1.000 UMKM di Jawa Barat."],
            ['Harga Cabai Turun di Sejumlah Pasar Tradisional', 'Ekonomi', true, true, 'harga-cabai-turun.jpg',
                'Panen raya di sentra produksi membuat harga cabai merah turun signifikan.',
                "Harga cabai merah di sejumlah pasar tradisional turun hingga 30 persen dalam dua pekan terakhir.\n\nPenurunan dipicu panen raya di sentra produksi sekaligus lancarnya distribusi antar daerah.\n\nPedagang berharap pemerintah menjaga stabilitas harga menjelang akhir tahun."],
            ['Timnas U-23 Melaju ke Semifinal Piala Asia', 'Olahraga', true, true, 'timnas-semifinal.jpg',
                'Gol tunggal di menit ke-78 membawa Indonesia ke babak semifinal.',
                "Timnas Indonesia U-23 memastikan tiket semifinal Piala Asia setelah mengalahkan lawannya dengan skor 1-0.\n\nGol tunggal dicetak pada menit ke-78 melalui serangan balik cepat dari sisi kanan.\n\nPelatih menyebut kemenangan ini sebagai hasil kerja keras seluruh pemain dan staf."],
            ['Pemerintah Perluas Program Bantuan Pendidikan', 'Nasional', false, true, 'bantuan-pendidikan.jpg',
                'Program beasiswa diperluas ke 500 kabupaten/kota mulai tahun depan.',
                "Pemerintah mengumumkan perluasan program bantuan pendidikan ke 500 kabupaten dan kota.\n\nBantuan mencakup biaya sekolah, transportasi, dan peralatan belajar bagi siswa dari keluarga prasejahtera.\n\nPendaftaran dibuka melalui portal resmi mulai bulan depan."],
            ['Perdagangan Digital Tumbuh Dua Digit Tahun Ini', 'Ekonomi', false, true, 'perdagangan-digital.jpg',
                'Transaksi e-commerce nasional tumbuh 18 persen dibandingkan tahun lalu.',
                "Nilai transaksi perdagangan digital nasional tumbuh 18 persen dibandingkan periode yang sama tahun lalu.\n\nKategori fashion, makanan, dan elektronik menjadi penyumbang terbesar.\n\nPelaku usaha didorong memperkuat layanan purna jual untuk mempertahankan pelanggan."],
            ['Film Dokumenter Indonesia Raih Penghargaan Festival', 'Hiburan', false, true, 'film-dokumenter.jpg',
                'Karya dokumenter tentang nelayan tradisional mendapat penghargaan juri.',
                "Film dokumenter berjudul 'Laut yang Menyimpan Cerita' meraih penghargaan juri di sebuah festival film internasional.\n\nFilm ini mengisahkan kehidupan nelayan tradisional di pesisir Sulawesi.\n\nSutradara berharap karya ini memantik perhatian pada isu lingkungan laut."],
            ['Uji Coba Kereta Cepat Diperpanjang hingga Surabaya', 'Teknologi', false, false, 'kereta-cepat.jpg',
                'Rencana perpanjangan jalur masih dalam tahap kajian kelayakan.',
                "Rencana perpanjangan jalur kereta cepat hingga Surabaya masih dalam tahap kajian kelayakan.\n\nPemerintah menargetkan studi selesai akhir tahun depan.\n\nBerita ini masih berstatus draft dan belum dipublikasikan ke pengunjung."],
        ];

        foreach ($posts as $i => [$title, $categoryName, $featured, $published, $image, $excerpt, $body]) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            $source = database_path('seeders/assets/' . $image);
            if (File::exists($source)) {
                Storage::disk('public')->put('posts/' . $image, File::get($source));
            }

            Post::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'category_id' => $category->id,
                    'user_id' => $admin->id,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => $body,
                    'image' => 'posts/' . $image,
                    'is_featured' => $featured,
                    'is_published' => $published,
                    'published_at' => $published ? now()->subDays(8 - $i)->subHours($i) : null,
                ]
            );
        }
    }
}
