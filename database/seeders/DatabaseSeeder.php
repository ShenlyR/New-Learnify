<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Mentor;
use App\Models\Siswa;
use App\Models\Orangtua;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Tryout;
use App\Models\Catatan;
use App\Models\Soal; 

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mentorData = [
            ['nama' => 'Budi Santoso', 'mapel' => 'Matematika', 'email' => 'mentor.matematika@learnigfy.com'],
            ['nama' => 'Sari Dewi',    'mapel' => 'Fisika',     'email' => 'mentor.fisika@learnigfy.com'],
            ['nama' => 'Ahmad Fauzi',  'mapel' => 'Kimia',      'email' => 'mentor.kimia@learnigfy.com'],
        ];

        $mentors = [];
        foreach ($mentorData as $m) {
            $user = User::create([
                'name'     => $m['nama'],
                'email'    => $m['email'],
                'password' => Hash::make('password'),
                'role'     => 'mentor',
            ]);
            $mentors[] = Mentor::create([
                'user_id'        => $user->id,
                'nama_mentor'    => $m['nama'],
                'mata_pelajaran' => $m['mapel'],
                'email'          => $m['email'],
                'no_hp'          => '08123456789' . rand(0, 9),
                'jenis_kelamin'  => 'Laki-laki',
                'alamat'         => 'Surabaya, Jawa Timur',
            ]);
        }

        $jadwalData = [
            ['hari' => '2026-06-20', 'mulai' => '08:00:00', 'selesai' => '10:00:00'],
            ['hari' => '2026-06-22', 'mulai' => '10:00:00', 'selesai' => '12:00:00'],
            ['hari' => '2026-06-24', 'mulai' => '13:00:00', 'selesai' => '15:00:00'],
        ];

        $jadwals = [];
        foreach ($jadwalData as $j) {
            $jadwals[] = Jadwal::create([
                'hari'        => $j['hari'],
                'jam_mulai'   => $j['mulai'],
                'jam_selesai' => $j['selesai'],
            ]);
        }

        $kelasData = [
            ['nama' => 'Matematika Kelas 10', 'mentor' => 0, 'jadwal' => 0],
            ['nama' => 'Fisika Kelas 11',     'mentor' => 1, 'jadwal' => 1],
            ['nama' => 'Kimia Kelas 12',      'mentor' => 2, 'jadwal' => 2],
        ];

        $kelasList = [];
        foreach ($kelasData as $k) {
            $kelasList[] = Kelas::create([
                'id_jadwal'  => $jadwals[$k['jadwal']]->id_jadwal,
                'id_mentor'  => $mentors[$k['mentor']]->id_mentor,
                'nama_kelas' => $k['nama'],
                'kapasitas'  => 30,
            ]);
        }

        $materiData = [
            // kelas 10
            [
                'mentor'  => 0,
                'judul'   => 'Trigonometri',
                'mapel'   => 'Matematika',
                'desk'    => 'Dasar-dasar aljabar: variabel, konstanta, dan operasi aljabar.',
                'youtube' => 'https://youtu.be/lA6af3_91Z8?si=ms8sAkHJcgTUd2yS',
                'kelas'   => '10',
            ],
            [
                'mentor'  => 0,
                'judul'   => 'Laporan Hasil Observasi',
                'mapel'   => 'Bahasa Indonesia',
                'desk'    => 'Memahami fungsi kuadrat, grafik parabola, dan diskriminan.',
                'youtube' => 'https://youtu.be/t-utIU_UAiI?si=fiG4lDxeeWT5STg1',
                'kelas'   => '10',
            ],
            [
                'mentor'  => 0,
                'judul'   => 'Grammar',
                'mapel'   => 'Bahasa Inggris',
                'desk'    => 'Menyelesaikan SPLDV dan SPLTV dengan berbagai metode.',
                'youtube' => 'https://youtu.be/bITdNtD6j-U?si=h2WkcRMDkYC7FQj',
                'kelas'   => '10',
            ],
        
            // kelas 11
            [
                'mentor'  => 0,
                'judul'   => 'Hukum Archimedes',
                'mapel'   => 'Fisika',
                'desk'    => 'Konsep gerak melingkar beraturan dan berubah beraturan.',
                'youtube' => 'https://youtu.be/lA6af3_91Z8?si=ms8sAkHJcgTUd2yS',
                'kelas'   => '11',
            ],
            [
                'mentor'  => 1,
                'judul'   => 'Larutan Asam Basa',
                'mapel'   => 'Kimia',
                'desk'    => 'Konsep usaha, energi kinetik, energi potensial, dan kekekalan energi.',
                'youtube' => 'https://youtu.be/e_0mceAEvks?si=Sd0ilhJPZMcVfoEQ',
                'kelas'   => '11',
            ],
            [
                'mentor'  => 1,
                'judul'   => 'Komposisi Fungsi dan Fungsi Invers',
                'mapel'   => 'Matematika',
                'desk'    => 'Mengenal model atom dari Dalton hingga mekanika kuantum.',
                'youtube' => 'https://youtu.be/U871Y_-quBA?si=CvvB4ixDZ_ulw56Y',
                'kelas'   => '11',
            ],

            // kelas 12
            [
                'mentor'  => 2,
                'judul'   => 'Metabolisme',
                'mapel'   => 'Biologi',
                'desk'    => 'Jenis-jenis ikatan kimia: ionik, kovalen, dan logam.',
                'youtube' => 'https://youtu.be/UJltOSp7eZ8?si=NVqGMgWNK-qxF6Qw',
                'kelas'   => '12',
            ],
            [
                'mentor'  => 2,
                'judul'   => 'Peluang',
                'mapel'   => 'Matematika',
                'desk'    => 'Faktor-faktor yang mempengaruhi laju reaksi kimia.',
                'youtube' => 'https://youtu.be/GUV4D1hJKrA?si=9uhq8FUR9zCA8BTb',
                'kelas'   => '12',
            ],
            [
                'mentor'  => 2,
                'judul'   => 'Hukum Coulomn & Medan Listrik',
                'mapel'   => 'Fisika',
                'desk'    => 'Konsep sin, cos, tan, dan penerapan dalam segitiga.',
                'youtube' => ' https://youtu.be/lG6sY2ysUSE?si=z1-amUEEZ_W6tY4X',
                'kelas'   => '12',
            ],
        ];

        $materis = [];
        foreach ($materiData as $m) {
            $materis[] = Materi::create([
                'id_mentor'      => $mentors[$m['mentor']]->id_mentor,
                'judul_materi'   => $m['judul'],
                'mata_pelajaran' => $m['mapel'],
                'deskripsi'      => $m['desk'],
                'link_video'   => $m['youtube'], // ← diperbaiki
                'tingkat_kelas'  => $m['kelas'],
                'tanggal_upload' => now()->subDays(rand(1, 30)),
            ]);
        }

        $tryoutData = [
            ['nama' => 'Tryout Aljabar 1',          'tanggal' => '2026-06-18 09:00:00'],
            ['nama' => 'Tryout Fisika Hukum Newton', 'tanggal' => '2026-06-19 10:00:00'],
            ['nama' => 'Tryout Kimia Struktur Atom', 'tanggal' => '2026-06-20 13:00:00'],
            ['nama' => 'Tryout Matematika Mid',      'tanggal' => '2026-06-25 09:00:00'],
        ];

        $tryouts = [];
        foreach ($tryoutData as $t) {
            $tryouts[] = Tryout::create([
                'nama_tryout'    => $t['nama'],
                'tanggal_tryout' => $t['tanggal'],
            ]);
        }

        // Relasi kelas → tryout (mempunyai)
        DB::table('mempunyai')->insert([
            ['id_kelas' => $kelasList[0]->id_kelas, 'id_tryout' => $tryouts[0]->id_tryout],
            ['id_kelas' => $kelasList[0]->id_kelas, 'id_tryout' => $tryouts[3]->id_tryout],
            ['id_kelas' => $kelasList[1]->id_kelas, 'id_tryout' => $tryouts[1]->id_tryout],
            ['id_kelas' => $kelasList[2]->id_kelas, 'id_tryout' => $tryouts[2]->id_tryout],
        ]);

        $ortuData = [
            ['nama' => 'Siti Aminah',    'email' => 'ortu1@learnigfy.com'],
            ['nama' => 'Rudi Hartono',   'email' => 'ortu2@learnigfy.com'],
            ['nama' => 'Dewi Lestari',   'email' => 'ortu3@learnigfy.com'],
            ['nama' => 'Agus Purnomo',   'email' => 'ortu4@learnigfy.com'],
            ['nama' => 'Rina Wulandari', 'email' => 'ortu5@learnigfy.com'],
        ];

        $orangtuas = [];
        foreach ($ortuData as $o) {
            $user = User::create([
                'name'     => $o['nama'],
                'email'    => $o['email'],
                'password' => Hash::make('password'),
                'role'     => 'orangtua',
            ]);
            $orangtuas[] = Orangtua::create([
                'user_id'       => $user->id,
                'nama_orangtua' => $o['nama'],
                'email'         => $o['email'],
                'no_hp'         => '08198765432' . rand(0, 9),
                'alamat'        => 'Surabaya, Jawa Timur',
            ]);
        }

        $siswaData = [
            ['nama' => 'Andi Pratama',     'email' => 'siswa@learnigfy.com',   'kelas' => '10', 'kelasIdx' => 0, 'ortu' => 0],
            ['nama' => 'Bela Safitri',     'email' => 'siswa2@learnigfy.com',  'kelas' => '10', 'kelasIdx' => 0, 'ortu' => 1],
            ['nama' => 'Candra Wijaya',    'email' => 'siswa3@learnigfy.com',  'kelas' => '10', 'kelasIdx' => 0, 'ortu' => 2],
            ['nama' => 'Dina Marlina',     'email' => 'siswa4@learnigfy.com',  'kelas' => '11', 'kelasIdx' => 1, 'ortu' => 3],
            ['nama' => 'Eko Prasetyo',     'email' => 'siswa5@learnigfy.com',  'kelas' => '11', 'kelasIdx' => 1, 'ortu' => 4],
            ['nama' => 'Fajar Nugroho',    'email' => 'siswa6@learnigfy.com',  'kelas' => '11', 'kelasIdx' => 1, 'ortu' => 0],
            ['nama' => 'Gita Permata',     'email' => 'siswa7@learnigfy.com',  'kelas' => '12', 'kelasIdx' => 2, 'ortu' => 1],
            ['nama' => 'Hendra Saputra',   'email' => 'siswa8@learnigfy.com',  'kelas' => '12', 'kelasIdx' => 2, 'ortu' => 2],
            ['nama' => 'Indah Kurniawati', 'email' => 'siswa9@learnigfy.com',  'kelas' => '12', 'kelasIdx' => 2, 'ortu' => 3],
            ['nama' => 'Joko Susilo',      'email' => 'siswa10@learnigfy.com', 'kelas' => '10', 'kelasIdx' => 0, 'ortu' => 4],
        ];

        $siswaList = [];
        foreach ($siswaData as $s) {
            $user = User::create([
                'name'     => $s['nama'],
                'email'    => $s['email'],
                'password' => Hash::make('password'),
                'role'     => 'siswa',
            ]);
            $siswaList[] = Siswa::create([
                'user_id'       => $user->id,
                'id_orangtua'   => $orangtuas[$s['ortu']]->id_orangtua,
                'id_kelas'      => $kelasList[$s['kelasIdx']]->id_kelas,
                'nama_siswa'    => $s['nama'],
                'email'         => $s['email'],
                'tingkat_kelas' => $s['kelas'],
                'asal_sekolah'  => 'SMA Negeri ' . rand(1, 5) . ' Surabaya',
                'no_hp'         => '08567891234' . rand(0, 9),
                'jenis_kelamin' => rand(0, 1) ? 'Laki-laki' : 'Perempuan',
                'tanggal_lahir' => '200' . rand(6, 8) . '-0' . rand(1, 9) . '-' . rand(10, 28),
            ]);
        }

        // Tryout 1 — Aljabar
        $soalAljabar = [
            [
                'pertanyaan'    => 'Nilai x yang memenuhi persamaan 2x + 6 = 14 adalah...',
                'opsi_a'        => '3',
                'opsi_b'        => '4',
                'opsi_c'        => '5',
                'opsi_d'        => '6',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Bentuk sederhana dari 3(2x - 4) + 2x adalah...',
                'opsi_a'        => '8x - 12',
                'opsi_b'        => '6x - 4',
                'opsi_c'        => '8x - 4',
                'opsi_d'        => '6x - 12',
                'jawaban_benar' => 'a',
            ],
            [
                'pertanyaan'    => 'Hasil dari (x + 3)(x - 2) adalah...',
                'opsi_a'        => 'x² + x - 6',
                'opsi_b'        => 'x² - x - 6',
                'opsi_c'        => 'x² + x + 6',
                'opsi_d'        => 'x² - x + 6',
                'jawaban_benar' => 'a',
            ],
            [
                'pertanyaan'    => 'Jika a² - b² = 16 dan a - b = 2, maka nilai a + b adalah...',
                'opsi_a'        => '6',
                'opsi_b'        => '7',
                'opsi_c'        => '8',
                'opsi_d'        => '9',
                'jawaban_benar' => 'c',
            ],
            [
                'pertanyaan'    => 'Faktor dari x² - 5x + 6 adalah...',
                'opsi_a'        => '(x - 2)(x - 3)',
                'opsi_b'        => '(x + 2)(x + 3)',
                'opsi_c'        => '(x - 1)(x - 6)',
                'opsi_d'        => '(x + 1)(x - 6)',
                'jawaban_benar' => 'a',
            ],
        ];

        foreach ($soalAljabar as $s) {
            Soal::create(array_merge($s, ['id_tryout' => $tryouts[0]->id_tryout]));
        }

        // Tryout 2 — Fisika Hukum Newton
        $soalFisika = [
            [
                'pertanyaan'    => 'Sebuah benda bermassa 5 kg dikenai gaya 20 N. Percepatan benda tersebut adalah...',
                'opsi_a'        => '2 m/s²',
                'opsi_b'        => '4 m/s²',
                'opsi_c'        => '6 m/s²',
                'opsi_d'        => '8 m/s²',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Hukum Newton I menyatakan bahwa benda akan tetap diam atau bergerak lurus beraturan jika...',
                'opsi_a'        => 'Gaya yang bekerja sangat besar',
                'opsi_b'        => 'Resultan gaya yang bekerja sama dengan nol',
                'opsi_c'        => 'Benda memiliki massa yang besar',
                'opsi_d'        => 'Tidak ada gesekan',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Aksi dan reaksi pada Hukum Newton III memiliki sifat...',
                'opsi_a'        => 'Sama besar, sama arah, beda benda',
                'opsi_b'        => 'Sama besar, berlawanan arah, beda benda',
                'opsi_c'        => 'Sama besar, berlawanan arah, benda sama',
                'opsi_d'        => 'Beda besar, berlawanan arah, beda benda',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Satuan gaya dalam Sistem Internasional adalah...',
                'opsi_a'        => 'Joule',
                'opsi_b'        => 'Watt',
                'opsi_c'        => 'Newton',
                'opsi_d'        => 'Pascal',
                'jawaban_benar' => 'c',
            ],
            [
                'pertanyaan'    => 'Benda dengan massa 10 kg bergerak dengan percepatan 3 m/s². Gaya yang bekerja adalah...',
                'opsi_a'        => '13 N',
                'opsi_b'        => '20 N',
                'opsi_c'        => '30 N',
                'opsi_d'        => '40 N',
                'jawaban_benar' => 'c',
            ],
        ];

        foreach ($soalFisika as $s) {
            Soal::create(array_merge($s, ['id_tryout' => $tryouts[1]->id_tryout]));
        }

        // Tryout 3 — Kimia Struktur Atom
        $soalKimia = [
            [
                'pertanyaan'    => 'Partikel penyusun inti atom adalah...',
                'opsi_a'        => 'Proton dan elektron',
                'opsi_b'        => 'Proton dan neutron',
                'opsi_c'        => 'Neutron dan elektron',
                'opsi_d'        => 'Proton, neutron, dan elektron',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Nomor atom suatu unsur menunjukkan jumlah...',
                'opsi_a'        => 'Neutron dalam inti',
                'opsi_b'        => 'Proton dalam inti',
                'opsi_c'        => 'Elektron di kulit terluar',
                'opsi_d'        => 'Massa atom',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Model atom Bohr menyatakan bahwa elektron bergerak pada...',
                'opsi_a'        => 'Sembarang tempat di sekitar inti',
                'opsi_b'        => 'Lintasan berbentuk elips',
                'opsi_c'        => 'Lintasan berbentuk lingkaran dengan energi tertentu',
                'opsi_d'        => 'Orbital yang tidak beraturan',
                'jawaban_benar' => 'c',
            ],
            [
                'pertanyaan'    => 'Unsur ¹²₆C memiliki jumlah neutron sebanyak...',
                'opsi_a'        => '6',
                'opsi_b'        => '12',
                'opsi_c'        => '18',
                'opsi_d'        => '4',
                'jawaban_benar' => 'a',
            ],
            [
                'pertanyaan'    => 'Isotop adalah atom-atom yang memiliki nomor atom sama tetapi berbeda...',
                'opsi_a'        => 'Jumlah proton',
                'opsi_b'        => 'Jumlah elektron',
                'opsi_c'        => 'Jumlah neutron',
                'opsi_d'        => 'Sifat kimia',
                'jawaban_benar' => 'c',
            ],
        ];

        foreach ($soalKimia as $s) {
            Soal::create(array_merge($s, ['id_tryout' => $tryouts[2]->id_tryout]));
        }

        // Tryout 4 — Matematika Mid
        $soalMatMid = [
            [
                'pertanyaan'    => 'Nilai sin 30° adalah...',
                'opsi_a'        => '1/2',
                'opsi_b'        => '√2/2',
                'opsi_c'        => '√3/2',
                'opsi_d'        => '1',
                'jawaban_benar' => 'a',
            ],
            [
                'pertanyaan'    => 'Persamaan kuadrat x² - 4x + 4 = 0 memiliki akar-akar...',
                'opsi_a'        => 'x = 2 dan x = -2',
                'opsi_b'        => 'x = 4 dan x = 1',
                'opsi_c'        => 'x = 2 (kembar)',
                'opsi_d'        => 'x = -4 dan x = 1',
                'jawaban_benar' => 'c',
            ],
            [
                'pertanyaan'    => 'Hasil dari log₂ 32 adalah...',
                'opsi_a'        => '4',
                'opsi_b'        => '5',
                'opsi_c'        => '6',
                'opsi_d'        => '8',
                'jawaban_benar' => 'b',
            ],
            [
                'pertanyaan'    => 'Diketahui f(x) = 2x + 3, maka f(5) adalah...',
                'opsi_a'        => '10',
                'opsi_b'        => '11',
                'opsi_c'        => '12',
                'opsi_d'        => '13',
                'jawaban_benar' => 'd',
            ],
            [
                'pertanyaan'    => 'Jumlah deret aritmatika 2 + 5 + 8 + ... + 29 adalah...',
                'opsi_a'        => '145',
                'opsi_b'        => '155',
                'opsi_c'        => '160',
                'opsi_d'        => '165',
                'jawaban_benar' => 'b',
            ],
        ];

        foreach ($soalMatMid as $s) {
            Soal::create(array_merge($s, ['id_tryout' => $tryouts[3]->id_tryout]));
        }

        $nilaiData = [
            ['siswa' => 0, 'tryout' => 0, 'nilai' => 92, 'ranking' => 1],
            ['siswa' => 0, 'tryout' => 3, 'nilai' => 88, 'ranking' => 1],
            ['siswa' => 1, 'tryout' => 0, 'nilai' => 78, 'ranking' => 2],
            ['siswa' => 1, 'tryout' => 3, 'nilai' => 80, 'ranking' => 2],
            ['siswa' => 2, 'tryout' => 0, 'nilai' => 85, 'ranking' => 3],
            ['siswa' => 9, 'tryout' => 0, 'nilai' => 70, 'ranking' => 4],
            ['siswa' => 3, 'tryout' => 1, 'nilai' => 90, 'ranking' => 1],
            ['siswa' => 4, 'tryout' => 1, 'nilai' => 75, 'ranking' => 2],
            ['siswa' => 5, 'tryout' => 1, 'nilai' => 82, 'ranking' => 3],
            ['siswa' => 6, 'tryout' => 2, 'nilai' => 88, 'ranking' => 1],
            ['siswa' => 7, 'tryout' => 2, 'nilai' => 72, 'ranking' => 2],
            ['siswa' => 8, 'tryout' => 2, 'nilai' => 95, 'ranking' => 1],
        ];

        foreach ($nilaiData as $n) {
            DB::table('mengerjakan')->insert([
                'id_siswa'       => $siswaList[$n['siswa']]->id_siswa,
                'id_tryout'      => $tryouts[$n['tryout']]->id_tryout,
                'nilai'          => $n['nilai'],
                'ranking_tryout' => $n['ranking'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        $notesData = [
            ['judul' => 'Rumus Aljabar',          'isi' => 'a² - b² = (a+b)(a-b) — rumus selisih kuadrat.',        'materi' => 0],
            ['judul' => 'Fungsi Kuadrat',          'isi' => 'Rumus abc: x = (-b ± √(b²-4ac)) / 2a',                'materi' => 1],
            ['judul' => 'Catatan SPLDV',           'isi' => 'Metode: substitusi, eliminasi, campuran, grafik.',     'materi' => 2],
            ['judul' => 'Tips Belajar Matematika', 'isi' => 'Latihan soal setiap hari minimal 30 menit!',          'materi' => null],
            ['judul' => 'Rangkuman Bab 1',         'isi' => 'Aljabar → variabel adalah simbol pengganti bilangan.', 'materi' => 0],
        ];

        foreach ($notesData as $n) {
            Catatan::create([
                'id_siswa'       => $siswaList[0]->id_siswa,
                'id_materi'      => $n['materi'] !== null ? $materis[$n['materi']]->id_materi : null,
                'judul_catatan'  => $n['judul'],
                'isi_catatan'    => $n['isi'],
            ]);
        }
    }
}
