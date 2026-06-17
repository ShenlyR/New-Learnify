<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tryout;
use App\Models\Kelas;
use Carbon\Carbon;

class TryoutSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_tryout' => 'Tryout Kelas 10',
                'tingkat' => '10',
                'soal' => [
                    [
                        'pertanyaan' => 'Nilai dari ²log 8 + ³log 9 + ⁵log 125 adalah ....',
                        'opsi_a' => '5', 'opsi_b' => '6', 'opsi_c' => '7', 'opsi_d' => '8',
                        'jawaban_benar' => 'd',
                    ],
                    [
                        'pertanyaan' => 'Jika diketahui ²log 3 = x dan ²log 5 = y, maka nilai dari ²log 75 adalah ....',
                        'opsi_a' => 'x + 2y', 'opsi_b' => '2x + y', 'opsi_c' => 'x + y²', 'opsi_d' => '2x + 2y',
                        'jawaban_benar' => 'a',
                    ],
                    [
                        'pertanyaan' => 'Berikut ini yang merupakan salah satu ciri utama dari teks laporan hasil observasi adalah ....',
                        'opsi_a' => 'Bersifat subjektif dan emosional',
                        'opsi_b' => 'Memuat rekaan atau khayalan penulis',
                        'opsi_c' => 'Berisi bujukan agar pembaca setuju',
                        'opsi_d' => 'Ditulis berdasarkan hasil pengamatan fakta',
                        'jawaban_benar' => 'd',
                    ],
                    [
                        'pertanyaan' => 'Perhatikan kalimat berikut: "Tumbuhan kantong semar hidup dengan memakan serangga-serangga kecil, seperti lalat, semut, dan lebah." Kalimat tersebut dalam struktur teks laporan hasil observasi termasuk ke dalam bagian ....',
                        'opsi_a' => 'Deskripsi bagian', 'opsi_b' => 'Pernyataan umum', 'opsi_c' => 'Definisi khusus', 'opsi_d' => 'Deskripsi manfaat',
                        'jawaban_benar' => 'a',
                    ],
                    [
                        'pertanyaan' => 'Tita: "Do you always eat breakfast?" Sonia: "Yes, I generally _______ my breakfast at 06.30 AM."',
                        'opsi_a' => 'had', 'opsi_b' => 'has', 'opsi_c' => 'have', 'opsi_d' => 'having',
                        'jawaban_benar' => 'c',
                    ],
                ],
            ],
            [
                'nama_tryout' => 'Tryout Kelas 11',
                'tingkat' => '11',
                'soal' => [
                    [
                        'pertanyaan' => 'Sebuah balok kayu yang volumenya 200 cm³ dicelupkan ke dalam minyak. Jika massa jenis minyak adalah 0,8 g/cm³ dan 25% dari volume balok kayu tersebut muncul di atas permukaan minyak, maka besar gaya ke atas (gaya Archimedes) yang dialami balok tersebut adalah... (g = 10 m/s²)',
                        'opsi_a' => '1,2 N', 'opsi_b' => '1,6 N', 'opsi_c' => '1,8 N', 'opsi_d' => '2,0 N',
                        'jawaban_benar' => 'a',
                    ],
                    [
                        'pertanyaan' => 'Pada reaksi: H2SO4(aq) + H2O(l) ⇌ HSO4⁻(aq) + H3O⁺(aq). Spesi yang bertindak sebagai pasangan asam-basa konjugasi menurut teori Bronsted-Lowry adalah...',
                        'opsi_a' => 'H2SO4 dan H2O', 'opsi_b' => 'H2SO4 dan HSO4⁻', 'opsi_c' => 'H2SO4 dan H3O⁺', 'opsi_d' => 'H3O⁺ dan H2O',
                        'jawaban_benar' => 'b',
                    ],
                    [
                        'pertanyaan' => 'Sebanyak 10 mL larutan asam sulfat (H2SO4) 0,05 M dilarutkan ke dalam air hingga volume akhirnya mencapai 1000 mL. Nilai pH larutan yang terjadi adalah...',
                        'opsi_a' => '2', 'opsi_b' => '3', 'opsi_c' => '4 - log 2', 'opsi_d' => '4',
                        'jawaban_benar' => 'b',
                    ],
                    [
                        'pertanyaan' => 'Diketahui dua buah fungsi, yaitu f(x) = 2x - 3 dan g(x) = x² + 1. Jika fungsi komposisi (f∘g)(x) = 5, maka nilai x yang memenuhi adalah...',
                        'opsi_a' => 'x = -2 atau x = 2', 'opsi_b' => 'x = -3 atau x = 3', 'opsi_c' => 'x = -1 atau x = 1', 'opsi_d' => 'x = -4 atau x = 4',
                        'jawaban_benar' => 'c',
                    ],
                    [
                        'pertanyaan' => 'Diketahui fungsi f(x) = (3x + 4)/(2x - 1), untuk x ≠ 1/2. Rumus fungsi invers dari f(x) adalah f⁻¹(x) = ...',
                        'opsi_a' => '(x+4)/(2x-3)', 'opsi_b' => '(x+4)/(2x+3)', 'opsi_c' => '(2x-1)/(3x+4)', 'opsi_d' => '(2x+1)/(3x-4)',
                        'jawaban_benar' => 'a',
                    ],
                ],
            ],
            [
                'nama_tryout' => 'Tryout Kelas 12',
                'tingkat' => '12',
                'soal' => [
                    [
                        'pertanyaan' => 'Pada proses respirasi aerob, tahapan yang menghasilkan jumlah ATP paling banyak per molekul glukosa adalah...',
                        'opsi_a' => 'Glikolisis', 'opsi_b' => 'Siklus Krebs', 'opsi_c' => 'Dekarboksilasi Oksidasi', 'opsi_d' => 'Transpor Elektron',
                        'jawaban_benar' => 'd',
                    ],
                    [
                        'pertanyaan' => 'Sebuah kotak berisi 8 kelereng merah dan 12 kelereng biru. Jika diambil 2 kelereng secara acak sekaligus, peluang terambil kedua kelereng berwarna biru adalah...',
                        'opsi_a' => '11/95', 'opsi_b' => '22/95', 'opsi_c' => '33/95', 'opsi_d' => '33/190',
                        'jawaban_benar' => 'c',
                    ],
                    [
                        'pertanyaan' => 'Dua buah muatan listrik, q1 = +2 μC dan q2 = -5 μC, terpisah pada jarak 10 cm. Jika k = 9×10⁹ N·m²/C², besar gaya tarik-menarik antara kedua muatan tersebut adalah...',
                        'opsi_a' => '9,0 N', 'opsi_b' => '10,8 N', 'opsi_c' => '13,5 N', 'opsi_d' => '18,0 N',
                        'jawaban_benar' => 'a',
                    ],
                    [
                        'pertanyaan' => 'Perhatikan pernyataan-pernyataan mengenai enzim berikut: (1) Bekerja secara spesifik pada substrat tertentu. (2) Berperan sebagai inhibitor yang meningkatkan energi aktivasi. (3) Rusak pada suhu yang terlalu tinggi (terdenaturasi). (4) Ikut bereaksi dan habis membentuk produk bersama substrat. Pernyataan yang benar mengenai sifat enzim adalah...',
                        'opsi_a' => '1 dan 2', 'opsi_b' => '1 dan 3', 'opsi_c' => '2 dan 3', 'opsi_d' => '2 dan 4',
                        'jawaban_benar' => 'b',
                    ],
                    [
                        'pertanyaan' => 'Sebuah partikel bermuatan q = +4 μC diletakkan di dalam suatu medan listrik. Jika gaya yang dialami oleh muatan tersebut adalah 8×10⁻⁴ N, besar kuat medan listrik yang dirasakan oleh muatan tersebut adalah...',
                        'opsi_a' => '2 × 10² N/C', 'opsi_b' => '4 × 10² N/C', 'opsi_c' => '2 × 10³ N/C', 'opsi_d' => '4 × 10³ N/C',
                        'jawaban_benar' => 'a',
                    ],
                ],
            ],
        ];

        foreach ($data as $item) {
            $tryout = Tryout::create([
                'nama_tryout' => $item['nama_tryout'],
                'tanggal_tryout' => Carbon::now()->addDays(7),
            ]);

            foreach ($item['soal'] as $s) {
                DB::table('soal')->insert([
                    'id_tryout' => $tryout->id_tryout,
                    'pertanyaan' => $s['pertanyaan'],
                    'opsi_a' => $s['opsi_a'],
                    'opsi_b' => $s['opsi_b'],
                    'opsi_c' => $s['opsi_c'],
                    'opsi_d' => $s['opsi_d'],
                    'jawaban_benar' => $s['jawaban_benar'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Hubungkan tryout ke semua kelas yang tingkat_kelasnya sesuai
            $kelasIds = DB::table('siswa')
                ->where('tingkat_kelas', $item['tingkat'])
                ->whereNotNull('id_kelas')
                ->pluck('id_kelas')
                ->unique();

            foreach ($kelasIds as $idKelas) {
                DB::table('mempunyai')->insertOrIgnore([
                    'id_kelas' => $idKelas,
                    'id_tryout' => $tryout->id_tryout,
                ]);
            }
        }
    }
}
