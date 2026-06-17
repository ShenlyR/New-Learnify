<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id_jadwal
 * @property string $hari
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereIdJadwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jadwal whereUpdatedAt($value)
 */
	class Jadwal extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_kelas
 * @property int $id_jadwal
 * @property int $id_mentor
 * @property string $nama_kelas
 * @property int $kapasitas
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $jadwal
 * @property-read \App\Models\Siswa $mentor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tryout> $tryouts
 * @property-read int|null $tryouts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereIdJadwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereIdKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereIdMentor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereNamaKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kelas whereUpdatedAt($value)
 */
	class Kelas extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_materi
 * @property int $id_mentor
 * @property string $judul_materi
 * @property string $mata_pelajaran
 * @property string $deskripsi
 * @property string $tanggal_upload
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mentor $mentor
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereIdMateri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereIdMentor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereJudulMateri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereMataPelajaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereTanggalUpload($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Materi whereUpdatedAt($value)
 */
	class Materi extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_siswa
 * @property int $id_tryout
 * @property int|null $nilai
 * @property int|null $ranking_tryout
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereIdSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereIdTryout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereNilai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereRankingTryout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mengerjakan whereUpdatedAt($value)
 */
	class Mengerjakan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_mentor
 * @property int $user_id
 * @property string $nama_mentor
 * @property string|null $jenis_kelamin
 * @property string $tanggal_lahir
 * @property string|null $alamat
 * @property string|null $mata_pelajaran
 * @property string|null $no_hp
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Materi> $materi
 * @property-read int|null $materi_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereIdMentor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereMataPelajaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereNamaMentor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mentor whereUserId($value)
 */
	class Mentor extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_orangtua
 * @property int $user_id
 * @property string $nama_orangtua
 * @property string|null $alamat
 * @property string|null $no_hp
 * @property string|null $email
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereIdOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereNamaOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orangtua whereUserId($value)
 */
	class Orangtua extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_pembayaran
 * @property int $id_orangtua
 * @property string|null $tanggal_bayar
 * @property numeric $jumlah_bayar
 * @property string|null $metode_pembayaran
 * @property string $status_pembayaran
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Orangtua $orangtua
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereIdOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereIdPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereJumlahBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereStatusPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereTanggalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pembayaran whereUpdatedAt($value)
 */
	class Pembayaran extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_siswa
 * @property int $user_id
 * @property int $id_orangtua
 * @property int $id_kelas
 * @property string $nama_siswa
 * @property string|null $jenis_kelamin
 * @property string|null $tanggal_lahir
 * @property string|null $alamat
 * @property string|null $no_hp
 * @property string|null $email
 * @property string|null $asal_sekolah
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Orangtua $orangtua
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tryout> $tryout
 * @property-read int|null $tryout_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereIdKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereIdOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereIdSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNamaSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Siswa whereUserId($value)
 */
	class Siswa extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_tryout
 * @property string $nama_tryout
 * @property string|null $tanggal_tryout
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout whereIdTryout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout whereNamaTryout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout whereTanggalTryout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Tryout whereUpdatedAt($value)
 */
	class Tryout extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mentor|null $mentor
 * @property-read \App\Models\Orangtua|null $orangtua
 * @property-read \App\Models\Siswa|null $siswa
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

