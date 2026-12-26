<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Bab3SoalSeeder extends Seeder
{
    public function run(): void
    {
        $materiId = 3; 
        $now = now();

        DB::table('soals')->where('materi_id', $materiId)->delete();

        $soals = [
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Berdasarkan rencana kebijakan daerah selatan pada masa Perang Dunia II, salah satu alasan utama Jepang menyerang dan menduduki Indonesia adalah...',
                'opsi_a'        => 'Membantu Belanda mempertahankan kekuasaan di Asia Tenggara',
                'opsi_b'        => 'Menguasai kekayaan alam Indonesia terutama minyak bumi dan karet untuk kepentingan perang',
                'opsi_c'        => 'Membalas dendam atas kekalahan Rusia pada perang tahun 1905',
                'opsi_d'        => 'Menyerahkan seluruh wilayah Nusantara kepada Inggris',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Sebelum menyerang Pulau Jawa, Jepang terlebih dahulu menguasai wilayah yang memiliki sumber minyak bumi seperti Tarakan, Balikpapan, dan Palembang, lalu berakhir dengan penyerahan tanpa syarat Belanda pada...',
                'opsi_a'        => '1 Agustus 1941 di Batavia',
                'opsi_b'        => '11 Januari 1942 di Bandung',
                'opsi_c'        => '8 Maret 1942 di Kalijati, Subang',
                'opsi_d'        => '8 Maret 1942 di Bukittinggi',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Berbeda dari pemerintahan kolonial Belanda yang terpusat, Jepang membagi wilayah kekuasaan militernya di Indonesia menjadi tiga wilayah, yaitu...',
                'opsi_a'        => 'Jawa (Angkatan Laut), Sumatra (Angkatan Udara), dan Sulawesi (Angkatan Darat)',
                'opsi_b'        => 'Seluruh Indonesia dibagi menjadi dua wilayah di bawah komando Inggris dan Belanda',
                'opsi_c'        => 'Hanya Pulau Jawa dan Sumatra yang berada di bawah kendali militer Jepang',
                'opsi_d'        => 'Sumatra (Angkatan Darat ke-25), Jawa-Madura (Angkatan Darat ke-16), dan Kalimantan-Indonesia Timur (Angkatan Laut)',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'utama',
                'pertanyaan'    => 'Pada masa pendudukan Jepang, muncul kebijakan dan organisasi di tingkat masyarakat seperti tonarigumi yang diterapkan terutama untuk...',
                'opsi_a'        => 'Memudahkan pengawasan, administrasi, dan mobilisasi rakyat untuk kepentingan perang',
                'opsi_b'        => 'Membentuk pemerintahan otonom yang sepenuhnya bebas dari pengawasan militer',
                'opsi_c'        => 'Menghapus seluruh struktur desa dan pemimpin lokal di Pulau Jawa',
                'opsi_d'        => 'Mengganti seluruh bahasa daerah menjadi bahasa Belanda',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Penghentian ekspor minyak dari Amerika Serikat ke Jepang pada 1 Agustus 1941 mendorong Jepang memperluas ekspansi ke Indonesia karena...',
                'opsi_a'        => 'Amerika Serikat menyerahkan pengelolaan ladang minyak di Indonesia kepada Jepang',
                'opsi_b'        => 'Jepang tidak lagi membutuhkan sumber daya alam dari luar negerinya',
                'opsi_c'        => 'Jepang membutuhkan pasokan minyak bumi untuk menopang kebutuhan industri dan militernya',
                'opsi_d'        => 'Belanda melarang Jepang membeli minyak dari negara mana pun di dunia',
                'kunci_jawaban' => 'C',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'A',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Kemenangan Jepang atas Rusia pada 1905 serta jatuhnya Hindia Belanda pada 1942 memberikan pengaruh bagi tokoh dan pergerakan di Asia berupa...',
                'opsi_a'        => 'Menghapuskan seluruh gerakan nasionalisme di kawasan Asia Tenggara',
                'opsi_b'        => 'Menumbuhkan keyakinan bahwa bangsa Asia juga mampu mengalahkan kekuatan Barat',
                'opsi_c'        => 'Menjadikan Belanda semakin kuat menguasai wilayah koloninya',
                'opsi_d'        => 'Menghentikan seluruh perdagangan internasional di Samudra Pasifik',
                'kunci_jawaban' => 'B',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],

            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Wilayah Kalimantan dan Indonesia Timur pada masa pendudukan Jepang berada di bawah kendali...',
                'opsi_a'        => 'Angkatan Darat ke-25 dengan pusat di Bukittinggi',
                'opsi_b'        => 'Pemerintahan sipil Hindia Belanda yang mengungsi',
                'opsi_c'        => 'Tentara Sekutu sejak awal tahun 1942',
                'opsi_d'        => 'Angkatan Laut Jepang (Kaigun)',
                'kunci_jawaban' => 'D',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'materi_id'     => $materiId,
                'subbab'        => 'B',
                'tipe_soal'     => 'remedial',
                'pertanyaan'    => 'Mengapa sebagian rakyat Indonesia menyambut gembira kedatangan Jepang pada awal masa pendudukan?',
                'opsi_a'        => 'Karena Jepang berhasil mengalahkan Belanda yang selama ini menjajah',
                'opsi_b'        => 'Karena Jepang langsung memberikan kemerdekaan penuh pada hari pertama mendarat',
                'opsi_c'        => 'Karena Jepang menghapus seluruh pajak dan kewajiban kerja sejak 1942',
                'opsi_d'        => 'Karena rakyat Indonesia sudah mengetahui seluruh rencana eksploitasi perang Jepang',
                'kunci_jawaban' => 'A',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        DB::table('soals')->insert($soals);
    }
}