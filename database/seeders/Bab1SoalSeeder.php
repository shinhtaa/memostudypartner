<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Bab1SoalSeeder extends Seeder
{
    public function run(): void
    {
        $materiId = 1; 
        $now = now();

        DB::table('soals')->where('materi_id', $materiId)->delete();

        $soals = [
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Jatuhnya Konstantinopel ke tangan Kesultanan Turki Utsmani pada tahun 1453 mendorong bangsa Eropa melakukan penjelajahan samudra menuju Nusantara karena...',
                'opsi_a'        => 'Seluruh tanaman rempah dunia hanya dapat tumbuh di wilayah Konstantinopel',
                'opsi_b'        => 'Pelabuhan perdagangan ditutup bagi pedagang Eropa sehingga pasokan rempah terhambat',
                'opsi_c'        => 'Kerajaan-kerajaan di Nusantara melarang pedagang Asia menjual rempah',
                'opsi_d'        => 'Teknologi kompas dan peta baru ditemukan setelah Konstantinopel dikuasai',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Kedatangan bangsa Portugis ke Nusantara semakin terbuka setelah Alfonso de Albuquerque berhasil menaklukkan Malaka pada tahun...',
                'opsi_a'        => '1453',
                'opsi_b'        => '1498',
                'opsi_c'        => '1511',
                'opsi_d'        => '1596',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Setelah terjadinya Perjanjian Bongaya yang sangat merugikan Kerajaan Makassar, banyak pelaut dan bangsawan Makassar menyerang kapal dagang Belanda di perairan Nusa Tenggara. Dalam perspektif sejarah Indonesiasentris, tindakan tersebut merupakan...',
                'opsi_a'        => 'Tindakan perompakan murni untuk mencari kekayaan pribadi',
                'opsi_b'        => 'Pemberontakan terhadap penguasa kerajaan lokal di Nusa Tenggara',
                'opsi_c'        => 'Bentuk kerja sama perdagangan antara pelaut Makassar dan Inggris',
                'opsi_d'        => 'Upaya meneruskan perlawanan terhadap monopoli VOC',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Perlawanan Pangeran Diponegoro dalam Perang Jawa (1825–1830) dihadapi pemerintah kolonial Belanda dengan menerapkan taktik Benteng Stelsel yang bertujuan untuk...',
                'opsi_a'        => 'Mempersempit ruang gerak pasukan dan memutus jalur logistik perlawanan',
                'opsi_b'        => 'Memindahkan pusat pemerintahan Hindia Belanda dari Batavia ke Magelang',
                'opsi_c'        => 'Mengajak kerajaan-kerajaan di Sumatra melakukan gencatan senjata',
                'opsi_d'        => 'Mengganti kebijakan sistem tanam paksa dengan sistem sewa tanah',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Pemberlakuan Undang-Undang Agraria 1870 menandai dimulainya sistem ekonomi liberal di Hindia Belanda yang berdampak pada...',
                'opsi_a'        => 'Dihapuskannya seluruh perkebunan besar di wilayah Jawa dan Sumatra',
                'opsi_b'        => 'Dihentikannya pembangunan infrastruktur jalan raya, pelabuhan, dan kereta api',
                'opsi_c'        => 'Dibukanya peluang penanaman modal pihak swasta asing di sektor perkebunan',
                'opsi_d'        => 'Dikembalikannya seluruh kepemilikan tanah perkebunan kepada petani desa',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Dalam praktik perkebunan swasta pada masa ekonomi liberal—khususnya di wilayah Sumatra Timur—pemerintah kolonial menerapkan aturan poenale sanctie yang menyebabkan penderitaan pekerja karena...',
                'opsi_a'        => 'Pekerja diwajibkan menyerahkan seluruh tanah warisan keluarganya kepada pemilik perkebunan',
                'opsi_b'        => 'Pekerja yang melarikan diri atau melanggar kontrak dapat dikenai hukuman fisik seperti cambuk',
                'opsi_c'        => 'Pekerja dilarang menerima upah dalam bentuk uang maupun bahan makanan pokok',
                'opsi_d'        => 'Pekerja harus membiayai sendiri pembangunan jalur kereta api di sekitar perkebunan',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Sebelum kedatangan bangsa Eropa, masyarakat Nusantara telah memiliki kemampuan pelayaran dan interaksi perdagangan yang luas. Bukti adanya jaringan pelayaran dan perdagangan tersebut antara lain...',
                'opsi_a'        => 'Seluruh kerajaan di Nusantara menutup pelabuhan bagi pedagang Tiongkok dan Arab sebelum abad ke-15',
                'opsi_b'        => 'Galangan kapal di Nusantara baru dibangun setelah VOC mendirikan pusat pemerintahan di Batavia',
                'opsi_c'        => 'Kompas dan pengetahuan arah angin baru dikenal pelaut Nusantara setelah tahun 1596',
                'opsi_d'        => 'Peta Claudius Ptolemy abad ke-2 M mencatat kapur barus dari Barus serta singgahnya kapal dagang lintas benua',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Setelah berhasil menguasai Malaka pada tahun 1511, Portugis membangun benteng pertahanan, tetapi gagal memonopoli perdagangan rempah di Asia karena...',
                'opsi_a'        => 'Seluruh komoditas rempah di Maluku dibakar oleh Kesultanan Ternate',
                'opsi_b'        => 'Pemerintah Belanda langsung membubarkan pelayaran Portugis pada tahun yang sama',
                'opsi_c'        => 'Pedagang beralih ke pelabuhan lain serta adanya korupsi dan kekurangan dana',
                'opsi_d'        => 'Jalur pelayaran laut menuju Asia ditutup oleh Kesultanan Turki Utsmani',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Dalam menghadapi perlawanan penguasa lokal—seperti pada konflik di Kesultanan Banten maupun Perang Padri—pihak kolonial sering memanfaatkan perpecahan internal melalui politik...',
                'opsi_a'        => 'Laissez-faire (membebaskan seluruh perdagangan tanpa campur tangan militer)',
                'opsi_b'        => 'Devide et impera (adu domba dan campur tangan dalam konflik internal)',
                'opsi_c'        => 'Land rent (menyerahkan pemungutan pajak kepada pedagang asing)',
                'opsi_d'        => 'Pax Nederlandica (menghapus seluruh kerajaan lokal secara damai tanpa pertempuran)',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Perlawanan rakyat Maluku pada tahun 1817 yang dipimpin oleh Kapitan Pattimura dan Martha Christina Tiahahu dipicu oleh kebijakan kolonial berupa...',
                'opsi_a'        => 'Pembukaan perkebunan kelapa sawit swasta secara besar-besaran di Sumatra Timur',
                'opsi_b'        => 'Pencabutan hak tawan karang oleh pemerintah Hindia Belanda di Bali',
                'opsi_c'        => 'Penyerahan wilayah pesisir utara Jawa oleh Kesultanan Mataram kepada Inggris',
                'opsi_d'        => 'Monopoli perdagangan cengkeh, kerja rodi, dan pemaksaan pemuda menjadi tentara',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Sistem Tanam Paksa (Cultuurstelsel) yang diterapkan mulai tahun 1830 berdampak pada kehidupan petani di daerah karena...',
                'opsi_a'        => 'Lahan pertanian banyak dialihkan untuk tanaman ekspor dan petani terbebani kerja rodi',
                'opsi_b'        => 'Seluruh petani dibebaskan dari kewajiban menanam komoditas ekspor maupun membayar pajak',
                'opsi_c'        => 'Pemerintah kolonial membagikan tanah perkebunan secara gratis kepada seluruh buruh tani',
                'opsi_d'        => 'Seluruh hasil panen rakyat dibeli dengan harga tinggi oleh perusahaan swasta asing',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Pada masa kolonial Belanda, masyarakat dibagi ke dalam penggolongan sosial berbasis ras yang berdampak pada terbatasnya mobilitas sosial bumiputra, yaitu...',
                'opsi_a'        => 'Bumiputra menempati lapisan tertinggi dan memperoleh gaji lebih besar dari pegawai Eropa',
                'opsi_b'        => 'Golongan Timur Asing dilarang berdagang maupun menetap di wilayah perkotaan',
                'opsi_c'        => 'Golongan Eropa berada di strata tertinggi, Timur Asing di tengah, dan bumiputra di lapisan terbawah',
                'opsi_d'        => 'Seluruh lapisan masyarakat memiliki hak jabatan dan pendidikan yang sama sejak abad ke-17',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        DB::table('soals')->insert($soals);
    }
}