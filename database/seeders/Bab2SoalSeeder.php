<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Bab2SoalSeeder extends Seeder
{
    public function run(): void
    {
        $materiId = 2; 
        $now = now();

        DB::table('soals')->where('materi_id', $materiId)->delete();

        $soals = [
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Komunitas Jawi di Makkah berperan penting dalam sejarah jaringan keilmuan dan perjuangan Nusantara karena menjadi tempat belajar sekaligus menyebarkan gagasan pembaharuan. Tokoh ulama asal Nusantara yang dikenal sebagai "Sayyid Ulama al-Hijaz" serta karya-karyanya banyak dipelajari di pesantren adalah...',
                'opsi_a'        => 'Nuruddin Al-Raniri',
                'opsi_b'        => 'Muhammad Nawawi al-Bantani',
                'opsi_c'        => 'Mahatma Gandhi',
                'opsi_d'        => 'Jose Rizal',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Salah satu latar belakang perjuangan Jose Rizal melawan penjajahan Spanyol di Filipina adalah...',
                'opsi_a'        => 'Memimpin pemberontakan bersenjata menggulingkan Dinasti Qing',
                'opsi_b'        => 'Mendirikan Liga Persatuan di Tiongkok bersama Sun Yat Sen',
                'opsi_c'        => 'Menyaksikan kerabatnya mengalami penindasan dan ketidakadilan',
                'opsi_d'        => 'Mempelopori gerakan boikot garam di India pada tahun 1930',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'W.R. Supratman pertama kali memperdengarkan instrumen lagu "Indonesia Raya" di depan publik pada peristiwa penting pergerakan nasional, yaitu...',
                'opsi_a'        => 'Kongres Pemuda I',
                'opsi_b'        => 'Kongres Perempuan Indonesia I',
                'opsi_c'        => 'Pendirian Boedi Oetomo',
                'opsi_d'        => 'Kongres Pemuda II',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Organisasi Indische Partij yang didirikan pada 25 Desember 1912 oleh Tiga Serangkai memiliki ciri khas berupa...',
                'opsi_a'        => 'Keanggotaannya terbuka bagi semua golongan tanpa membedakan ras dan agama',
                'opsi_b'        => 'Hanya berfokus pada penggalangan dana pendidikan bagi pelajar Jawa',
                'opsi_c'        => 'Membatasi anggotanya khusus pedagang batik di Surakarta',
                'opsi_d'        => 'Menetapkan 22 Desember sebagai Hari Kebangkitan Nasional',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Berdasarkan wacana mengenai wabah di kota kolonial pada awal abad ke-20 (seperti kolera dan pes), wabah kolera menyebar terutama melalui...',
                'opsi_a'        => 'Udara',
                'opsi_b'        => 'Kontak fisik langsung',
                'opsi_c'        => 'Air',
                'opsi_d'        => 'Hewan mamalia besar',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Krisis ekonomi global Depresi Besar (1929–1939) atau malaise berdampak serius bagi Hindia Belanda karena...',
                'opsi_a'        => 'Seluruh utang luar negeri pemerintah kolonial dihapuskan oleh negara-negara Eropa',
                'opsi_b'        => 'Perdagangan ekspor-impor merosot tajam dan banyak perkebunan mengalami kebangkrutan',
                'opsi_c'        => 'Harga komoditas perkebunan melonjak tinggi sehingga upah buruh berlipat ganda',
                'opsi_d'        => 'Belanda menyerah tanpa syarat kepada Jepang pada tahun 1929',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Strategi perjuangan Mahatma Gandhi yang berarti kekuatan jiwa atau kebenaran melalui perlawanan tanpa kekerasan disebut...',
                'opsi_a'        => 'San Min Chu I',
                'opsi_b'        => 'Pax Nederlandica',
                'opsi_c'        => 'Halaqah',
                'opsi_d'        => 'Satyagraha',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Sun Yat Sen menyebarkan gagasan politiknya melalui surat kabar Minbao dan merumuskan ajaran Tiga Prinsip Rakyat (San Min Chu I) yang meliputi...',
                'opsi_a'        => 'Monarki absolut, feodalisme, dan monopoli dagang',
                'opsi_b'        => 'Ekspansi wilayah, wajib militer, dan pajak garam',
                'opsi_c'        => 'Nasionalisme, demokrasi, dan penghidupan rakyat',
                'opsi_d'        => 'Isolasi budaya, sistem kasta, dan kerja rodi',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Kongres Perempuan Indonesia I (22–25 Desember 1928) di Yogyakarta menghasilkan beberapa keputusan penting, salah satunya adalah...',
                'opsi_a'        => 'Menetapkan bahasa Melayu sebagai satu-satunya bahasa resmi kolonial',
                'opsi_b'        => 'Membentuk Persatoean Perempoean Indonesia (PPI) dan mendirikan studie fonds',
                'opsi_c'        => 'Membubarkan seluruh organisasi kepemudaan daerah seperti Jong Java',
                'opsi_d'        => 'Meleburkan seluruh serikat dagang ke dalam Volksraad',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Peran Tirto Adhi Soerjo dan Ruhana Kuddus dalam kebangkitan pers pada masa pergerakan nasional terlihat dari...',
                'opsi_a'        => 'Pendirian kantor berita resmi milik pemerintah kolonial Belanda di Batavia',
                'opsi_b'        => 'Pelarangan terbitnya surat kabar berbahasa daerah di seluruh Sumatra',
                'opsi_c'        => 'Pengalihan seluruh media massa menjadi alat propaganda perang Jepang pada 1914',
                'opsi_d'        => 'Pelopor pers bumiputra melalui Medan Prijaji dan redaktur perempuan Soenting Melajoe',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Untuk menanggulangi penyebaran wabah penyakit seperti Flu Spanyol pada masa kolonial Belanda, pemerintah mengeluarkan kebijakan dan langkah berupa...',
                'opsi_a'        => 'Pembentukan Komisi Influenza, Influenza Ordonansi (1920), serta edukasi pencegahan',
                'opsi_b'        => 'Penutupan seluruh rumah sakit dan pelarangan penelitian medis di Pulau Jawa',
                'opsi_c'        => 'Penghapusan seluruh aturan kesehatan karena dianggap tidak berpengaruh',
                'opsi_d'        => 'Pengiriman seluruh pasien wabah ke luar negeri tanpa pendataan',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'C',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Rangkaian peristiwa Perang Dunia II akhirnya mengakhiri kekuasaan kolonial Belanda di Indonesia ketika...',
                'opsi_a'        => 'Jerman menguasai seluruh wilayah Asia Tenggara pada tahun 1938',
                'opsi_b'        => 'Liga Bangsa-Bangsa membubarkan pemerintahan Hindia Belanda pada 1920',
                'opsi_c'        => 'Belanda menyerah tanpa syarat kepada Jepang pada 8 Maret 1942',
                'opsi_d'        => 'Perjanjian Versailles ditandatangani di Batavia pada tahun 1919',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        DB::table('soals')->insert($soals);
    }
}